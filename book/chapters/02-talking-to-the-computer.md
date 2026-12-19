<!-- status: testing -->
# Chapter 2: Talking to the Computer

In Chapter 1, the C64 did each thing the moment you pressed RETURN. Now you'll learn to give it a list of steps to do later, in order, as many times as you like. That list is a **program**.

## Lesson 2.1 — Now or later

**Goal:** Tell the C64 to do something now, or save it for later.

**Picture:** A recipe card. Reading a recipe card doesn't cook anything. You write the steps down first, then follow them when it's time to cook. A video game level works the same way: the level is built in advance, and it plays out when you press Start.

**Try it.** Type this and press RETURN:

```
PRINT "GAME ON"
```

The C64 prints `GAME ON` straight away. That's **direct mode**, the way you worked in Chapter 1.

Now type this, with a number in front, and press RETURN:

```
10 PRINT "GAME ON"
```

**Predict.** Before you look, write down what you think happened.

**Why it works.** Nothing was printed. The number at the start told the C64: don't do this now, *store* it as line 10 of a program. That's **program mode**. To follow the stored steps, type:

```
RUN
```

Now `GAME ON` appears. To see the stored program, type:

```
LIST
```

::: good-to-know
`PRINT`, `RUN`, `LIST` and `NEW` are **commands**: words that tell the C64 to *do* something. Every line you type starts by telling the C64 what to do, either with a command or by filling a box (`G = 5`). A line that starts any other way, like `HELLO`, gets `?SYNTAX  ERROR`, because the C64 can't tell what you want done. Chapter 3 adds a second kind of word, **functions**, which answer questions instead.
:::

**Type it in, twice.** Type `NEW` before each program. Every line has a line number, so nothing happens until you type `RUN`. And comments go on program lines just as they did in Chapter 1.

```
10 REM ===== 2.1 LEVEL START =====
20 PRINT "LEVEL 1: THE CAVES":REM THE LEVEL'S NAME
30 LV=1:REM REMEMBER WHICH LEVEL WE'RE ON
40 PRINT "GOOD LUCK!":REM A SEND-OFF
```

```
10 REM ===== 2.1 SHOPPING LIST =====
20 PRINT "SHOPPING LIST":REM THE TITLE
30 PRINT "BREAD":REM ONE THING PER LINE
40 PRINT "MILK"
50 PRINT "BANANAS"
```

Run each one twice. A program doesn't get used up: it's a recipe, ready whenever you are. Then type `LIST`, and you'll see the comments are kept as part of the program.

::: good-to-know
**The title line.** Every type-in starts with a title line, like `10 REM ===== 2.1 SHOPPING LIST =====`. The number says which lesson it comes from. The C64 skips it, but the course site reads it: on the C64 page, each titled program is kept in its own save slot, automatically, as you type. Start your own programs with a title line too, and they're kept the same way.
:::

## Lesson 2.2 — Lines know their places

**Goal:** Understand how line numbers keep a program in order.

**Try it.** Type these three lines in this exact order:

```
NEW
30 PRINT "FINISH LINE"
10 PRINT "START"
20 PRINT "HALFWAY"
```

`NEW` erases any program already stored, so you start clean.

**Predict.** You typed 30, then 10, then 20. What order will `LIST` show? What will `RUN` print? Write both down, then try them.

**Why it works.** The C64 files every line by its number, no matter what order you typed it in, like index cards sorted in a box:

```{.diagram}
  You typed:            The C64 keeps:
  30 PRINT "FINISH LINE"      10 PRINT "START"
  10 PRINT "START"        ->  20 PRINT "HALFWAY"
  20 PRINT "HALFWAY"          30 PRINT "FINISH LINE"
```

`RUN` always starts at the lowest number and works upward.

::: good-to-know
`PRINT` on its own, with nothing after it, prints an empty line. It's the easy way to put a gap between lines of output, so a screen doesn't look crowded.
:::

Notice the gaps: 10, 20, 30, not 1, 2, 3. If you later need a step between START and HALFWAY, there's room for it:

```
15 PRINT "QUARTER WAY"
```

`LIST` it and see where it went. Line numbers can be anything from 0 to 63999, so there's plenty of room.

::: good-to-know
Some later versions of BASIC have a command that renumbers a whole program for you. The C64's BASIC doesn't. If you number by ones and run out of room, you have to retype lines. Numbering by tens is how C64 programmers avoid that.
:::

**Type it in.** A receipt, typed upside down on purpose:

```
NEW
30 PRINT "TOTAL: 6.28":REM THE LAST LINE, TYPED FIRST
10 PRINT "CORNER STORE":REM THE TOP OF THE RECEIPT
20 PRINT "BREAD 2.49, MILK 3.79":REM WHAT WAS BOUGHT
```

`LIST` it: the C64 has put the lines in order. Now add a divider between the shop's name and the items. **Predict** where it will land before you `LIST` again:

```
15 PRINT "-------------":REM A DIVIDER
```

## Lesson 2.3 — Changing your mind

**Goal:** Replace, remove, and look at parts of a program.

**Try it.** With the four-line program from Lesson 2.2 still stored, type:

```
20 PRINT "HALFWAY THERE!"
```

**Predict,** then `LIST` it.

**Why it works.** A line with a number that already exists **replaces** the old line. The C64 keeps only one line 20.

Now type just the number, and press RETURN:

```
15
```

`LIST` again. Line 15 is gone. A line number with nothing after it **removes** that line.

When programs get long, you won't want to see all of it at once. `LIST` can show part of a program:

| You type | The C64 shows |
| --- | --- |
| `LIST` | Every line |
| `LIST 20` | Only line 20 |
| `LIST 10-20` | Lines 10 through 20 |
| `LIST -20` | Everything up to line 20 |
| `LIST 20-` | Line 20 and everything after it |

`RUN` can start partway through, too: `RUN 20` starts the program at line 20 instead of at the beginning.

And `NEW` erases the whole program. There's no undo, so be sure before you use it.

**Type it in.** Keep the receipt from Lesson 2.2 in memory, and change your mind three times:

```
20 PRINT "BREAD 2.29, MILK 3.79":REM BREAD WENT ON SALE
30 PRINT "TOTAL: 6.08":REM SO THE TOTAL CHANGES TOO
15
```

The first two lines replace lines 20 and 30; the bare `15` deletes the divider. Check with `LIST`, then try `LIST 10-20` and `RUN 20`, and **predict** what each shows first.

## Lesson 2.4 — Fixing a line on the screen

**Goal:** Fix a mistake without retyping the whole line.

**Picture:** You might think of the C64's screen as a web form: you type in a box, then press Submit. It is, with one twist. The *whole screen* is the form, and every line on it has its own invisible Submit button. RETURN submits whichever line the cursor is on, not just the one you typed last.

**Try it.** Type this program, mistake included:

```
NEW
10 PRINT "TODAY'S TARGET:"
20 PRITN "500 POINTS"
30 PRINT "LET'S GO"
RUN
```

The C64 prints the first line, then stops with `?SYNTAX  ERROR IN 20`. Helpfully, it tells you which line has the problem. (Yes, the C64 really does print two spaces before the word ERROR.)

**Why it works.** `PRITN` isn't a word the C64 knows: the last two letters are swapped. You could fix it by retyping all of line 20. But there's a faster way, because the C64 lets you edit anything on the screen:

1. Type `LIST` so line 20 is on the screen.
2. Use the **arrow keys** to move the cursor up to line 20, and right until it's on the `T` of `PRITN`.
3. Type `NT`. Each letter you type replaces the one under the cursor, so `TN` becomes `NT`, and the line reads `20 PRINT "500 POINTS"`.
4. Press RETURN while the cursor is anywhere on that line. That's the line's Submit button.

When you press RETURN, the C64 reads the whole line from the screen and stores it, exactly as if you had typed it fresh. `LIST` and `RUN` to check.

**Making room.** Typing over only replaces letters. When a letter is *missing*, you need room for it. Put the cursor where the missing letter belongs and press SHIFT + INST/DEL. That's **INSERT**: everything from the cursor onward slides one place to the right, leaving a space. Insert works like the text editing you're used to on a PC or phone; the C64's habit of typing over is the unusual one. Type the missing letter into the gap, then press RETURN. On a PC keyboard, use the **Insert** key, or **Shift + Backspace**.

For example, if line 20 said `20 PRIT "500 POINTS"`, you'd put the cursor on the `T`, press INSERT once, and type `N`.

::: good-to-know
On the course site's C64 page, holding **Shift** and clicking on the C64 screen moves the cursor straight to where you clicked, instead of using the arrow keys.
:::

::: good-to-know
To clear the screen, hold SHIFT and press **CLR/HOME**. On a PC keyboard, that's **Shift + Home**. (On many laptops, Home is **Fn + Left Arrow**, so it's Shift + Fn + Left Arrow. The course site's C64 page also has a Clear screen button right under the screen.) CLR/HOME without SHIFT just moves the cursor to the top left corner, without erasing anything.

Clearing the screen never touches your program: type `LIST` and it's all still there. (If you've used other versions of BASIC, you might reach for `CLS`. The C64 doesn't have it.)
:::

::: good-to-know
Here's how C64 programmers clear the screen from *inside* a program. Type a line up to the opening quote, then press SHIFT + CLR/HOME:

```
10 PRINT "{clr}ROUND 1"
```

Inside quotes, SHIFT + CLR/HOME doesn't clear anything. Instead, it types the clear-screen code into your text, and the C64 shows it as a **reversed heart**. When the program runs, PRINT sends that code, the screen clears, and then ROUND 1 appears. This book writes the reversed heart as `{clr}`, because a heart is hard to print on paper.
:::

::: good-to-know
`PRINT` writes over whatever is already on the screen, one character at a time, and never erases the rest of the row. Print READY on top of READY! and you'll see READY! because the "!" was never touched. To get rid of old text, clear the screen first, or print spaces over it: spaces inside quotes really do overwrite. There's no code that clears just one line.
:::

::: good-to-know
Many C64 programmers give the control codes they use a name at the top of the program, so the rest of it reads clearly:

```
10 CS$="{clr}"
20 PRINT CS$;"LEVEL 1"
```

Others type the code straight into the quotes every time, and with practice they recognize the reversed heart on sight. Both work; a named code is easier to read later.
:::

::: good-to-know
A program line can fill two rows of the screen, but keep it **shorter than 80 characters**. When you type the 80th character, the cursor jumps down to a fresh row, and pressing RETURN then enters that empty row instead of your line, so your line is never stored. Long lines are also hard to read, so this book keeps them short.
:::

**Type it in, mistakes and all.** This program has two mistakes on purpose. Type it exactly as shown, then fix both with the screen editor, without retyping a whole line:

```
NEW
10 REM ===== 2.4 PAYDAY =====
20 PRNT "PAYDAY!":REM A MISSING LETTER: USE INSERT
30 PRINT "HOURS WORKED: 20":REM IT WAS REALLY 24
40 PRINT "SAVE SOME OF IT!":REM THIS ONE IS FINE
```

`RUN` it: the C64 stops with `?SYNTAX  ERROR IN 20`. Fix line 20 with **Insert**, and change the 20 hours in line 30 to 24 by typing over it. Press RETURN on each fixed line, then `RUN` again.

## Lesson 2.5 — Organize it: plan, then number

**Goal:** Start every program on paper, not on the keyboard.

A program is a list of steps in order. Before you type, write the steps in your notebook in plain words, one per line, the way you'd write a recipe. Then give each step a line number, counting by tens.

| Step in plain words | Line |
| --- | --- |
| Show a title | 10 |
| Show today's goal | 20 |
| Show a cheer for reaching it | 30 |

Now the typing is just copying, and the thinking is already done.

**Notebook rule 2:** Plan the steps on paper first, in order. Number the lines by tens, so there's always room to add a step later.

## Exercises

1. **Predict the order.** Type `NEW`, then these lines in this order: `30 PRINT "BLUE"`, `10 PRINT "RED"`, `40 PRINT "VIOLET"`, `20 PRINT "GREEN"`. Before typing `LIST` and `RUN`, write down what each will show.
2. **Fix it two ways.** Type the TODAY'S TARGET program from Lesson 2.4. Fix line 20 once by retyping the whole line, then break it again and fix it with the screen editor. Which way was faster?
3. **Build it.** Plan a short screen on paper: a "game over" screen (a title, your final score, and a message) or a payday summary (a title, the pay, and how much you'll save), one item per line, using variables from your variable dictionary. Number the lines by tens, type it, and run it. Then add a new line between the score and the message *without* retyping anything else.
4. **Comment it.** Type this program, run it, then add a `:REM` comment to the end of every line saying what it's for, in your own words. Use the screen editor: `LIST` it, move the cursor to the end of a line, type the comment, and press RETURN.

    ```
    10 PRINT "WEEK 1"
    20 PRINT "PAY: 300"
    30 PRINT "SAVED: 60"
    40 PRINT
    50 PRINT "WELL DONE!"
    ```

## Quiz

1. You type `20 PRINT "SAVED"` and press RETURN. What happens? (a) SAVED appears (b) The line is stored and nothing is printed (c) `?SYNTAX  ERROR` (d) The program runs. **Answer: b**
2. You type lines 60, then 30, then 50. What does `LIST` show first? (a) Line 60 (b) Line 50 (c) Whichever you typed last (d) Line 30. **Answer: d**
3. What does typing `30` by itself and pressing RETURN do? (a) Removes line 30 (b) Runs line 30 (c) Lists line 30 (d) Nothing. **Answer: a**
4. Why number lines 10, 20, 30 instead of 1, 2, 3? (a) It runs faster (b) The C64 requires it (c) It leaves room to add lines in between (d) It saves memory. **Answer: c**
5. Which command shows only lines 20 through 40? (a) `LIST 20-40` (b) `RUN 20` (c) `LIST 40` (d) `LIST -20`. **Answer: a**
