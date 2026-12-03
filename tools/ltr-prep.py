#!/usr/bin/env python3
"""Mark declarations rtlcss must NOT flip, before it runs.

Latin-only labels drawn letter by letter (SCENE 01 · TAKE 02, REC, stamps)
must stay left-to-right in the English layout too, otherwise their letter
spans come out reversed.  Usage: ltr-prep.py <in.css> <out.css>
"""
import re, sys
KEEP_LTR = ('hero__scene-label', 'hero__rec', 'project-card__scene-label', 'project-card__rec', 'project-card__stamp', 'cta__wordmark-title')
css = open(sys.argv[1], encoding='utf-8').read()
def fix_rule(m):
    selector, body = m.group(1), m.group(2)
    if any(k in selector for k in KEEP_LTR):
        body = re.sub(r'(?<![-\w])direction\s*:\s*ltr', '/*rtl:ignore*/direction:ltr', body)
    return selector + '{' + body + '}'
css = re.sub(r'([^{}]+)\{([^{}]*)\}', fix_rule, css)
open(sys.argv[2], 'w', encoding='utf-8').write(css)
