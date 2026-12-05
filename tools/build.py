"""Build the book from book/chapters/*.md into HTML and PDF.

Usage:
    python tools/build.py              editor's edition (answers shown)
    python tools/build.py --student    student's edition (answers removed)
    python tools/build.py --student --pages   student's edition into docs/ for GitHub Pages

Output goes to build/. Needs: pip install pypandoc_binary weasyprint
"""
import argparse, datetime, hashlib, json, pathlib, re
import pypandoc

ROOT = pathlib.Path(__file__).resolve().parent.parent
TITLE = "Thinking in C64 BASIC"

def plain(md):
    """Markdown inline text to plain text for the course site."""
    md = re.sub(r"\*\*(.+?)\*\*", r"\1", md)
    md = re.sub(r"`([^`]*)`", r"\1", md)
    return md.strip()

# Structure markers per language: the book's headings and answer lines, as written in each edition.
MARK = {
    "en": {"chapter": r"^# Chapter (\d+): (.+)$", "lesson": r"^## Lesson (\d+\.\d+) — (.+)$", "exercises": "## Exercises",
           "quiz": "## Quiz", "answer": r"\*\*Answer: ([a-d])\*\*", "program": r"\bslot\b|lines by tens",
           "before": "Before you begin", "practice": "Free practice", "ex_title": "Chapter {c}, exercise {e}",
           "ex_title0": "Before you begin, exercise {e}"},
    "ja": {"chapter": r"^# 第(\d+)章：(.+)$", "lesson": r"^## レッスン (\d+\.\d+) — (.+)$", "exercises": "## 練習問題",
           "quiz": "## クイズ", "answer": r"\*\*答え: ([a-d])\*\*", "program": r"スロット|10おき",
           "before": "はじめに", "practice": "自由練習", "ex_title": "第{c}章 練習{e}", "ex_title0": "はじめに 練習{e}"},
}

def extract_content(chapters, lang="en"):
    """Pull lessons, exercises and quizzes out of the chapter files for the course site.
    Writes site/content.json (the server grades quizzes from it; answers never go to the page)."""
    out = []
    for path in chapters:
        if path.stem.startswith("9"):   # appendices: reference pages, no lessons or quizzes
            continue
        text = path.read_text(encoding="utf-8")
        if chapter_status(text) == "coming":   # a preview: nothing to do in the workbook yet
            continue
        M = MARK[lang]
        m = re.search(M["chapter"], text, re.M)
        if m:
            n, title = int(m.group(1)), m.group(2).strip()
            lessons = [{"id": a, "title": b.strip()} for a, b in re.findall(M["lesson"], text, re.M)]
        else:  # opening pages: one "lesson" per file, as chapter 0
            n, title = 0, M["before"]
            h = re.search(r"^# (.+)$", text, re.M)
            lessons = [{"id": path.stem, "title": h.group(1).strip()}] if h else []
        ch = next((c for c in out if c["n"] == n), None)
        if not ch:
            ch = {"n": n, "title": title, "status": chapter_status(text), "lessons": [], "exercises": [], "quiz": []}
            out.append(ch)
        ch["lessons"] += lessons
        ex = re.search("^" + M["exercises"] + r"\n(.*?)(?=^## |\Z)", text, re.M | re.S)
        if ex:
            for num, body in re.findall(r"^(\d+)\. (.+?)(?=^\d+\. |\Z)", ex.group(1), re.M | re.S):
                t = re.match(r"\*\*(.+?)\*\*\s*(.*)", body.strip(), re.S)
                title = plain(t.group(1)).rstrip(".。") if t else ""
                ex_text = plain(t.group(2) if t else body)   # not `text`: that's the whole chapter
                # The id carries a fingerprint of the wording: rewrite an exercise and it starts
                # fresh on the course site, instead of showing answers to a different question.
                fp = hashlib.sha1((title + "|" + ex_text).encode("utf-8")).hexdigest()[:6]
                # Exercises that ask for a program get a save-slot check on the workbook page.
                program = bool(re.search(M["program"], ex_text, re.I))
                ch["exercises"].append({"n": int(num), "id": f"ex{num}-{fp}", "title": title, "text": ex_text,
                                        "program": program, "slot_id": f"ch{n:02d}-ex{num}"})
        # Questions from the editor to the beta tester: shown in the workbook only, never in the book.
        bq = re.search(r"^## Beta tester questions\n(.*?)(?=^## |\Z)", text, re.M | re.S)
        ch.setdefault("questions", [])
        if bq:
            for num, body in re.findall(r"^(\d+)\. (.+?)(?=^\d+\. |\Z)", bq.group(1), re.M | re.S):
                q_text = plain(body.strip())
                fp = hashlib.sha1(q_text.encode("utf-8")).hexdigest()[:6]
                ch["questions"].append({"n": int(num), "id": f"ask:{num}-{fp}", "text": q_text})
        qz = re.search("^" + M["quiz"] + r"\n(.*?)(?=^## |\Z)", text, re.M | re.S)
        if qz:
            for num, body in re.findall(r"^(\d+)\. (.+?)(?=^\d+\. |\Z)", qz.group(1), re.M | re.S):
                ans = re.search(M["answer"], body)
                body = re.sub(r"\s*" + M["answer"].replace("([a-d])", "[a-d]"), "", body).strip()
                parts = re.split(r"\s*\(([a-d])\)\s*", body)
                question, opts = parts[0], parts[1:]
                options = [{"letter": opts[i], "text": plain(opts[i + 1]).rstrip(".")} for i in range(0, len(opts), 2)]
                ch["quiz"].append({"n": int(num), "question": plain(question), "options": options,
                                   "answer": ans.group(1) if ans else None})
    tail = "" if lang == "en" else f"-{lang}"
    (ROOT / "site" / f"content{tail}.json").write_text(json.dumps(out, indent=1, ensure_ascii=False), encoding="utf-8")
    print("wrote", ROOT / "site" / f"content{tail}.json")
    # The C64 page's exercise picker: free practice, then every exercise from Chapter 2 on
    # (Chapter 1 works in direct mode, so it has no programs to submit).
    picker = [{"id": "practice", "title": M["practice"]}] + [
        {"id": f"ch{c['n']:02d}-ex{e['n']}",
         "title": (M["ex_title0"] if c["n"] == 0 else M["ex_title"]).format(c=c["n"], e=e["n"]) + f": {e['title']}"}
        for c in out for e in c["exercises"] if c["n"] >= 2 or e.get("program")]
    (ROOT / "site" / f"exercises{tail}.json").write_text(json.dumps(picker, indent=1, ensure_ascii=False), encoding="utf-8")
    if lang == "en":
        write_whats_new()

def write_whats_new():
    """book/whats-new.md -> site/whats-new.json: dated entries for the course site's What's new page."""
    src = ROOT / "book" / "whats-new.md"
    if not src.exists():
        return
    entries, date = [], None
    for line in src.read_text(encoding="utf-8").splitlines():
        m = re.match(r"^## (\d{4}-\d{2}-\d{2})", line)
        if m:
            date = m.group(1); continue
        if date and line.startswith("- "):
            html = pypandoc.convert_text(line[2:], "html5", format="markdown").strip()
            html = re.sub(r"^<p>(.*)</p>$", r"\1", html, flags=re.S)
            entries.append({"date": date, "html": html})
    (ROOT / "site" / "whats-new.json").write_text(json.dumps(entries, indent=1, ensure_ascii=False), encoding="utf-8")

def chapter_status(text):
    """A chapter's status, from the marker on its first line: <!-- status: final --> or testing.
    A chapter without a marker counts as in testing; other pages without one count as final."""
    m = re.search(r"<!--\s*status:\s*(\w+)\s*-->", text)
    if m:
        return m.group(1).lower()
    return "testing" if re.search(r"^# Chapter \d+", text, re.M) else "final"

def without_tester_questions(text):
    """The beta tester questions live in the chapter file but belong to the workbook, not the book."""
    return re.sub(r"^## Beta tester questions\n.*?(?=^## |\Z)", "", text, flags=re.M | re.S)

def with_testing_theme(text):
    """Chapters in testing get an "In testing" badge on their title (shown in the contents too),
    a banner under the title, and a section the template styles in the testing colors."""
    if chapter_status(text) == "coming":
        return with_coming_theme(text)
    if chapter_status(text) != "testing":
        return text
    # Keep the heading's link anchor the same as it will be once the chapter is final.
    def badge(m):
        slug = re.sub(r"\s+", "-", re.sub(r"[^\w\s-]", "", m.group(1).lower()).strip())
        return f"{m.group(0)} [In testing]{{.badge}} {{#{slug} .testing-chapter}}"
    text = re.sub(r"^# (Chapter \d+: .+)$", badge, text, count=1, flags=re.M)
    text = re.sub(r"^(# Chapter \d+: .+\n)", r"\1\n::: testing-banner\nIt's still being tried out, and it may change based on your feedback. "
                  r"Tell us what works and what doesn't in your notes.\n:::\n", text, count=1, flags=re.M)
    return text   # the amber border is drawn around the finished chapter by wrap_testing_chapters()

def with_coming_theme(text):
    """A chapter still being written: a "Coming soon" badge, a banner saying there's nothing to do
    yet, and grey styling. It stays out of the workbook (extract_content skips it)."""
    def badge(m):
        slug = re.sub(r"\s+", "-", re.sub(r"[^\w\s-]", "", m.group(1).lower()).strip())
        return f"{m.group(0)} [Coming soon]{{.badge .soon}} {{#{slug} .coming-chapter}}"
    text = re.sub(r"^# (Chapter \d+: .+)$", badge, text, count=1, flags=re.M)
    text = re.sub(r"^(# Chapter \d+: .+\n)", r"\1\n::: coming-banner\nThis chapter is still being written. Here's a preview of "
                  r"what's coming. There's nothing to do here yet: no exercises, no quiz, and nothing to type.\n:::\n", text, count=1, flags=re.M)
    return text

def wrap_testing_chapters(html):
    """Wrap each testing chapter, from its title to the next top-level heading, in a div the template
    draws in amber. Done on the finished HTML: wrapping the Markdown would hide the chapter's
    headings from the table of contents."""
    out, pos = [], 0
    for m in re.finditer(r'<h1 [^>]*class="(testing|coming)-chapter"[^>]*>', html):
        nxt = html.find("<h1 ", m.end())
        end = nxt if nxt != -1 else html.find("</main>", m.end())
        if end == -1: end = len(html)
        out += [html[pos:m.start()], f'<div class="{m.group(1)}">', html[m.start():end], "</div>\n"]
        pos = end
    return "".join(out) + html[pos:]

KANJI = re.compile(r"[\u3400-\u9fff\u3005]")
def _hira(t):   # katakana -> hiragana, for matching readings
    return "".join(chr(ord(c) - 0x60) if "\u30a1" <= c <= "\u30f6" else c for c in t)

# Readings the analyzer gets wrong in this book's context: a kanji run -> its reading here, unless
# the kana right after it are a verb ending (行き, 行って, 行います keep the analyzer's reading).
FURIGANA_FIX = {"行": ("ぎょう", "いきくけこっか"), "弾": ("たま", "")}

def _fix(run, after, reading):
    if run in FURIGANA_FIX:
        fixed, verb = FURIGANA_FIX[run]
        if not (after and after[0] in verb):
            return fixed
    return reading

def _ruby(orig, reading):
    """Ruby for one word: readings only over the kanji runs, kana left plain (読み直し -> 読(よ)み直(なお)し)."""
    runs = re.findall(r"[\u3400-\u9fff\u3005]+|[^\u3400-\u9fff\u3005]+", orig)
    pattern = "".join("(.+?)" if KANJI.match(r) else re.escape(_hira(r)) for r in runs)
    m = re.fullmatch(pattern, reading)
    if not m:
        return f"<ruby>{orig}<rt>{_fix(orig, '', reading)}</rt></ruby>"
    out, g = [], iter(m.groups())
    for i, r in enumerate(runs):
        after = runs[i + 1] if i + 1 < len(runs) else ""
        out.append(f"<ruby>{r}<rt>{_fix(r, after, next(g))}</rt></ruby>" if KANJI.match(r) else r)
    return "".join(out)

def add_furigana(html):
    """Readings over every kanji word in the page text (never inside code, titles or tags). The
    template hides them unless the reader turns furigana on."""
    import pykakasi
    kk = pykakasi.kakasi()
    parts = re.split(r"(<[^>]+>)", html)
    skip, out = 0, []
    for part in parts:
        if part.startswith("<"):
            tag = re.match(r"</?(\w+)", part)
            if tag and tag.group(1).lower() in ("pre", "code", "script", "style", "title", "rt", "ruby", "head"):
                skip += -1 if part.startswith("</") else 1
            out.append(part)
        elif skip or not KANJI.search(part):
            out.append(part)
        else:
            pieces = []
            for chunk in re.split(r"(\s+)", part):   # the analyzer drops line breaks: convert between them
                words = kk.convert(chunk) if KANJI.search(chunk) else []
                if not words or "".join(w["orig"] for w in words) != chunk:
                    pieces.append(chunk); continue
                pieces.append("".join(_ruby(w["orig"], w["hira"]) if KANJI.search(w["orig"]) else w["orig"] for w in words))
            out.append("".join(pieces))
    return "".join(out)

def mark_return_keys(html):
    """Every line in a typed code block gets a RETURN keycap at its end (drawn by CSS, so it is
    never part of the text). Diagram blocks are left alone."""
    def mark(m):
        lines = m.group(1).split("\n")
        return "<pre><code>" + "\n".join(f'<span class="ln">{l}</span>' if l.strip() else l for l in lines) + "</code></pre>"
    return re.sub(r"<pre><code>(.*?)</code></pre>", mark, html, flags=re.S)

def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--student", action="store_true", help="remove quiz answers")
    ap.add_argument("--no-pdf", action="store_true", help="skip the PDF")
    ap.add_argument("--pages", action="store_true", help="write to docs/ for GitHub Pages")
    ap.add_argument("--lang", default="en", choices=["en", "ja"], help="ja: the Japanese edition (book/ja/ -> docs/ja/)")
    args = ap.parse_args()
    ja = args.lang == "ja"

    chapters = sorted((ROOT / "book" / ("ja/chapters" if ja else "chapters")).glob("*.md"))
    extract_content(chapters, args.lang)
    text = "\n\n".join(with_testing_theme(without_tester_questions(p.read_text(encoding="utf-8"))) for p in chapters)
    if args.student:
        text = re.sub(r"\s*" + MARK[args.lang]["answer"].replace("([a-d])", "[a-d]"), "", text)
    # Links to the reference volume work from the public book (site root) and the locked editor's page.
    text = text.replace("%REF%", "reference/" if args.pages and not ja else "../reference/")

    edition = "Beta tester’s draft" if args.student else "Editor’s draft, with answers"
    suffix = "student" if args.student else "editor"
    if ja:
        edition = "日本語版"
    out = ROOT / ("docs/ja" if ja else "docs" if args.pages else "build")
    out.mkdir(parents=True, exist_ok=True)

    html = pypandoc.convert_text(
        text, "html5", format="markdown",
        extra_args=[
            "--standalone", "--toc", "--toc-depth=2",
            f"--template={ROOT / 'tools' / 'template.html'}",
            f"--metadata=title:{'C64 BASICで考える' if ja else TITLE}",
            f"--metadata=lang:{args.lang}",
            *([f"--metadata=furigana:true"] if ja else []),
            f"--metadata=edition:{edition}",
            f"--metadata=date:{datetime.date.today():%b %d, %Y}",
            # The tour link appears only in the published HTML (the student page at the site's root,
            # and the editor's page, which is locked into docs/editor/).
            f"--metadata=tourhref:{'tour/' if args.pages and not ja else '../tour/'}",
        ],
    )
    html = mark_return_keys(html)
    html = wrap_testing_chapters(html)
    if ja:
        html = add_furigana(html)
    html_path = out / ("index.html" if args.pages or ja else f"book-{suffix}.html")
    html_path.write_text(html, encoding="utf-8")
    print("wrote", html_path)

    if not args.no_pdf:
        from weasyprint import HTML
        pdf_path = out / ("thinking-in-c64-basic-ja.pdf" if ja else "thinking-in-c64-basic.pdf" if args.pages else f"book-{suffix}.pdf")
        HTML(string=html, base_url=str(ROOT)).write_pdf(pdf_path)
        print("wrote", pdf_path)

if __name__ == "__main__":
    main()
