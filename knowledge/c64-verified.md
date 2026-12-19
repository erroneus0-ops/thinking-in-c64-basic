# C64 facts verified in this project

Each fact was observed on the course site's C64 (vc64web with the original ROMs: BASIC V2, KERNAL
901227-03) unless marked otherwise. If a fact is here, it does not need testing again. Add new facts
as they are verified. String-function edge cases live in `reference/entries/20-strings.json` (all verified).

## Names and keywords

| Fact | Detail |
| --- | --- |
| Two significant characters | COINS = COMBO = CO; SHIELD = SHOTS = SH; MAGIC = MANA = MA; DAMAGE = DASH = DA; PRICE = PRIZE = PR |
| Keywords found inside names (?SYNTAX  ERROR) | GOLD (GO), LIFE (IF), POINTS (INT), BONUS (ON), SCORE (OR), MONEY (ON), TOTAL (TO), COST (COS), FRIEND (END), LENGTH (LEN), FORMAT (FOR), STATUS (ST), TIME (TI), FORTUNE (FOR), DEFENSE (DEF), VALUE (VAL), TOKEN (TO), DIFFICULTY (IF), ARMOR (OR), ENDURANCE (END), STARS (ST) |
| Safe examples | LEVEL, LIVES, LUCK, GLD, LV, LK, HP, XP, SC, GM, SH, CO, DURANCE, ARMR |
| Taken two-letter names | IF ON OR TO GO FN (keywords), ST TI (reserved variables): all ?SYNTAX  ERROR as targets |
| TITLE$ is TI$ | `TITLE$="MY GAME"` → ?ILLEGAL QUANTITY  ERROR; `TITLE$="120000"` silently sets the clock |
| Abbreviations | 52 verified (`reference/keywords.json`). Shifted letter can't be the last character; table order, first match wins. None: INPUT IF REM ON PRINT NEW TO FN OR INT POS LOG COS TAN LEN GO |
| `?` | Stored as the PRINT token; LIST shows PRINT |

## Values and arithmetic

| Fact | Detail |
| --- | --- |
| True / false | `?5>3,5<3` → -1, 0 |
| Integer variables | `G%=5.7` → 5 (truncates); `G%=40000` → ?ILLEGAL QUANTITY  ERROR |
| Type mismatch | `G="GEMS"`; `"SCORE: "+5` → ?TYPE MISMATCH  ERROR |
| Order | `2+3*4`=14, `(2+3)*4`=20, `12/2*3`=18, `10-4-3`=3, `2+3↑2`=11, `2↑3*2`=16 |
| Division | `7/2`=3.5; `10/0` → ?DIVISION BY ZERO  ERROR |
| INT | `INT(7.9)`=7, `INT(-2.5)`=-3 (floor), `INT(2.5+.5)`=3 |
| Number display | `.5` (no leading 0), `1E+10`, `1E-03`, `.333333333`, `(13+14+15)/45*100` = 93.3333334 (last digit 4) |
| RND after reset | first three `RND(1)`: .185564016, .0468986348, .827743801, identical every reset |
| Seeding | `X=RND(-TI)` then `RND(1)` differs across resets |
| FRE(0) at boot | -26627 (add 65536 → 38909) |
| Coin-sharing tests (Ch 5.5) | `INT(C/F)` and `C-INT(C/F)*F`: 100/3 → 33, 1; 1000/15 → 66, 10; 200/0 → EACH GETS then ?DIVISION BY ZERO  ERROR IN 30; 101/2 → 50, 1; 101/−2 → EACH GETS-51, LEAVING-1 (no space before a negative); −101/−2 → 50, -1. With 25 C=ABS(C):F=ABS(F) and 27 IF F=0 THEN PRINT "THERE MUST BE AT LEAST ONE FRIEND":GOTO 20, all six pass (0 friends → the message). ABS(-2)=2, ABS(0)=0 |
| A lone period | `?.` → 0 |
| TI and TI$ are one clock | (verified by the editor, 28 Nov) Setting TI$ resets TI too: `10 TI$="000000"` / `20 IF TI<100 THEN 20` / `30 ?TI,TI$` → 100  000001. Later readings 1044 / 000017 and 1356 / 000022: TI$ truncates to whole seconds. GOTO 30 reads without resetting; RUN resets. TI itself is read-only. Editor's direct-mode edges: `?TI:TI=0:?TI` prints TI then ?SYNTAX  ERROR; `TI$="0"` → ?ILLEGAL QUANTITY  ERROR (six digits required); `TI$="000000":?TI` → 0 |

## Statements and program flow

| Fact | Detail |
| --- | --- |
| Functions alone | `STR$(5)`, `LEN("DRAGON")` as statements → ?SYNTAX  ERROR |
| IF | `IF 1 THEN 30` and `IF 1 GOTO 50` both jump; there is NO `ELSE` (prints the THEN part, then ?SYNTAX  ERROR) |
| GO TO | `GO TO 30` works; bare `GOTO` → line 0 |
| RUN n vs GOTO n | `A=7:GOTO 20` keeps A (7); `A=7:RUN 20` clears it (0) |
| STOP / CONT | STOP → BREAK IN n; CONT resumes |
| FOR | Always runs at least once: `FOR I=10 TO 1` runs once, then I=11. After `FOR I=0 TO 10`, I=11; after `FOR I=10 TO 1 STEP -1`, I=0 |
| INPUT | Prompt needs `;` (`INPUT "NAME",N$` → ?SYNTAX  ERROR IN 10); INPUT adds "? " (prompt ending in ? shows ??); INPUT can't be used in direct mode |
| Coin program (Lesson 5.5) | 100/3 → EACH GETS 33, LEAVING 1; 1000/15 → 66, 10; 200/0 → EACH GETS then ?DIVISION BY ZERO  ERROR IN 30; 101/2 → 50, 1; 100/-1 → EACH GETS-100 (no space: negatives carry their sign there), LEAVING 0 |
| PRINT is item by item | (verified by the editor) `PRINT "BEFORE:";1/0` shows BEFORE: and THEN ?DIVISION BY ZERO  ERROR: each item is evaluated completely and output before the next. Adding `:PRINT "AFTER!"`: never printed, an error stops the line and program on the spot. No error trapping in V2 (no ON ERROR/RESUME; C128 BASIC 7.0 has TRAP/RESUME). Book: Lesson 3.2 |
| PRINT with + is all or nothing | (verified by the editor) `PRINT "EACH GETS"+STR$(INT(C/F))` with F=0 prints NOTHING before the error (one item, evaluated completely first); with `;` the text before the failing item prints. Book: Lesson 5.5 |
| PRINT | Commas → 10-column zones; `PRINT` alone prints an empty line; items side by side act like `;`. PRINT never erases the rest of a row (READY over READY! leaves READY!); spaces in quotes do overwrite |
| SPC(n) on screen | Moves the cursor right WITHOUT erasing: SPC(3);"Y" over XXXXXXXX gives XXXYXXXX. No control code clears a line |
| No STRING$ | `PRINT STRING$(5,"*")` → ?TYPE MISMATCH  ERROR (read as array element ST$(5,"*"): misleading for CoCo users). Substitutes: loop `B$=B$+"*"`, or LEFT$ of a long ready-made string |
| Clear a line (editor's idiom) | `SS$` = 40 spaces; `PRINT SS$;CHR$(145);` blanks the row and returns to its start. On the BOTTOM row it works but scrolls the whole screen up one row first. Partial: `PRINT "READY";LEFT$(SP$,1)` overwrote a leftover "!" |
| Print at row, column (LOCATE / PRINT @ substitute) | Columns 0-39, rows 0-24. With SS$ = 40 spaces and DN$ = 24 x CHR$(17): `PRINT CHR$(19);LEFT$(DN$,R);SS$;CHR$(145);SPC(C);T$;` clears row R and prints T$ at column C; other rows untouched (verified rows 2 and 5, centering via C=INT((40-LEN(T$))/2)) |
| Control code in a variable | CS$=CHR$(147) then PRINT CS$;"LEVEL 1" clears and prints |
| DEF FN | Program mode only; creates the parameter variable; parameter is restored after the call |

## Screen editor and memory (used by the course site)

| Fact | Detail |
| --- | --- |
| Typed line length | 79 maximum: typing the 80th character wraps and RETURN enters the empty row |
| Logical lines | Link table at 217–241 (high bit = row starts a line). The maze joins rows in pairs, so the screen scrolls two rows at a time |
| Error text | Two spaces before ERROR: `?SYNTAX  ERROR IN 20` |
| Cursor | row = PEEK(214); column within the logical line = PEEK(211) (0–79) |
| Modes | PEEK(157)=128 direct mode, 0 program; PEEK(204)=0 waiting for input; PEEK(212) quote mode; PEEK(216) insert count |
| Keyboard buffer | 631–640, count at 198 |
| Program pointers | TXTTAB 43/44, VARTAB 45/46, ARYTAB 47/48, STREND 49/50 |
| Variable table | 7 bytes each: 2-byte name (bit 7 of byte 1 / byte 2: 00 number, 01 string, 11 integer, 10 FN), then value: 5-byte float; integer high byte first; string = length + address (literals point into program text); FN = formula address + parameter address |
| Array table | name, total length (low/high), dimension count, sizes stored LAST dimension first (high/low); elements with the FIRST index varying fastest; 5/2/3 bytes per element |
| Picture geometry | 384 × 270 visible pixels, text area 320 × 200 at (32, 35) |

## Emulator (vc64web, as embedded in the course site)

| Fact | Detail |
| --- | --- |
| Unmapped keys (course site adds them) | RUN/STOP=Esc, RESTORE=Page Up, CLR/HOME=Home, clear=Shift+Home, INSERT=Insert or Shift+Backspace (vc64web ignores Shift on Backspace), ↑=^ |
| Character ROM | Standard 901225-01 begins 3C 66 6E; the Japanese 906143-02 must not be used |
| Not reliable for testing | auto-type and key events (see CLAUDE.md pitfalls) |

## Characters (PETSCII and screen codes)

| Fact | Detail |
| --- | --- |
| Two numbering systems | PETSCII (CHR$, ASC, PRINT) vs screen codes (screen memory, POKE/PEEK): A = 65 vs 1. Full verified table: `reference/30-petscii.json` (screen codes measured: `reference/data/petscii_probe.json`) |
| Keyboard decode tables | KERNAL $EB79 holds pointers: plain $EB81, SHIFT $EBC2, C= $EC03, CTRL $EC78; 64 bytes each in matrix order (W=87 check). Source of every "type it" combination |
| Color codes → color numbers | 144→0 black, 5→1 white, 28→2 red, 159→3 cyan, 156→4 purple, 30→5 green, 31→6 blue, 158→7 yellow, 129→8 orange, 149→9 brown, 150→10 light red, 151→11 dark grey, 152→12 grey, 153→13 light green, 154→14 light blue, 155→15 light grey |
| Reverse | CHR$(18) then "A" → screen code 129 (1 + 128) |
| Character sets | CHR$(14): 53272 goes 21 → 23 (lower/upper); CHR$(142) back to 21 |
| Case lock | CHR$(8): location 657 = 128; CHR$(9): 0 |
| Cursor and editing codes | 17 down, 145 up, 29 right, 157 left, 19 home, 147 clear, 20 delete (closes gap), 148 insert (opens gap): verified by position |

## Screen and color (verified 19 Dec, Chapter 6)

| Fact | Detail |
| --- | --- |
| Start-up colors | border 14, background 6, text (646) 14. RUN/STOP+RESTORE restores all three (program kept) |
| CTRL keys on the course site | CTRL = Tab or Left Ctrl (vc64web table); teach Tab (browsers grab Ctrl+digit). Tab+1..8 → colors 0..7 (black white red cyan purple green blue yellow); Tab+9 reverse on (199=18), Tab+0 off. The Commodore key has NO PC key on the site |
| Color registers | POKE 53280 border, 53281 background, 646 text color. PEEK(53280) reads 254 (top nybble reads 240), PEEK(53281) 246, PEEK(646) 14. POKE 53280,16 → 0 (wraps) |
| CHR$(154) | light blue text (646=14): restores the start-up text color |
| KERNAL PLOT | POKE 781,R:POKE 782,C:POKE 783,0:SYS 65520 puts the cursor at row R, column C (verified row 5 col 10, row 12 col 15) |
| Reversed spaces | CHR$(18) + spaces in a color → screen code 160 with that color in color RAM: per-cell color regions. Reverse ends at the end of a printed line |
| Box pieces | CHR$(176) ┌ (screen 112), 174 ┐ (110), 173 └ (109), 189 ┘ (125), 192 ─ (64), 221 │ (93) |
| Bar edge cases | LEFT$(S$,N) with N beyond LEN(S$) gives the whole string (150 HP caps at 20 blocks); N negative → ?ILLEGAL QUANTITY  ERROR (−5 HP) |
| LET | LET G=5:PRINT G → 5 |
