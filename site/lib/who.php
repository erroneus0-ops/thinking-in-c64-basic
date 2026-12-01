<?php
// Who is using the site, and from what. Sign-in is a name only (a family LAN site);
// every save and page visit also records the IP address and the kind of device.

function current_user(): ?string {
    $n = trim((string)($_COOKIE['c64user'] ?? ''));
    return preg_match("/^[\\p{L}\\p{N} ._'-]{1,30}$/u", $n) ? $n : null;
}

function client(): array {
    $ua = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
    $kind = preg_match('/iPad|Tablet|Android(?!.*Mobile)/i', $ua) ? 'Tablet'
          : (preg_match('/Mobi|iPhone|Android/i', $ua) ? 'Phone' : 'Computer');
    $os = preg_match('/Windows/i', $ua) ? 'Windows'
        : (preg_match('/Android/i', $ua) ? 'Android'
        : (preg_match('/iPhone|iPad|iOS/i', $ua) ? 'iOS'
        : (preg_match('/Macintosh|Mac OS X/i', $ua) ? 'Mac'
        : (preg_match('/Linux|X11|CrOS/i', $ua) ? 'Linux' : 'unknown'))));
    return ['user' => current_user() ?? '', 'ip' => (string)($_SERVER['REMOTE_ADDR'] ?? ''),
            'device' => "$kind ($os)", 'agent' => substr($ua, 0, 300)];
}

function log_visit(PDO $pdo, string $page): void {
    $c = client();
    $pdo->prepare('INSERT INTO visits (user, ip, device, agent, page) VALUES (?, ?, ?, ?, ?)')
        ->execute([$c['user'], $c['ip'], $c['device'], $c['agent'], $page]);
}

// ---- The editor: the host computer itself, or another device with the editor's password ----
// The password is set from the host and stored only as a hash in data/editor.json (data/ is not in git).
function is_local(): bool {
    return in_array((string)($_SERVER['REMOTE_ADDR'] ?? ''), ['127.0.0.1', '::1'], true);
}
function editor_config(string $root): array {
    $f = "$root/data/editor.json";
    return is_file($f) ? (json_decode((string)file_get_contents($f), true) ?: []) : [];
}
function is_editor(string $root): bool {
    if (is_local()) return true;
    $cfg = editor_config($root);
    $tok = (string)($_COOKIE['c64editor'] ?? '');
    return !empty($cfg['token']) && $tok !== '' && hash_equals($cfg['token'], $tok);
}

// ---- Language: the person's saved choice, else the browser's first preference ----
function browser_lang(): string {
    $first = strtolower(trim(explode(',', (string)($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? 'en'))[0]));
    return str_starts_with($first, 'ja') ? 'ja' : 'en';
}
function user_lang(string $root): string {
    $u = current_user();
    if ($u !== null) {
        $q = db($root)->prepare('SELECT lang FROM users WHERE name = ?'); $q->execute([$u]);
        $l = (string)$q->fetchColumn();
        if ($l === 'en' || $l === 'ja') return $l;
    }
    return browser_lang();
}
// A data file in the person's language when it exists: content.json -> content-ja.json.
function lang_file(string $root, string $base): string {
    $f = "$root/site/$base-" . user_lang($root) . ".json";
    return (user_lang($root) !== 'en' && is_file($f)) ? $f : "$root/site/$base.json";
}
