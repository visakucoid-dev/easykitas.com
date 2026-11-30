# -*- coding: utf-8 -*-
"""Pemeriksa sintaks PHP ringan (tanpa PHP): kutip, komentar, kurung () [] {}, tag <?php ?>.
Bukan pengganti `php -l`, tapi menangkap salah ketik umum.
Pakai:  python scripts/php_lint_lite.py <folder>
"""
import sys, os

BS = chr(92)  # backslash


def check(path):
    s = open(path, encoding='utf-8').read()
    errs = []
    i = 0
    n = len(s)
    line = 1
    stack = []
    in_php = False
    pairs = {')': '(', ']': '[', '}': '{'}
    while i < n:
        if not in_php:
            j = s.find('<?php', i)
            k = s.find('<?=', i)
            cands = [x for x in (j, k) if x != -1]
            if not cands:
                break
            nxt = min(cands)
            line += s.count('\n', i, nxt)
            i = nxt + (5 if s.startswith('<?php', nxt) else 3)
            in_php = True
            continue
        c = s[i]
        if c == '\n':
            line += 1
            i += 1
            continue
        if s.startswith('?>', i):
            in_php = False
            i += 2
            continue
        if c in ('"', "'"):
            q = c
            start = line
            i += 1
            while i < n and s[i] != q:
                if s[i] == BS:
                    i += 1
                if i < n and s[i] == '\n':
                    line += 1
                i += 1
            if i >= n:
                errs.append('%s:%d: unterminated string' % (path, start))
                break
            i += 1
            continue
        if s.startswith('//', i) or (c == '#' and not s.startswith('#[', i)):
            while i < n and s[i] != '\n' and not s.startswith('?>', i):
                i += 1
            continue
        if s.startswith('/*', i):
            e = s.find('*/', i + 2)
            if e == -1:
                errs.append('%s:%d: unterminated comment' % (path, line))
                break
            line += s.count('\n', i, e)
            i = e + 2
            continue
        if c in '([{':
            stack.append((c, line))
        elif c in ')]}':
            if not stack or stack[-1][0] != pairs[c]:
                errs.append('%s:%d: unexpected %r (open: %r)' % (path, line, c, stack[-1] if stack else None))
                if stack:
                    stack.pop()
            else:
                stack.pop()
        i += 1
    for ch, ln in stack:
        errs.append('%s:%d: unclosed %r' % (path, ln, ch))
    return errs


root = sys.argv[1] if len(sys.argv) > 1 else '.'
bad = 0
files = 0
for d, _, fs in os.walk(root):
    for f in fs:
        if f.endswith('.php'):
            files += 1
            for e in check(os.path.join(d, f)):
                print(e)
                bad += 1
print('%d PHP files checked, %d problem(s)' % (files, bad))
sys.exit(1 if bad else 0)
