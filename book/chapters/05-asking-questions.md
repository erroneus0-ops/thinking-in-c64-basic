<!-- status: testing -->
# Chapter 5: Asking Questions

So far, your programs have done all the talking. In this chapter they start asking: for a name, a number, a choice, a single keypress. A program that asks questions can be different every time it runs. It can also be given answers it doesn't expect, so the chapter ends with you trying to break one on purpose.

## Lesson 5.1 — Asking with INPUT

**Goal:** Make a program ask a question and keep the answer in a box.

**Picture:** A form with one blank to fill in. The program shows the question, waits while you type, and puts your answer in a box when you press RETURN.

**Try it:**

```
NEW
10 INPUT "HOW MANY GEMS";G
20 PRINT "YOU HAVE";G;"GEMS"
RUN
```

The program shows `HOW MANY GEMS?` and waits, with the cursor blinking. Type `12` and press RETURN: `YOU HAVE 12 GEMS`.

Three rules make `INPUT` work:

- **A semicolon goes between the question and the box.** `INPUT "HOW MANY GEMS",G`, with a comma, is a `?SYNTAX  ERROR`.
- **`INPUT` adds its own question mark and space.** So leave the question mark out of your prompt. Try `10 INPUT "NAME?";N$` and you'll see `NAME??`.
- **`INPUT` only works inside a program.** Typed by itself, without a line number, it gives `?ILLEGAL DIRECT  ERROR`. (*Direct* means "right now," the first kind of instruction from Chapter 2.)

## Lesson 5.2 — Words or numbers

**Goal:** Choose the right kind of box for the answer, and see what happens when someone types the wrong kind.

**Picture:** A slot that only fits one shape. A number box only takes numbers; a `$` box takes anything.

**Predict, then try.** Run the gems program again, and this time type `LOTS` instead of a number.

**Why it happens.** The C64 answers `?REDO FROM START` and asks the same question again. Letters can't go into a number box, so it refuses them politely and gives you another chance. Type `12` this time, and the program carries on as if nothing happened.

A `$` box accepts anything, digits included:

```
NEW
10 INPUT "YOUR HERO'S NAME";N$
20 PRINT "WELCOME, ";N$;"!"
RUN
```

**Organize it.** Pick the box by what you'll *do* with the answer. If you'll do arithmetic with it, use a number box. If you'll only show it or join it to other text, use a `$` box.

## Lesson 5.3 — More than one answer

**Goal:** Ask for two answers at once, and know the comma trap.

**Try it:**

```
NEW
10 INPUT "TWO SCORES";A,B
20 PRINT "TOTAL:";A+B
RUN
```

Type `3,4` and press RETURN: ` 7`. One `INPUT` can fill several boxes, with commas between them, both in the program and in your answer.

**Predict:** what happens if you type only `3` and press RETURN?

**Why it happens.** The C64 shows `??` and waits: it still needs the second answer. Type `4`, and it carries on. And if you type too many, like `3,4,5`, it uses the first two and says `?EXTRA IGNORED`.

**The comma trap.** Because commas separate answers, a comma *inside* an answer cuts it short. Ask for a name, type `SMITH, JO`, and the box gets just `SMITH`, with `?EXTRA IGNORED`. When you write a question, think about whether someone might type a comma in their answer.

## Lesson 5.4 — One key at a time

**Goal:** Read a single key the moment it's pressed, without waiting for RETURN.

**Picture:** A game controller. A game doesn't ask you to type a word and press RETURN; it notices the key you press, right away.

`GET` reads one key into a `$` box, if one has been pressed. If no key has been pressed, the box gets an **empty string**: no characters at all. Like `INPUT`, `GET` only works inside a program.

`GET` doesn't wait, so to wait for a key, programs use this standard line:

```
NEW
10 PRINT "PRESS ANY KEY"
20 GET K$:IF K$="" THEN 20
30 PRINT "GAME ON! YOU PRESSED ";K$
RUN
```

**How line 20 works:** `GET K$` looks for a key. Then `IF K$="" THEN 20` means: *if the box is still empty, go back to line 20 and look again.* The program circles on line 20 until a key arrives, then carries on to line 30. You'll learn `IF` properly in Chapter 7; for now, line 20 is a ready-made pattern you can copy into any program that needs to wait.

## Lesson 5.5 — Organize it: break it!

**Goal:** Test a program the way a real user would, by trying to break it.

Here's a program that shares coins fairly among friends:

```
NEW
10 INPUT "COINS";C
20 INPUT "FRIENDS";F
30 PRINT "EACH GETS";INT(C/F)
40 PRINT "LEAVING";C-INT(C/F)*F;"ON THE TABLE"
RUN
```

**Why line 40?** Remember dividing with a remainder in school? 100 ÷ 3 is 33, remainder 1. If the program only shares out the 33s, that last coin just disappears, and someone will put it in their pocket! Line 40 works out what's left: `INT(C/F)*F` is how many coins were handed out (33 each, times 3 friends, is 99), and taking that away from all the coins (100 − 99) leaves 1.

**The testing list.** Testers don't just poke at a program. They work through a list, and for each test they write down what *should* happen **before** they run it. Copy this list into your notebook, work out each answer yourself, then run the program for each test and compare:

| Test | Coins | Friends | Should say |
| --- | --- | --- | --- |
| 1 | 100 | 3 | `EACH GETS 33` and `LEAVING 1 ON THE TABLE` |
| 2 | 1000 | 15 | `EACH GETS 66` and `LEAVING 10 ON THE TABLE` |
| 3 | 200 | 0 | ? |
| 4 | 101 | 2 | `EACH GETS 50` and `LEAVING 1 ON THE TABLE` |
| 5 | 101 | −2 | ? |
| 6 | −101 | −2 | ? |

Here's what each test is for:

- **Test 1, an ordinary case.** Check it by hand: 3 friends × 33 = 99 coins handed out, 1 left. The program agrees, so the test **passes**.
- **Test 2, bigger numbers.** Same check: 15 × 66 = 990, so 10 are left. Big numbers catch mistakes that small ones can hide.
- **Test 3, an impossible case.** You can't share coins among nobody, so what *should* happen? Certainly not this: `EACH GETS`, then `?DIVISION BY ZERO  ERROR IN 30`. Even though the answer was silly, a crash is a **failed** test: the program should have said something sensible instead. That goes in your bug list.
- **Test 4, an odd number.** 101 coins between 2 friends is 50 each with 1 left. This test checks line 40 itself, the line most likely to have a mistake in it.
- **Test 5, a negative number of friends.** Nobody can have −2 friends, so the right answer is "that makes no sense". The program says `EACH GETS-51` and `LEAVING-1 ON THE TABLE`: everyone *owes* coins, and the table is short one. That's worse than a crash, because nothing warns you. (Why −51 and not −50? 101 ÷ −2 is −50.5, and `INT` always rounds *down*, toward the smaller number, just as Lesson 3.3 showed.) **Failed.**
- **Test 6, two negatives.** `EACH GETS 50` looks perfectly sensible: the two minus signs cancel out in the division. But the next line says `LEAVING-1 ON THE TABLE`. A test that half-passes is the most dangerous kind, because a quick glance at the first line would have called it working. Always check *every* line of the result. **Failed.**

So the score is 3 passes and 3 failures: one crash (test 3) and two wrong answers (tests 5 and 6). You can fix all three right now.

**Fix it.** Add two lines. They're two different *kinds* of fix:

```
25 C=ABS(C):F=ABS(F)
27 IF F=0 THEN PRINT "THERE MUST BE AT LEAST ONE FRIEND":GOTO 20
```

- **Line 25 corrects the answer.** `ABS` is a function that gives a number without its minus sign: `ABS(-2)` is 2, and `ABS(2)` is 2 too. Now −2 friends become 2, and tests 5 and 6 give `EACH GETS 50` and `LEAVING 1 ON THE TABLE`. But ask yourself: is turning −2 friends into 2 a *fix*, or a *guess*? If someone typed the minus sign by accident, it's a fix. If something else went wrong, it hides the mistake. Choosing is part of the programmer's job.
- **Line 27 refuses the answer.** With zero friends it says so, then jumps back to line 20 to ask again. It's the same `IF` pattern you met in Lesson 5.4; Chapter 7 explains exactly how `IF` works.

::: good-to-know
Why did test 3 print `EACH GETS` before crashing? Because `PRINT` works one item at a time (Lesson 3.2): `"EACH GETS"` was printed before `INT(C/F)` was worked out. Join the pieces with `+` instead, and they become a single item:

```
30 PRINT "EACH GETS"+STR$(INT(C/F))
```

With ordinary numbers it looks exactly the same. But with zero friends, *nothing* is printed, only the error, because the whole line has to be worked out before any of it appears. So `+` makes a line **all or nothing**, while `;` shows you how far BASIC got before it failed, which helps when you're hunting a bug.
:::

**Then test everything again.** Run all six tests, not just the three that failed. All six pass now. Rerunning every test after a fix is called **regression testing**, and it's how programmers make sure a fix didn't break something that already worked.

**Your turn: break it.** The list above is just the start. Invent tests it doesn't cover, and try every kind of answer you can think of: half a friend, a huge number of coins, more friends than coins. Some answers make the C64 stop with an error; others are worse, because the program carries on happily and gives an answer that makes no sense. Add every new test to your list, with what should have happened.

**Organize it.** Keep your **testing list** and a **bug list** in your notebook: for each break, write what you typed, what happened, and what *should* have happened. Programmers call this **testing**, and the best testers are the ones who try to break things on purpose. In Chapter 7 you'll learn how a program can check its answers before using them, and your bug list becomes a to-do list.

**Notebook rule 5:** Before you call a program finished, try to break it. Write down every break you find.

::: good-to-know
**Coming soon: never trust an answer.** People can type anything: 0 friends, 9999 friends, a comma in the middle of a name. `INPUT` only checks that a number *looks* like a number, so every program that asks a person a question can be broken by the answer. The fix is a habit programmers use everywhere, from the C64 to modern websites: take the answer as text, check it, and only accept it once it makes sense. You'll learn to do that in Chapter 7, once your programs can make decisions.
:::

## Exercises

1. **Predict, then run.** Without running it, predict exactly what the screen shows for `10 INPUT "LEVEL?";L`. Run it to check, then fix the program so the question looks right.
2. **Replicate the run.** Here's a screen from a program, with the user's answers typed after the question marks:

    ```{.output}
    WHAT'S YOUR NAME? NOVA
    HOW OLD ARE YOU? 20
    HELLO NOVA! IN 10 YEARS YOU'LL BE 30.
    ```

    Write a program that produces exactly this, for any name and age. Check the spacing in the last line carefully. Save your program to a slot.
3. **Press any key.** Write a title-screen program: it clears the screen, shows your game's name and `PRESS ANY KEY`, waits for a key, then shows `GAME ON!`. Save it to a slot.

## Quiz

1. Which line asks for a name correctly? (a) `INPUT "NAME",N$` (b) `INPUT N$;"NAME"` (c) `INPUT "NAME";N$` (d) `INPUT "NAME"+N$`. **Answer: c**
2. A program runs `INPUT "LEVEL";L` and you type `BLUE`. What happens? (a) `?REDO FROM START`, and the question is asked again (b) L becomes 0 (c) The program stops (d) L becomes BLUE. **Answer: a**
3. What does `INPUT "READY?";A$` show on the screen? (a) `READY?` (b) `?READY` (c) `READY` (d) `READY??`. **Answer: d**
4. `GET K$` runs when no key has been pressed. What is in K$? (a) A space (b) An empty string (c) `0` (d) An error happens. **Answer: b**
5. A program asks `INPUT "TWO SCORES";A,B` and you type `3,4,5`. What happens? (a) The program stops with an error (b) The question is asked again (c) A is 345 (d) `?EXTRA IGNORED`, and A is 3 and B is 4. **Answer: d**
