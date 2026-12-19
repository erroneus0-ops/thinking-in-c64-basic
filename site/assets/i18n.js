// Japanese for the course site's own wording (the book and workbook content come from their own
// Japanese files). Active only for people whose language is 'ja'. Short labels are matched exactly,
// as they appear (including ones scripts add later); paragraphs with formatting inside carry a
// data-i18n key; messages with numbers in them are matched by pattern.
(() => {
const JA = {
  'Thinking in C64 BASIC': 'C64 BASICで考える', 'Read the book': '本を読む', 'Use the C64': 'C64を使う',
  'Study view': '学習ビュー', 'Chapter work': '章の課題', 'Editor’s view': '編集者ビュー', 'What’s new': '新着情報',
  'Every chapter so far, with exercises and quizzes.': 'これまでのすべての章。練習問題とクイズ付き。',
  'Type programs, save them to slots, and run any of them again.': 'プログラムを入力し、スロットに保存して、いつでも実行し直せます。',
  'The book and the C64 side by side, with the workbook a click away.': '本とC64を並べて表示。課題はワンクリックで。',
  'Exercises, quizzes, and your beta tester notes.': '練習問題、クイズ、ベータテスターとしてのメモ。',
  'Everything the beta tester has saved.': 'ベータテスターが保存したすべて。',
  'Type your name to start. Use the same name on any computer or phone, and your work follows you.':
    '名前を入力して始めましょう。どのパソコンやスマートフォンでも同じ名前を使えば、あなたの作業がついてきます。',
  'Your name': '名前', 'Start': 'スタート', 'Signed in as': 'サインイン中：', 'Switch': '切り替え', 'Sign in': 'サインイン',
  'Starting the C64…': 'C64を起動しています…', 'Ready. Click the C64 screen, then type.': '準備完了。C64の画面をクリックしてから入力してください。',
  'Show variables': '変数を表示', 'Hide variables': '変数を隠す', 'Clear screen': '画面をクリア', 'Show keyboard': 'キーボードを表示',
  'Hide keyboard': 'キーボードを隠す', 'Copy screen text': '画面の文字をコピー', 'Copy what\'s on the C64 screen as text': 'C64の画面の内容を文字としてコピー',
  'Variables, as the C64 knows them': 'C64が知っている変数', 'Numbers': '数', 'Text ($)': '文字（$）', 'Whole numbers (%)': '整数（%）',
  'Functions (FN)': '関数（FN）', 'Arrays': '配列', 'Empty': '空',
  'Exercise': '練習', 'Save': '保存', 'Save to a new slot': '新しいスロットに保存', 'Save slots': 'セーブスロット',
  'What’s new in this version? (optional)': 'この版で変えたことは？（任意）', 'Note for this save': 'この保存のメモ',
  'Copies the program in the C64’s memory into the next empty save slot. Nothing is ever overwritten.':
    'C64のメモリーにあるプログラムを、次の空きスロットにコピーします。上書きされることは決してありません。',
  'How save slots work: a step-by-step guide ↗': 'セーブスロットの使い方：ステップごとのガイド（英語） ↗',
  'No save slots used for this exercise yet.': 'この練習では、まだスロットを使っていません。',
  'Run': '実行', 'Load': 'ロード', 'Listing': 'リスト', 'Hide': '隠す', 'Show': '表示',
  'Special keys': '特別なキー', 'The C64 itself': 'C64本体', 'Reset the C64': 'C64をリセット',
  'Resetting the C64…': 'C64をリセットしています…', 'That slot couldn’t be loaded.': 'そのスロットを読み込めませんでした。',
  'There’s no program in memory yet. Type a line with a line number first.': 'メモリーにまだプログラムがありません。先に行番号の付いた行を入力してください。',
  'Couldn’t reach the course server. Is start.bat still running?': 'コースのサーバーにつながりません。start.batは動いていますか？',
  'Chapter': '章', 'Exercises': '練習問題', 'Quiz': 'クイズ', 'My notes': 'メモ', 'Your answer': 'あなたの答え',
  'Saved.': '保存しました。', 'Check my answers': '答え合わせ', 'Earlier attempts:': 'これまでの挑戦：', 'Right.': '正解。',
  'Not quite. Think it through, and try again any time.': '惜しい！ よく考えて、いつでもまた挑戦してください。', 'Skipped.': '未回答。',
  'You’ve solved this before. This time, find a different answer that still works.': '前にも解きましたね。今度は、ちゃんと動く別の答えを見つけてみましょう。',
  'Explain this lesson’s big idea in your own words.': 'このレッスンの大事な考え方を、自分の言葉で説明してください。',
  'What surprised you, confused you, or dragged? Tell me why.': '驚いたこと、わかりにくかったこと、退屈だったことは？ その理由も書いてください。',
  'You’re the beta tester. After each lesson, answer two questions in a few sentences. Anything confusing is the book’s fault, not yours, so say so.':
    'あなたはベータテスターです。レッスンごとに、2つの質問に短く答えてください。わかりにくいことがあれば、それはあなたではなく本のせいなので、そう書いてください。',
  'Questions for you, from the editor': '編集者からの質問', 'Work on this in the C64': 'C64でこれに取り組む', 'Chosen on the C64 ✓': 'C64で選びました ✓',
  'Couldn’t save. Is start.bat still running?': '保存できませんでした。start.batは動いていますか？',
  'That quiz couldn’t be saved. Is start.bat still running?': 'クイズを保存できませんでした。start.batは動いていますか？',
  'Workbook ◂': '課題 ◂', 'Workbook ▸': '課題 ▸', 'Workbook': '課題', 'Close ▸': '閉じる ▸', 'The book': '本', 'The C64': 'C64',
  'Free practice': '自由練習',
  'Paste a program': 'プログラムを貼り付ける', 'Snippets…': 'スニペット…', 'Snippets': 'スニペット', 'Put into the C64': 'C64に入れる', 'Type it at the cursor': 'カーソルの位置に入力', 'Put lines into the program': 'プログラムに行を加える',
  'Typed at the cursor. Check it, then press RETURN if it’s a line you want.': 'カーソルの位置に入力しました。確かめて、残したい行ならRETURNを押してください。',
  'That text has a character the C64 keyboard can’t type.': 'C64のキーボードで入力できない文字が入っています。',
  'Screen words': '画面の言葉', 'Stop the program first (RUN/STOP), then paste.': '先にプログラムを止めてから（RUN/STOP）、貼り付けてください。',
  'Kept as you type.': '入力中の内容は自動で保存されています。',
  'Restored what you were writing. Press Save to keep it as a version.': '書きかけの内容を戻しました。保存を押すと、ひとつの版として残ります。',
};
const JA_HTML = {
  'slot-help': '<strong>実行</strong>はスロットのプログラムを戻して実行します。<strong>ロード</strong>は、続けて編集できるように戻します。そのあと新しいスロットに保存しましょう。<strong>リスト</strong>は表示するだけです。実行とロードはC64の今の中身を置き換えるので、残しておきたいものは先にスロットに保存しましょう。',
  'keys-help': 'キーボードでは：<strong>Esc</strong>がRUN/STOP、<strong>Page Up</strong>がRESTORE、<strong>Insert</strong>（または<strong>Shift + Backspace</strong>）が抜けた文字のための場所を空け、<strong>Home</strong>がCLR/HOME、<strong>Shift + Home</strong>が画面を消します（多くのノートパソコンでは、Homeは<strong>Fn + 左矢印</strong>です）。<strong>^</strong>は累乗の↑です。<strong>画面をクリア</strong>ボタンはC64の画面の下にあります。RUN/STOPは実行中のプログラムを止めます。RUN/STOP + RESTOREは画面と色も整え、プログラムはそのまま残します。',
  'c64-help': '入力する前にC64の画面をクリックし、Caps Lockはオフにしておきましょう。命令を入力しているとき、画面を<strong>Shiftキーを押しながらクリック</strong>すると、そこへカーソルが移動します。リセットするとメモリーからプログラムが消えるので、先にスロットに保存しましょう。',
  'testing-note': '<strong>テスト中。</strong> この章はまだ試している最中です。あなたのメモが、完成前に何を変えるかを決めます。',
  'paste-help': '入れ方は2つあります。<strong>カーソルの位置に入力</strong>は、キーを押したのと同じように文字をC64に入力します。先に行番号を入力してから、その後ろにコードを貼り付け、読んで確かめてからRETURNを押します。（C64の画面ではCtrl+Vでも同じです。）<strong>プログラムに行を加える</strong>は、行番号の付いた行を一度に加えます。長いスニペット向けです。同じ番号の行は、古い行と置き換わります。',
  'exercises-help': 'どの回も、箱は空の状態から始まります。前回の答えは下に表示されるので、比べることができます。答え、または試してみて何が起こったかを書きましょう。プログラムを作る練習問題では、C64のページでスロットにも保存してください。',
};
const JA_RE = [
  [/^Saved to slot (\d+) \((\d+) lines?\)\.$/, 'スロット$1に保存しました（$2行）。'],
  [/^Slot (\d+)$/, 'スロット$1'],
  [/^Slot (\d+)(: (.+?))?( \(kept automatically\))?$/, (m, n, t, title, auto) => `スロット${n}` + (title ? `：${title}` : '') + (auto ? '（自動保存）' : '')],
  [/^Put (\d+) lines? into the C64(, removed (\d+))?(\. Skipped: (.*))?\. Type LIST to see the program\.$/,
   (m, n, r, rn, sk, list) => `${n}行をC64に入れました` + (r ? `（${rn}行を削除）` : '') + (sk ? `。飛ばした行：${list}` : '') + '。LISTと入力するとプログラムが見られます。'],
  [/^(\d+) lines?, (.+)$/, '$1行、$2'],
  [/^Listing of slot (\d+)$/, 'スロット$1のリスト'],
  [/^Hidden slots \((\d+)\)$/, '隠したスロット（$1）'],
  [/^Copied the screen as text \((\d+) rows\)\.$/, '画面を文字としてコピーしました（$1行）。'],
  [/^Lesson (\d+\.\d+): (.*)$/, 'レッスン $1：$2'],
  [/^Chapter (\d+): (.*?)( \(in testing\))?$/, (m, n, t, x) => `第${n}章：${t}${x ? '（テスト中）' : ''}`],
  [/^You got (\d+) out of (\d+)\. Try again any time; every attempt is kept\.$/, '$2問中$1問正解。いつでも挑戦し直せます。挑戦はすべて記録されます。'],
  [/^(\d+) out of (\d+), (.+)$/, '$2問中$1問、$3'],
  [/^Last time \((.+)\):$/, '前回（$1）：'],
  [/^Saved: slot (\d+), (.+)\. It starts: (.*)$/, '保存済み：スロット$1、$2。始まり：$3'],
  [/^No program saved for this exercise yet\. On the C64, choose “(.+)” in the Exercise list, then press Save to a new slot\.$/,
   (m, which) => 'この練習のプログラムはまだ保存されていません。C64の練習リストで「' +
     which.replace(/^Chapter (\d+), exercise (\d+)$/, '第$1章 練習$2').replace(/^Before you begin, exercise (\d+)$/, 'はじめに 練習$1') +
     '」を選び、新しいスロットに保存を押してください。'],
  [/^…and (\d+) more boxes$/, '…ほかに$1個の箱'],
  [/^Signed in as$/, 'サインイン中：'],
];
function tr(s) {
  const t = s.trim(); if (!t) return null;
  if (JA[t] !== undefined) return s.replace(t, JA[t]);
  for (const [re, rep] of JA_RE) if (re.test(t)) return s.replace(t, t.replace(re, rep));
  return null;
}
function walk(root) {
  if (root.nodeType === 3) { const r = tr(root.nodeValue); if (r !== null && r !== root.nodeValue) root.nodeValue = r; return; }
  if (root.nodeType !== 1 || root.closest('pre, code, #c64, .screen, iframe')) return;
  if (root.dataset && root.dataset.i18n && JA_HTML[root.dataset.i18n] && !root.dataset.i18nDone) { root.innerHTML = JA_HTML[root.dataset.i18n]; root.dataset.i18nDone = '1'; return; }
  for (const a of ['placeholder', 'aria-label', 'title']) { const v = root.getAttribute && root.getAttribute(a); if (v) { const r = tr(v); if (r) root.setAttribute(a, r); } }
  for (const c of [...root.childNodes]) walk(c);
}
(async () => {
  let me; try { me = await (await fetch('/api/me')).json(); } catch (e) { return; }
  if (me.lang !== 'ja') return;
  document.documentElement.lang = 'ja';
  // What's new describes changes to the English book: not shown in the Japanese edition.
  document.querySelectorAll('[data-whats-new]').forEach(e => (e.closest('li') || e).hidden = true);
  if (document.title) document.title = document.title.replace('Thinking in C64 BASIC', 'C64 BASICで考える');
  walk(document.body);
  new MutationObserver(ms => { for (const m of ms) { if (m.type === 'characterData') walk(m.target); else m.addedNodes.forEach(walk); } })
    .observe(document.body, { childList: true, subtree: true, characterData: true });
})();
})();
