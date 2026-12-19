<?php
// The course API. Everything answers in JSON except /api/prg/ID (raw bytes)
// and /api/listing/ID (plain text).
//
//   POST /api/submit        {exercise, prg (base64), capture}  -> new version
//   GET  /api/versions?exercise=ID                             -> list of versions
//   GET  /api/prg/ID                                           -> the PRG file
//   GET  /api/listing/ID                                       -> the listing
//   GET  /api/exercises                                        -> exercise list

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/detokenize.php';
require_once __DIR__ . '/who.php';

function json_out($data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function exercise_ids(string $root): array {
    $list = json_decode(file_get_contents("$root/site/exercises.json"), true) ?: [];
    return array_column($list, 'id');
}

function handle_api(string $route, string $root): void {
    try {
        $method = $_SERVER['REQUEST_METHOD'];
        $c = client();

        if ($route === 'login' && $method === 'POST') {
            $in = json_decode(file_get_contents('php://input'), true) ?: [];
            $name = trim(preg_replace('/\s+/', ' ', (string)($in['name'] ?? '')));
            if (!preg_match("/^[\\p{L}\\p{N} ._'-]{1,30}$/u", $name)) {
                json_out(['error' => 'Use up to 30 letters, numbers and spaces.'], 400); return;
            }
            $pdo = db($root);
            $pdo->prepare('INSERT OR IGNORE INTO users (name) VALUES (?)')->execute([$name]);
            $q = $pdo->prepare('SELECT name FROM users WHERE name = ?'); $q->execute([$name]);
            $name = $q->fetchColumn();   // same capitalisation as the first time it was used
            $pdo->prepare("UPDATE users SET lang = ? WHERE name = ? AND lang = ''")->execute([browser_lang(), $name]);   // first sign-in: guess
            setcookie('c64user', $name, ['expires' => time() + 365 * 86400, 'path' => '/', 'samesite' => 'Lax']);
            $_COOKIE['c64user'] = $name;
            log_visit($pdo, 'sign in');
            json_out(['name' => $name]);
            return;
        }
        if ($route === 'logout' && $method === 'POST') {
            setcookie('c64user', '', ['expires' => time() - 3600, 'path' => '/']);
            json_out(['ok' => true]);
            return;
        }
        if ($route === 'me' && $method === 'GET') {
            json_out(['name' => current_user(), 'device' => $c['device'], 'lang' => user_lang($root)]);
            return;
        }
        if ($route === 'lang' && $method === 'POST') {   // the language switch: saved with the person's name
            $l = (string)((json_decode(file_get_contents('php://input'), true) ?: [])['lang'] ?? '');
            if (!in_array($l, ['en', 'ja'], true)) { json_out(['error' => 'Unknown language.'], 400); return; }
            if (current_user() === null) { json_out(['error' => 'Sign in first.'], 401); return; }
            db($root)->prepare('UPDATE users SET lang = ? WHERE name = ?')->execute([$l, current_user()]);
            json_out(['ok' => true, 'lang' => $l]);
            return;
        }
        if ($route === 'visits' && $method === 'GET') {
            if (!is_editor($root)) { json_out(['error' => 'Editor only.'], 403); return; }   // who visited when: editor only
            json_out(db($root)->query('SELECT user, ip, device, page, created_at FROM visits ORDER BY id DESC LIMIT 60')->fetchAll());
            return;
        }
        // ---- The editor's access (before the sign-in rule: a phone may not be signed in) ----
        if ($route === 'editor-status' && $method === 'GET') {
            json_out(['local' => is_local(), 'editor' => is_editor($root), 'has_password' => !empty(editor_config($root)['hash'])]);
            return;
        }
        if ($route === 'editor-password' && $method === 'POST') {   // set or change: from the host only
            if (!is_local()) { json_out(['error' => 'The password can only be set on the host computer.'], 403); return; }
            $pw = (string)((json_decode(file_get_contents('php://input'), true) ?: [])['password'] ?? '');
            if (strlen($pw) < 6) { json_out(['error' => 'Use at least 6 characters.'], 400); return; }
            @mkdir("$root/data", 0775, true);
            // A new token also signs out every device that used the old password.
            file_put_contents("$root/data/editor.json", json_encode(['hash' => password_hash($pw, PASSWORD_DEFAULT), 'token' => bin2hex(random_bytes(24))]));
            json_out(['ok' => true]);
            return;
        }
        if ($route === 'editor-login' && $method === 'POST') {
            $cfg = editor_config($root);
            $pw = (string)((json_decode(file_get_contents('php://input'), true) ?: [])['password'] ?? '');
            if (empty($cfg['hash']) || !password_verify($pw, $cfg['hash'])) { json_out(['error' => 'That password didn’t work.'], 403); return; }
            setcookie('c64editor', $cfg['token'], ['expires' => time() + 365 * 86400, 'path' => '/', 'samesite' => 'Lax', 'httponly' => true]);
            json_out(['ok' => true]);
            return;
        }
        // Everyone's data (the Editor's view) is for the editor only.
        $everyone = isset($_GET['everyone']) || in_array($route, ['visits', 'submissions'], true);
        if ($everyone && $method === 'GET' && !is_editor($root)) { json_out(['error' => 'Editor only.'], 403); return; }

        // Everything that saves needs a name.
        if ($method === 'POST' && !$c['user']) { json_out(['error' => 'Please sign in first.'], 401); return; }

        if ($route === 'snippets' && $method === 'GET') {   // site/snippets/*.bas: title from the first REM line
            $out = [];
            foreach (glob("$root/site/snippets/*.bas") ?: [] as $f) {
                $text = str_replace("\r", '', (string)file_get_contents($f));
                $title = preg_match('/REM\s*[=-]*\s*(.+?)\s*[=-]*\s*$/m', $text, $m) ? ucfirst(strtolower($m[1])) : basename($f, '.bas');
                $out[] = ['title' => $title, 'text' => trim($text)];
            }
            json_out($out);
            return;
        }
        if ($route === 'exercises' && $method === 'GET') {
            header('Content-Type: application/json; charset=utf-8');
            readfile(lang_file($root, 'exercises'));
            return;
        }

        if ($route === 'slot-hide' && $method === 'POST') {   // hide or show one of your own slots
            $in = json_decode(file_get_contents('php://input'), true) ?: [];
            $q = db($root)->prepare('UPDATE submissions SET hidden = ? WHERE id = ? AND user = ?');
            $q->execute([empty($in['hidden']) ? 0 : 1, (int)($in['id'] ?? 0), $c['user']]);
            json_out(['ok' => $q->rowCount() === 1]);
            return;
        }
        if ($route === 'submit' && $method === 'POST') {
            $in = json_decode(file_get_contents('php://input'), true) ?: [];
            $exercise = (string)($in['exercise'] ?? '');
            if (!in_array($exercise, exercise_ids($root), true)) {
                json_out(['error' => 'Unknown exercise'], 400); return;
            }
            $prg = base64_decode((string)($in['prg'] ?? ''), true);
            if ($prg === false || strlen($prg) < 4 || strlen($prg) > 65536) {
                json_out(['error' => 'That doesn’t look like a C64 program'], 400); return;
            }
            $d = detokenize($prg);
            if ($d['lines'] === 0) {
                json_out(['error' => 'There’s no program in memory yet. Type a line with a line number first.'], 400); return;
            }
            $capture = in_array($in['capture'] ?? '', ['memory', 'upload'], true) ? $in['capture'] : 'memory';
            // The program's title, from its first "REM ===== NAME =====" line: each titled program
            // (every type-in) is kept separately. Autosave updates that title's unfinished slot; Save
            // finishes it, so the next change starts a new one (the workbook's rule, for programs).
            $title = preg_match('/^\d+ REM\s*=+\s*(.+?)\s*=+\s*$/m', $d['listing'], $tm) ? substr($tm[1], 0, 60) : '';
            $auto = !empty($in['auto']);
            $pdo = db($root);
            $pdo->beginTransaction();
            $same = $pdo->prepare('SELECT 1 FROM submissions WHERE user = ? AND exercise = ? AND prg = ? LIMIT 1');
            $same->bindValue(1, $c['user']); $same->bindValue(2, $exercise); $same->bindValue(3, $prg, PDO::PARAM_LOB); $same->execute();
            if ($auto && $same->fetchColumn()) { $pdo->commit(); json_out(['auto' => true, 'unchanged' => true]); return; }
            $o = $pdo->prepare('SELECT id, version FROM submissions WHERE user = ? AND exercise = ? AND title = ? AND finished = 0 ORDER BY id DESC LIMIT 1');
            $o->execute([$c['user'], $exercise, $title]);
            if ($open = $o->fetch()) {   // this program already has an unfinished slot: update it in place
                preg_match('/^.{0,300}/us', trim((string)($in['note'] ?? '')), $nm);
                $u = $pdo->prepare("UPDATE submissions SET prg = ?, listing = ?, finished = ?, ip = ?, device = ?, note = CASE WHEN ? = '' THEN note ELSE ? END, created_at = datetime('now', 'localtime') WHERE id = ?");
                $u->bindValue(1, $prg, PDO::PARAM_LOB); $u->bindValue(2, $d['listing']); $u->bindValue(3, $auto ? 0 : 1, PDO::PARAM_INT);
                $u->bindValue(4, $c['ip']); $u->bindValue(5, $c['device']); $u->bindValue(6, $nm[0] ?? ''); $u->bindValue(7, $nm[0] ?? ''); $u->bindValue(8, $open['id'], PDO::PARAM_INT);
                $u->execute(); $pdo->commit();
                json_out(['id' => (int)$open['id'], 'version' => (int)$open['version'], 'lines' => $d['lines'], 'auto' => $auto,
                          'listing' => $d['listing'], 'warning' => $d['error']]);
                return;
            }
            $q = $pdo->prepare('SELECT COALESCE(MAX(version), 0) + 1 FROM submissions WHERE user = ? AND exercise = ?');
            $q->execute([$c['user'], $exercise]);
            $version = (int)$q->fetchColumn();
            $ins = $pdo->prepare('INSERT INTO submissions (exercise, version, prg, listing, capture, user, ip, device, note, finished, title) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $ins->bindValue(10, $auto ? 0 : 1, PDO::PARAM_INT);
            $ins->bindValue(11, $title);
            $ins->bindValue(1, $exercise);
            $ins->bindValue(2, $version, PDO::PARAM_INT);
            $ins->bindValue(3, $prg, PDO::PARAM_LOB);
            $ins->bindValue(4, $d['listing']);
            $ins->bindValue(5, $capture);
            $ins->bindValue(6, $c['user']);
            $ins->bindValue(7, $c['ip']);
            $ins->bindValue(8, $c['device']);
            preg_match('/^.{0,300}/us', trim((string)($in['note'] ?? '')), $nm);   // at most 300 characters; no mbstring needed
            $ins->bindValue(9, $nm[0] ?? '');   // what's new in this version
            $ins->execute();
            $id = (int)$pdo->lastInsertId();
            $pdo->commit();
            json_out(['id' => $id, 'version' => $version, 'lines' => $d['lines'], 'auto' => $auto, 'created' => true,
                      'listing' => $d['listing'], 'warning' => $d['error']]);
            return;
        }

        if ($route === 'versions' && $method === 'GET') {
            $q = db($root)->prepare('SELECT id, version, created_at, listing, note, hidden, finished, title FROM submissions WHERE user = ? AND exercise = ? ORDER BY version DESC');
            $q->execute([$c['user'], (string)($_GET['exercise'] ?? '')]);
            $rows = array_map(fn($r) => [
                'id' => (int)$r['id'], 'version' => (int)$r['version'], 'created_at' => $r['created_at'],
                'lines' => $r['listing'] === '' ? 0 : substr_count($r['listing'], "\n") + 1,
                'first' => strtok($r['listing'], "\n") ?: '',   // first line, so the workbook can show what was saved
                'note' => $r['note'],
                'hidden' => (int)$r['hidden'] === 1,
                'finished' => (int)$r['finished'] === 1,
                'title' => $r['title'],
            ], $q->fetchAll());
            json_out($rows);
            return;
        }

        if (preg_match('#^(prg|listing)/(\d+)$#', $route, $m) && $method === 'GET') {
            $q = db($root)->prepare('SELECT exercise, version, prg, listing FROM submissions WHERE id = ?');
            $q->execute([(int)$m[2]]);
            $row = $q->fetch();
            if (!$row) { json_out(['error' => 'No such version'], 404); return; }
            header('Cache-Control: no-store');
            if ($m[1] === 'prg') {
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . $row['exercise'] . '-v' . $row['version'] . '.prg"');
                echo $row['prg'];
            } else {
                header('Content-Type: text/plain; charset=utf-8');
                echo $row['listing'], "\n";
            }
            return;
        }

        // ---- Chapter work: content, quizzes, written responses ----
        $content = fn() => json_decode(file_get_contents(lang_file($root, 'content')), true) ?: [];

        if ($route === 'whats-new' && $method === 'GET') {
            $f = "$root/site/whats-new.json";
            json_out(is_file($f) ? (json_decode((string)file_get_contents($f), true) ?: []) : []);
            return;
        }
        if ($route === 'chapters' && $method === 'GET') {
            // Everything the page needs, minus the quiz answers.
            $out = array_map(function ($ch) {
                $ch['quiz'] = array_map(fn($q) => ['n' => $q['n'], 'question' => $q['question'], 'options' => $q['options']], $ch['quiz']);
                return $ch;
            }, $content());
            json_out($out);
            return;
        }

        if ($route === 'quiz' && $method === 'POST') {
            $in = json_decode(file_get_contents('php://input'), true) ?: [];
            $n = (int)($in['chapter'] ?? -1);
            $chapter = null;
            foreach ($content() as $one) if ($one['n'] === $n) $chapter = $one;   // not $c: that's who is signed in
            if (!$chapter || !$chapter['quiz']) { json_out(['error' => 'No quiz for that chapter'], 400); return; }
            $answers = $in['answers'] ?? [];
            $results = []; $score = 0;
            foreach ($chapter['quiz'] as $q) {
                $choice = strtolower((string)($answers[(string)$q['n']] ?? ''));
                $ok = $choice !== '' && $choice === $q['answer'];
                if ($ok) $score++;
                $results[] = ['n' => $q['n'], 'choice' => $choice, 'correct' => $ok];   // never the right letter: a retake means rethinking
            }
            $pdo = db($root);
            $pdo->beginTransaction();
            $pdo->prepare('INSERT INTO quiz_attempts (chapter, score, total, user, ip, device) VALUES (?, ?, ?, ?, ?, ?)')
                ->execute([$n, $score, count($results), $c['user'], $c['ip'], $c['device']]);
            $id = (int)$pdo->lastInsertId();
            $ins = $pdo->prepare('INSERT INTO quiz_answers (attempt_id, question, choice, correct) VALUES (?, ?, ?, ?)');
            foreach ($results as $r) $ins->execute([$id, $r['n'], $r['choice'], $r['correct'] ? 1 : 0]);
            $pdo->commit();
            json_out(['score' => $score, 'total' => count($results), 'results' => $results]);
            return;
        }

        if ($route === 'quiz-history' && $method === 'GET') {
            // Your own attempts, or everyone's with ?everyone=1 (the Editor's view).
            $q = db($root)->prepare('SELECT id, chapter, score, total, user, ip, device, created_at FROM quiz_attempts
                                     WHERE (? < 0 OR chapter = ?) AND (? = 1 OR user = ?) ORDER BY id DESC');
            $ch = isset($_GET['chapter']) ? (int)$_GET['chapter'] : -1;
            $q->bindValue(1, $ch, PDO::PARAM_INT); $q->bindValue(2, $ch, PDO::PARAM_INT);
            $q->bindValue(3, isset($_GET['everyone']) ? 1 : 0, PDO::PARAM_INT); $q->bindValue(4, $c['user']);
            $q->execute();
            json_out($q->fetchAll());
            return;
        }

        if ($route === 'response' && $method === 'POST') {
            $in = json_decode(file_get_contents('php://input'), true) ?: [];
            $kind = (string)($in['kind'] ?? '');
            $item = (string)($in['item'] ?? '');
            $text = trim((string)($in['text'] ?? ''));
            if (!in_array($kind, ['exercise', 'note'], true) || !preg_match('/^[\w.:-]{1,40}$/', $item) || strlen($text) > 20000) {
                json_out(['error' => 'That couldn’t be saved'], 400); return;
            }
            // Autosave (draft) updates the item's current, unfinished record; Save finishes it, so the
            // next change starts a new record. History = the finished records.
            $pdo = db($root); $chapter = (int)($in['chapter'] ?? 0); $draft = !empty($in['draft']);
            $q = $pdo->prepare('SELECT id, finished FROM responses WHERE user = ? AND chapter = ? AND kind = ? AND item = ? ORDER BY id DESC LIMIT 1');
            $q->execute([$c['user'], $chapter, $kind, $item]);
            $cur = $q->fetch();
            $open = $cur && (int)$cur['finished'] === 0;
            if ($draft && $text === '') {   // the box was emptied: drop the unfinished record
                if ($open) $pdo->prepare('DELETE FROM responses WHERE id = ?')->execute([$cur['id']]);
            } elseif ($open) {
                $pdo->prepare("UPDATE responses SET text = ?, finished = ?, ip = ?, device = ?, created_at = datetime('now', 'localtime') WHERE id = ?")
                    ->execute([$text, $draft ? 0 : 1, $c['ip'], $c['device'], $cur['id']]);
            } elseif ($text !== '') {
                $pdo->prepare('INSERT INTO responses (chapter, kind, item, text, user, ip, device, finished) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
                    ->execute([$chapter, $kind, $item, $text, $c['user'], $c['ip'], $c['device'], $draft ? 0 : 1]);
            }
            json_out(['saved' => true, 'draft' => $draft]);
            return;
        }

        if ($route === 'responses' && $method === 'GET') {
            // Newest version of each item, or the full history with ?all=1.
            $ch = isset($_GET['chapter']) ? (int)$_GET['chapter'] : -1;
            // Newest version of each item: your own, or everyone's with ?everyone=1.
            // Newest FINISHED record of each item, plus any unfinished (autosaved) record, which is
            // always the newest. Each row says which it is (finished = 1 or 0).
            $sql = 'SELECT * FROM (SELECT r.* FROM responses r JOIN (SELECT MAX(id) id FROM responses
                      WHERE (:ch < 0 OR chapter = :ch) AND (:all = 1 OR user = :u) AND finished = 1 GROUP BY user, chapter, kind, item) m
                    ON r.id = m.id
                    UNION ALL SELECT * FROM responses WHERE (:ch < 0 OR chapter = :ch) AND (:all = 1 OR user = :u) AND finished = 0)
                    ORDER BY user, chapter, kind, item, finished DESC';
            $q = db($root)->prepare($sql);
            $q->bindValue(':ch', $ch, PDO::PARAM_INT);
            $q->bindValue(':all', isset($_GET['everyone']) ? 1 : 0, PDO::PARAM_INT); $q->bindValue(':u', $c['user']);
            $q->execute();
            json_out($q->fetchAll());
            return;
        }

        if ($route === 'submissions' && $method === 'GET') {
            $q = db($root)->query('SELECT id, user, ip, device, exercise, version, listing, note, finished, title, created_at FROM submissions ORDER BY id DESC LIMIT 50');
            json_out($q->fetchAll());
            return;
        }

        json_out(['error' => 'Unknown request'], 404);
    } catch (Throwable $e) {
        json_out(['error' => 'Server problem: ' . $e->getMessage()], 500);
    }
}
