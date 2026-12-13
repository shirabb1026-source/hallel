#!/usr/bin/env python3
"""Finish the mirrored (left-to-right) stylesheet produced by rtlcss.

rtlcss flips left/right, margins, text-align, transforms and gradients, but it
leaves clip-path shapes alone. The diagonal section cuts are clip-paths, so
here we mirror their x coordinates too, then append ltr-extra.css.
Usage: ltr-postprocess.py <rtlcss-output.css> <ltr-extra.css> <final.css>
"""
import re, sys

def split_top(s, sep):
    out, depth, cur = [], 0, ''
    for ch in s:
        if ch == '(':
            depth += 1
        elif ch == ')':
            depth -= 1
        if depth == 0 and ((sep == ' ' and ch.isspace()) or ch == sep):
            if cur.strip() or sep != ' ':
                out.append(cur.strip())
            cur = ''
            continue
        cur += ch
    if cur.strip():
        out.append(cur.strip())
    return out

def flip_x(x):
    if x in ('0', '0%'):
        return '100%'
    if x == '100%':
        return '0'
    m = re.fullmatch(r'(-?\d*\.?\d+)%', x)
    if m:
        v = round(100 - float(m.group(1)), 4)
        return ('%g' % v) + '%'
    inner = x[5:-1] if x.startswith('calc(') and x.endswith(')') else x
    return 'calc(100% - (' + inner + '))'

def flip_polygon(args):
    pts = split_top(args, ',')
    new = []
    for p in pts:
        toks = split_top(p, ' ')
        if len(toks) == 2:
            new.append(flip_x(toks[0]) + ' ' + toks[1])
        else:
            new.append(p)
    return ','.join(new)

def flip_inset(args):
    toks = split_top(args, ' ')
    if 'round' in toks:
        i = toks.index('round'); box, rest = toks[:i], toks[i:]
    else:
        box, rest = toks, []
    if len(box) == 4:
        box = [box[0], box[3], box[2], box[1]]
    return ' '.join(box + rest)

def find_call(s, start, name):
    i = s.find(name + '(', start)
    if i < 0:
        return None
    j = i + len(name) + 1; depth = 1
    while depth:
        if s[j] == '(':
            depth += 1
        elif s[j] == ')':
            depth -= 1
        j += 1
    return i, j

def process_value(v):
    for name, fn in (('polygon', flip_polygon), ('inset', flip_inset)):
        pos = 0
        while True:
            r = find_call(v, pos, name)
            if not r:
                break
            i, j = r
            args = v[i + len(name) + 1:j - 1]
            rep = name + '(' + fn(args) + ')'
            v = v[:i] + rep + v[j:]
            pos = i + len(rep)
    return v

css = open(sys.argv[1], encoding='utf-8').read()
def repl(m):
    return m.group(1) + process_value(m.group(2))
# The HALEL wordmark is Latin, so its fill keeps sweeping left to right.
NO_FLIP = ('story__wordmark-fill',)
def rule(m):
    if any(k in m.group(1) for k in NO_FLIP):
        return m.group(0)
    return m.group(1) + '{' + re.sub(r'((?:-webkit-)?clip-path\s*:\s*)([^;}]+)', repl, m.group(2)) + '}'
css = re.sub(r'([^{}]+)\{([^{}]*)\}', rule, css)
extra = open(sys.argv[2], encoding='utf-8').read()
header = ('/* GENERATED FILE - do not edit. Mirrored copy of style.css for the English '
          '(left-to-right) pages. Rebuild with tools/build-ltr-css.sh after changing style.css. */\n')
open(sys.argv[3], 'w', encoding='utf-8').write(header + css + '\n\n' + extra + '\n')
print('wrote', sys.argv[3], len(css), 'chars')
