# -*- coding: utf-8 -*-
"""Bangun paket ZIP siap-upload (WordPress → Plugins/Themes → Add New → Upload) ke folder dist/.

Pakai:  python scripts/build_zips.py
Hasil:  dist/easykitas-theme.zip, easykitas-core.zip, easykitas-seo.zip, easykitas-autoupdate.zip
        dist/easykitas-all-in-one.zip  (struktur wp-content/ untuk diunggah via File Manager/FTP)
"""
import os, zipfile

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..'))
WPC = os.path.join(ROOT, 'wp-content')
DIST = os.path.join(ROOT, 'dist')
os.makedirs(DIST, exist_ok=True)

PACKS = {
    'easykitas-theme.zip': ('themes', 'easykitas'),
    'easykitas-core.zip': ('plugins', 'easykitas-core'),
    'easykitas-seo.zip': ('plugins', 'easykitas-seo'),
    'easykitas-autoupdate.zip': ('plugins', 'easykitas-autoupdate'),
}


def add_dir(z, src, arc_root):
    for d, _, fs in os.walk(src):
        for f in sorted(fs):
            if f.endswith(('.pyc', '.DS_Store')):
                continue
            full = os.path.join(d, f)
            rel = os.path.relpath(full, src).replace(os.sep, '/')
            z.write(full, arc_root + '/' + rel)


for name, (kind, slug) in PACKS.items():
    out = os.path.join(DIST, name)
    with zipfile.ZipFile(out, 'w', zipfile.ZIP_DEFLATED) as z:
        add_dir(z, os.path.join(WPC, kind, slug), slug)
    print('%-28s %6d KB' % (name, os.path.getsize(out) // 1024))

out = os.path.join(DIST, 'easykitas-all-in-one.zip')
with zipfile.ZipFile(out, 'w', zipfile.ZIP_DEFLATED) as z:
    for kind, slug in PACKS.values():
        add_dir(z, os.path.join(WPC, kind, slug), 'wp-content/%s/%s' % (kind, slug))
print('%-28s %6d KB' % ('easykitas-all-in-one.zip', os.path.getsize(out) // 1024))


# Installer sekali-klik: 1 plugin berisi keempat ZIP di bundle/.
inst = os.path.join(ROOT, 'installer', 'easykitas-installer')
out = os.path.join(DIST, 'easykitas-installer.zip')
with zipfile.ZipFile(out, 'w', zipfile.ZIP_DEFLATED) as z:
    z.write(os.path.join(inst, 'easykitas-installer.php'), 'easykitas-installer/easykitas-installer.php')
    for name in PACKS:
        z.write(os.path.join(DIST, name), 'easykitas-installer/bundle/' + name)
print('%-28s %6d KB  <- UPLOAD INI SAJA' % ('easykitas-installer.zip', os.path.getsize(out) // 1024))
