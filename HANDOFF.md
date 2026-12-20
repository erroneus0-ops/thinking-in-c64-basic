# Handoff notes

> New sessions: start with `CLAUDE.md` (orientation, commands, cost ladder, pitfalls) and
> `knowledge/c64-verified.md` (every verified C64 fact). This file is the full history.
> Builds run on GitHub (`.github/workflows/build.yml`, first run 28 Nov: success): push sources only.

Read this first in every new session. Update it at the end of each session.

## Privacy rule

This repo is PUBLIC. Describing the target audience is fine. Never name the student
or say how he is related to anyone on the project.

## Target audience

A young adult beginner with no programming experience. Bright and strong in spatial
reasoning; good at video games; easily distracted, so lessons are short and every
lesson ends with something that runs. Basic math and logic are reasonable but benefit
from extra practice and repetition. Interested in writing fiction (hence the Story
Engine project). The goal is less "learn C64 BASIC" than "use programming to build
organized, orderly thinking habits."

## People and roles

- **Repo owner** (`erroneus0-ops`): editor. Decides platform and content questions.
- **Claude**: C64 subject expert and author. Works through the machine account
  `C64BookDev`, scoped to this one repo
  (see the owner's `MACHINE_ACCOUNT_SETUP_GUIDE.md` in `erroneus0-ops/WebUI-debug-dev`).

## Where things are

- Book plan, editing copy: the Claude Doc "Thinking in C64 BASIC — Book Plan &
  Chapter 1 Draft" (https://claude.ai/artifact/PJj9Ywwp1HJwWLtHqncpUm). The editor edits and
  comments there while the plan is in flux.
- `book/plan.md`: snapshot of that doc (re-export after changes; drop the byline line).
  The Claude Doc is the source of truth for the plan.
- `book/chapters/NN-name.md`: the book itself, one file per chapter. These are the source
  of truth for chapter text (Chapter 1 now lives here, not in the plan).
- Public site (student edition, no answers): GitHub Pages from the `docs/` folder.
- Editor's edition (with answers), password-locked on GitHub Pages: .../thinking-in-c64-basic/editor/
  The password is NEVER in the repo; ask the editor for it in each new session. (The old claude.ai
  preview link is retired.)

## The save slots guide (docs/saving/)

A second slide tour (editor's request), nine slides told as one real story on the C64 page: the Ch 3
dice exercise saved to slot 1, listed, loaded, improved, saved to slot 2, run; then the one danger
("Save before you Reset, Run or Load") and slots following your name. Built by tools/build_tour.py
(the TOURS list holds both tours); screenshots from the second half of tools/capture_tour.py.
Linked next to the save button (opens in a new tab, so the C64 isn't replaced), from the main
tour's Run/Load/Listing slide, and from "Tools that help" in the book.

## The C64 tour (docs/tour/)

Twelve slides introducing the C64 and the course site (the submission guide is three slides: pick the
exercise, Submit saves a new version, Run/Load/Listing; expanded at the editor's request), linked from the top of the book's HTML editions
as "New to the Commodore 64 and the emulator? Take the quick tour" (not in the PDF; editor's choice).
Slide text lives in `tools/build_tour.py`; real screenshots in `tools/tour_shots/`, captured by
`tools/capture_tour.py` from the running course site (needs runtime/, Playwright, Pillow). After the
site's look changes: capture, then `python tools/build_tour.py`, and commit docs/tour/.

## Building the book

`pip install -r tools/requirements.txt`, then `python tools/build.py` (editor's edition,
answers shown, output in `build/`) or `python tools/build.py --student --pages` (answers
removed, written to `docs/` for the public site). Then lock the editor's edition:
`python tools/build.py --no-pdf` followed by `python tools/lock_editor.py` (password from the
C64BOOK_PASSWORD environment variable, or asked for; AES-256-GCM, PBKDF2-SHA256 600k rounds;
writes docs/editor/index.html). Commit `docs/` after building. Note: the quiz answers are still
readable in the public chapter sources (honor system, by the editor's decision). Pandoc Markdown; template and styles in `tools/template.html`.

Content ideas from the editor (to place in chapters):
- SECRETS: catalog in `book/secrets.md` (43 entries, status and proposed chapter for each).
  Placed ones get marked there. Unplaced ones form the appendix.
- PLANNED CHAPTER (editor approved): "Detective Work", right after Ch 11 Program Maps (book becomes
  23 chapters; later chapters shift by one). Tools in rising order: reading the error; playing
  computer with a trace table (one column per variable, one row per step; suits spatial strength);
  print probes in a reserved line range; STOP/PRINT/CONT breakpoints; testing one block alone
  (editor's GOTO technique; game picture: speedrunner practicing a segment from a save state);
  splitting the search in halves with STOP. Plus a thread in every chapter: "an error is a clue".
- PLANNED TOOL (editor approved), build alongside Ch 11, not before: block-aware RENUMBER on the C64
  page. Start/step fields; rewrites GOTO, GOSUB, THEN n, ON..GOTO/GOSUB lists, RUN n, LIST n in
  programs; lists computed jumps (GOTO X) it can't fix; before/after preview; saves as a new version.
  Block markers are the Ch 11 REM headers (e.g. `1000 REM ===== MENU =====`): blocks keep their
  hundreds/thousands. Editor's additions from his CoCo 3 experience (RENUM was "simple only"):
  DATA regions stay together; important subroutines can be PINNED so they never move. Teach it in
  Ch 11 AFTER he has felt the pain of renumbering by hand; present it honestly as what C64
  programmers added via cartridges and BASIC extensions (the C64 itself had no RENUMBER).
- Ch 11: "test one neighborhood at a time": set variables by hand, `GOTO` the block's first line
  (keeps variables; RUN n wipes them, tested), `STOP` at the block's end, PRINT to check, CONT.
  The editor's own habit, told as a parenthetical anecdote.
- Reserved words: Ch 1 Lesson 1.4 (editor asked for a briefing so names don't feel like a minefield).
  Key safe rule (tested): any two-letter name is safe except IF ON OR TO GO FN ST TI.
- INTEGERS AND BINARY (editor's plan): Ch 1 keeps "whole numbers", with one parenthetical naming them
  "signed integers" (done, Lesson 1.2). Ch 7 teaches boolean logic (AND, OR, NOT; true = -1, tested).
  The sprite chapter teaches binary AS A PICTURE: rows of pixels on graph paper become numbers (8
  squares = one byte); then 16 squares = one integer explains the -32768..32767 range in a sentence.
  Leave the -1 = all sixteen bits on connection (why AND/OR work on bits) as an earned discovery.
- Ch 3 must teach that RND(1) repeats after every reset (tested); the opener now hints at it.
- The ↑ (power) key: `^` on a PC keyboard types nothing in the browser emulator. Solve before Ch 3.
- OPENER (editor's decision): the book's first page is the classic one-line maze,
  10 PRINT CHR$(205.5 + RND(1)); / 20 GOTO 10, stopped with RUN/STOP (Esc). Instant payoff,
  with a promise that within a few chapters he'll understand every character. Use the readable
  version; the golfed one (0 I=205.5:PRINTCHR$(RND(.)+I);:GOTO) can be a Good to know box.
- Chapter 7 price checker: "buy only at the maker's price, never collector prices"; markup percent.
- Wish list with a waiting period; Spending Tracker flags purchases above the maker's price.
- Variable dictionary gets units in "What it holds" (e.g. "in cents"); Mars Climate Orbiter story.
- Arrays: the Roman calendar off-by-two (September = 7th month, now 9th).
- FOREWORD (book/chapters/00-0-foreword.md, the first page): why a 1982 machine; plan, organize, then
  code; modern languages are easier and more powerful but overwhelming without a foundation; where
  the book leads (the tracker, a future port to a phone app); the motto. Ends by sending the reader
  to the maze, which stays the first thing he DOES.
- THE LONG ARC (editor): the concepts carry forward; a future SECOND BOOK ports the Spending Tracker
  from C64 BASIC to a modern language (likely a web app, so it runs on his phone), with the C64
  version as the specification. In THIS book: write programs so they port cleanly (blocks as future
  functions, named record columns), and end the capstone with a short "Where next?" page mapping
  C64 ideas to modern ones (GOSUB -> functions, record rows -> structs/objects, code numbers +
  lookup arrays -> enums/dictionaries, relative files -> database tables, array windows -> paging).
- SIDE QUEST, a third recurring project (editor): a "creature lab" for Pokemon GO, designed by the
  student. Path: Ch 3-4 the CP formula as ONE LONG LINE of gobbledygook, then broken into named
  steps (one idea per line, each in the variable dictionary; the Show variables panel shows every
  step's value). Then: prompts for base stats and IVs (Ch 5), his own screen layout (Ch 15),
  multiplier and power-up cost tables (stardust, candy, candy XL) as DATA and arrays (Ch 12-13),
  his creature inventory saved to disk (Ch 19-20), and late on, converting main-series stats to GO's
  three (published formula; verify when written). Like the tracker, his inventory data stays out of
  the repo. Breaking formulas down is also forced by the C64: 80-character lines, and BASIC V2 has a
  ?FORMULA TOO COMPLEX error.
- IV APPRAISAL BARS (editor's idea; tested prototype): three rows of 15 cells in segments of 5, filled
  to each IV (reversed spaces, CHR$(18)/CHR$(146)), empty cells CHR$(166) (checkered), blank line
  between rows, rating below. 12/13/11 draws correctly with "RATING 80 %". Uses FOR/NEXT, IF and
  GOSUB, so Ch 8-10; colors in Ch 15. Prototype:
      10 AT=12:DF=13:HP=11
      20 PRINT "ATTACK  ";:V=AT:GOSUB 100
      30 PRINT "DEFENSE ";:V=DF:GOSUB 100
      40 PRINT "HP      ";:V=HP:GOSUB 100
      50 PRINT:PRINT "RATING";INT((AT+DF+HP)/45*100+.5);"%"
      60 END
      100 FOR I=1 TO 15
      110 IF I<=V THEN PRINT CHR$(18);" ";CHR$(146);
      120 IF I>V THEN PRINT CHR$(166);
      130 IF I=5 OR I=10 THEN PRINT " ";
      140 NEXT:PRINT:PRINT:RETURN
- ESTIMATE FIRST (design principle): before any calculation, the reader writes down roughly what
  the answer should be and asks "does this feel right?". The C64 does the arithmetic; the reader
  judges it. Many bugs are caught by a number that just looks wrong.
- CP CALCULATOR (editor's idea; for Ch 12-13): Pokemon GO combat power, verified against the main
  reference sites: CP = INT((baseAtk+ivAtk) * SQR(baseDef+ivDef) * SQR(baseSta+ivSta) * CPM^2 / 10).
  CPM (CP multiplier) has no formula: it's a LOOKUP TABLE by level, with half levels (1, 1.5 ... 50;
  e.g. level 50 = 0.84029999), so: CPM values in DATA (Ch 12), read into an array indexed by
  level*2-1 (Ch 13). Uses INT (floor) and SQR, both built in. Bonus lesson: several web sources
  give wrong CP formulas -> check your sources (and test everything).
- RECORD TABLES (editor's idea): a 2-D integer array as an in-memory database table. Rows = records,
  column 0 = ID, columns 1..N = properties stored as CODES into string lookup arrays (e.g. CL$(3) =
  "BLUE"). Name the columns with variables (HT=1:WD=2:WT=3, then T%(R,WT)) and document the layout
  in the variable dictionary. Whole-number arrays pay off here (2 bytes vs 5 per box). The array
  is a WINDOW onto a relative file: load a page of records, page through. Bridge from Ch 13-14
  arrays to Ch 20-21 (Tracker v3a/v3b: relative files + lookup tables). The Show variables panel
  displays T%() as a grid, i.e. a live view of the in-memory table.
- Sorting (Ch 14): box 0 is the "parking space" for swaps (A(0)=A(I):A(I)=A(I+1):A(I+1)=A(0)).
  This is box 0's first "special job", promised in Ch 13.
- Box 0's second special job: tables whose numbers naturally start at 0 (hex digits 0-F, the 16
  colors 0-15, sprites 0-7), so the number and the box always match. E.g. DIM H$(15) hex table.
  Underlying habit: make the box number mean something.
- TI jiffies (1/60 s) to HH:MM:SS with INT and division.
- Sprites: a Windows-style spinner ("baller coaster") with 8 sprites and a DATA position table.
- Premise gains the habit "know the subject before you write the code."
- "Break it" challenge (Ch 5, habit "never trust input"): the editor tries to crash the student's
  program (letters for numbers, negatives, empty input, very long text); points both ways. Also a
  deliberately fragile sample program for the student to break, then fix. From the editor's own
  classroom, where students tried to crash each other's BASIC and so learned validation for life.
  Arrays chapter: trigger ?BAD SUBSCRIPT ERROR on purpose (BASIC checks bounds; C does not).

Conventions in chapter files:
- Show C64 messages exactly as on screen: error messages have TWO spaces before ERROR
  (`?SYNTAX  ERROR IN 20`). Inline code keeps double spaces (white-space: pre-wrap).
- Verify every example on the emulated C64 before publishing (headless test harness in this repo's
  history: auto_type the lines, read screen RAM at $0400).
- Anecdotes go in parentheses in the running text (editor's decision).
- Optional clarifying details go in a "Good to know" box: a fenced div `::: good-to-know` ... `:::`.
  The template styles it and adds the heading. Readers can skip these on a first pass.
- Plain fenced code block = something to type. Renders as a C64 screen.
- ` ```{.diagram} ` fenced block = a picture, not to be typed. Renders as a dashed box.
- Every non-blank line in a typed block gets a ↵ keycap (U+21B5, editor's choice), added by the build (mark_return_keys)
  and drawn by CSS, never part of the text (beta tester kept forgetting RETURN; editor's choice).
  So never write RETURN symbols into chapter code blocks yourself.
- Quiz answers written as `**Answer: x**` at the end of each question; the student build
  strips them.

## Course site (Milestones 1-3 drafted)

- Design doc (private Claude Doc): "Work Environment - Implementation Sketch",
  https://claude.ai/artifact/8Ze8EH2K5wBTC686yjHn4T
- `setup.bat` -> `tools/setup.ps1`: downloads PHP 8.4 (php.net "latest" zip), vc64web pinned to
  commit 469b63818d1a8f4d654fd3985b82aeb4e03fabba (skips its doc/ folder: long paths), removes
  vc64web's analytics script, copies ROMs from the local VICE install (fallback: VICE's GitHub mirror).
  TESTED on the editor's Windows 10 LTSC 2021 machine (17 Nov 2026): setup, start, boot, typing,
  Esc = RUN/STOP, Submit, Run all work. Fixes needed on the way: VC++ runtime check reads the real
  vcruntime140.dll version (needs 14.44; registry can claim newer while an update waits for restart);
  unpacking uses C:\Windows\System32\tar.exe (PortableGit's GNU tar can't read zip; the earlier
  .NET unzip silently extracted nothing under Windows PowerShell 5.1).
- Update notices to the editor: end every message that changes the site with
  "To pick this up: git pull, then Ctrl+F5".
- Downloads go through Get-Download in setup.ps1: 3 retries, browser-like user agent, system proxy
  with default credentials; on failure it prints the URL and the exact file path to save it to by
  hand (work networks may cut off .zip downloads), and a saved file is used on the next run.
  Zips are test-opened first (Test-Zip): a cut-off zip is deleted and downloaded again.
  Files saved by a browser under their own names (php-*-Win32-*.zip, the vc64web commit zip) are
  found and used automatically. Editor's work network does TLS interception (MitM) and cut off
  PowerShell downloads; browser downloads got through.
- `start.bat`: PHP built-in server on port 8064, router `site/router.php`.
- Routes: `/` home, `/c64` emulator page, `/book/` = docs/, `/emu/` = runtime/vc64web,
  `/roms/` = runtime/roms, `/api/*` = site/lib/api.php.
- C64 page talks to vc64web directly through the same-origin iframe: `wasm_loadfile` (ROMs),
  `wasm_reset`, `wasm_peek`/`wasm_poke`, `wasm_auto_type`. Submit copies memory from TXTTAB ($2B)
  to VARTAB ($2D) into a PRG. Run/Load resets, pokes the PRG back, sets $2D/$2F/$31, types run/list.
- Tested end to end in headless Chrome: boot to READY, keyboard typing, Submit -> version 1 with
  correct listing, NEW, Run -> program runs.
- Special keys: vc64web maps no PC key to RUN/STOP, RESTORE, CLR/HOME or C= (only its on-screen
  keyboard). Our page adds Esc = RUN/STOP, Page Up = RESTORE, Home = CLR/HOME (Shift + Home clears;
  same as VICE) plus buttons incl. "Clear screen" (beta tester reached for CLS and couldn't clear), via
  `emu.translateKey2(name,'',true)` + `emu.wasm_schedule_key(row,col,pressed,0)`. vc64web calls
  wasm_keyboard_reset on every focus change, so focus the iframe and wait ~150 ms before pressing.
- On-screen keyboard (phones/touch): "Show keyboard" button under the screen toggles vc64web's
  #virtual_keyboard (bootstrap collapse). fitFrame() grows our frame to picture + keyboard and sets
  vc64web's CSS var --keycap_zoom so the keyboard fits the width; key size depends on frame width AND
  height, so it adjusts both in turns until stable. Phone browsers can't raise their native keyboard
  for the emulator canvas, so this is the only way to type on a phone.
- Gotchas found: the standard character ROM is chargen-901225-01 (906143-02 is the Japanese one);
  typed capitals arrive as Shift+letter = C64 graphics, so Caps Lock must be off and auto_type text
  must be lowercase; headless tests need ~110 ms key holds.
- Exercise list: `site/exercises.json` (placeholder entries for now). Chapter 1 has no
  submittable programs (direct mode only).

## Beta test log

- 30 Nov, Ch 5 (draft 1, in testing), 11:17-19:00, 8 programs, quiz 5/5 first try. ATTRIBUTION
  (editor): the Y/N GET prompt and the remainder line (C-INT(C/F)*F) were the EDITOR'S coaching, for
  a "something useful" boost ("someone will put the leftover coins in their pocket!"). HIS OWN: after
  that, testing -1 friends ("a stupid answer") and asking "what else does it break?"; the title
  screen (named codes CL$/CR$, his centering SPC(40/2-LEN(G$)/2), GET wait, three versions);
  replicate-the-run exact. Notes: 5.2 felt like 5.1 again (consider merging); IF in 5.4 was the
  interesting part; "dragged" by the editor's interruptions. Slot 6 (INPUT "COINS";C=100) was just a
  typing mistake, NOT an attempt at a default value (editor's correction, 5 Dec): no lesson needed. Saved everything under Free practice
  again. Asked to remove slots: HIDE built (editor: "he just wants it out of his face"; never
  deleted; hidden column; /api/slot-hide only for your own slots; Editor's view sees all).
  Idea for 5.5: "Who gets the leftover coins?" (the editor's pocket line) as an extension.

- 26-27 Nov, Ch 4 (in testing), editor's observations while the tester works:
  * WORD WRAP BUG: code blocks inherited inline code's pre-wrap, so a long line wrapped and "?" sat
    alone on a row. Fixed: pre code { white-space: pre } (blocks scroll sideways); smaller block font
    in the PDF so long lines fit.
  * GAP: commands vs functions was never taught. New Lesson 4.0 (numbered 0 so his in-progress notes
    for 4.1-4.5 keep their ids): a function answers, a command does; STR$(5) or LEN("DRAGON") alone
    gives ?SYNTAX  ERROR (verified); ? shows the answer, N = keeps it; the C64 evaluates inside-out
    and the command acts last. Table of commands, functions, operators.
  * MISSING SAVES: he didn't save the clock exercise (a preview program got saved instead). Exercises
    that ask for a program (text mentions a slot, or lines by tens) now show a save-slot status on
    the workbook: "Saved: slot N, <time>. It starts: <first line>" or a dashed reminder of how to
    save. /api/versions now returns each slot's first line.
  * EXERCISE TYPE (editor's idea): show the output of a run; the reader writes a program that
    reproduces it. Editor's sample, corrected for the C64 (verified): no ELSE in BASIC V2 (two IFs),
    INPUT needs ";" after its prompt ("," = ?SYNTAX  ERROR), and INPUT adds its own "?" (a prompt
    ending in "?" shows "??"):
        10 INPUT "WHAT'S YOUR NAME";NA$
        20 INPUT "ARE YOU A BOY OR A GIRL (B/G)";BG$
        30 PRINT "HELLO THERE ";
        40 IF BG$="B" THEN PRINT "MR. ";
        50 IF BG$="G" THEN PRINT "MS. ";
        60 PRINT NA$;"!"
    Fits Ch 5 (INPUT) and Ch 7 (IF); teach "no ELSE" and the INPUT prompt rules there.
  * NO-ELSE PATTERNS for Ch 7 (from the editor's own AI conversation): (1) jump over the else branch
    (IF S>=60 THEN 50 / PRINT "FAIL" / GOTO 60 / 50 PRINT "PASS" / 60 ...), with the GOTO read as the
    branch's terminator; (2) invert the condition; (3) two opposite IFs for single statements. The
    editor likes REM markers for symmetry (35 REM END ELSE, 55 REM END IF). Subroutines later.
  * Editor tested Ch 0 (28 Nov): asked for NOTES ON SAVE SLOTS (built: "What's new in this version?"),
    and found PRINT leaves old characters (READY over READY! shows READY!): now a Good to know in 2.4,
    with his named-control-code idea (CS$="{clr}"). SPC(n) only MOVES the cursor (verified), so
    Lesson 4.2 was corrected. Editor's view has COPY DATA TO CLIPBOARD (renamed from "Copy for Claude"; since last copy/today/7 days/all;
    grouped by person; visits condensed per day; copies through a hidden textarea, since plain-HTTP
    LAN pages can't use the clipboard API).

- 23 Nov, draft 3 of Ch 1-2 (a long day: morning, afternoon, evening). The two open note questions
  WORKED: real explanations instead of "maybe". VERDICT FROM THE TESTER: NO MORE FULL RE-RUNS ("going
  back again with everything rebooted... it's just not the same anymore"; "like repeating a video
  game you already know"; dotted-out answers on 2.4/2.5). DECISION: each chapter is REQUIRED only
  once; the editor promised no more required repeats. Fixes later are announced, never re-run. But
  coming back by choice (retaking quizzes to raise a score, playing with examples) is always open
  and welcome (editor's clarification).
  "How This Book Works" now says so, and describes the once-through flow and the tools. Next: Ch 3.
  Evidence of learning: avoided ROUND1/ROUND2 (RO) on his own by using R1/R2; fixed ARMOR -> ARMR and
  ENDURANCE -> DURANCE with reasons; Ch 1 quiz 4/5 -> 5/5, Ch 2 quiz 5/5 first try; used the {clr}
  heart (calls it "CLS"); enjoyed the developer getting caught by name collisions.
  Gaps he found (fixed): (1) INSERT: asked twice; also a real BUG: vc64web ignores Shift on
  Backspace (it deletes) and maps no Insert key. Now Insert and Shift+Backspace send SHIFT+INST/DEL;
  Lesson 2.4 teaches "making room". (2) Blank lines: "PRINT" alone prints an empty line; now a Good
  to know in Lesson 2.2. (3) The variable dictionary had no home (no notebook): Lesson 1.5 now says
  any paper notebook or sheet of paper works. Still self-blaming on traps ("I blame my head").

- 22 Nov: DRAFT 3 of Chapters 1-2 (editor): same lessons and rules, NEW particulars everywhere
  (pictures, examples, exercises, quizzes) so each pass has something new to read. Ch 1: lockers,
  XP (X), G/G$/G% "GEMS FOUND", SHIELD/SHOTS = SH, FORTUNE (FOR) -> LUCK, ARMOR/ENDURANCE fix-it,
  MAGIC/MANA quiz. Ch 2: GAME ON, START/HALFWAY/FINISH LINE + QUARTER WAY, PRITN fix by typing NT,
  {clr}ROUND 1, game-over build exercise, LIST 20-40 quiz. All examples verified on the C64.
  Exercise ids now carry a fingerprint of their wording (ex1-4f27a2), so rewritten exercises start
  fresh on Chapter work; the Editor's view marks old answers "(earlier draft)".
  Third name collision of the project, in tools/build.py: a loop variable `text` overwrote the
  chapter's `text`, and the quizzes vanished. Renamed ex_text. Keep a dictionary, even in Python.

- 18 Nov evening, Chapter 1 draft 2 (second pass), ~1 hour, laptop, notes on all 5 lessons:
  * PATIENCE "running thin" in nearly every "boring" note (he added "it's my own problem, not
    yours"). Likely: second pass is slow for him, AND the notes form is heavy (3 boxes x 5 lessons).
    Answers turned terse ("maybe", "I guess so") = form fatigue.
  * Productive struggle in his own words: discovering the error was "oh, now it makes sense, yet
    very frustrating" = the target zone.
  * Exercises show real understanding: fixed SCORE/TOTAL as SC/TTL (no hidden words); exercise 3
    combined two strings and a number in one PRINT.
  * Two-letter trap still "some of it" confusing despite the ? CO proof -> supports building the
    "Show variables" shelf panel.
  * Quiz: he DID try it; it failed silently. Bug: in the quiz handler a loop variable `$c` overwrote
    `$c = client()` (who is signed in), so the attempt had no user and the insert failed. Fixed
    (loop var renamed) and the page now reports save failures. Lesson: retest every save path after
    changing shared code.
  * UNPROMPTED EXPERIMENTING (told the editor at dinner): changed values, displayed them, added more
    math to the addition lines. Strongest engagement signal; it's in variables + arithmetic, so
    Ch 3 (Working Things Out) should land.
  * His model of RETURN: "a text box like a web form". Nearly right; the C64 twist is that the
    whole screen is the form and RETURN submits WHICHEVER line the cursor is on. Candidate opening
    picture for Lesson 2.4 (screen editor), in his own words. DONE: Lesson 2.4 now opens with it.
  * NOTES REFORMATTED (editor's decision): short questions that demand a real answer, not yes/no.
    Two per lesson: "Explain this lesson's big idea in your own words." and "What surprised you,
    confused you, or dragged? Tell me why." (item keys LESSON:explain, LESSON:reaction).

- Story-framed lessons (Micro Adventure style): ASKED, beta tester unsure/not interested; editor:
  better suited to younger readers. DECISION: no story frame. He wants real work (job/challenge).
  Stories live in the Story Engine project, where he is the AUTHOR, not a character.

- 18 Nov, Chapters 0-1 (first session): he treats it as a job/challenge (good: matches his work-ethic
  motivation); asked if it might be addicting (editor: yes, the healthy kind). Struggled with the
  two-letter rule until the editor's `? PR` demonstration; GOLD fixed as GLD; A and A$ demo.
  All three demos are now in Chapter 1. He liked "MILLION DOLLARS" much more than "APPLES":
  category = STAKES AND ASPIRATION, i.e. words of POSITIVE VALUE (editor): points, rewards, coins,
  credits, gems, stars, bonus points, XP, treasure, high scores, prize funds, paychecks, but VARY the specifics so none wears out by repetition
  (editor's rule: never take a reaction literally). He edits by using the full screen, and wants the MOUSE to
  place the cursor.
- He opened the book and the emulator side by side on his laptop almost immediately (reference
  on one side, machine on the other). Idea, not built: a "study view" page with both in one window.
- BUILT (beta tester request): SHIFT+CLICK on the C64 screen moves the cursor there. Allowed only
  when 157 = 128 (direct mode), 204 = 0 (waiting for typing), 212 = 0 (not quote mode) and
  216 = 0 (not insert mode); otherwise a status message explains why. Cursor = row 214, column
  211 mod 40 (211 is the column in the LOGICAL line, 0-79). Click -> cell via the measured
  picture geometry: 384 x 270 C64 pixels, text area 320 x 200 at (32, 35). Moves are fed as
  cursor-key PETSCII codes through the keyboard buffer (631-640, count at 198), 10 at a time.
  Note: 57/58 (current line) is NOT a direct-mode test: it reads 0 at a fresh READY.

## Course site: chapter work (Milestones 4-5, partly)

- `/work` (Chapter work): per chapter, exercises with written answers, the quiz (graded on the
  server; answers never sent to the page), and beta tester notes (confusing / boring / fun per lesson).
- Second passes (editor: "then why would he revise them?"): Chapter work boxes always START EMPTY;
  the previous answer shows underneath in grey ("Last time (date): ..."). Every save is a new row;
  empty note boxes are never saved, so they can't wipe earlier notes. Book page loads (/book/) are
  logged in visits too (user may be blank: the book doesn't require sign-in).
- REMIX ON REPEAT (editor): on a second pass, each exercise that already has an answer shows "You've
  solved this before. This time, find a different answer that still works." Each chapter's
  Exercises section says the same in one line. Ways to vary (for writers, NOT spelled out to the
  student; finding them is the point): names, ? vs PRINT, calculating inside PRINT vs storing first,
  one PRINT with semicolons vs several, data types (e.g. LB%), order of independent steps.
- `/review` (Editor's view): everyone's latest notes and answers, every quiz attempt, recent
  programs, each tagged with who / device / IP, plus a "Who and where" visit log.
- SIGN-IN by name only (editor's decision; family LAN). Cookie `c64user`, case-insensitive names
  (users table). /c64 and /work require a name and log visits (visits table: user, ip, device
  like "Phone (Android)", user agent, page). Every save records user, ip, device. Work, quiz
  history and program versions are per person; ?everyone=1 for the Editor's view. Databases from
  before sign-in are upgraded in place; old rows are labelled "(before sign-in)".
- Content comes from the chapter files: `tools/build.py` writes `site/content.json` (lessons,
  exercises, quizzes with answers) and `site/exercises.json` (the C64 page's picker: practice plus
  every exercise from Chapter 2 on, ids like ch02-ex3). Rebuild after any chapter change.
- Tables: quiz_attempts, quiz_answers, responses (every save is a new row; newest wins).
- Chapters 1-2 are labelled DRAFTS and the reader is the BETA TESTER (editor's decision). Examples
  were refreshed after the first test session so his second pass isn't a rerun; data types became
  Lesson 1.2 (the A;A$ demo "lit a bulb"). Keep refreshing specifics between passes.

## Decisions made

- **Language and machine:** Commodore 64 BASIC V2. Reference emulator is VICE; TheC64
  gets its own appendix. Cassette covered only via VICE's datasette (appendix).
- **Known limits, no loopholes:** the book teaches the machine's documented limits as firm rules
  (8 sprites, 2-letter names, 80-character lines) and works within them. No sidebars on tricks that
  break limits (sprite multiplexing, opening the borders, etc.). Fun for the editor, confusing for
  a learner who does best with rules that hold.
- **Proof beats explanation** (from the first beta test, 18 Nov): the label-maker picture didn't
  land; the editor's demo `? PRICE`, `? PRIZE`, `? PR` (all print 3) did. Every rule a lesson
  explains should also give the student a way to catch the C64 in the act.
- **Earned discoveries, never announced** (the editor's lifelong way of teaching his sons): each part
  of the book quietly contains things worth noticing, pitched just beyond easy but within reach,
  so finding them gives the feeling of being smart. Never label them ("puzzle", "trick", "secret
  challenge"); at most, a small honest hint. Examples: the opener's hint that "random" holds a
  surprise (Ch 3: same maze after every reset); a message hidden in a sample program's DATA,
  revealed once CHR$ and READ are known; a findable-but-not-obvious bug in the Detective chapter;
  something in the sample story's scene numbering. All of it must still be true (simplify, never
  falsify) and inside known limits.
- **Rules, not innards** (editor's decision): state the machine's behavior as rules the reader can rely
  on; leave out the internals behind them (variable-table bytes, type bits, string pointers, etc.).
  Fascinating, but not this book.
- **Least liked first, best last** (from the editor's dinner-table lesson, which the student adopted):
  each lesson saves its most satisfying moment (the thing that runs, the surprise, the payoff) for
  the end; careful parts come first. Same at every scale: the book opens on the maze; each sitting
  stops on a success. Habits are always given with a reason and framed as "what programmers do".
- **Exercises only use what's been taught.** Before publishing, check every exercise against the lessons
  before it. (Beta test caught Ch 1 Ex 3 needing PRINT with words and boxes mixed, which draft 2 had
  dropped; fixed in Lesson 1.2.) Joining strings with + stays in Ch 4.
- **Short patience is a design constraint** (the student's known trait, per the editor): short steps,
  fast payoffs, light forms. Never treat it as his problem to fix. But it is UNDERDEVELOPED, so
  TRAINABLE: early chapters give instant payoffs; later ones slowly stretch the gap (multi-sitting
  builds like Tracker v0 to v3, each version a visible milestone). ALWAYS show the finish line
  (where he is, what's next, how far to go): he was patient for years with braces because the end
  was visible. The waiting-period wish list is patience practice in its purest form.
- **Motto: "A discovery, not a failure."** (editor) Knowing a trap exists turns frustration into
  "oh, found another one." Every chapter that warns about traps or errors should carry this spirit.
  (Appendices: `book/chapters/90-appendices.md` lists A-G as planned, so references like Lesson
  1.4's "Appendix E will list every one" stay honest. Files starting with 9 are skipped by the
  content extractor.)
- **Know where to look:** chapters that front-load rules say so (Ch 1 opening): read once, don't
  memorize, come back when something bites. "Good programmers know where to look."
- **Simplify, never falsify:** every rule the book states must be literally true on a real C64.
  Leaving things out is fine; a simplified rule that is false is not. Example (from the editor's own
  schooling): DIM A(10) creates ELEVEN elements, 0 to 10, never ten. The book says so plainly, then
  adopts a stated convention (editor's decision): data in boxes 1..N; box 0 is mentioned briefly as
  existing and "saved for special jobs", not taught as a lesson. Never claim DIM A(10) = 10 elements.
- **Writing style:** for a young adult beginner; plain language at roughly an 11-12-year-old reading level, never
  childish (no mascots, no cartoons, no talking down). Short sentences.
- **Core mental model:** a shelf of labelled boxes, used for every idea from variables
  to arrays, sorting, files and lookup tables. Each idea also gets a video-game picture.
- **Lesson format (7 steps):** Goal, Picture, Try it, Predict, Why it works,
  Organize it, Exercises and quiz.
- **Recurring projects:** Spending Tracker (v0 menu skeleton, v1 DATA + arrays,
  v2 sequential file, v3a relative file, v3b relative file + lookup tables) and
  Story Engine (DATA-driven scenes, later sprite, tune and disk files). The student's
  own stories are never submitted; only the engine is.
- **Money:** stored as whole cents in floating-point variables (integer variables
  overflow past 32767).
- **Course site:** portable, runs from a USB stick. PHP built-in web server + SQLite,
  started from a batch file. No Apache/MySQL needed. Student data in `data/`, never in git.
- **Emulator in the browser:** start with vc64web (maintained WebAssembly port of
  VirtualC64). Programs are stored as PRG bytes plus a text listing (via VICE's `petcat`);
  "Run" loads a stored PRG into the emulator. A custom VICE WebAssembly build is a
  possible later option, not a starting point.

## Naming traps already caught in drafts

Check every BASIC example name for hidden keywords. Caught so far: SPEND (END),
COLOR (OR), COST (COS), MONEY (ON), TOTAL (TO), SCORE (OR), TIME (TI).

## Open questions (waiting on the editor)

- Second-language support: English only, or Japanese key terms and short bilingual summaries?
- Final title (working title: *Thinking in C64 BASIC*).

Settled along the way: example names are varied invented names, never the student's; quiz answers
live in the public chapter sources (honor system) and the answer edition is password-locked; the
programmer's notebook is paper; the voice is plain and never childish; the reference machine is
VICE or the browser C64, with TheC64 notes planned for Appendix F.

## The Reference volume (reference/, docs/reference/)

A separate volume (editor's decision: references outlive lessons), "Thinking in C64 BASIC: Reference".
Tone (editor): state what it IS (purpose; companion to the book); no "what it's not" language.
EXACT terminology, not the book's pictures (keyword, token, statement, function, operator, expression,
floating point, signed 16-bit integer, logical line...). Every entry has the same shape: name and
abbreviation; kind; syntax; what it does; an example with its EXACT output verified on the C64;
traps; related entries; chapter that teaches it. Must become COMPLETE: all 76 tokens + pi, operators
and precedence, ST/TI/TI$, every error message.
- Source: reference/*.md in name order; reference/keywords.json is the single source of truth for
  token, kind, abbreviation and chapter, and generates the keyword index. Build:
  `python tools/build_reference.py` (pandoc with tex_math_dollars OFF: $80 is a token number).
- ABBREVIATIONS, all 52 verified on the C64 (tools/compute_abbreviations.py, then
  tools/verify_abbreviations.py). Rules found: the shifted letter can never be the keyword's LAST
  character (last chars carry bit 7 in the ROM table); keywords are tried in token order, first match
  wins (L-shift-E is LET, so LEN has none; C-shift-O CONT not COS; L-shift-O LOAD not LOG; P-shift-O
  POKE not POS; T-shift-A TAB( not TAN). None: INPUT, IF, REM, ON, PRINT (? instead), NEW, TO, FN,
  OR, INT, POS, LOG, COS, TAN, LEN, GO.
- 90-emulation.md collects verifiable emulation facts with sources (course-site key mappings, ROM
  files and sizes, chargen check bytes); VICE mappings and image formats still to collect.
- Book links use the placeholder %REF% (build.py swaps in reference/ or ../reference/ per edition).
  Lesson 1.4, the appendices page (E) and "Tools that help" point to it.
- ENTRIES are JSON, one file per family: reference/entries/NN-family.json ("family", "intro",
  "setup" lines for the edge cases, "entries"). Each entry: keyword, syntax, returns, arguments
  [name, type/range, meaning], description, example {vars [[name, role]] (the editor's "variables
  used" block), code (typed lines), output (exact rows)}, cases [[expression, result, note]] where
  result is "quoted string", a number, or an error message, errors, related. tools/build_reference.py
  renders every entry in the same shape; index rows link to entries (#kw-mids, #kw-printhash).
- VERIFICATION: tools/verify_reference.py runs every example and case on the course site's C64 via
  tools/c64_harness.py, which TOKENIZES lines in Python (the C64's rules: table order, first match;
  nothing after DATA/REM; ? = PRINT) and pokes the program into memory, typing only RUN. (Typing long
  lines through vc64web's auto-type or key events garbles shifted characters; don't verify that way.)
  Must say "N of N checks passed" before any family is published. Strings family: 8 entries, 53/53.
- PETSCII CHART (reference/30-petscii.json, rendered by render_petscii): editor's format rule:
  READABLE TABLES, elaborations as numbered notes after them. Control codes table (40 assigned codes),
  printable table (code, character or *graphic*, how to type it, screen code, "same as" duplicate).
  Typing combos from the KERNAL decode tables; screen codes and effects verified on the C64.
  Regenerate: python tools/make_petscii.py runtime/roms/kernal.rom reference/data/petscii_probe.json.
  REORGANIZE (editor, later): CATEGORY FIRST, then code order within each group. Control codes:
  colors | cursor and screen (home, clear, cursor moves) | editing (delete, insert, return, shift-
  return) | text style (reverse on/off) | character set and function keys (case, lock, F1-F8).
  Characters: letters | digits | symbols | graphics (graphics by shape family: lines and corners,
  blocks and shades, suits and symbols). The character grouping waits for the Unicode glyphs.
  GLYPHS DECIDED (editor, 29 Nov): Unicode is complete for PETSCII (Unicode 13 Symbols for Legacy
  Computing + existing blocks; mapping tables attached to the Terminals proposal L2/19-025); use that
  mapping plus an open-licensed font that covers the legacy block; mark approximate matches.
  FONT (editor, 30 Nov): GENERATE OUR OWN, OFL-licensed: 8x8 pixel glyphs drawn by script from
  SHAPE RULES (half/quarter blocks, eighth bars, lines, corners, diagonals, checkerboards) plus ~12
  hand-designed (suits, circles, rounded corners, pi, pound, arrows). NEVER derived from the
  character ROM's bytes. fontTools builds the font with glyphs at their Unicode code points (the
  proposal's mapping). Load via @font-face as a fallback for those characters; WeasyPrint embeds it
  in PDFs. Reusable in the book (e.g. maze characters in prose).
  OLD NOTE: glyph images for graphics characters (from the character ROM: publish,
  course-site only, or Unicode legacy symbols). Until then graphics show as *graphic* + key combo.
- CH 10 EXAMPLE (editor's idea, verified): a "print at" subroutine. Ready-made strings at the top,
  SS$ = 40 spaces and DN$ = 24 cursor-down codes; then
      1000 REM ===== PRINT T$ AT ROW R, COLUMN C, ON A CLEARED LINE =====
      1010 PRINT CHR$(19);LEFT$(DN$,R);SS$;CHR$(145);SPC(C);T$;
      1020 RETURN
  Callers: R=5:C=10:T$="HELLO":GOSUB 1000. Centering: C=INT((40-LEN(T$))/2). Not on row 24 (SS$
  scrolls the screen there). Shows WHY subroutines exist; a natural "pinned" block for Renumber.
  Also the reference's LOCATE / PRINT @ substitute.
- PROJECT IDEA (from the editor's own maze screen saver): "MAKE THE MAZE FASTER". Start from the
  opener's two-line maze; MEASURE each version with TI (jiffies); improve step by step as he did:
  character-by-character -> building line strings -> random SEGMENTS prepared in DATA and chosen at
  run time (a lookup table used for speed) -> stop one short of the last cell and POKE it (screen
  2023, screen codes 77/78 for the diagonals, color RAM 56295) so the screen never scrolls -> random
  background/foreground colors per cycle. Each version in a save slot with a note ("v3: segments from
  DATA, 4x faster"). Lesson: measure first, then change the unit of work. Fits after Ch 8 / Ch 12.
  Verify every step (and the timing figures) with the harness when written.
- IDIOM (editor): N$=MID$(STR$(A),2+(A<0)) strips STR$'s leading space but keeps a minus sign,
  using true = -1 as a number (negative: start 1; zero/positive: start 2). Use as a "Typical use"
  in the STR$ entry and as Ch 7's payoff for true = -1, beside the plain IF version. Verify at publish.
- REFERENCE EXAMPLE FORM (editor): direct mode when possible; a short NUMBERED program when the
  example requires one (INPUT, DEF FN, jumping back to an earlier line, values that keep changing
  between lines such as the clock). Entries also get "Typical uses": complete keyable programs for
  real tasks. Drafted for TI/TI$ (to verify when published): REM header; TI$="000000"; IF TI<100
  THEN 30; T=TI:T$=TI$ snapshot; print jiffies, HH:MM:SS via LEFT$/MID$/RIGHT$, and T/60 seconds.
- PLANNED REFERENCE SECTION: "Not in BASIC V2, and what to use instead" (for readers from other
  BASICs, e.g. the editor's CoCo): CLS -> PRINT CHR$(147); STRING$ -> LEFT$ of a filled string or a
  loop (STRING$ gives a misleading ?TYPE MISMATCH); clear line -> 40-space SS$ + CHR$(145) (bottom
  row scrolls); ELSE -> the three patterns; WHILE/REPEAT -> IF...THEN loops; INSTR -> MID$ loop;
  PRINT USING -> STR$ + padding; LOCATE/PRINT@ -> cursor codes; ON ERROR/RESUME -> check before you
  act (no error trapping in V2; C128 has TRAP/RESUME; intercepting the KERNAL error vector is ML, out
  of scope by the known-limits rule). Verify each with the harness.
- Code font: ligatures off everywhere (the editor's phone font merged I+J, so "GHIJKL" read "GHUKL").
- NEXT families: output/input, numbers, program flow, files/devices, memory/system; then the error
  message list, each verified.

## Idea shelf (editor's ideas, not planned work)

- THE JAPANESE C64 (editor, 5 Dec): Commodore's Japanese version used a different character ROM
  (906143-02, the one setup REJECTS): katakana in place of part of the PETSCII graphics, katakana
  keyboard legends, short-lived and poorly compatible. Not for the course (the book's verified
  output assumes the standard ROM; it may even change the maze's characters: unchecked). Possible
  extra for Eri: a short "The C64 in Japan" page or a demo in VICE with the Japanese ROM, kept
  completely apart from the course site. Verify any claims before writing it.

- "CVM": a lightweight emulator runtime per platform, with a program GLUED ONTO ITS END to make one
  runnable file with its own icon (runtime reads its own tail; a small "linker" does runtime +
  payload -> MYGAME.EXE). Payload = .prg, or disk/tape/cartridge images (.d64/.g64/.tap/.crt),
  several disks with swapping. Saves go beside the bundle or in app data (an exe can't rewrite
  itself). Text programs: cbmbasic (Michael Steil's static recompilation of C64 BASIC to native C;
  console only, no X/Wayland needed). Graphics: an emulator core + SDL (covers Win32, X11 AND
  Wayland, macOS in one codebase; old 32-bit Windows means an older SDL; macOS needs signing and a
  universal binary; Linux single file = AppImage). ROMs inside = personal use only (Open ROMs for
  shareable builds, with compatibility caveats). Fits a second book / capstone.
  WRITABLE DISKS (editor): copy-on-write. The base image stays sealed (compressed) in the bundle;
  read-only or writable is the default the packager picks, with a command-line option for the other.
  In writable mode the base is cloned on first use and the clone is used from then on (beside the
  bundle = portable, or in app data = installed). Store the base's fingerprint with the clone, so
  an updated bundle is detected instead of mixing old data with a new program; --reset discards the
  clone. Refinement: SEPARATE PROGRAM AND DATA DISKS (as C64 users did): replace the program disk on
  update, keep the data disk. Teach the Spending Tracker that way in Ch 18-20. A .d64 is a fixed
  170 KB, so compression matters more than thin provisioning.
- ERROR TRAP / ML IN BASIC (editor, discussion only): an "ON ERROR" via the KERNAL error vector
  (768/769, default $E38B; error number arrives in X; current line at $39/$3A, to confirm in the
  disassembly). ML home must never move: NOT a run-time string (garbage collection copies strings to
  new addresses; contents survive, address doesn't, and a vector would point at the old spot).
  Classic container: a "0 REM xxxx" line at the program's start: bytes begin at 2054 (2049 + link 2 +
  line number 2 + REM token 1); poke them in with loader lines, delete the loader, SAVE. The routine
  must contain NO ZERO BYTE (0 ends a BASIC line) and the line must never be edited by hand (LIST
  shows garbage). Position-independent code (relative branches only) is still the right shape.
  Avoid $00/$01 (6510 processor port) as zero-page pointers; $FB/$FC are free. Beyond the
  known-limits rule: a late "Beyond BASIC" appendix or the second book, if anywhere.
- Save slots: "Download as .prg" (to run on the family's real C64 hardware) and the reverse import;
  a plain-text export for cbmbasic.

## Possible public version (idea only; editor: "we'll see")

GitHub Pages serves only docs/ (the book, tours, locked editor edition). The C64, workbook, save
slots and Editor's view need the local PHP server. A public version would need:
- ROMs: NEVER served by the site (copyrighted; embedding them in the .wasm or fetching them from a
  third party is still distribution). Design agreed with the editor: on first visit the page finds
  no ROMs in its browser storage and asks the visitor to choose their VICE folder (folder picker);
  it verifies the four ROMs by checksum (standard chargen, not the Japanese one), keeps the bytes in
  IndexedDB, and hands them to the emulator. Later visits boot directly. A web page cannot detect
  VICE or read the disk on its own. Private windows and "clear site data" mean asking again: say
  why in the prompt. Request persistent storage (navigator.storage.persist()).
- Save slots and notes in browser storage (per device; no Editor's view).
- Not Open ROMs: not byte-identical, so the book's verified examples could quietly differ.

## Chapter status: final or in testing (editor's process)

THIRD STATUS (5 Dec): `<!-- status: coming -->` = a PREVIEW of a chapter still being written: grey
dashed border, "Coming soon" badge and banner ("nothing to do here yet"), lesson headings with a
one-line "Coming:" each, no code blocks, and it is LEFT OUT of the workbook (extract_content skips
it). Ch 6, Saving Your Work, is a preview: 6.1 SAVE, 6.2 LOAD, 6.3 the directory (and its trap),
6.4 silent drive errors and VERIFY, 6.5 version names. Planned order kept (editor did not swap 6/7).

Each chapter file starts with `<!-- status: final -->` or `<!-- status: testing -->` (a chapter with
no marker counts as testing). Testing chapters get an "In testing" badge on the title (also in the
contents), a banner, and an amber border down the chapter, drawn by wrap_testing_chapters() on the
finished HTML (wrapping the Markdown would hide the headings from the contents). Their anchors are
pinned to the final form, so links survive the switch. The workbook shows "(in testing)" and the
same amber theme. PROCESS: a new chapter is born in testing; if the beta tester's feedback is good
and the editor has no new ideas, flip the marker to final, rebuild, and draft the next chapter.
Status now: opening pages and Ch 1-4 final (Ch 4 declared final by the editor, 30 Nov); Ch 5 in testing.

Done from the old pending list: save slots ("Save to a new slot", "Save slots", Slot 1, 2, 3); quiz
shows only right or wrong; Ch 3's dice exercise in three small steps; the earlier-draft label fix.
The layout stays: the editor could see the save button without scrolling.

## "How This Book Works" is testable (editor)

It now has "Getting unstuck" (look back first; then ask a free AI the right way: name the machine,
"In Commodore 64 BASIC V2"; exact line and error; ask for a hint; CHECK ON THE C64, which is the final
judge, since AIs suggest things like ELSE), three exercises that make him USE the tools (fix PRNT with
Insert; save to a slot, reset, load and run; ask an AI one well-formed question and check it), and a
quiz. They appear in the workbook under "Before you begin"; exercise 2 has a slot check, picker id
ch00-ex2. Insert is described everywhere as "like the text editing you're used to" (he still
overtypes out of habit: an expectation problem, per the editor).

## Quiz answers are checkboxes that act like radio buttons

He scrolls with the arrow keys, and arrow keys move a focused radio button's selection, silently
changing answers. So quiz options are checkboxes (immune to arrows) with JS keeping one tick per
question; clicking a ticked answer clears it. Never switch back to radio buttons.

## Plan for Ch 8, Repetition (editor: cover more than FOR/NEXT)

EDITOR'S PROGRESSION (5 Dec): (1) watch the counter: after the loop it sits one step PAST the limit in
the step's direction (11 after 0 TO 10; 0 after 10 TO 1 STEP -1); (2) touch the counter inside the
loop to end it early or run longer (NEXT just adds the step and checks); (3) bend it: STEP 0 as a
repeat-until with no GOTO. NOT YET VERIFIED on the C64 (verify before publishing), from how NEXT
works: with STEP 0 the loop ends only when the counter EQUALS the limit, so
    10 FOR D=0 TO -1 STEP 0 / 20 GET K$ / 30 D=(K$<>"") / 40 NEXT
waits for a key (true = -1 matches the limit). Exits through NEXT, so BASIC's loop record is cleaned
up (jumping out with GOTO leaves it behind). Present as a C64 trick ("modern languages have a real
repeat-until"), not as bad form. Foreshadow: "a FOR loop doesn't have to count things; it can walk
through things" (FOR I=1 TO N: PRINT N$(I) arrives with arrays, Ch 12-13).

BASIC V2 has NO WHILE/REPEAT/DO: FOR...NEXT is the only built-in loop; every "until" loop is built by
hand from IF...THEN <line> plus a jump back (modern names while/until go in the "Where next?" page).
Deciding question for the reader: do you know how many times? -> FOR; until something happens -> IF.
Verified on the C64: FOR I=10 TO 1 STEP -1 counts 10..1 and leaves I=0; FOR I=10 TO 1 WITHOUT
STEP -1 still runs ONCE (I=10), then I=11 (the runs-at-least-once trap; modern languages skip it);
dice until 20: 10 G=0 / 20 G=G+INT(RND(1)*6)+1 / 30 ?G; / 40 IF G<20 THEN 20 / 50 ... gave
2 3 8 12 18 22, REACHED 22. Also: GET K$ until a key arrives; endless loops and RUN/STOP (the maze
was one all along); habit: draw each loop on the program map with its stopping condition. Use only
IF...THEN <line> in Ch 8; GOTO and its dangers stay in Ch 9. The editor already showed him a FOR
countdown with STEP -1 (it made an impression; that version wasn't saved).

## Second pass of Chapters 1-5 (editor, 19 Dec)

Teaching Mom showed the beta tester hadn't really absorbed Ch 1-5; he AGREED to learn them again,
better. So Ch 1-5 become NEW VERSIONS, back to status testing (the editor frames it as making the
book better for Mom; the point is his second pass). Each lesson gains "Type it in" programs with a
:REM comment on every line (Ch 1 is direct mode, so commands with :REM), a game example AND a
practical twin, and each chapter gains a "Comment it" exercise (he writes the comments himself).
Fixes found on the way: Ch 1 exercise 2 used * before Ch 3 (now + 10). Every type-in verified.
Done: Ch 1, Ch 2 (adds a fix-the-mistakes PAYDAY type-in), Ch 3 (lunch math, tax, saving up; ex 2 is now Split the bill). Next: Ch 4, 5.

## Chapter 6, Painting the Screen, and Paste (19 Dec)

EDITOR'S DIRECTION: the book isn't fun enough yet. More TYPE-INS, every line COMMENTED (he reads the
comments while typing, and writes his own). Framing: "expanding BASIC's built-in capabilities":
BASIC is complete and tiny (8 KB, smaller than a phone photo); "you're TEACHING BASIC how to do what
you want" (named codes, setup blocks and snippets are new words, never "making up for" anything).
Recovery FIRST: before color play, RUN/STOP+RESTORE and "home colors" (notebook line; every program
ends by restoring them: Notebook rule 6). Background stays one color; regions come from reversed
spaces and graphic characters (sprites behind text later, in the sprite chapter). Type-ins may
preview later commands with comments; exercises stay within what's been taught. Not yet discussed:
how to make variables interesting (editor will talk with him). LET is now a Good to know in 1.1.
OUTLINE: Ch 6 Painting the Screen INSERTED; disks moved to Ch 7 (still a preview); later chapters
shift by one (plan.md updated for 6-8; renumber the rest when they're written).
PASTE (site): "Paste a program" on the C64 page tokenizes text in the browser with the C64's rules
(crunch() in c64.js, a port of tools/c64_harness.py) and merges lines into the program in memory
(same number replaces; number alone deletes; >79 chars or untypeable characters skipped; only in
direct mode; variables cleared, as when editing). TYPE AT THE CURSOR (editor's idea, 19 Dec): he types a line number, then pastes the code after it. typeText() feeds PETSCII into the keyboard buffer (631-640, count 198), 10 at a time, so the C64 receives real keypresses at the cursor (no shift garbling; newline = RETURN; he presses RETURN himself on the last line). Ctrl+V on the C64 screen does it; so does the "Type it at the cursor" button. "Put lines into the program" keeps the instant merge for long snippets. Snippets: site/snippets/*.bas, title from the
first REM line, served by /api/snippets. First snippet: 01-screen-words.bas = Lesson 6.3's block.
MIX OF EXAMPLES (19 Dec): Eri, going through the book with Kenzo, didn't want the game examples
("didn't understand / didn't need": Japanese for "didn't want"). Keep some games, but add practical
ones: buying things, saving, a week's earnings budgeted for food, snacks and the rest. He earns and
spends money, so these serve him too. Ch 6 now has a shopping-receipt box (6.5) and a WEEKLY BUDGET
finale (6.6: 40% food, 10% snacks, 20% save, the rest computed as P-F-N-S so no dollar is lost; one
block per $10; verified for 320, 57, 0). Earlier final chapters may get practical variants later
(announced improvements). The Japanese edition is a snapshot and doesn't get these.
Workspace note: the editor attached his own ROM files (runtime/roms, never committed); vc64web is
fetched at the pinned commit via the add_repo read lane.

## Autosave in Chapter work (editor's design, 5 Dec)

"Autosave just saves what's current; the Save button saves what's current and advances a counter."
responses.finished: 0 = the item's current record, updated in place by autosave (1.5 s after typing
stops, and flushed with sendBeacon when the page is hidden or closed); Save sets finished = 1, so
the next change starts a new record. Emptying the box deletes an unfinished record. /api/responses
returns the newest FINISHED record per item plus any unfinished one (each row has finished); the
workbook fills "Last time" from finished rows and refills the box from an unfinished one. Editor's
view and the clipboard export mark unfinished rows "not yet saved". Quizzes unchanged.

## What's new (editor's idea)

book/whats-new.md (dated sections, one bullet per change, written for the student, linking to the
lesson) -> build.py write_whats_new() -> site/whats-new.json (committed by the workflow too) -> /new
page (newest first; "New" marks entries dated after the last one this person saw, remembered per
person in the browser) plus "What's new (n)" on the home page and the study view's header. Add an
entry with every student-visible change.
Display: the latest THREE ACTIVE DAYS, oldest first (#all shows everything).
Ch 4: his answer on Lesson 4.0's placement: "Just put it in Chapter 2, it'll make sense quicker."
DONE (editor: "go ahead"): commands half = Good to know in Lesson 2.1; functions half = new Lesson
3.0 (INT(7.9) alone is ?SYNTAX ERROR; ? shows, N = keeps; inside-out reading); Lesson 4.0 removed,
Ch 4 intro points to 3.0; the answered question retired. Also done: 4.3 numbered tiles, 4.5 fusion in
named steps (H1, H2, F$) before the one-liner, quiz Q4 in bracket form, STOP/CONT in the END note.
Site: "Copy screen text" under the C64 (screen memory as text; common graphics as Unicode look-alikes;
either character set) and "Work on this in the C64" on unsaved program exercises (study view: switches
the C64 pane via window.selectExercise; elsewhere /c64?exercise=ID). Ch 4 stays "testing" until the
editor declares it final. His clock program used END to keep two jobs apart (editor's coaching):
now a Good to know before Ch 4's exercises. He saved it under Free practice again (second real
exercise): the "Work on this in the C64" button is proposed.

## Chapter 5, Asking Questions (draft 1, in testing, 29 Nov)

5.1 INPUT (; rule, its own "? ", program only: ?ILLEGAL DIRECT  ERROR), 5.2 words or numbers
(?REDO FROM START asks again), 5.3 more than one answer (?? for missing, ?EXTRA IGNORED, comma trap:
"SMITH, JO" -> SMITH), 5.4 GET (empty string if no key; the wait line 20 GET K$:IF K$="" THEN 20 as a
ready-made pattern, IF taught in Ch 7), 5.5 Break it! (coins/friends program; 0 friends prints EACH
GETS then ?DIVISION BY ZERO  ERROR IN 30; bug list; Notebook rule 5). Exercises: predict LEVEL??;
REPLICATE THE RUN (NOVA, 20 -> HELLO NOVA! IN 10 YEARS YOU'LL BE 30., uses STR$ for the spacing);
press any key title screen. All behaviors verified 29 Nov in one batch.
Reference output/input family (PRINT, INPUT, GET, TAB(, SPC(, POS) still to write alongside.
EDITOR'S PRINCIPLE (30 Nov): formatted (comma) input is for machine data; anything a PERSON types is
untrusted until parsed and checked. Ch 5.5 has a PREVIEW only (problem named, fix promised); Ch 7 teaches
the pattern: INPUT A$ as text, check (length, numeric, range), ask again, then VAL and accept.

## Japanese edition (editor, 30 Nov: a ONE-OFF for his wife; not kept in step afterwards)

FURIGANA (5 Dec): Kenzo will teach Eri, so the Japanese book has a ふりがな toggle (top right; off by
default; remembered per person by sign-in name in the browser). build.py add_furigana() puts <ruby>
readings over every kanji outside code (pykakasi, in tools/requirements.txt; converted line by line,
since it drops line breaks); FURIGANA_FIX corrects this book's vocabulary per kanji run (行 = ぎょう
unless a verb ending follows; 弾 = たま): add entries when Eri spots a wrong reading. Web only: the
PDF hides them. Kanji stay for Eri (all-kana text is harder for adult readers).

Language is a personal setting: users.lang ('' until first sign-in, then guessed from the browser's
Accept-Language; the header's 日本語 / English link saves the other one via POST /api/lang). /book/
serves docs/ja/index.html to Japanese readers; the API serves content-ja.json / exercises-ja.json
(lang_file()); quizzes grade against the same answer letters. Source: book/ja/chapters/*.md with
JAPANESE STRUCTURE MARKERS: "# 第N章：title", "## レッスン N.N — title", "## 練習問題", "## クイズ",
"**答え: a**" (tools/build.py MARK table). Build: python tools/build.py --lang ja --student (the workflow
does it when book/ja exists). Code, keywords and C64 output stay English capitals. Tours, reference
and the C64 stay English. Template: lang attribute, Noto Sans JP fallback, Japanese box labels.
DONE 30 Nov: all six parts translated (book/ja/chapters, all marked final as a snapshot), structure
checked against the English (lesson ids, save checks, all 30 quiz answers identical). Site wording:
site/assets/i18n.js (loaded on index, login, c64, work, study, new): exact-text map for labels, a
data-i18n key + full Japanese HTML for formatted paragraphs (slot-help, keys-help, c64-help,
testing-note, exercises-help), and patterns for messages with numbers; a MutationObserver translates
what scripts add later. What's new is hidden for Japanese readers (it describes the English book).
New site wording in English must get a Japanese entry in i18n.js, or it shows in English for her.

## Editor's view access (editor's design)

The host computer (REMOTE_ADDR 127.0.0.1 or ::1) is always the editor. Other devices need the
editor's password, set ONLY from the host (form at the bottom of /review), stored as a password_hash
plus a random token in data/editor.json (data/ is git-ignored). Logging in sets an httponly cookie
c64editor = token; setting a new password issues a new token (signs out old devices). Editor-only:
/review, /api/visits, /api/submissions, and any ?everyone=1 query. Everything a student needs for his
own work stays open. Note: on the host, open the site as localhost (start.bat does); opening it by its
LAN address from the host itself counts as another device.

## Beta tester questions (editor -> tester)

A chapter file may end with `## Beta tester questions` and a numbered list. The build strips that
section from the book and PDF and puts the questions in content.json; the workbook shows them in an
amber card "Questions for you, from the editor" above the lesson notes; answers save as notes with
ids `ask:N-<fingerprint>` (a reworded question starts fresh); the Editor's view groups them under
"Chapter N: your questions" with "His answer:". First use, Ch 4: where would HE place Lesson 4.0
(commands vs functions) for a new reader, Ch 1-4, and why? The question LEADS (editor's choice): it
points out that commands appear from Ch 1 but the first functions (INT, RND) only in Ch 3.
PLAN BY ANSWER: Ch 3 -> move the lesson to Ch 3 (before INT); Ch 1 or 2 -> a short foreshadowing
there, full lesson in Ch 3; Ch 4 -> keep as is.

## Study view (/study)

The beta tester's own habit, built in: on a wide (16:9) screen the C64 sits on the LEFT (3/5 of the
width) and the book on the RIGHT (2/5), each scrolling independently; the workbook (/work) slides in
from the right over the book side via "Workbook" and closes again. Pages load in frames with
?embed=1, which hides their header bar and stacks the C64 page in one column; inside the drawer,
links to /c64 become plain text. Requires sign-in like /c64 and /work. Below 60rem wide the panes
stack. Linked from the home page and the C64 page header.

## Show variables panel (built; editor-approved design)

ARRAYS cabinet (added after the editor's DIM A(10) test showed arrays were missing): reads the
array list (47/48 to 49/50). Per array: 2-byte name (type bits as for variables), total size
(little-endian), dimension count, then each dimension's size (big-endian) stored LAST dimension
first; elements follow with the FIRST index changing fastest (5 bytes number, 2 bytes integer high
first, 3 bytes string: length + address). Drawn as a row of numbered boxes (1-D) or a grid with
row/column numbers (2-D up to 11 x 11); box 0 is shown, since DIM A(10) really makes 11 boxes.

Layout (editor): FOUR CABINETS, one per type (Numbers, Text ($), Whole numbers (%), Functions (FN)),
always shown, empty ones labelled "Empty"; boxes in creation order inside each.

"Show variables" under the C64 screen opens a shelf of boxes, one per variable, read live (every
0.5 s) from BASIC's variable table: label AS THE C64 STORED IT (two letters + $ or %, or "FN XX"),
value, type. EDITOR'S RULE: never map back to the longer typed name (COINS -> CO is the reader's
discovery to make). Numbers are decoded from the 5-byte float and formatted like the C64's own
PRINT (.5, 1E+10, 1E-03, 9 digits): verified identical to PRINT for 11 tricky values. Values change
live while a program runs, so it doubles as a watch window. FN boxes are shown too (editor: "they
exist, they will create questions and curiosity, and they will eventually get an answer"): label
"FN PR", value "(X) = X*2+1" read from the program text via the entry's formula pointer, parameter
name via its pointer to the parameter's own box (which DEF FN creates, and which stays 0 after a
call because BASIC saves and restores it; a future 'why?' moment). It is the start of a BASIC debugger (planned
next: line stopped at, highlight what changed, arrays for Ch 13, Detective Work chapter).

## Variable list helper (tested)

BASIC V2 can't list variables, but its variable table is documented: from VARTAB (45/46) to
ARYTAB (47/48), 7 bytes each, 2-byte name (only two letters stored), type in the high bits.
Program version, run with GOTO 63000 (keeps variables; RUN would wipe them):

    63000 ZS=PEEK(45)+256*PEEK(46):ZE=PEEK(47)+256*PEEK(48)-1
    63010 FOR ZI=ZS TO ZE STEP 7:ZA=PEEK(ZI):ZB=PEEK(ZI+1)
    63020 ZT=1-(ZA>127)-2*(ZB>127)
    63030 PRINT CHR$(ZA AND 127)CHR$(ZB AND 127)MID$(" F$%",ZT,1)
    63040 NEXT:END

After COINS=40:COMBO=6:P$="BONUS":P%=3:G=1 it prints CO, P$, P%, G, ZS, ZE. Idea (editor
interested): a "Show variables" panel on the C64 page that draws the shelf from the same table.
Discovered on the way: a TYPED line must be under 80 characters (an 80-character line is never
stored: the cursor wraps and RETURN enters the empty row). Chapter 2 and the plan now say so.

## Next steps

1. DONE: Chapter 3 drafted (Exercise 1 is the editor's Pokemon GO IV idea: (AT+DF+HP)/45*100, which
   needs parentheses and INT(x+.5); verified: 60.3333334 wrong vs 93.3333334, rounds to 93) (5 lessons; every example verified on the C64; the course site maps ^ to
   the C64's up-arrow). Chapter 4, Words as Data, drafted in testing (verified on the C64).
2. Improvement chart: quiz score per attempt over time, on /work and /review.
3. Autosave on Chapter work, plus a warning before leaving with unsaved text (awaiting go-ahead).
4. Later, each with its chapter: debugger additions (current line, change log, error explainer),
   the block-aware Renumber tool (Ch 11), Appendix E and the other appendices.

## Programs keep themselves (19 Dec)

Asked because the type-ins weren't getting saved. Same rule as the workbook's autosave, for programs:
`site/assets/c64.js` `keepProgram()` runs every 4 s (and as a beacon on pagehide), only in direct mode
(PEEK(157)=128) and not while typing at the cursor, and only when the bytes changed. `/api/submit` with
`auto: true` updates the newest unfinished slot (`submissions.finished = 0`) with the same `title`
(taken from the first `REM =====NAME=====` line; untitled programs share title ''), or inserts one; an
identical program already stored is skipped. Save (no `auto`) finishes the open slot instead of adding
one, so the next change starts a new slot. The list labels them "Slot N: TITLE (kept automatically)";
Editor's view and the export show the title and the mark. Tested on the C64 page (auto, update in place,
Save finishes, new change = new slot, another title = its own slot).

**Title-line convention (19 Dec, editor's idea):** a program's title is `N REM ===== C.L NAME =====` with
the lesson number (C.L) first; every type-in in Ch 2, 3 and 6 follows it. A block inside a program
(the SCREEN WORDS block, the HOME COLORS line) uses dashes, `REM ----- NAME -----`, so it never becomes
the slot's title (the slot title is the first `=====` line). Taught in a good-to-know in Lesson 2.1 and
a sentence in 6.3. New type-ins must follow it.

**Idea shelf: "Save as snippet" (19 Dec, not built).** Per-person snippets saved from the C64 page (a line
range, titled from its first REM line, same title replaces), listed under the person's name beside the
shared site/snippets/*.bas files. The editor will edit snippet files by hand first; build it only once
the student asks for changes more than once or twice.
