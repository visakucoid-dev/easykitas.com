# -*- coding: utf-8 -*-
"""Susun artikel panduan (blog) dari data layanan -> plugin easykitas-core/data/articles.json.

Semua fakta berasal dari services.json (data riset), jadi konsisten dengan halaman layanan.
Pakai:  python scripts/build_articles.py
"""
import json, os, html

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..'))
DATA = os.path.join(ROOT, 'wp-content', 'plugins', 'easykitas-core', 'data')
D = json.load(open(os.path.join(DATA, 'services.json'), encoding='utf-8'))
S = {s['slug']: s for s in D['services']}
C = {c['id']: c for c in D['categories']}
e = html.escape


def L(slug, text=None):
    s = S[slug]
    return '<a href="/services/%s/">%s</a>' % (slug, e(text or s['en']['name']))


def facts_table(s):
    rows = ''.join('<tr><th scope="row">%s</th><td>%s</td></tr>' % (e(a), e(b)) for a, b in s['en']['facts'])
    return '<table><tbody>%s</tbody></table>' % rows


def ul(items):
    return '<ul>%s</ul>' % ''.join('<li>%s</li>' % e(i) for i in items)


def reqs_html(s):
    out = ''
    for title, items in s['en']['reqs']:
        out += '<h4>%s</h4>%s' % (e(title), ul(items))
    return out


def steps_html(s):
    return '<ol>%s</ol>' % ''.join('<li><strong>%s.</strong> %s</li>' % (e(a), e(b)) for a, b in s['en']['steps'])


def faq_html(s, n=3):
    return ''.join('<h4>%s</h4><p>%s</p>' % (e(q), e(a)) for q, a in s['en']['faqs'][:n])


def section(slug, full=True):
    """Bagian lengkap satu layanan (H2 + isi)."""
    s = S[slug]
    en = s['en']
    h = '<h2>%s</h2>' % e(en['name'])
    h += ''.join('<p>%s</p>' % e(p) for p in en['intro'])
    h += '<h3>Key facts</h3>' + facts_table(s)
    if en['who']:
        h += '<h3>Who it is for</h3>' + ul(en['who'])
    if full:
        h += '<h3>Requirements</h3>' + reqs_html(s)
        h += '<h3>How the process works</h3>' + steps_html(s)
    if en['warn']:
        h += '<h3>Important to know</h3>' + ul(en['warn'])
    if en['faqs']:
        h += '<h3>Common questions</h3>' + faq_html(s, 3)
    if en.get('law'):
        h += '<p><em>Legal basis: %s.</em></p>' % e(en['law'])
    h += '<p>Full details, requirements and a free consultation: %s.</p>' % L(slug)
    return h


def compare_table(slugs, labels=('Validity', 'Sponsor', 'Right to work', 'Renewal', 'Estimated timeline')):
    head = '<tr><th></th>%s</tr>' % ''.join('<th>%s</th>' % e(S[x]['en']['name']) for x in slugs)
    rows = ''
    for lab in labels:
        cells = ''
        for x in slugs:
            v = dict((a, b) for a, b in S[x]['en']['facts']).get(lab, '-')
            cells += '<td>%s</td>' % e(v)
        rows += '<tr><th scope="row">%s</th>%s</tr>' % (e(lab), cells)
    return '<table><thead>%s</thead><tbody>%s</tbody></table>' % (head, rows)


DISCLAIMER = ('<p><em>Indonesian immigration rules change often. This guide is general information, not legal advice - '
              'confirm current requirements with the Directorate General of Immigration (imigrasi.go.id) or ask EasyKitas for a '
              'free consultation before you apply.</em></p>')
CTA = '<h2>Need help?</h2><p>Tell us your plans and we will confirm the right route, documents and a realistic timeline. <a href="/contact/">Get a free consultation</a>.</p>'

A = []


def art(slug, title, excerpt, body):
    A.append(dict(slug=slug, title=title, excerpt=excerpt, content=body + CTA + DISCLAIMER))


# 1. Pillar --------------------------------------------------------------
b = '<p>Indonesia offers many different visas and permits, and choosing the wrong one is the most common (and most expensive) mistake foreigners make. This guide maps every category - what each permit is for, who qualifies, and where to read the full requirements.</p>'
b += '<p>In short: a <strong>visa</strong> lets you enter, a <strong>stay permit (KITAS/ITAS)</strong> lets you live in Indonesia for a limited period, and a <strong>permanent stay permit (KITAP/ITAP)</strong> lets you stay long-term. Work, investment, family and retirement each have their own route. See also %s.</p>' % L('kitap-permanent-stay-permit')
for cid in ['visa', 'izin-tinggal', 'tka', 'pendukung', 'lapor', 'usaha', 'luarnegeri']:
    c = C[cid]
    b += '<h2>%s</h2><p>%s</p><ul>' % (e(c['name_en']), e(c['blurb_en']))
    for s in D['services']:
        if s['cat'] == cid:
            b += '<li>%s - %s</li>' % (L(s['slug']), e(s['en']['short']))
    b += '</ul>'
art('indonesia-visa-and-kitas-guide', 'Indonesia Visa & KITAS Guide: Every Visa and Stay Permit Explained',
    'A complete map of Indonesian visas, KITAS/ITAS, KITAP, work authorization, reporting and company set-up - what each is for and who qualifies.', b)

# 2. KITAS vs KITAP vs visa ---------------------------------------------
b = '<p>Foreigners often use "visa", "KITAS" and "KITAP" interchangeably, but they are three different things with different rules, costs and rights.</p>'
b += '<h2>Visa: permission to enter</h2><p>An entry visa (or visa exemption / visa on arrival) allows you to arrive in Indonesia for a short stay - typically tourism, business meetings or visiting family. It does not allow you to live or work.</p>'
b += facts_table(S['visa-on-arrival']) + '<p>More: %s, %s, %s.</p>' % (L('visa-on-arrival'), L('single-entry-visa-c1'), L('multiple-entry-visa-d1'))
b += '<h2>KITAS / ITAS: limited stay permit</h2><p>A KITAS (officially ITAS, Izin Tinggal Terbatas) lets you reside in Indonesia for a fixed period, tied to your purpose - work, investment, family, retirement, study and so on. The Limited Stay Visa (VITAS) is the entry document; once you arrive it is converted into the ITAS.</p>'
b += facts_table(S['work-kitas']) + '<p>More: %s, %s, %s, %s.</p>' % (L('work-kitas'), L('investor-kitas'), L('family-kitas'), L('retirement-kitas'))
b += '<h2>KITAP / ITAP: permanent stay permit</h2><p>A KITAP is the long-term permit available to those who meet strict criteria (for example, long-term family ties or prior years on a KITAS). It is valid for years and renewable, and is a step on the path toward citizenship.</p>'
b += facts_table(S['kitap-permanent-stay-permit']) + '<p>More: %s, %s.</p>' % (L('kitap-permanent-stay-permit'), L('naturalization-indonesian-citizenship'))
b += '<h2>Which one do I need?</h2>' + ul(['Visiting for holiday or short meetings: a visa (or VOA).', 'Living and working for a company: a work KITAS (with RPTKA).', 'Investing or running a PT PMA: an investor KITAS.', 'Joining an Indonesian spouse or family: a family KITAS.', 'Settling long-term: a KITAP, once eligible.'])
b += '<p>Not sure? Try our <a href="/#finder">Visa Finder</a>.</p>'
art('kitas-vs-kitap-vs-visa-difference', 'KITAS vs KITAP vs Visa: What Is the Difference in Indonesia?',
    'Visa, KITAS/ITAS and KITAP are not the same. Learn what each permit allows, how long it lasts and which one fits your situation.', b)

# 3. Work KITAS ---------------------------------------------------------
b = '<p>To work legally in Indonesia you need three things working together: a work authorization for the company (RPTKA), an entry/stay permit for you (VITAS then ITAS), and ongoing compliance. Working on a visit visa is a violation that can lead to deportation and a ban.</p>'
b += '<p>The usual sequence is: <strong>RPTKA</strong> approval, <strong>notification</strong> and DKP-TKA payment, <strong>e-Visa</strong>, arrival and <strong>ITAS</strong> conversion, then <strong>MERP</strong> for travel flexibility.</p>'
for sl in ['work-kitas', 'rptka-work-permit', 'imta-notification-dkp-tka', 'merp-multiple-re-entry-permit']:
    b += section(sl)
art('work-kitas-indonesia-step-by-step', 'Work KITAS in Indonesia: Step-by-Step Guide (RPTKA, ITAS 312, MERP)',
    'How a foreigner gets a legal work permit in Indonesia: RPTKA, notification, DKP-TKA, e-Visa, ITAS 312 and MERP - requirements, steps and pitfalls.', b)

# 4. Investor + PT PMA --------------------------------------------------
b = '<p>Foreign investors usually combine two things: a foreign-owned company (PT PMA) and an investor stay permit. Getting the company structure, licensing (NIB / KBLI) and permit in the right order saves months.</p>'
for sl in ['pt-pma-company-setup', 'business-licensing-nib-kbli', 'investor-kitas']:
    b += section(sl)
art('investor-kitas-and-pt-pma-guide', 'Investor KITAS & PT PMA Set-Up in Indonesia: Complete Guide',
    'Everything foreign investors need: PT PMA company set-up, NIB/OSS/KBLI licensing and the investor KITAS - requirements, process and common mistakes.', b)

# 5. Family -------------------------------------------------------------
b = '<p>Marrying an Indonesian citizen or joining family in Indonesia opens specific permit routes. Mixed marriages also affect your children\'s citizenship and registration, so it helps to plan the documents early.</p>'
for sl in ['family-kitas', 'mixed-marriage-citizenship', 'birth-registration-affidavit']:
    b += section(sl)
art('family-kitas-and-mixed-marriage-guide', 'Family KITAS & Mixed Marriage in Indonesia: Permits, Citizenship and Documents',
    'Spouse and family stay permits, mixed marriage rules, child citizenship and birth registration in Indonesia - requirements and steps.', b)

# 6. Retirement ---------------------------------------------------------
b = '<p>Indonesia offers a retirement stay permit for foreigners aged 55 and over, as well as long-stay alternatives such as the Second Home Visa. Here is how they work.</p>'
for sl in ['retirement-kitas', 'second-home-visa']:
    b += section(sl)
art('retirement-kitas-indonesia-guide', 'Retire in Indonesia: Retirement KITAS (55+) and Second Home Visa Explained',
    'Requirements, validity and process for the Indonesian retirement KITAS for people 55+ and the Second Home Visa alternative.', b)

# 7. Long stay compared -------------------------------------------------
sl = ['retirement-kitas', 'remote-worker-visa', 'second-home-visa', 'golden-visa-indonesia', 'investor-kitas']
b = '<p>Planning to stay in Indonesia for years? Several long-stay options exist, each with different eligibility, rights and costs. The table below compares them at a glance, followed by a summary of each.</p>'
b += compare_table(sl)
for s_ in sl:
    b += '<h2>%s</h2><p>%s</p><p>Best for: %s. Read more: %s.</p>' % (e(S[s_]['en']['name']), e(S[s_]['en']['short']), e('; '.join(S[s_]['en']['who'][:2])), L(s_))
art('long-stay-visas-indonesia-compared', 'Long-Stay Visas in Indonesia Compared: Retirement, Remote Worker, Second Home, Golden Visa, Investor',
    'Side-by-side comparison of Indonesia\'s long-stay options - retirement KITAS, remote worker visa, Second Home Visa, Golden Visa and investor KITAS.', b)

# 8. Remote worker ------------------------------------------------------
b = '<p>Digital nomads and remote workers are among the fastest-growing groups moving to Indonesia - Bali in particular. The remote worker visa is designed for people earning from outside Indonesia.</p>' + section('remote-worker-visa') + '<p>Compare with other options in our guide to <a href="/long-stay-visas-indonesia-compared/">long-stay visas</a>.</p>'
art('digital-nomad-remote-worker-visa-indonesia', 'Digital Nomad & Remote Worker Visa for Indonesia (Bali): Requirements and Process',
    'Who qualifies for the Indonesian remote worker visa (E33G), what you need to apply and how long it lasts.', b)

# 9. Short stay ---------------------------------------------------------
b = '<p>For short trips - holiday, meetings, visiting family - you do not need a KITAS. Which entry document you choose depends on how long you will stay and what you will do.</p>'
for sl_ in ['visa-on-arrival', 'single-entry-visa-c1', 'business-visa-c2', 'multiple-entry-visa-d1', 'visa-extension']:
    b += section(sl_)
art('visa-on-arrival-and-visit-visa-guide', 'Visa on Arrival, Single & Multiple Entry Visit Visas for Indonesia: Which One to Choose',
    'VOA, C1 single-entry, C2 business and D1 multiple-entry visas for Indonesia - differences, requirements and how to extend.', b)

# 10. Renewal -----------------------------------------------------------
b = '<p>Once you hold a KITAS, the work is not over: it must be renewed before it expires, and you need the right re-entry permit if you travel. Missing a deadline can lead to fines or worse.</p>'
for sl_ in ['kitas-renewal', 'merp-multiple-re-entry-permit', 'erp-re-entry-permit', 'exit-permit-only-epo', 'change-of-sponsor', 'replace-lost-kitas-card']:
    b += section(sl_)
art('kitas-renewal-merp-and-exit-permits-guide', 'KITAS Renewal, MERP, ERP and Exit Permits in Indonesia: What You Must Do',
    'How to renew a KITAS, what MERP, ERP and EPO are, how to change sponsor or replace a lost card - requirements and deadlines.', b)

# 11. Employer ----------------------------------------------------------
b = '<p>Employing foreign staff in Indonesia brings obligations that continue long after the permit is issued. This guide is for HR teams and company owners.</p>'
for sl_ in ['rptka-work-permit', 'imta-notification-dkp-tka', 'rptka-renewal', 'tka-compliance']:
    b += section(sl_)
art('hiring-foreign-workers-indonesia-employer-guide', 'Hiring Foreign Workers in Indonesia: RPTKA, DKP-TKA and Compliance for Employers',
    'Employer checklist for hiring expatriates in Indonesia - RPTKA, notification, DKP-TKA, renewals, local counterparts, training and reporting.', b)

# 12. KITAP / naturalization -------------------------------------------
b = '<p>For foreigners who intend to settle, the long-term path runs from a limited stay permit to a permanent one, and for some, to citizenship.</p>'
for sl_ in ['change-of-stay-status', 'kitap-permanent-stay-permit', 'naturalization-indonesian-citizenship']:
    b += section(sl_)
art('kitap-permanent-residence-and-naturalization-guide', 'KITAP and Naturalization in Indonesia: From Stay Permit to Permanent Residence',
    'How to change stay status, qualify for a KITAP and the route to Indonesian citizenship - requirements and process.', b)

# 13. Reporting ---------------------------------------------------------
b = '<p>Besides the permit itself, foreigners in Indonesia must complete several registrations and reports. These small documents are often needed for other applications, so keep them current.</p>'
for sl_ in ['police-report-stm', 'sktt-residence-certificate', 'presence-report-lakeb', 'self-report-skld']:
    b += section(sl_)
art('police-report-sktt-lakeb-reporting-obligations', 'Police Report (STM), SKTT, Lakeb and SKLD: Reporting Obligations for Foreigners in Indonesia',
    'What STM, SKTT, Lakeb and SKLD are, when you need them and how to get each - requirements and steps.', b)

# 14. Students etc ------------------------------------------------------
b = '<p>Study, research, training and religious work each have a dedicated permit. Former Indonesian citizens have their own route too.</p>'
for sl_ in ['student-kitas', 'research-training-kitas', 'repatriation-kitas']:
    b += section(sl_)
art('student-research-training-kitas-guide', 'Student, Research, Training and Repatriation KITAS in Indonesia',
    'Stay permits for students, researchers, trainees and former Indonesian citizens - eligibility, documents and process.', b)

# 15. Company options ---------------------------------------------------
b = '<p>The legal form you choose affects ownership, capital, licensing and which permits you can sponsor. Here are the main options in Indonesia.</p>'
for sl_ in ['pt-pma-company-setup', 'local-pt-company', 'sole-proprietor-pt', 'cv-and-partnership', 'foundation-association', 'property-for-foreigners']:
    b += section(sl_, full=False)
art('company-setup-options-in-indonesia-for-foreigners', 'Company Set-Up Options in Indonesia for Foreigners: PT PMA, PT, CV, Foundation and Property',
    'Compare PT PMA, local PT, sole-proprietor PT, CV, foundations and property ownership for foreigners in Indonesia.', b)

# 16. FAQ ---------------------------------------------------------------
b = '<p>The questions we hear most from expats, investors and HR teams - answered in plain language.</p>'
for cid in ['izin-tinggal', 'visa', 'tka', 'usaha', 'pendukung', 'lapor']:
    items = []
    for s in D['services']:
        if s['cat'] == cid:
            for q, a in s['en']['faqs']:
                items.append((q, a, s['slug']))
    if items:
        b += '<h2>%s</h2>' % e(C[cid]['name_en'])
        for q, a, sl_ in items:
            b += '<h3>%s</h3><p>%s <a href="/services/%s/">More details</a>.</p>' % (e(q), e(a), sl_)
art('indonesia-visa-kitas-faq-most-asked-questions', 'Indonesia Visa & KITAS FAQ: The Most Asked Questions Answered',
    'Straight answers to the most common questions about Indonesian visas, KITAS, KITAP, RPTKA, MERP, renewals and company set-up.', b)

out = os.path.join(DATA, 'articles.json')
json.dump(A, open(out, 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
tot = sum(len(a['content']) for a in A)
print('OK %d articles, %d KB of HTML -> %s' % (len(A), tot // 1024, out))
