# -*- coding: utf-8 -*-
"""Ekspor dataset layanan (ID+EN) dari proyek riset ke JSON untuk plugin easykitas-core.

Pakai:  python scripts/export_services.py "<folder visaku.net>"
Brand "Visaku" otomatis diganti "EasyKitas"; kontak lama TIDAK ikut diekspor.
"""
import sys, os, re, json
src = sys.argv[1] if len(sys.argv) > 1 else r"C:\Users\PC\Downloads\CLAUDE Folder\visaku.net"
sys.path.insert(0, src)
import data_core as DC, data_more as DM, data_en_a as DA, data_en_b as DB

E = {}; E.update(DA.E); E.update(DB.E)
STEPS_ID = {id(DC.STEPS_STAY): "STAY", id(DM.STEPS_VISA): "VISA", id(DM.STEPS_DOC): "DOC", id(DM.STEPS_COMPANY): "COMPANY"}
STEP_SRC_ID = {"STAY": DC.STEPS_STAY, "VISA": DM.STEPS_VISA, "DOC": DM.STEPS_DOC, "COMPANY": DM.STEPS_COMPANY}

def brand(o):
    if isinstance(o, str):
        return o.replace("Visaku", "EasyKitas").replace("visaku", "easykitas")
    if isinstance(o, list):
        return [brand(x) for x in o]
    if isinstance(o, dict):
        return {k: brand(v) for k, v in o.items()}
    return o

def slugify(t):
    t = re.sub(r"\(.*?\)", lambda m: " " + m.group(0)[1:-1] + " ", t)
    t = t.lower().replace("&", " and ").replace("·", " ")
    t = re.sub(r"[^a-z0-9]+", "-", t).strip("-")
    return t

SLUGS = {
 "itas-kerja-312":"work-kitas","itas-investor":"investor-kitas","itas-penyatuan-keluarga-317":"family-kitas",
 "itas-lansia":"retirement-kitas","itas-pelajar":"student-kitas","itas-repatriasi-318":"repatriation-kitas",
 "itas-pelatihan-penelitian":"research-training-kitas","itas-remote-worker":"remote-worker-visa",
 "itas-second-home":"second-home-visa","golden-visa":"golden-visa-indonesia","perpanjangan-itas":"kitas-renewal",
 "alih-status-izin-tinggal":"change-of-stay-status","kitap":"kitap-permanent-stay-permit",
 "penggantian-kartu-itas":"replace-lost-kitas-card","pindah-sponsor":"change-of-sponsor",
 "visa-on-arrival":"visa-on-arrival","visa-kunjungan-211":"single-entry-visa-c1","visa-bisnis-c2":"business-visa-c2",
 "visa-multiple-212":"multiple-entry-visa-d1","perpanjangan-visa-kunjungan":"visa-extension",
 "rptka":"rptka-work-permit","notifikasi-dkp-tka":"imta-notification-dkp-tka","perpanjangan-rptka":"rptka-renewal",
 "kepatuhan-tka":"tka-compliance","pt-pma":"pt-pma-company-setup","pt-lokal":"local-pt-company",
 "pt-perorangan":"sole-proprietor-pt","cv-firma":"cv-and-partnership","yayasan-perkumpulan":"foundation-association",
 "perizinan-nib-kbli":"business-licensing-nib-kbli","properti-wna":"property-for-foreigners",
 "merp":"merp-multiple-re-entry-permit","erp":"erp-re-entry-permit","epo":"exit-permit-only-epo",
 "service-visa-embassy":"embassy-visa-services-jakarta","dokumen-lainnya":"legalization-translation-documents",
 "stm-police-record":"police-report-stm","sktt":"sktt-residence-certificate","lakeb":"presence-report-lakeb",
 "skld":"self-report-skld","pelaporan-kelahiran":"birth-registration-affidavit",
 "perkawinan-campur":"mixed-marriage-citizenship","naturalisasi":"naturalization-indonesian-citizenship",
 "visa-luar-negeri":"outbound-visa-assistance",
}

groups = [DC.IZIN_TINGGAL, DM.VISA, DM.TKA, DM.USAHA, DM.PENDUKUNG, DM.LAPOR, DM.LUAR_NEGERI]
cats = []
for c in DC.CATEGORIES:
    en = DA.CAT_EN[c["id"]]
    cats.append(dict(id=c["id"], icon=c["icon"],
                     name_id=c["name"], name_en=en[0], sub_id=en[1], sub_en=c["en"],
                     blurb_id=c["blurb"], blurb_en=en[2], slug_en=slugify(en[0])))

services = []
for g in groups:
    for s in g:
        e = E[s["slug"]]
        key = STEPS_ID.get(id(s["steps"]), "STAY") if s["steps"] is not None else "STAY"
        steps_id = s["steps"] or STEP_SRC_ID[key]
        steps_en = e.get("steps") or DA.STEPS_MAP_EN[key]
        en_slug = SLUGS.get(s["slug"]) or slugify(e["name"])
        services.append(dict(
            id_slug=s["slug"], slug=en_slug, cat=s["cat"], tag=s["tag"],
            tag_en=DA.TAG_EN.get(s["tag"], s["tag"]) if s["tag"] else None,
            keywords=s["keywords"], related=s["related"],
            id=dict(name=s["name"], sub=s["en"], short=s["short"], intro=s["intro"], facts=s["facts"], who=s["who"],
                    reqs=s["reqs"], steps=steps_id, warn=s["warn"], faqs=s["faqs"], law=s["law"]),
            en=dict(name=e["name"], sub=e["sub"], short=e["short"], intro=e["intro"], facts=e["facts"], who=e["who"],
                    reqs=e["reqs"], steps=steps_en, warn=e.get("warn", []), faqs=e.get("faqs", []), law=e.get("law")),
        ))
# related: map old id-slugs -> new en slugs
m = {s["id_slug"]: s["slug"] for s in services}
for s in services:
    s["related"] = [m[r] for r in s["related"] if r in m]

out = brand(dict(categories=cats, services=services))
dst = os.path.join(os.path.dirname(os.path.abspath(__file__)), "..", "wp-content", "plugins", "easykitas-core", "data", "services.json")
with open(dst, "w", encoding="utf-8") as f:
    json.dump(out, f, ensure_ascii=False, indent=1)
print("OK", len(services), "services,", len(cats), "categories ->", os.path.normpath(dst), os.path.getsize(dst) // 1024, "KB")
for s in services[:6]: print(" ", s["slug"], "<-", s["id_slug"])
