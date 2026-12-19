<!-- status: testing -->
# Chapter 6: Painting the Screen

C64 BASIC is tiny. The whole language fits in 8 KB of memory, less space than a single photo on a phone. But it's complete, and you can teach it to do more. In this chapter you'll teach BASIC to paint: colored words, colored borders, panels, boxes and bars, all placed exactly where you want them. By the end you'll have a character screen worthy of a real game.

Every program in this chapter is a **type-in**: a program to type in exactly as printed, the way C64 owners typed programs from magazines. Each line carries a comment after `REM` saying what it does. Read the comments as you type: they're half the lesson. And when you write your own programs, write comments of your own. A program that explains itself is one you can still understand next month.

::: good-to-know
`REM` means "remark". BASIC skips everything after it on the line, so a comment never changes what a program does. Comments do use a little memory, and count toward the 80-character limit on a line, so keep them short and to the point.
:::

## Lesson 6.1 — Colors, and the way back

**Goal:** Change the color of text, and always know how to get back.

**Picture:** A paint pot that stays on your brush. Dip it in red, and everything you paint is red until you dip it in something else.

**Try it.** Hold **Tab** (the C64's CTRL key on a PC keyboard) and press **3**. Now type something:

```
HELLO IN RED
```

Everything you type is red, and so is the C64's answer. Try **Tab + 6** for green, then **Tab + 8** for yellow.

| Keys | Color | | Keys | Color |
| --- | --- | --- | --- | --- |
| Tab + 1 | Black | | Tab + 5 | Purple |
| Tab + 2 | White | | Tab + 6 | Green |
| Tab + 3 | Red | | Tab + 7 | Blue |
| Tab + 4 | Cyan | | Tab + 8 | Yellow |

**The way back.** Press **RUN/STOP + RESTORE** (on a PC keyboard: hold **Esc** and press **Page Up**, or use the button under the C64's screen). The screen clears and every color returns to the C64's start-up colors: light blue on blue. Your program is untouched. Learn this one by heart: whatever happens to the colors, RUN/STOP + RESTORE brings you home.

**In a program,** colors come from codes you print. Each color has its own `CHR$` code:

```
10 REM ===== 6.1 A WARNING SIGN =====
20 PRINT CHR$(28);"DANGER!":REM 28 = RED
30 PRINT CHR$(5);"(JUST KIDDING)":REM 5 = WHITE
```

**Predict:** when the program ends, what color will `READY.` be?

**Why it happens.** `READY.` is white, because the last color printed was white, and the C64 keeps painting with it. A program that changes colors leaves them changed. So a polite program puts things back when it's done. The C64's start-up text color is light blue, `CHR$(154)`:

```
40 PRINT CHR$(154);:REM 154 = LIGHT BLUE, AS AT START-UP
```

The [Reference](%REF%#petscii-and-screen-codes) lists all sixteen color codes.

::: good-to-know
**Tab + 9** turns on **reverse**: letters are printed as dark shapes on a block of color. **Tab + 0** turns it off. In a program, the codes are `CHR$(18)` (reverse on) and `CHR$(146)` (reverse off). Reverse switches itself off at the end of every printed line.
:::

## Lesson 6.2 — The border, the background and your home colors

**Goal:** Change the frame and the paper, and choose colors to come home to.

**Picture:** The C64's screen is a painting in a frame. The **border** is the frame, the **background** is the paper, and the text is the paint.

The border and background aren't printed: they're set by putting a number into one of the C64's memory boxes. `POKE` does that: `POKE 53280,0` puts 0 into memory box 53280. A few memory boxes are wired straight to the screen, and these three are the ones for color:

| Memory box | Controls |
| --- | --- |
| 53280 | The border |
| 53281 | The background |
| 646 | The text color (the same thing the color codes change) |

Here the colors are numbered 0 to 15:

| | | | |
| --- | --- | --- | --- |
| 0 Black | 4 Purple | 8 Orange | 12 Grey |
| 1 White | 5 Green | 9 Brown | 13 Light green |
| 2 Red | 6 Blue | 10 Light red | 14 Light blue |
| 3 Cyan | 7 Yellow | 11 Dark grey | 15 Light grey |

**Type it in:**

```
10 REM ===== 6.2 MOOD LIGHTING =====
20 INPUT "BORDER (0-15)";B:REM THE FRAME
30 INPUT "BACKGROUND (0-15)";G:REM THE PAPER
40 POKE 53280,B:REM PAINT THE FRAME
50 POKE 53281,G:REM PAINT THE PAPER
60 PRINT "WRITE DOWN";B;"AND";G;"IF YOU LIKE IT"
```

Run it a few times and try combinations. If your text disappears (it's the same color as the paper), you know the way back.

**Your home colors.** Pick the border, background and text colors you like best, and write them in your notebook as one line. Black border, black paper and white text would be:

```
POKE 53280,0:POKE 53281,0:POKE 646,1
```

Type that line any time to go home to your colors. And the C64's own start-up colors are `POKE 53280,14:POKE 53281,6:POKE 646,14`.

**Notebook rule 6:** Every program that changes colors ends by putting your home colors back.

::: good-to-know
`PEEK` reads a memory box: `PRINT PEEK(646)` shows the text color, 14 at start-up. But `PRINT PEEK(53280)` shows 254, not 14. The border box only uses its bottom half, and the unused top half always reads as 240 (254 − 240 = 14). And `POKE 53280,16` gives a black border: numbers past 15 wrap around.
:::

## Lesson 6.3 — Teaching BASIC new words

**Goal:** Give the codes you use names, once, at the top of a program.

**Picture:** A dictionary for BASIC. `CHR$(28)` means nothing to a reader, but `RD$` means red. You're teaching BASIC new words.

Lines 1 to 9 run first, before anything else, so they're the natural place to teach BASIC its new words. This block names the screen codes and the eight colors you can type with Tab:

```
1 REM ----- SCREEN WORDS -----
2 CL$=CHR$(147):HM$=CHR$(19):REM CLEAR, HOME
3 RV$=CHR$(18):RO$=CHR$(146):REM REVERSE ON, OFF
4 BK$=CHR$(144):WH$=CHR$(5):RD$=CHR$(28):REM BLACK WHITE RED
5 CY$=CHR$(159):PU$=CHR$(156):GR$=CHR$(30):REM CYAN PURPLE GREEN
6 BL$=CHR$(31):YE$=CHR$(158):REM BLUE YELLOW
```

Every name was chosen with Chapter 1's rules in mind: no two share their first two letters, and none hides a reserved word. And the block's title line uses dashes, not equals signs: equals signs name a whole program (and its save slot), while dashes name a part inside one.

**Type it in:**

```
10 REM ===== 6.3 TITLE SCREEN =====
20 PRINT CL$:REM A CLEAN SCREEN
30 PRINT YE$;RV$;"  CAVERN QUEST  ":REM A YELLOW BANNER
40 PRINT:PRINT WH$;"A GAME BY ME":REM WHITE TEXT BELOW
50 PRINT CY$;"PRESS ANY KEY"
60 GET K$:IF K$="" THEN 60:REM WAIT (CHAPTER 5)
70 PRINT CHR$(154);:REM HOME COLORS AGAIN
```

You'll use these words in almost every screen program you write, which is a lot of typing. So the course site can keep them for you: on the C64 page, choose **Screen words** under **Paste a program**, then press **Type it at the cursor**, and the C64 types the six lines for you, exactly as if you'd pressed the keys. Read each line as it appears: that's how they stick. (On a real C64 you'd type them once and keep them in a program you load first, as Chapter 7 will show.)

You can also paste just part of a line: type a line number yourself, such as `100 `, then press **Ctrl+V** on the C64 screen, and the code you copied appears after it, waiting for you to check it and press RETURN.

## Lesson 6.4 — Putting things where you want them

**Goal:** Print at an exact row and column.

**Picture:** Graph paper. The C64's screen is a grid of 25 rows and 40 columns. Rows are numbered 0 to 24 from the top; columns 0 to 39 from the left.

```{.diagram}
         column 0                            column 39
          │                                      │
 row 0  → ┌──────────────────────────────────────┐
          │                                      │
 row 12 → │                  ×  (row 12, col 19) │
          │                                      │
 row 24 → └──────────────────────────────────────┘
```

The C64's own operating system has a routine that places the cursor, and BASIC can ask it to: put the row into memory box 781, the column into 782, a 0 into 783, then call the routine with `SYS 65520`. `SYS` runs a routine built into the C64 itself, so you're borrowing a skill the C64 already has.

**Type it in:**

```
10 REM ===== 6.4 SCOREBOARD =====
20 PRINT CHR$(147):REM CLEAR THE SCREEN
30 R=0:C=0:REM TOP LEFT CORNER
40 POKE 781,R:POKE 782,C:POKE 783,0:SYS 65520
50 PRINT "SCORE 1250";
60 R=0:C=30:REM TOP RIGHT
70 POKE 781,R:POKE 782,C:POKE 783,0:SYS 65520
80 PRINT "LIVES 3";
90 R=12:C=15:REM THE MIDDLE
100 POKE 781,R:POKE 782,C:POKE 783,0:SYS 65520
110 PRINT "GET READY!"
```

**Predict** where each piece lands before you run it, by marking the three spots on graph paper.

**Why the semicolons?** A `PRINT` without one ends by moving the cursor to the next line. On the bottom row, that would push the whole screen up. Ending with `;` leaves the cursor where it is.

Lines 40, 70 and 100 are the same line three times. Chapter 10 shows how to write it once and use it from anywhere.

## Lesson 6.5 — Boxes and bars

**Goal:** Draw boxes with the C64's line characters, and paint bars with reversed spaces.

**Picture:** A reversed space is a solid block of color. Printed in a row, they make a bar of paint.

The C64's keyboard has corner and line pieces on the fronts of its keys. Their codes are:

| Piece | Code | | Piece | Code |
| --- | --- | --- | --- | --- |
| ┌ top left | `CHR$(176)` | | ─ across | `CHR$(192)` |
| ┐ top right | `CHR$(174)` | | │ down | `CHR$(221)` |
| └ bottom left | `CHR$(173)` | | ┘ bottom right | `CHR$(189)` |

A box needs long lines of the same piece. Here's a trick with only what you already know: start with one piece, then keep joining the string to itself. Each join doubles it: 1, 2, 4, 8, 16, 32.

**Type it in:**

```
10 REM ===== 6.5 TREASURE BOX =====
20 PRINT CHR$(147):REM CLEAR THE SCREEN
30 H$=CHR$(192):REM ONE LINE PIECE
40 H$=H$+H$:H$=H$+H$:H$=H$+H$:H$=H$+H$:REM 16
50 S$="                ":REM 16 SPACES
60 V$=CHR$(221):REM THE SIDE PIECE
70 PRINT CHR$(176);H$;CHR$(174):REM TOP
80 PRINT V$;"  TREASURE BOX  ";V$:REM TITLE
90 PRINT V$;S$;V$:REM AN EMPTY ROW
100 PRINT V$;"  GOLD:  250    ";V$
110 PRINT CHR$(173);H$;CHR$(189):REM BOTTOM
```

**Predict:** how wide is the box, counting both sides? Check by counting characters on the screen.

**Same box, different job.** A box doesn't care what's inside it. Change lines 10, 80 and 100, add line 105, and it becomes a receipt:

```
10 REM ===== 6.5 SHOPPING RECEIPT =====
80 PRINT V$;"  CORNER STORE  ";V$:REM THE SHOP
100 PRINT V$;" BREAD     2.49 ";V$
105 PRINT V$;" MILK      3.79 ";V$
```

The box's lines stayed exactly the same; only the words changed. Once you can draw a box, you can draw a receipt, a menu, a scoreboard or a price tag.

**Now bars.** Reverse a row of spaces, and you get a solid bar in the current text color. `LEFT$` from Chapter 4 makes it as long as you like:

```
10 REM ===== 6.5 HEALTH BAR =====
20 S$="                    ":REM 20 SPACES
30 INPUT "HP (0-100)";HP
40 N=INT(HP/5):REM ONE BLOCK PER 5 HP
50 PRINT "HP ";CHR$(30);CHR$(18);LEFT$(S$,N);
60 PRINT CHR$(146);CHR$(154);HP:REM BACK TO NORMAL
```

**Predict** the bar's length for 100 HP, for 47 HP, and for 0. Then break it on purpose: what happens with 150? With −5? (Chapter 5's testing habit applies here too.)

## Lesson 6.6 — Organize it: plan the screen

**Goal:** Plan a screen on paper, then build it.

Good screens are drawn before they're typed. On graph paper, mark a grid of 40 columns by 25 rows, and sketch where everything goes: titles, boxes, bars, the line that asks for a key. Write the row and column of each piece next to it. Then typing the program is just copying from your plan.

**Notebook rule 7:** Draw the screen on a grid before you type it, with the row and column of every piece.

These last two type-ins put the whole chapter together: one for a game, one for real life. Type whichever you like, or both. Plan each one first: where would you put each part?

```
1 REM ----- SCREEN WORDS -----
2 CL$=CHR$(147):HM$=CHR$(19):RV$=CHR$(18):RO$=CHR$(146)
3 WH$=CHR$(5):GR$=CHR$(30):YE$=CHR$(158):CY$=CHR$(159)
10 REM ===== 6.6 HERO STATUS =====
20 POKE 53280,0:POKE 53281,0:REM A BLACK FRAME AND PAPER
30 PRINT CL$;YE$;RV$;"            HERO STATUS            "
40 PRINT:PRINT WH$;"NAME:  ";CY$;"NOVA"
50 PRINT WH$;"LEVEL:";CY$;12
60 S$="                    ":REM 20 SPACES FOR BARS
70 PRINT:PRINT WH$;"HP ";GR$;RV$;LEFT$(S$,17);RO$;WH$;" 85"
80 PRINT WH$;"XP ";YE$;RV$;LEFT$(S$,8);RO$;WH$;" 40"
90 PRINT:PRINT:PRINT CY$;"PRESS ANY KEY"
100 GET K$:IF K$="" THEN 100:REM WAIT
110 POKE 53280,14:POKE 53281,6:PRINT CL$;CHR$(154);
120 REM ----- HOME COLORS: PUT YOURS IN LINE 110 -----
```

When you press a key, the screen goes back to the C64's start-up colors. Put your own home colors in line 110 instead.

The second one splits a week's pay into parts. Bars make the split easy to see at a glance: one block for every $10.

```
1 REM ----- SCREEN WORDS -----
2 CL$=CHR$(147):RV$=CHR$(18):RO$=CHR$(146):WH$=CHR$(5)
3 GR$=CHR$(30):YE$=CHR$(158):CY$=CHR$(159):PU$=CHR$(156)
10 REM ===== 6.6 WEEKLY BUDGET =====
20 INPUT "THIS WEEK'S PAY IN DOLLARS";P
30 F=INT(P*40/100):REM 40 PERCENT FOR FOOD
40 N=INT(P*10/100):REM 10 PERCENT FOR SNACKS AND FUN
50 S=INT(P*20/100):REM 20 PERCENT TO SAVE
60 O=P-F-N-S:REM THE REST: EVERYTHING ELSE
70 B$="                              ":REM 30 SPACES
80 PRINT CL$;YE$;RV$;" WEEKLY BUDGET ";RO$
90 PRINT WH$;"PAY: $";MID$(STR$(P),2):PRINT
100 PRINT WH$;"FOOD   ";GR$;RV$;LEFT$(B$,F/10);RO$;F
110 PRINT WH$;"SNACKS ";PU$;RV$;LEFT$(B$,N/10);RO$;N
120 PRINT WH$;"SAVE   ";CY$;RV$;LEFT$(B$,S/10);RO$;S
130 PRINT WH$;"OTHER  ";YE$;RV$;LEFT$(B$,O/10);RO$;O
140 PRINT CHR$(154):REM HOME COLORS AGAIN
```

**Predict** each part for a pay of $320 before you run it, and how many blocks each bar will have. Then try your own week. Line 90 uses Chapter 4's trick to print the pay without `STR$`'s space; line 60 makes sure every dollar is counted, even the ones `INT` left behind.

## Exercises

1. **Find your home colors.** Use the Mood Lighting program to try at least five combinations of border and background. Choose your favorites, and a text color that's easy to read on them. Write your home colors line in your notebook, and test it after RUN/STOP + RESTORE.
2. **Fix it.** A program ends with `POKE 53281,0:POKE 646,0`. Explain what you'll see afterward and why, then write two ways to get back: one from the keyboard, and one line the program should have ended with.
3. **Build it.** Plan a screen of your own on a grid: a title screen for a game, or something practical, like a shopping list or a savings goal. Give it a title in a colored banner, a box with at least one line inside it, a bar of some kind, and "PRESS ANY KEY". Then write it with comments on every line, ending with your home colors. Save it to a slot on the C64 page.

## Quiz

1. You pressed Tab + 3, and now everything you type is red. What brings back the start-up colors? (a) Typing NEW (b) RUN/STOP + RESTORE (c) Typing RUN (d) Pressing RETURN twice **Answer: b**
2. What does `POKE 53281,0` change? (a) The text color (b) The border (c) The background (d) Nothing until RUN **Answer: c**
3. Why do the lines that place the cursor end with `;` after `PRINT`? (a) To print faster (b) So the cursor stays put instead of moving to the next line (c) Semicolons change the color (d) BASIC requires it **Answer: b**
4. What does `PRINT CHR$(18);"   "` print? (a) Three spaces you can't see (b) Three solid blocks of color (c) The number 18 (d) An error **Answer: b**
5. `H$="-"`, then `H$=H$+H$` three times. How long is H$? (a) 3 (b) 4 (c) 6 (d) 8 **Answer: d**
