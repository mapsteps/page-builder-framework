"""Compare two measurement runs (see README.md).

python compare.py A B [dir] [tolerance]
  dir        only pages measured in this direction (ltr or rtl); empty for both
  tolerance  allowed position/size difference in px (default 0.5); computed values must match exactly

Prints, per page/width/direction, the elements whose box or computed values differ, plus pages whose sideways
scroll changed. Elements are matched by document index + tag/class label. SHOW=<n> sets how many per page.
"""
import collections
import json
import os
import sys

D = os.path.normpath(os.path.join(os.path.dirname(os.path.abspath(__file__)), '..', '..', '..', '..', 'uploads', 'pbf-snap'))
a, b = sys.argv[1], sys.argv[2]
dirf = sys.argv[3] if len(sys.argv) > 3 else ''
tol = float(sys.argv[4]) if len(sys.argv) > 4 else 0.5
show = int(os.environ.get('SHOW', '4'))


def load(run):
    out = {}
    for f in os.listdir(D):
        if f.startswith(run + '-') and f.endswith('.json') and f[len(run) + 1].isdigit():
            out[f[len(run) + 1:-5]] = json.load(open(os.path.join(D, f), encoding='utf-8'))
    return out


def parse(lines):
    out = {}
    for line in lines:
        parts = line.split('|', 3)
        out[parts[0] + '|' + parts[1]] = (parts[2], parts[3] if len(parts) > 3 else '')
    return out


# Same list and order as PROPS in measure.mjs.
PROPS = ['margin-top', 'margin-right', 'margin-bottom', 'margin-left',
         'padding-top', 'padding-right', 'padding-bottom', 'padding-left',
         'row-gap', 'column-gap', 'top', 'right', 'bottom', 'left',
         'font-size', 'line-height', 'letter-spacing', 'font-family', 'width', 'height']


def named(styles):
    """'v1;v2… ::before v1;v2…' -> {'margin-top': v1, …, '::before margin-top': v1, …}"""
    out = {}
    for n, seg in enumerate(styles.split(' ::')):
        prefix = ''
        if n:
            pseudo, seg = seg.split(' ', 1)
            prefix = '::' + pseudo + ' '
        out.update({prefix + p: v for p, v in zip(PROPS, seg.split(';'))})
    return out


A, B = load(a), load(b)
urls = json.load(open(os.path.join(D, 'urls.json'), encoding='utf-8'))
keys = sorted(set(A) & set(B), key=lambda k: (int(k.split('-')[0]), k))
print(f'{a}: {len(A)} pages, {b}: {len(B)} pages, compared: {len(keys)}, missing in {b}: {len(set(A) - set(B))}')
pages_diff = 0
summary = collections.Counter()
for k in keys:
    if dirf and not k.endswith(dirf):
        continue
    x, y = A[k], B[k]
    la, lb = parse(x['lines']), parse(y['lines'])
    diffs = []
    if set(la) != set(lb):
        diffs.append(f'  DOM differs: {len(set(la) ^ set(lb))} elements')
    for e in la:
        if e not in lb:
            continue
        (boxa, cssa), (boxb, cssb) = la[e], lb[e]
        va, vb = list(map(float, boxa.split(','))), list(map(float, boxb.split(',')))
        if any(abs(p - q) > tol for p, q in zip(va, vb)):
            diffs.append(f'  {e}: box {boxa} -> {boxb}')
        if cssa != cssb:
            ca, cb = named(cssa), named(cssb)
            changed = [f'{p} {ca.get(p)} -> {cb.get(p)}' for p in list(ca) + [p for p in cb if p not in ca] if ca.get(p) != cb.get(p)]
            diffs.append(f'  {e}: ' + ', '.join(changed[:4]))
    sw = (x['meta']['sw'] - x['meta']['cw'], y['meta']['sw'] - y['meta']['cw'])
    if diffs or sw[0] != sw[1]:
        pages_diff += 1
        i = int(k.split('-')[0])
        print(f'== {k} {urls[i][0]} switch={urls[i][1]!r} sideways {sw[0]} -> {sw[1]}px, {len(diffs)} diffs')
        for d in diffs[:show]:
            print(d)
        summary[k.split('-', 1)[1]] += 1
print(f'pages with differences: {pages_diff}', dict(summary))
