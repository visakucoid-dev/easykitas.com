#!/usr/bin/env python3
"""Menambahkan halaman layanan visa kunjungan (C = single entry, D = multiple entry)
ke wp-content/plugins/easykitas-core/data/services.json.

Sumber fakta: halaman resmi Direktorat Jenderal Imigrasi
https://www.imigrasi.go.id/wna/daftar-visa-indonesia (diambil 2026-12-12).
Skrip ini idempotent: entri dengan slug yang sama diganti, bukan digandakan.
Biaya TIDAK ditulis di halaman layanan (tarif ada di halaman Daftar Harga).
"""
import json
import os
import sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
PATH = os.path.join(ROOT, 'wp-content', 'plugins', 'easykitas-core', 'data', 'services.json')

# ---------------------------------------------------------------- teks umum
C_STAY = ('60 days from arrival', '60 hari sejak kedatangan')
C_EXT = ('Extendable in 60-day steps up to 180 days in total',
         'Dapat diperpanjang tiap 60 hari hingga total 180 hari')
D_STAY = ('Up to 60 days on each arrival', 'Maksimal 60 hari pada setiap kedatangan')
D_EXT = ('Extendable up to 180 days per stay',
         'Dapat diperpanjang hingga total 180 hari per masa tinggal')
D_VALID = ('1 or 2 years (the exact term is chosen at filing)',
           '1 atau 2 tahun (jangka pastinya dipilih saat pengajuan)')

LAW = ('Law No. 6/2011 on Immigration · Permenkumham 22/2023 as amended by 11/2024 · Visa classification decree',
       'UU No. 6/2011 tentang Keimigrasian · Permenkumham 22/2023 jo. 11/2024 · Keputusan klasifikasi visa')

COMMON_REQS_EN = [
    'Passport valid for at least 6 months (12 months for travel documents other than a national passport)',
    'Recent colour photo that meets Immigration photo rules',
    'Proof of funds: bank statement for the last 3 months in the applicant\'s or sponsor\'s name',
    'Return or onward ticket where required (always for stateless persons and travel-document holders)',
]
COMMON_REQS_ID = [
    'Paspor berlaku minimal 6 bulan (12 bulan untuk dokumen perjalanan selain paspor kebangsaan)',
    'Pasfoto berwarna terbaru sesuai ketentuan foto Imigrasi',
    'Bukti biaya hidup: rekening koran 3 bulan terakhir atas nama pemohon atau penjamin',
    'Tiket kembali atau tiket terusan bila dipersyaratkan (wajib bagi tanpa kewarganegaraan dan pemegang dokumen perjalanan)',
]
SPONSOR_REQS_EN = [
    'Sponsor application letter and sponsor statement letter',
    'Sponsor account on the Immigration e-Visa portal (evisa.imigrasi.go.id)',
]
SPONSOR_REQS_ID = [
    'Surat permohonan dan surat pernyataan penjamin',
    'Akun penjamin pada portal e-Visa Imigrasi (evisa.imigrasi.go.id)',
]


def steps(en_first, id_first, kind):
    ext_en = 'Extension, if the rules allow one, is filed by the sponsor online before the stay ends.'
    ext_id = 'Perpanjangan, bila diizinkan, diajukan penjamin secara online sebelum masa tinggal berakhir.'
    return (
        [
            [en_first[0], en_first[1]],
            ['Passport & document check',
             'We check passport validity, photo, proof of funds and the sponsor documents so the file is complete before it is filed.'],
            ['e-Visa application',
             'The Indonesian sponsor files the application on the official Immigration e-Visa portal and pays through the official billing code. We prepare and track the file.'],
            ['Approval & e-Visa issued',
             'Immigration verifies the file and issues the e-Visa. We re-check your name, passport number and validity before you travel.'],
            ['Arrival & extension support', ext_en],
        ],
        [
            [id_first[0], id_first[1]],
            ['Pemeriksaan paspor & dokumen',
             'Kami memeriksa masa berlaku paspor, foto, bukti biaya hidup, dan dokumen penjamin agar berkas lengkap sebelum diajukan.'],
            ['Pengajuan e-Visa',
             'Penjamin di Indonesia mengajukan permohonan pada portal e-Visa resmi Imigrasi dan membayar lewat kode billing resmi. Kami menyiapkan dan memantau berkas.'],
            ['Persetujuan & e-Visa terbit',
             'Imigrasi memverifikasi berkas lalu menerbitkan e-Visa. Kami memeriksa ulang nama, nomor paspor, dan masa berlaku sebelum Anda berangkat.'],
            ['Dukungan setelah tiba & perpanjangan', ext_id],
        ],
    )


# ---------------------------------------------------------------- data grup
# Setiap grup = satu halaman layanan. 'codes' = indeks visa resmi.
G = []


def add(**k):
    G.append(k)


# ---- single entry (C) ----
add(key='c3', kind='C', slug='medical-visit-visa-c3', id_slug='visa-kunjungan-berobat-c3', codes='C3',
    name=('Medical Treatment Visit Visa (C3)', 'Visa Kunjungan Perawatan Kesehatan (C3)'),
    sub=('Visa Kunjungan Perawatan Kesehatan', 'Medical Treatment Visit Visa'),
    short=('Single-entry visa for travelling to Indonesia to receive medical treatment.',
           'Visa single entry untuk datang ke Indonesia menjalani pengobatan.'),
    intro=(['The C3 visit visa is for foreigners who come to Indonesia to receive medical treatment. It allows one entry with an initial stay of 60 days that can be extended while treatment continues, up to 180 days in total.',
            'Because treatment can last longer than planned, many patients also ask about the multiple-entry D3 visa for repeated treatment visits.'],
           ['Visa kunjungan C3 untuk orang asing yang datang ke Indonesia menjalani pengobatan. Berlaku untuk satu kali masuk dengan izin tinggal awal 60 hari yang dapat diperpanjang selama pengobatan berlanjut, hingga total 180 hari.',
            'Karena pengobatan bisa lebih lama dari rencana, banyak pasien juga menanyakan visa multiple entry D3 untuk kunjungan berobat berulang.']),
    purpose=('Medical treatment in Indonesia', 'Pengobatan di Indonesia'),
    who=(['Patients travelling to Indonesian hospitals or clinics', 'Companions who need to stay through the treatment period', 'Patients planning staged or follow-up treatment'],
         ['Pasien yang berobat ke rumah sakit atau klinik di Indonesia', 'Pendamping yang perlu tinggal selama masa pengobatan', 'Pasien yang menjalani pengobatan bertahap atau kontrol lanjutan']),
    reqs=(['Statement from a government agency or private institution, or the applicant\'s own statement, that treatment will take place in Indonesia'],
          ['Surat keterangan dari instansi pemerintah atau lembaga swasta, atau pernyataan pemohon, bahwa akan menjalani pengobatan di Indonesia']),
    warn=(['Keep hospital letters and appointment records: they support extension requests if treatment runs longer.'],
          ['Simpan surat rumah sakit dan jadwal berobat: dokumen ini mendukung permohonan perpanjangan bila pengobatan lebih lama.']),
    faq=([['Can I extend the C3 visa if treatment takes longer?', 'Yes. The stay can be extended in 60-day steps up to 180 days in total, filed online by the sponsor before the stay ends.'],
          ['Is there a multiple-entry version?', 'Yes, the D3 visa allows repeated entries for patients who return for treatment. See the D3 page.']],
         [['Apakah visa C3 bisa diperpanjang jika pengobatan lebih lama?', 'Bisa. Masa tinggal dapat diperpanjang tiap 60 hari hingga total 180 hari, diajukan penjamin secara online sebelum masa tinggal berakhir.'],
          ['Apakah ada versi multiple entry?', 'Ada, visa D3 memungkinkan masuk berulang bagi pasien yang kembali berobat. Lihat halaman D3.']]),
    related=['multiple-entry-visa-d3', 'visa-extension', 'single-entry-visa-c1'],
    kw='c3 visa berobat medical treatment kesehatan rumah sakit pasien hospital health')

add(key='c4', kind='C', slug='government-assignment-visa-c4', id_slug='visa-kunjungan-tugas-pemerintah-c4', codes='C4',
    name=('Government Assignment Visit Visa (C4)', 'Visa Kunjungan Penugasan Pemerintah (C4)'),
    sub=('Visa Kunjungan Penugasan Pemerintah', 'Government Assignment Visit Visa'),
    short=('Single-entry visa for official government duties and visits to Indonesia.',
           'Visa single entry untuk tugas resmi dan kunjungan pemerintahan ke Indonesia.'),
    intro=(['The C4 visit visa is for foreigners carrying out government duties in Indonesia, such as an official visit or activity tied to an official assignment.',
            'It is one of the few visit visas with a longer extension limit: the stay can be extended in 60-day steps up to 12 months in total.'],
           ['Visa kunjungan C4 untuk orang asing yang menjalankan tugas pemerintahan di Indonesia, misalnya kunjungan resmi atau kegiatan yang terkait penugasan resmi.',
            'Ini salah satu visa kunjungan dengan batas perpanjangan lebih panjang: masa tinggal dapat diperpanjang tiap 60 hari hingga total 12 bulan.']),
    stay=('60 days from arrival', '60 hari sejak kedatangan'),
    ext=('Extendable in 60-day steps up to 12 months in total', 'Dapat diperpanjang tiap 60 hari hingga total 12 bulan'),
    purpose=('Official government duties', 'Tugas pemerintahan resmi'),
    who=(['Government officials and delegations', 'Staff of international organisations on official missions', 'Contractors attending an official activity'],
         ['Pejabat dan delegasi pemerintah', 'Staf organisasi internasional dalam misi resmi', 'Pihak yang menghadiri kegiatan resmi pemerintah']),
    reqs=(['Invitation or statement letter from the Indonesian government agency'],
          ['Surat undangan atau keterangan dari instansi pemerintah']),
    warn=([], []),
    faq=([['How long can a C4 stay last?', 'The initial stay is 60 days and can be extended in 60-day steps up to 12 months in total.']],
         [['Berapa lama masa tinggal C4?', 'Masa tinggal awal 60 hari dan dapat diperpanjang tiap 60 hari hingga total 12 bulan.']]),
    related=['multiple-entry-visa-d4', 'visa-extension', 'single-entry-visa-c1'],
    kw='c4 visa tugas pemerintah government assignment official delegasi kunjungan resmi')

add(key='c5', kind='C', slug='media-press-visa-c5', id_slug='visa-kunjungan-media-pers-c5', codes='C5 / C5A',
    name=('Media & Press Visit Visa (C5 / C5A)', 'Visa Kunjungan Media dan Pers (C5 / C5A)'),
    sub=('Visa Kunjungan Media, Pers & Konten Kreator', 'Media, Press & Content Creator Visit Visa'),
    short=('Single-entry visa for journalists and media crews (C5) and content creators (C5A).',
           'Visa single entry untuk jurnalis dan kru media (C5) serta konten kreator (C5A).'),
    intro=(['The C5 visit visa is for journalistic visits and news coverage in Indonesia. A separate index, C5A, is used for content creators.',
            'Foreign journalists should never report on a tourist visa: coverage activity needs the visa that matches it.'],
           ['Visa kunjungan C5 untuk kunjungan jurnalistik dan peliputan di Indonesia. Indeks terpisah, C5A, digunakan untuk konten kreator.',
            'Jurnalis asing sebaiknya tidak meliput dengan visa wisata: kegiatan peliputan memerlukan visa yang sesuai.']),
    purpose=('Journalism, coverage and (C5A) content creation', 'Jurnalistik, peliputan, dan (C5A) pembuatan konten'),
    who=(['Foreign journalists and camera crews', 'Documentary and reporting teams', 'Content creators filming or producing in Indonesia (C5A)'],
         ['Jurnalis dan kru kamera asing', 'Tim dokumenter dan peliputan', 'Konten kreator yang merekam atau memproduksi di Indonesia (C5A)']),
    reqs=(['Press ID card',
           'Invitation or statement from a government agency, an interview transcript approved by the source, or a statement from an Indonesian representative abroad about the planned coverage',
           'For C5A (content creator), we confirm the exact supporting documents before filing, as requirements are updated by Immigration'],
          ['Kartu identitas pers',
           'Surat undangan/keterangan dari instansi pemerintah, transkrip wawancara yang disetujui narasumber, atau surat pernyataan perwakilan RI di luar negeri tentang rencana peliputan',
           'Untuk C5A (konten kreator), kami memastikan dokumen pendukung yang tepat sebelum pengajuan karena ketentuannya diperbarui Imigrasi']),
    warn=(['Filming for commercial productions may need film-permit coverage as well: see the C14 film visa.'],
          ['Pembuatan film untuk produksi komersial dapat memerlukan izin lokasi: lihat visa film C14.']),
    faq=([['Is a journalist visa different from a tourist visa?', 'Yes. Journalistic activity needs the C5 index; a tourist visa does not cover coverage work.'],
          ['What about influencers and YouTubers?', 'Content creation has its own index, C5A. We confirm the documents Immigration currently asks for.']],
         [['Apakah visa jurnalis berbeda dari visa wisata?', 'Ya. Kegiatan jurnalistik memerlukan indeks C5; visa wisata tidak mencakup pekerjaan peliputan.'],
          ['Bagaimana dengan influencer dan YouTuber?', 'Pembuatan konten memiliki indeks sendiri, C5A. Kami memastikan dokumen yang saat ini diminta Imigrasi.']]),
    related=['film-production-visa-c14', 'single-entry-visa-c1', 'visa-extension'],
    kw='c5 c5a visa jurnalis wartawan pers media press journalist konten kreator content creator influencer youtuber')

add(key='c6', kind='C', slug='social-activities-visa-c6', id_slug='visa-kunjungan-kegiatan-sosial-c6', codes='C6',
    name=('Social Activities Visit Visa (C6)', 'Visa Kunjungan Kegiatan Sosial (C6)'),
    sub=('Visa Kunjungan Kegiatan Sosial', 'Social Activities Visit Visa'),
    short=('Single-entry visa for unpaid social and humanitarian activities in Indonesia.',
           'Visa single entry untuk kegiatan sosial dan kemanusiaan tanpa imbalan di Indonesia.'),
    intro=(['The C6 visit visa is for foreigners taking part in social activities in Indonesia, such as charity or community programmes organised by an agency or institution.',
            'It covers participation, not employment: activity must stay within what the letter from the organiser describes.'],
           ['Visa kunjungan C6 untuk orang asing yang mengikuti kegiatan sosial di Indonesia, seperti program amal atau komunitas yang diselenggarakan suatu instansi atau lembaga.',
            'Visa ini mencakup partisipasi, bukan pekerjaan: kegiatan harus sesuai dengan yang diuraikan dalam surat penyelenggara.']),
    purpose=('Social and community activities', 'Kegiatan sosial dan komunitas'),
    who=(['Volunteers joining social programmes', 'Delegations of charities and foundations', 'Participants in humanitarian missions'],
         ['Relawan yang mengikuti program sosial', 'Delegasi lembaga amal dan yayasan', 'Peserta misi kemanusiaan']),
    reqs=(['Letter from a government agency or private institution explaining the activities and the itinerary in Indonesia'],
          ['Surat dari instansi pemerintah atau lembaga swasta yang menjelaskan kegiatan dan rincian perjalanan di Indonesia']),
    warn=(['Long-term volunteering with a stipend or accommodation arrangement can be treated as work: ask us before you travel.'],
          ['Relawan jangka panjang dengan uang saku atau akomodasi dapat dianggap bekerja: tanyakan kepada kami sebelum berangkat.']),
    faq=([['Can I volunteer on a tourist visa?', 'Short unpaid social activity fits C6. Anything that looks like work needs a different permit.']],
         [['Bolehkah menjadi relawan dengan visa wisata?', 'Kegiatan sosial singkat tanpa imbalan sesuai C6. Kegiatan yang menyerupai pekerjaan memerlukan izin lain.']]),
    related=['single-entry-visa-c1', 'visa-extension', 'change-of-stay-status'],
    kw='c6 visa sosial relawan volunteer social humanitarian kemanusiaan yayasan charity')

add(key='c7', kind='C', slug='arts-culture-performance-visa-c7', id_slug='visa-kunjungan-seni-budaya-c7', codes='C7 / C7A / C7B / C7C',
    name=('Arts, Culture & Music Performance Visit Visa (C7)', 'Visa Kunjungan Penampilan Seni, Budaya & Musik (C7)'),
    sub=('Visa Kunjungan Penampilan Seni dan Budaya', 'Arts, Culture & Music Performance Visit Visa'),
    short=('Single-entry, 30-day visa for artists, musicians and crew performing in Indonesia.',
           'Visa single entry 30 hari untuk seniman, musisi, dan kru yang tampil di Indonesia.'),
    intro=(['The C7 family covers performing in Indonesia: general arts and culture (C7), music performers (C7A), music crew and supporting staff (C7B), and talent and arts performers (C7C).',
            'These visas grant a short stay of 30 days that cannot be extended or converted into another stay permit, so timing around the event is important.'],
           ['Keluarga C7 mencakup penampilan di Indonesia: seni dan budaya umum (C7), penampil musik (C7A), kru dan pendukung musik (C7B), serta penampil bakat dan seni (C7C).',
            'Visa ini memberi izin tinggal singkat 30 hari yang tidak dapat diperpanjang maupun dialihkan ke izin tinggal lain, sehingga pengaturan waktu terhadap acara sangat penting.']),
    stay=('30 days from arrival', '30 hari sejak kedatangan'),
    ext=('Not extendable and not convertible to another stay permit', 'Tidak dapat diperpanjang dan tidak dapat dialihkan ke izin tinggal lain'),
    purpose=('Arts, culture and music performances', 'Penampilan seni, budaya, dan musik'),
    who=(['Musicians, bands and their supporting crew', 'Dancers, theatre and circus performers', 'Artists exhibiting or performing at festivals and cultural events'],
         ['Musisi, band, dan kru pendukung', 'Penari, pemain teater, dan sirkus', 'Seniman yang berpameran atau tampil di festival dan acara budaya']),
    reqs=(['Invitation letter from the event organiser (general arts and culture performers), or',
           'Visa application letter from the impresario plus the performer\'s cooperation contract with the organiser (music performers and supporting staff)'],
          ['Surat undangan dari penyelenggara kegiatan (pelaku seni dan budaya umum), atau',
           'Surat permohonan visa dari impresariat dan kontrak kerja sama penampil dengan penyelenggara (penampil musik dan pendukung)']),
    warn=(['The 30-day stay cannot be extended: plan arrival and departure around the performance dates.',
           'Keep the visa subtype that matches your role (performer, crew or talent).'],
          ['Masa tinggal 30 hari tidak dapat diperpanjang: rencanakan kedatangan dan kepulangan sesuai jadwal tampil.',
           'Pastikan subindeks visa sesuai peran Anda (penampil, kru, atau bakat).']),
    faq=([['What is the difference between C7, C7A, C7B and C7C?', 'C7 is general arts and culture, C7A music performers, C7B music crew and support, and C7C talent and arts performers.'],
          ['Is there a multiple-entry version?', 'Yes, D7, with the same 30-day stay for each arrival. See the D7 page.']],
         [['Apa beda C7, C7A, C7B, dan C7C?', 'C7 seni dan budaya umum, C7A penampil musik, C7B kru dan pendukung musik, serta C7C penampil bakat dan seni.'],
          ['Apakah ada versi multiple entry?', 'Ada, D7, dengan masa tinggal 30 hari yang sama pada setiap kedatangan. Lihat halaman D7.']]),
    related=['multiple-entry-visa-d7', 'single-entry-visa-c1', 'film-production-visa-c14'],
    kw='c7 c7a c7b c7c visa seni budaya musik konser musisi penampil band seniman arts culture music performance concert festival artis')

add(key='c8', kind='C', slug='sports-visa-c8', id_slug='visa-kunjungan-olahraga-c8', codes='C8 / C8A / C8B',
    name=('Sports Activities Visit Visa (C8)', 'Visa Kunjungan Kegiatan Olahraga (C8)'),
    sub=('Visa Kunjungan Kegiatan Olahraga', 'Sports Activities Visit Visa'),
    short=('Single-entry visa for athletes and officials in non-commercial sports events.',
           'Visa single entry untuk atlet dan ofisial pada kegiatan olahraga non-komersial.'),
    intro=(['The C8 family is for non-commercial sporting activity in Indonesia, such as events by invitation of the Indonesian government, international championships or events run by international sports organisations. C8A is for athletes and C8B for sports officials.',
            'Professional paid engagements are different from these non-commercial events and may need other permits, so describe your plans to us first.'],
           ['Keluarga C8 untuk kegiatan olahraga non-komersial di Indonesia, seperti acara atas undangan pemerintah Indonesia, kejuaraan internasional, atau kegiatan organisasi olahraga internasional. C8A untuk atlet dan C8B untuk ofisial olahraga.',
            'Keterlibatan profesional berbayar berbeda dari acara non-komersial ini dan dapat memerlukan izin lain, jadi ceritakan rencana Anda kepada kami lebih dulu.']),
    purpose=('Non-commercial sports events', 'Kegiatan olahraga non-komersial'),
    who=(['Athletes in international championships', 'Coaches, referees and team officials', 'Delegations invited by a sports federation or government'],
         ['Atlet pada kejuaraan internasional', 'Pelatih, wasit, dan ofisial tim', 'Delegasi yang diundang federasi olahraga atau pemerintah']),
    reqs=(['Invitation letter and sponsor letter from the event organiser'],
          ['Surat undangan dan surat penjamin dari penyelenggara kegiatan']),
    warn=([], []),
    faq=([['Is there a multiple-entry version?', 'Yes, D8, for people who return repeatedly for sports events. See the D8 page.']],
         [['Apakah ada versi multiple entry?', 'Ada, D8, untuk yang sering kembali mengikuti kegiatan olahraga. Lihat halaman D8.']]),
    related=['multiple-entry-visa-d8', 'single-entry-visa-c1', 'visa-extension'],
    kw='c8 c8a c8b visa olahraga atlet sports athlete turnamen pertandingan kejuaraan championship ofisial')

add(key='c9', kind='C', slug='short-study-visa-c9', id_slug='visa-kunjungan-studi-singkat-c9', codes='C9 / C9A / C9B',
    name=('Short Study & Training Visit Visa (C9)', 'Visa Kunjungan Studi dan Pelatihan Singkat (C9)'),
    sub=('Visa Kunjungan Studi Singkat', 'Short Study & Training Visit Visa'),
    short=('Single-entry visa for study visits, short courses and short training in Indonesia.',
           'Visa single entry untuk studi banding, kursus singkat, dan pelatihan singkat di Indonesia.'),
    intro=(['The C9 visit visa is for study visits, short courses and short training. Two sub-indices cover specific courses: C9A for short religious training and C9B for short Indonesian-language courses.',
            'For degree programmes or longer study, a student stay permit is the right route instead.'],
           ['Visa kunjungan C9 untuk studi banding, kursus singkat, dan pelatihan singkat. Dua subindeks mencakup kursus tertentu: C9A untuk pelatihan singkat keagamaan dan C9B untuk kursus singkat Bahasa Indonesia.',
            'Untuk program gelar atau studi yang lebih panjang, izin tinggal pelajar adalah jalur yang tepat.']),
    purpose=('Short study, courses and training', 'Studi banding, kursus, dan pelatihan singkat'),
    who=(['Learners joining Bahasa Indonesia courses (C9B)', 'Participants in short religious training (C9A)', 'Delegates on study visits and short professional training'],
         ['Peserta kursus Bahasa Indonesia (C9B)', 'Peserta pelatihan singkat keagamaan (C9A)', 'Delegasi studi banding dan pelatihan profesional singkat']),
    reqs=(['Proof of registration, or a statement from a government agency or private institution, that the applicant is a participant in the study visit, short course or short training'],
          ['Bukti terdaftar atau surat keterangan dari instansi pemerintah atau lembaga swasta bahwa pemohon peserta studi banding, kursus singkat, atau pelatihan singkat']),
    warn=(['A course longer than 180 days normally needs a student stay permit rather than a visit visa.'],
          ['Kursus lebih dari 180 hari umumnya memerlukan izin tinggal pelajar, bukan visa kunjungan.']),
    faq=([['Can I study Bahasa Indonesia on a C9B visa?', 'Yes, C9B is the index for short Indonesian-language courses.']],
         [['Bisakah belajar Bahasa Indonesia dengan visa C9B?', 'Bisa, C9B adalah indeks untuk kursus singkat Bahasa Indonesia.']]),
    related=['student-kitas', 'single-entry-visa-c1', 'visa-extension'],
    kw='c9 c9a c9b visa kursus studi singkat short course study pelatihan training bahasa indonesia belajar')

add(key='c10', kind='C', slug='speaker-visa-c10', id_slug='visa-kunjungan-narasumber-c10', codes='C10 / C10A',
    name=('Speaker & Lecturer Visit Visa (C10)', 'Visa Kunjungan Narasumber dan Penceramah (C10)'),
    sub=('Visa Kunjungan Narasumber Kegiatan Bisnis', 'Speaker & Lecturer Visit Visa'),
    short=('Single-entry visa for speakers at business events and religious lecturers.',
           'Visa single entry untuk narasumber kegiatan bisnis dan penceramah agama.'),
    intro=(['The C10 visit visa is for foreigners who speak, present or lecture at meetings, incentives, conventions and exhibitions or similar events, and C10A is for religious speakers giving lectures or taking part in religious seminars.',
            'The invitation letter should describe the agenda and the material to be presented.'],
           ['Visa kunjungan C10 untuk orang asing yang menjadi narasumber, penyaji, atau penceramah pada pertemuan, insentif, konvensi, pameran, atau acara sejenis; C10A untuk penceramah agama yang memberi ceramah atau mengikuti seminar keagamaan.',
            'Surat undangan sebaiknya menjelaskan agenda dan materi yang akan disampaikan.']),
    purpose=('Speaking and lecturing at events and seminars', 'Menjadi narasumber atau penceramah di acara dan seminar'),
    who=(['Keynote speakers and panelists', 'Trainers and lecturers at seminars', 'Religious speakers invited by an organisation (C10A)'],
         ['Pembicara utama dan panelis', 'Pelatih dan dosen tamu pada seminar', 'Penceramah agama atas undangan lembaga (C10A)']),
    reqs=(['Invitation letter from the organiser that explains the agenda and the lecture or seminar material'],
          ['Surat undangan dari penyelenggara yang menjelaskan agenda dan materi ceramah atau seminar']),
    warn=(['Paid long-term teaching is work and needs a work permit, not a visit visa.'],
          ['Mengajar berbayar jangka panjang adalah pekerjaan dan memerlukan izin kerja, bukan visa kunjungan.']),
    faq=([['Can I be paid an honorarium?', 'A speaking engagement at a single event is covered, but regular paid teaching is not. Ask us if your arrangement is unusual.']],
         [['Bolehkah menerima honorarium?', 'Kegiatan berbicara pada satu acara tercakup, tetapi mengajar berbayar secara rutin tidak. Konsultasikan bila skema Anda tidak biasa.']]),
    related=['product-promotion-visa-c11', 'single-entry-visa-c1', 'visa-extension'],
    kw='c10 c10a visa pembicara narasumber speaker lecturer seminar penceramah ceramah konferensi conference keynote')

add(key='c11', kind='C', slug='product-promotion-visa-c11', id_slug='visa-kunjungan-promosi-produk-c11', codes='C11 / C11A',
    name=('Product & Service Promotion Visit Visa (C11)', 'Visa Kunjungan Promosi Produk dan Jasa (C11)'),
    sub=('Visa Kunjungan Promosi Produk dan Jasa', 'Product & Service Promotion Visit Visa'),
    short=('Single-entry visa for exhibitors promoting goods or services at MICE events.',
           'Visa single entry untuk peserta yang memasarkan barang atau jasa pada acara MICE.'),
    intro=(['The C11 visit visa is for foreigners who take part in meetings, incentives, conventions and exhibitions (MICE) to market goods or services as exhibitors. C11A is a variant limited to citizens of countries on Immigration\'s list.',
            'The visa covers promotion at the event, not ongoing sales operations in Indonesia.'],
           ['Visa kunjungan C11 untuk orang asing yang mengikuti pertemuan, insentif, konvensi, dan pameran (MICE) untuk memasarkan barang atau jasa sebagai peserta pameran. C11A adalah varian khusus bagi warga negara dalam daftar yang ditetapkan Imigrasi.',
            'Visa ini mencakup promosi pada acara, bukan operasi penjualan berkelanjutan di Indonesia.']),
    purpose=('Exhibiting and promoting goods or services', 'Berpameran dan mempromosikan barang atau jasa'),
    who=(['Exhibitors at trade shows and expos', 'Sales representatives joining marketing events', 'Delegations promoting products to Indonesian buyers'],
         ['Peserta pameran dagang dan expo', 'Perwakilan penjualan yang mengikuti acara pemasaran', 'Delegasi yang mempromosikan produk kepada pembeli Indonesia']),
    reqs=(['Statement or invitation from the government agency or private organiser of the event',
           'For C11A: proof that the applicant is a citizen of a country on Immigration\'s list'],
          ['Surat keterangan atau undangan dari instansi pemerintah atau lembaga swasta penyelenggara kegiatan',
           'Untuk C11A: bukti bahwa pemohon warga negara dari negara dalam daftar Imigrasi']),
    warn=(['Selling goods or services locally for payment is outside the visa.'],
          ['Menjual barang atau jasa secara lokal dengan imbalan di luar cakupan visa ini.']),
    faq=([['Can I take orders at the exhibition?', 'Promotion and marketing at the event are the purpose. Ask us before doing anything that looks like operating a business in Indonesia.']],
         [['Bolehkah menerima pesanan di pameran?', 'Tujuannya promosi dan pemasaran di acara. Tanyakan kepada kami sebelum melakukan kegiatan yang menyerupai menjalankan usaha di Indonesia.']]),
    related=['business-visa-c2', 'speaker-visa-c10', 'single-entry-visa-c1'],
    kw='c11 c11a visa pameran exhibitor expo trade show promosi produk product promotion mice pemasaran')

add(key='c12', kind='C', slug='pre-investment-visa-c12', id_slug='visa-kunjungan-pra-investasi-c12', codes='C12',
    name=('Pre-Investment Visit Visa (C12)', 'Visa Kunjungan Pra-Investasi (C12)'),
    sub=('Visa Kunjungan Pra-Investasi', 'Pre-Investment Visit Visa'),
    short=('Single-entry visa for site surveys and feasibility studies before investing in Indonesia.',
           'Visa single entry untuk survei lokasi dan studi kelayakan sebelum berinvestasi di Indonesia.'),
    intro=(['The C12 visit visa is for foreigners making pre-investment or start-up visits to Indonesia, including field surveys and feasibility studies. The initial stay can be 60 or 180 days and can be extended up to 12 months in total.',
            'It is the usual first step before setting up a PT PMA or applying for an investor stay permit.'],
           ['Visa kunjungan C12 untuk orang asing yang melakukan kunjungan prainvestasi atau memulai usaha di Indonesia, termasuk survei lapangan dan studi kelayakan. Izin tinggal awal bisa 60 atau 180 hari dan dapat diperpanjang hingga total 12 bulan.',
            'Ini langkah awal yang umum sebelum mendirikan PT PMA atau mengajukan izin tinggal investor.']),
    stay=('60 or 180 days from arrival (chosen at filing)', '60 atau 180 hari sejak kedatangan (dipilih saat pengajuan)'),
    ext=('Extendable up to 12 months in total', 'Dapat diperpanjang hingga total 12 bulan'),
    purpose=('Site surveys and feasibility studies', 'Survei lokasi dan studi kelayakan'),
    who=(['Investors exploring locations and partners', 'Business owners planning to set up a PT PMA', 'Teams carrying out feasibility studies'],
         ['Investor yang menjajaki lokasi dan mitra', 'Pemilik usaha yang berencana mendirikan PT PMA', 'Tim yang melakukan studi kelayakan']),
    reqs=(['Letter, invitation or correspondence from a government agency or private institution explaining the applicant\'s relationship and plans in Indonesia'],
          ['Surat, undangan, atau korespondensi dari instansi pemerintah atau lembaga swasta yang menjelaskan hubungan dan rencana pemohon di Indonesia']),
    warn=(['Active operation of the company or receiving salary is not covered: use the investor or work stay permit once the company is established.'],
          ['Menjalankan perusahaan secara aktif atau menerima gaji tidak tercakup: gunakan izin tinggal investor atau kerja setelah perusahaan berdiri.']),
    faq=([['What comes after C12?', 'Typically a PT PMA is set up, then an investor stay permit. We can plan the whole route with you.'],
          ['Is there a multiple-entry version?', 'Yes, D12, with 180 days per arrival. See the D12 page.']],
         [['Apa langkah setelah C12?', 'Biasanya PT PMA didirikan, lalu mengajukan izin tinggal investor. Kami dapat merencanakan seluruh jalurnya bersama Anda.'],
          ['Apakah ada versi multiple entry?', 'Ada, D12, dengan 180 hari per kedatangan. Lihat halaman D12.']]),
    related=['multiple-entry-visa-d12', 'pt-pma-company-setup', 'investor-kitas'],
    kw='c12 visa pra investasi pre investment survei feasibility studi kelayakan calon investor explore lokasi pt pma')

add(key='c13', kind='C', slug='join-vessel-visa-c13', id_slug='visa-kunjungan-bergabung-alat-angkut-c13', codes='C13',
    name=('Join-Vessel Visit Visa (C13)', 'Visa Kunjungan Awak Bergabung dengan Alat Angkut (C13)'),
    sub=('Visa Kunjungan Awak Bergabung dengan Alat Angkut', 'Join-Vessel Visit Visa'),
    short=('Single-entry visa for crew who join a vessel or craft located in Indonesia.',
           'Visa single entry untuk awak yang bergabung dengan kapal atau alat angkut di wilayah Indonesia.'),
    intro=(['The C13 visit visa is for crew members who enter Indonesia to join a vessel or other conveyance already in Indonesian territory (known as signing on or joining).',
            'It covers the journey to join the vessel; a seafarer who will work in Indonesian waters long-term needs the appropriate maritime work permit.'],
           ['Visa kunjungan C13 untuk awak yang masuk ke Indonesia untuk bergabung dengan kapal atau alat angkut yang sudah berada di wilayah Indonesia (sign on).',
            'Visa ini mencakup perjalanan untuk bergabung dengan kapal; pelaut yang akan bekerja jangka panjang di perairan Indonesia memerlukan izin kerja maritim yang sesuai.']),
    purpose=('Joining a vessel or conveyance in Indonesia', 'Bergabung dengan kapal atau alat angkut di Indonesia'),
    who=(['Seafarers joining yachts, cargo ships or offshore vessels', 'Crew changing over in Indonesian ports', 'Aircrew joining a craft located in Indonesia'],
         ['Pelaut yang bergabung dengan yacht, kapal kargo, atau kapal lepas pantai', 'Awak yang berganti kru di pelabuhan Indonesia', 'Awak pesawat yang bergabung dengan alat angkut di Indonesia']),
    reqs=(['Proof from a government agency or a company that the foreigner will join a vessel or conveyance located in Indonesia'],
          ['Bukti dari instansi pemerintah atau perusahaan bahwa orang asing akan bergabung dengan kapal atau alat angkut yang berada di Indonesia']),
    warn=([], []),
    faq=([['Is C13 the same as a seaman\'s work permit?', 'No. C13 is a visit visa to join the craft. Long-term maritime employment is covered by the maritime KITAS.']],
         [['Apakah C13 sama dengan izin kerja pelaut?', 'Tidak. C13 adalah visa kunjungan untuk bergabung dengan alat angkut. Pekerjaan maritim jangka panjang dicakup KITAS maritim.']]),
    related=['single-entry-visa-c1', 'visa-extension', 'work-kitas'],
    kw='c13 visa awak kapal pelaut crew vessel yacht join vessel sign on seafarer alat angkut')

add(key='c14', kind='C', slug='film-production-visa-c14', id_slug='visa-kunjungan-produksi-film-c14', codes='C14',
    name=('Film & Media Production Visit Visa (C14)', 'Visa Kunjungan Pembuatan dan Produksi Film (C14)'),
    sub=('Visa Kunjungan Pembuatan dan Produksi Film', 'Film & Media Production Visit Visa'),
    short=('Single-entry visa for filming music videos, documentaries, TV and similar productions in Indonesia.',
           'Visa single entry untuk pembuatan video musik, dokumenter, acara TV, dan produksi sejenis di Indonesia.'),
    intro=(['The C14 visit visa is for foreigners visiting Indonesia to make films, music videos, reality shows, documentaries, TV or radio programmes and similar productions that use Indonesian locations.',
            'A filming permit from the relevant government agency for the locations is part of the file.'],
           ['Visa kunjungan C14 untuk orang asing yang berkunjung ke Indonesia untuk membuat film, video musik, reality show, dokumenter, acara televisi, acara radio, dan produksi sejenis yang menggunakan lokasi di Indonesia.',
            'Izin penggunaan lokasi dari instansi pemerintah terkait menjadi bagian dari berkas.']),
    purpose=('Film, video and broadcast production in Indonesia', 'Produksi film, video, dan siaran di Indonesia'),
    who=(['Film crews and production companies', 'Music-video and documentary teams', 'TV and radio production teams'],
         ['Kru film dan rumah produksi', 'Tim video musik dan dokumenter', 'Tim produksi televisi dan radio']),
    reqs=(['Permit from the relevant government agency for using the filming locations in Indonesia'],
          ['Surat izin dari instansi pemerintah terkait penggunaan lokasi pengambilan gambar atau pembuatan film di Indonesia']),
    warn=(['Apply for the location permit before the visa: the permit is part of the file.'],
          ['Urus izin lokasi sebelum visa: izin tersebut bagian dari berkas.']),
    faq=([['Is there a multiple-entry version?', 'Yes, D14 allows repeated entries for longer productions. See the D14 page.']],
         [['Apakah ada versi multiple entry?', 'Ada, D14 memungkinkan masuk berulang untuk produksi yang lebih panjang. Lihat halaman D14.']]),
    related=['multiple-entry-visa-d14', 'media-press-visa-c5', 'single-entry-visa-c1'],
    kw='c14 visa film produksi production filming dokumenter video musik reality show tv crew shooting syuting')

add(key='c15', kind='C', slug='emergency-response-visa-c15', id_slug='visa-kunjungan-keadaan-darurat-c15', codes='C15',
    name=('Emergency Response Visit Visa (C15)', 'Visa Kunjungan Penanganan Keadaan Darurat (C15)'),
    sub=('Visa Kunjungan Penanganan Keadaan Darurat', 'Emergency Response Visit Visa'),
    short=('Single-entry visa for urgent, unplanned work that cannot be delegated to someone else.',
           'Visa single entry untuk pekerjaan darurat tak terencana yang tidak dapat diwakilkan.'),
    intro=(['The C15 visit visa is for urgent and pressing work that was not planned and cannot be handed to anyone else, for example responding to a natural disaster, a failure of main machinery or riots that need immediate handling.',
            'The key point is urgency: the file must show why the foreigner personally has to come.'],
           ['Visa kunjungan C15 untuk pekerjaan darurat dan mendesak yang tidak terencana dan tidak dapat diwakilkan, misalnya penanganan bencana alam, kerusakan mesin utama, atau huru-hara yang perlu segera ditangani.',
            'Intinya adalah urgensi: berkas harus menunjukkan mengapa orang asing tersebut harus datang sendiri.']),
    purpose=('Urgent emergency work', 'Pekerjaan darurat yang mendesak'),
    who=(['Technicians called in for a main-machinery failure', 'Specialists helping after a disaster', 'Experts needed to prevent serious loss to a company or the public'],
         ['Teknisi yang dipanggil karena kerusakan mesin utama', 'Spesialis yang membantu setelah bencana', 'Ahli yang dibutuhkan untuk mencegah kerugian serius bagi perusahaan atau masyarakat']),
    reqs=(['Statement from a government agency or private institution explaining the urgency and why the work cannot be delegated to another party'],
          ['Surat keterangan dari instansi pemerintah atau lembaga swasta yang menjelaskan urgensi dan alasan pekerjaan tidak dapat diwakilkan pihak lain']),
    warn=(['Recurring or planned maintenance is not an emergency: see the C19 and C20 visas.'],
          ['Perawatan rutin atau terencana bukan keadaan darurat: lihat visa C19 dan C20.']),
    faq=([['What counts as an emergency?', 'Natural disaster, failure of main machinery or unrest requiring immediate handling that cannot be delegated.']],
         [['Apa yang dianggap darurat?', 'Bencana alam, kerusakan mesin utama, atau kerusuhan yang perlu penanganan segera dan tidak dapat diwakilkan.']]),
    related=['machinery-installation-visa-c20', 'after-sales-service-visa-c19', 'single-entry-visa-c1'],
    kw='c15 visa darurat emergency mesin rusak breakdown bencana disaster mendesak urgent technician teknisi')

add(key='c16', kind='C', slug='industrial-instructor-visa-c16', id_slug='visa-kunjungan-instruktur-industri-c16', codes='C16',
    name=('Industrial Technology Instructor Visit Visa (C16)', 'Visa Kunjungan Instruktur Pengembangan Industri (C16)'),
    sub=('Visa Kunjungan Instruktur Pengembangan Industri', 'Industrial Technology Instructor Visit Visa'),
    short=('Single-entry visa for guidance and training on industrial technology and product quality.',
           'Visa single entry untuk bimbingan dan pelatihan teknologi industri dan mutu produk.'),
    intro=(['The C16 visit visa is for foreigners who give guidance, counselling and training on applying and innovating industrial technology to improve product quality and design, and on overseas marketing cooperation for Indonesia.',
            'The organiser, usually an agency or company, invites the instructor and describes the programme.'],
           ['Visa kunjungan C16 untuk orang asing yang memberi bimbingan, penyuluhan, dan pelatihan penerapan dan inovasi teknologi industri untuk meningkatkan mutu dan desain produk serta kerja sama pemasaran luar negeri bagi Indonesia.',
            'Penyelenggara, biasanya instansi atau perusahaan, mengundang instruktur dan menguraikan programnya.']),
    purpose=('Industrial technology guidance and training', 'Bimbingan dan pelatihan teknologi industri'),
    who=(['Technical trainers invited by a manufacturer', 'Experts supporting product design and quality improvement', 'Instructors in government industry-development programmes'],
         ['Pelatih teknis yang diundang produsen', 'Ahli yang mendukung desain produk dan peningkatan mutu', 'Instruktur pada program pengembangan industri pemerintah']),
    reqs=(['Invitation letter from the government agency or private institution that organises the activity'],
          ['Surat undangan dari instansi pemerintah atau lembaga swasta selaku penyelenggara kegiatan']),
    warn=([], []),
    faq=([['Can a company hire a foreign trainer for months on C16?', 'C16 is for guidance and training activity. Extended employment of a foreign expert is handled by a work permit.']],
         [['Bisakah perusahaan memakai pelatih asing berbulan-bulan dengan C16?', 'C16 untuk kegiatan bimbingan dan pelatihan. Pekerjaan jangka panjang tenaga ahli asing diurus dengan izin kerja.']]),
    related=['audit-inspection-visa-c17', 'machinery-installation-visa-c20', 'work-kitas'],
    kw='c16 visa instruktur industri industrial trainer pelatihan teknologi manufacture pabrik instructor')

add(key='c17', kind='C', slug='audit-inspection-visa-c17', id_slug='visa-kunjungan-audit-inspeksi-c17', codes='C17',
    name=('Audit, Quality Control & Inspection Visit Visa (C17)', 'Visa Kunjungan Audit, Kendali Mutu, dan Inspeksi (C17)'),
    sub=('Visa Kunjungan Audit, Kendali Mutu, dan Inspeksi Perusahaan', 'Audit, Quality Control & Inspection Visit Visa'),
    short=('Single-entry visa for audits, production quality control and inspections at branches in Indonesia.',
           'Visa single entry untuk audit, kendali mutu produksi, dan inspeksi pada cabang perusahaan di Indonesia.'),
    intro=(['The C17 visit visa is for foreigners who carry out audits, production quality control or inspections at a company branch in Indonesia.',
            'The invitation from the organiser should state what will be audited or inspected and for how long.'],
           ['Visa kunjungan C17 untuk orang asing yang melakukan audit, kendali mutu produksi, atau inspeksi pada cabang perusahaan di Indonesia.',
            'Surat undangan dari penyelenggara sebaiknya menyebutkan apa yang diaudit atau diinspeksi dan berapa lama.']),
    purpose=('Audit, quality control and inspection', 'Audit, kendali mutu, dan inspeksi'),
    who=(['Head-office auditors visiting an Indonesian branch', 'Quality inspectors for factories and suppliers', 'Certification and compliance assessors'],
         ['Auditor kantor pusat yang mengunjungi cabang di Indonesia', 'Inspektur mutu untuk pabrik dan pemasok', 'Asesor sertifikasi dan kepatuhan']),
    reqs=(['Invitation from a government agency or private institution (the organiser) describing the foreigner\'s activities in Indonesia'],
          ['Surat undangan dari instansi pemerintah atau lembaga swasta (penyelenggara) yang menjelaskan kegiatan orang asing di Indonesia']),
    warn=([], []),
    faq=([['Is there a multiple-entry version?', 'Yes, D17, for auditors who visit repeatedly. See the D17 page.']],
         [['Apakah ada versi multiple entry?', 'Ada, D17, untuk auditor yang sering berkunjung. Lihat halaman D17.']]),
    related=['multiple-entry-visa-d17', 'industrial-instructor-visa-c16', 'business-visa-c2'],
    kw='c17 visa audit inspeksi inspection quality control kendali mutu auditor cabang branch')

add(key='c18', kind='C', slug='work-trial-visa-c18', id_slug='visa-kunjungan-uji-kemampuan-kerja-c18', codes='C18',
    name=('Work Trial Visit Visa (C18)', 'Visa Kunjungan Uji Kemampuan Tenaga Kerja Asing (C18)'),
    sub=('Visa Kunjungan Uji Kemampuan Tenaga Kerja Asing', 'Work Trial Visit Visa'),
    short=('Single-entry visa for a candidate\'s work-skills trial at a company before hiring.',
           'Visa single entry untuk uji kemampuan kerja calon tenaga kerja asing di perusahaan sebelum direkrut.'),
    intro=(['The C18 visit visa is for foreign candidates who are invited to trial their working ability at a company before being hired.',
            'It is a trial, not employment: if the candidate is hired, the company proceeds with a work permit and a work stay permit.'],
           ['Visa kunjungan C18 untuk calon tenaga kerja asing yang diundang menguji kemampuan kerja di suatu perusahaan sebelum direkrut.',
            'Ini adalah uji coba, bukan pekerjaan: bila kandidat direkrut, perusahaan melanjutkan dengan izin kerja dan izin tinggal kerja.']),
    stay=('Short trial period, set by Immigration at issue (the Immigration visa page lists 90 days with no extension)',
          'Masa uji singkat yang ditetapkan Imigrasi saat visa terbit (halaman visa Imigrasi mencantumkan 90 hari tanpa perpanjangan)'),
    ext=('Check at filing: Immigration publishes the C18 rule in more than one place, so we confirm the current rule before you travel',
         'Dipastikan saat pengajuan: aturan C18 tercantum di lebih dari satu tempat pada Imigrasi, sehingga kami memastikan aturan terkini sebelum Anda berangkat'),
    purpose=('Trial of working ability at a company', 'Uji kemampuan kerja di perusahaan'),
    who=(['Skilled candidates invited for a trial by an Indonesian company', 'Companies that want to test a hire before sponsoring a work permit'],
         ['Kandidat terampil yang diundang uji coba oleh perusahaan Indonesia', 'Perusahaan yang ingin menguji calon sebelum menjadi sponsor izin kerja']),
    reqs=(['Invitation letter from a government agency or private company for the ability trial'],
          ['Surat undangan uji coba kemampuan dari instansi pemerintah atau perusahaan swasta']),
    warn=(['The trial must stay a trial: ongoing productive work or a salary needs the work permit route.'],
          ['Uji coba harus tetap berupa uji coba: pekerjaan produktif berkelanjutan atau gaji memerlukan jalur izin kerja.']),
    faq=([['What happens if the company hires me after the trial?', 'The company applies for the work authorisation (RPTKA and the work stay permit). See the Work KITAS page.']],
         [['Bagaimana jika perusahaan merekrut saya setelah uji coba?', 'Perusahaan mengajukan otorisasi kerja (RPTKA dan izin tinggal kerja). Lihat halaman KITAS Kerja.']]),
    related=['work-kitas', 'rptka-work-permit', 'single-entry-visa-c1'],
    kw='c18 visa uji coba kerja work trial calon tenaga kerja asing kandidat probation trial skill test')

add(key='c19', kind='C', slug='after-sales-service-visa-c19', id_slug='visa-kunjungan-layanan-purna-jual-c19', codes='C19',
    name=('After-Sales Service Visit Visa (C19)', 'Visa Kunjungan Layanan Purna Jual (C19)'),
    sub=('Visa Kunjungan Layanan Purna Jual', 'After-Sales Service Visit Visa'),
    short=('Single-entry visa for after-sales servicing of products sold to customers in Indonesia.',
           'Visa single entry untuk layanan purna jual atas produk yang telah dijual kepada konsumen di Indonesia.'),
    intro=(['The C19 visit visa is for foreigners who provide after-sales service for goods or products that have already been sold to customers in Indonesia.',
            'The file should explain the after-sales activity and attach supporting service documents.'],
           ['Visa kunjungan C19 untuk orang asing yang melakukan layanan purna jual atas barang atau produk yang telah dijual kepada konsumen di Indonesia.',
            'Berkas sebaiknya menjelaskan kegiatan purna jual dan melampirkan dokumen layanan pendukung.']),
    purpose=('After-sales service of sold goods or products', 'Layanan purna jual untuk barang atau produk yang sudah dijual'),
    who=(['Service engineers sent by a manufacturer', 'Technicians servicing equipment sold into Indonesia', 'Warranty and maintenance specialists'],
         ['Teknisi layanan yang dikirim produsen', 'Teknisi yang melayani peralatan yang dijual ke Indonesia', 'Spesialis garansi dan perawatan']),
    reqs=(['Documents that explain the after-sales activity to be done, plus the other after-sales documents (such as the sales or service agreement)'],
          ['Dokumen yang menjelaskan kegiatan purna jual yang akan dilakukan serta dokumen purna jual lainnya (misalnya perjanjian jual beli atau layanan)']),
    warn=([], []),
    faq=([['How is C19 different from C20?', 'C19 is servicing goods already sold; C20 is installing and repairing machinery as part of a purchase from abroad.']],
         [['Apa beda C19 dengan C20?', 'C19 untuk layanan atas barang yang sudah dijual; C20 untuk pemasangan dan perbaikan mesin sebagai bagian pembelian dari luar negeri.']]),
    related=['machinery-installation-visa-c20', 'emergency-response-visa-c15', 'single-entry-visa-c1'],
    kw='c19 visa purna jual after sales service servis teknisi maintenance garansi warranty')

add(key='c20', kind='C', slug='machinery-installation-visa-c20', id_slug='visa-kunjungan-pemasangan-mesin-c20', codes='C20',
    name=('Machinery Installation & Repair Visit Visa (C20)', 'Visa Kunjungan Pemasangan dan Perbaikan Mesin (C20)'),
    sub=('Visa Kunjungan Pemasangan dan Perbaikan Mesin', 'Machinery Installation & Repair Visit Visa'),
    short=('Single-entry visa for installing or repairing machinery bought from abroad.',
           'Visa single entry untuk memasang atau memperbaiki mesin yang dibeli dari luar negeri.'),
    intro=(['The C20 visit visa is for foreigners who install or repair machinery in Indonesia as part of a purchase of machinery from abroad.',
            'A letter from the buyer or the supplier should explain that installation or repair must be done by this person.'],
           ['Visa kunjungan C20 untuk orang asing yang memasang atau memperbaiki mesin di Indonesia sebagai bagian dari pembelian mesin dari luar negeri.',
            'Surat dari pembeli atau pemasok sebaiknya menjelaskan bahwa pemasangan atau perbaikan harus dilakukan oleh orang tersebut.']),
    purpose=('Installing and repairing machinery bought from abroad', 'Memasang dan memperbaiki mesin yang dibeli dari luar negeri'),
    who=(['Engineers commissioning imported production lines', 'Technicians installing equipment for an Indonesian buyer', 'Specialists repairing imported machines'],
         ['Insinyur yang menjalankan lini produksi impor', 'Teknisi yang memasang peralatan untuk pembeli di Indonesia', 'Spesialis yang memperbaiki mesin impor']),
    reqs=(['Letter from a government agency or private company explaining that the installation or repair that comes with the purchase has to be done by this foreigner'],
          ['Surat dari instansi pemerintah atau perusahaan swasta yang menerangkan bahwa layanan pemasangan dan perbaikan dari pembelian barang harus dilakukan oleh orang asing tersebut']),
    warn=([], []),
    faq=([['Can I stay for the whole commissioning project?', 'Initial stay is 60 days and can be extended to 180 days in total. For longer projects ask us about a work permit.']],
         [['Bolehkah tinggal selama seluruh proyek komisioning?', 'Masa tinggal awal 60 hari dan dapat diperpanjang hingga total 180 hari. Untuk proyek lebih panjang tanyakan kepada kami tentang izin kerja.']]),
    related=['after-sales-service-visa-c19', 'emergency-response-visa-c15', 'work-kitas'],
    kw='c20 visa pemasangan mesin machinery installation repair perbaikan engineer teknisi commissioning')

add(key='c21', kind='C', slug='court-proceedings-visa-c21', id_slug='visa-kunjungan-proses-peradilan-c21', codes='C21',
    name=('Court Proceedings Visit Visa (C21)', 'Visa Kunjungan Menghadiri Proses Peradilan (C21)'),
    sub=('Visa Kunjungan Menghadiri Proses Peradilan', 'Court Proceedings Visit Visa'),
    short=('Single-entry visa for answering a summons in Indonesian court proceedings.',
           'Visa single entry untuk memenuhi panggilan dalam proses peradilan di Indonesia.'),
    intro=(['The C21 visit visa is for foreigners who come to Indonesia to answer a summons in legal proceedings, for example as a witness or party.',
            'The summons or a statement from the competent law-enforcement agency is the main supporting document.'],
           ['Visa kunjungan C21 untuk orang asing yang datang ke Indonesia memenuhi panggilan dalam proses peradilan, misalnya sebagai saksi atau pihak berperkara.',
            'Surat panggilan atau surat keterangan dari instansi penegak hukum yang berwenang menjadi dokumen pendukung utama.']),
    purpose=('Attending court proceedings', 'Menghadiri proses peradilan'),
    who=(['Witnesses summoned to an Indonesian court', 'Parties to proceedings in Indonesia', 'Legal representatives who must attend in person'],
         ['Saksi yang dipanggil pengadilan Indonesia', 'Pihak yang berperkara di Indonesia', 'Perwakilan hukum yang harus hadir langsung']),
    reqs=(['Court summons, or a statement from the competent law-enforcement government agency'],
          ['Surat panggilan pengadilan atau surat keterangan dari instansi pemerintah penegak hukum yang berwenang']),
    warn=(['Proceedings can run longer than expected: keep the court schedule so an extension can be supported.'],
          ['Persidangan bisa lebih lama dari perkiraan: simpan jadwal sidang agar perpanjangan dapat didukung.']),
    faq=([['Can the stay be extended while the case continues?', 'Yes, in 60-day steps up to 180 days in total, filed online by the sponsor.']],
         [['Apakah masa tinggal dapat diperpanjang selama perkara berlanjut?', 'Bisa, tiap 60 hari hingga total 180 hari, diajukan penjamin secara online.']]),
    related=['single-entry-visa-c1', 'visa-extension', 'business-visa-c2'],
    kw='c21 visa pengadilan court proceedings saksi witness sidang hukum peradilan panggilan summons')

add(key='c22', kind='C', slug='internship-visa-c22', id_slug='visa-kunjungan-pemagangan-c22', codes='C22 / C22A / C22B',
    name=('Internship Visit Visa (C22)', 'Visa Kunjungan Pemagangan (C22)'),
    sub=('Visa Kunjungan Pemagangan', 'Internship Visit Visa'),
    short=('Single-entry visa for internships: academic (C22A) and competence development (C22B).',
           'Visa single entry untuk pemagangan: akademik (C22A) dan pengembangan kompetensi (C22B).'),
    intro=(['The C22 family is for internships in Indonesia. C22A covers internships that meet academic requirements of a foreign school or university, and C22B covers internships for competence development at a company, office or other workplace.',
            'The initial stay is up to 180 days and can be extended in 180-day steps up to 12 months in total.'],
           ['Keluarga C22 untuk pemagangan di Indonesia. C22A mencakup pemagangan untuk memenuhi persyaratan akademik institusi pendidikan luar negeri, dan C22B mencakup pemagangan pengembangan kompetensi di perusahaan, kantor, atau tempat kerja lainnya.',
            'Izin tinggal awal hingga 180 hari dan dapat diperpanjang tiap 180 hari hingga total 12 bulan.']),
    stay=('Up to 180 days from arrival', 'Hingga 180 hari sejak kedatangan'),
    ext=('Extendable in 180-day steps up to 12 months in total', 'Dapat diperpanjang tiap 180 hari hingga total 12 bulan'),
    purpose=('Academic and competence-development internships', 'Pemagangan akademik dan pengembangan kompetensi'),
    who=(['University students completing an overseas internship requirement (C22A)', 'Graduates developing skills at an Indonesian company (C22B)', 'Interns placed by a foreign institution or an exchange programme'],
         ['Mahasiswa yang memenuhi syarat magang luar negeri (C22A)', 'Lulusan yang mengembangkan kompetensi di perusahaan Indonesia (C22B)', 'Peserta magang yang ditempatkan lembaga asing atau program pertukaran']),
    reqs=(['Internship agreement, or a statement from the government agency or private institution hosting the internship'],
          ['Perjanjian pemagangan atau surat keterangan dari instansi pemerintah atau lembaga swasta penyelenggara pemagangan']),
    warn=(['An internship is not paid employment: if the company wants to pay a salary or keep you on, ask us about a work permit.'],
          ['Pemagangan bukan pekerjaan berbayar: bila perusahaan ingin menggaji atau mempekerjakan Anda, tanyakan kepada kami tentang izin kerja.']),
    faq=([['What is the difference between C22A and C22B?', 'C22A is an academic internship for a foreign education institution; C22B is an internship for developing competence at a workplace.']],
         [['Apa beda C22A dan C22B?', 'C22A pemagangan akademik untuk institusi pendidikan luar negeri; C22B pemagangan pengembangan kompetensi di tempat kerja.']]),
    related=['student-kitas', 'work-kitas', 'visa-extension'],
    kw='c22 c22a c22b visa magang internship pemagangan intern mahasiswa student praktik kerja')

# ---- multiple entry (D) ----
D_COMMON_WARN = (['Each arrival is limited to the stay stated on the visa: leaving and re-entering does not reset a stay that is still running, so ask us if you plan long repeated visits.'],
                 ['Setiap kedatangan dibatasi masa tinggal yang tertera pada visa: keluar lalu masuk kembali tidak mengatur ulang masa tinggal yang masih berjalan, jadi tanyakan kepada kami bila berencana kunjungan panjang berulang.'])

add(key='d2', kind='D', slug='multiple-entry-visa-d2', id_slug='visa-kunjungan-bisnis-d2', codes='D2',
    name=('Multiple Entry Business Visit Visa (D2)', 'Visa Kunjungan Bisnis Multiple Entry (D2)'),
    sub=('Visa Kunjungan Bisnis Beberapa Kali Perjalanan', 'Multiple Entry Business Visit Visa'),
    short=('Multiple-entry business visa: meetings, negotiations and purchasing trips over 1 to 2 years.',
           'Visa bisnis multiple entry: rapat, negosiasi, dan perjalanan pembelian selama 1 hingga 2 tahun.'),
    intro=(['The D2 visa is the multiple-entry version of the business visit visa. It suits people who come to Indonesia often for meetings, negotiations, signing business agreements, inspecting goods at offices, factories or production sites, and buying goods.',
            'Each arrival allows up to 60 days, and the visa stays valid for the term you choose.'],
           ['Visa D2 adalah versi multiple entry dari visa kunjungan bisnis. Cocok bagi yang sering datang ke Indonesia untuk rapat, negosiasi, penandatanganan perjanjian bisnis, pengecekan barang di kantor, pabrik, atau lokasi produksi, dan pembelian barang.',
            'Setiap kedatangan diizinkan hingga 60 hari, dan visa tetap berlaku sesuai jangka yang dipilih.']),
    purpose=('Business meetings, negotiations and purchasing', 'Rapat bisnis, negosiasi, dan pembelian barang'),
    who=(['Buyers and sourcing agents who visit often', 'Executives of foreign companies with Indonesian partners', 'Consultants and business developers with recurring meetings'],
         ['Pembeli dan agen sourcing yang sering berkunjung', 'Eksekutif perusahaan asing dengan mitra di Indonesia', 'Konsultan dan business developer dengan pertemuan berulang']),
    reqs=(['Letter, invitation or correspondence from a government agency or private institution explaining the applicant\'s relationship, or a letter from a spouse or Indonesian parent explaining the family tie and the activities in Indonesia, with a family card'],
          ['Surat keterangan, undangan, atau korespondensi dari instansi pemerintah atau lembaga swasta yang menjelaskan hubungan pemohon, atau surat dari suami/istri atau orang tua WNI yang menjelaskan ikatan keluarga dan kegiatan di Indonesia, dilengkapi kartu keluarga']),
    warn=D_COMMON_WARN,
    faq=([['How is D2 different from C2?', 'C2 allows one entry; D2 allows repeated entries during its validity, which suits frequent business travellers.']],
         [['Apa beda D2 dengan C2?', 'C2 untuk satu kali masuk; D2 untuk masuk berulang selama masa berlakunya, cocok bagi pelaku bisnis yang sering bepergian.']]),
    related=['business-visa-c2', 'multiple-entry-visa-d1', 'visa-extension'],
    kw='d2 visa bisnis multiple entry business meeting rapat negosiasi pembelian buyer berkali kali')

add(key='d3', kind='D', slug='multiple-entry-visa-d3', id_slug='visa-kunjungan-berobat-d3', codes='D3',
    name=('Multiple Entry Medical Visit Visa (D3)', 'Visa Kunjungan Perawatan Kesehatan Multiple Entry (D3)'),
    sub=('Visa Kunjungan Perawatan Kesehatan Beberapa Kali Perjalanan', 'Multiple Entry Medical Visit Visa'),
    short=('Multiple-entry visa for patients who return to Indonesia for repeated treatment over 1 to 2 years.',
           'Visa multiple entry untuk pasien yang kembali berobat ke Indonesia selama 1 hingga 2 tahun.'),
    intro=(['The D3 visa is the multiple-entry version of the medical visit visa, for patients who return to Indonesia for staged treatment or regular follow-up over one or two years.',
            'Each arrival allows up to 60 days, with extensions up to 180 days per stay when treatment requires it.'],
           ['Visa D3 adalah versi multiple entry dari visa kunjungan berobat, untuk pasien yang kembali ke Indonesia menjalani pengobatan bertahap atau kontrol rutin selama satu atau dua tahun.',
            'Setiap kedatangan diizinkan hingga 60 hari, dengan perpanjangan hingga 180 hari per masa tinggal bila pengobatan memerlukannya.']),
    purpose=('Repeated medical treatment visits', 'Kunjungan berobat berulang'),
    who=(['Patients with staged or long treatment plans', 'People under regular specialist follow-up in Indonesia', 'Families travelling with a patient'],
         ['Pasien dengan rencana pengobatan bertahap atau panjang', 'Orang yang menjalani kontrol spesialis rutin di Indonesia', 'Keluarga yang menemani pasien']),
    reqs=(['Statement from a government agency or private institution, or the applicant\'s own statement, that treatment will take place in Indonesia'],
          ['Surat keterangan dari instansi pemerintah atau lembaga swasta, atau pernyataan pemohon, bahwa akan menjalani pengobatan di Indonesia']),
    warn=D_COMMON_WARN,
    faq=([['Is the D3 term 1 or 2 years?', 'The term is chosen when the visa is filed, typically 1 or 2 years.']],
         [['Apakah jangka D3 1 atau 2 tahun?', 'Jangka dipilih saat visa diajukan, umumnya 1 atau 2 tahun.']]),
    related=['medical-visit-visa-c3', 'multiple-entry-visa-d1', 'visa-extension'],
    kw='d3 visa berobat medical multiple entry pasien kontrol berulang treatment follow up')

add(key='d4', kind='D', slug='multiple-entry-visa-d4', id_slug='visa-kunjungan-tugas-pemerintah-d4', codes='D4',
    name=('Multiple Entry Government Assignment Visit Visa (D4)', 'Visa Kunjungan Penugasan Pemerintah Multiple Entry (D4)'),
    sub=('Visa Kunjungan Penugasan Pemerintah Beberapa Kali Perjalanan', 'Multiple Entry Government Assignment Visit Visa'),
    short=('Multiple-entry visa for repeated official government duties in Indonesia.',
           'Visa multiple entry untuk tugas pemerintahan resmi yang berulang di Indonesia.'),
    intro=(['The D4 visa is the multiple-entry version of the government assignment visit visa, for people with recurring official duties or visits in Indonesia.',
            'Immigration\'s public page for D4 is very short, so we confirm the current terms and supporting letters for your assignment before filing.'],
           ['Visa D4 adalah versi multiple entry dari visa kunjungan penugasan pemerintah, untuk orang dengan tugas atau kunjungan resmi yang berulang di Indonesia.',
            'Halaman publik D4 pada Imigrasi sangat singkat, sehingga kami memastikan ketentuan terkini dan surat pendukung untuk penugasan Anda sebelum pengajuan.']),
    purpose=('Repeated official government duties', 'Tugas pemerintahan resmi yang berulang'),
    who=(['Officials with recurring Indonesian assignments', 'Staff of international organisations on regular official missions'],
         ['Pejabat dengan penugasan berulang di Indonesia', 'Staf organisasi internasional dalam misi resmi berkala']),
    reqs=(['Invitation or statement letter from the Indonesian government agency'],
          ['Surat undangan atau keterangan dari instansi pemerintah']),
    warn=D_COMMON_WARN,
    faq=([['Is D4 the same as C4?', 'D4 allows repeated entries; C4 allows a single entry. The purpose is the same.']],
         [['Apakah D4 sama dengan C4?', 'D4 untuk masuk berulang; C4 untuk satu kali masuk. Tujuannya sama.']]),
    related=['government-assignment-visa-c4', 'multiple-entry-visa-d1', 'visa-extension'],
    kw='d4 visa tugas pemerintah government multiple entry berulang official')

add(key='d7', kind='D', slug='multiple-entry-visa-d7', id_slug='visa-kunjungan-seni-budaya-d7', codes='D7',
    name=('Multiple Entry Arts & Culture Visit Visa (D7)', 'Visa Kunjungan Seni dan Budaya Multiple Entry (D7)'),
    sub=('Visa Kunjungan Penampilan Seni dan Budaya Beberapa Kali Perjalanan', 'Multiple Entry Arts & Culture Visit Visa'),
    short=('Multiple-entry visa for artists and performers, with 30 days per arrival.',
           'Visa multiple entry untuk seniman dan penampil, dengan 30 hari per kedatangan.'),
    intro=(['The D7 visa is the multiple-entry version of the arts and culture visit visa for artists, musicians and performers who appear in Indonesia repeatedly, for example a touring act or a recurring festival.',
            'Each arrival allows 30 days, and the stay cannot be extended or converted into another stay permit.'],
           ['Visa D7 adalah versi multiple entry dari visa kunjungan seni dan budaya untuk seniman, musisi, dan penampil yang tampil berulang di Indonesia, misalnya tur atau festival rutin.',
            'Setiap kedatangan diizinkan 30 hari, dan masa tinggal tidak dapat diperpanjang atau dialihkan ke izin tinggal lain.']),
    stay=('30 days on each arrival', '30 hari pada setiap kedatangan'),
    ext=('Not extendable and not convertible to another stay permit', 'Tidak dapat diperpanjang dan tidak dapat dialihkan ke izin tinggal lain'),
    purpose=('Repeated arts, culture and music performances', 'Penampilan seni, budaya, dan musik berulang'),
    who=(['Touring musicians and bands', 'Performers with recurring Indonesian engagements', 'Artists appearing at annual festivals'],
         ['Musisi dan band yang tur', 'Penampil dengan jadwal rutin di Indonesia', 'Seniman yang tampil pada festival tahunan']),
    reqs=(['Invitation letter from the event organiser (general arts and culture), or',
           'Visa application letter from the impresario plus the cooperation contract with the organiser (music performers and supporting staff)'],
          ['Surat undangan dari penyelenggara kegiatan (seni dan budaya umum), atau',
           'Surat permohonan visa dari impresariat dan kontrak kerja sama dengan penyelenggara (penampil musik dan pendukung)']),
    warn=(['The 30-day limit applies to each arrival and the stay cannot be extended.'],
          ['Batas 30 hari berlaku pada setiap kedatangan dan masa tinggal tidak dapat diperpanjang.']),
    faq=([['What is the difference between C7 and D7?', 'C7 covers one entry; D7 allows repeated entries over its validity, each with 30 days.']],
         [['Apa beda C7 dan D7?', 'C7 untuk satu kali masuk; D7 memungkinkan masuk berulang selama masa berlaku, masing-masing 30 hari.']]),
    related=['arts-culture-performance-visa-c7', 'multiple-entry-visa-d1', 'single-entry-visa-c1'],
    kw='d7 visa seni budaya musik multiple entry musisi penampil tur festival arts culture touring')

add(key='d8', kind='D', slug='multiple-entry-visa-d8', id_slug='visa-kunjungan-olahraga-d8', codes='D8',
    name=('Multiple Entry Sports Visit Visa (D8)', 'Visa Kunjungan Olahraga Multiple Entry (D8)'),
    sub=('Visa Kunjungan Kegiatan Olahraga Beberapa Kali Perjalanan', 'Multiple Entry Sports Visit Visa'),
    short=('Multiple-entry visa for athletes and officials who return for sports events.',
           'Visa multiple entry untuk atlet dan ofisial yang kembali mengikuti kegiatan olahraga.'),
    intro=(['The D8 visa is the multiple-entry version of the sports visit visa, for athletes, coaches and officials who return for non-commercial sporting events in Indonesia.',
            'Immigration\'s public page for D8 is very short, so we confirm the current terms and invitations needed for your events before filing.'],
           ['Visa D8 adalah versi multiple entry dari visa kunjungan olahraga, untuk atlet, pelatih, dan ofisial yang kembali mengikuti kegiatan olahraga non-komersial di Indonesia.',
            'Halaman publik D8 pada Imigrasi sangat singkat, sehingga kami memastikan ketentuan terkini dan undangan yang diperlukan untuk acara Anda sebelum pengajuan.']),
    purpose=('Repeated non-commercial sports events', 'Kegiatan olahraga non-komersial berulang'),
    who=(['Athletes in regular regional championships', 'Coaches and team officials who travel repeatedly', 'Federation delegations'],
         ['Atlet pada kejuaraan regional berkala', 'Pelatih dan ofisial tim yang sering datang', 'Delegasi federasi']),
    reqs=(['Invitation letter and sponsor letter from the event organiser'],
          ['Surat undangan dan surat penjamin dari penyelenggara kegiatan']),
    warn=D_COMMON_WARN,
    faq=([['Is D8 the same as C8?', 'D8 allows repeated entries; C8 allows a single entry.']],
         [['Apakah D8 sama dengan C8?', 'D8 untuk masuk berulang; C8 untuk satu kali masuk.']]),
    related=['sports-visa-c8', 'multiple-entry-visa-d1', 'visa-extension'],
    kw='d8 visa olahraga sports multiple entry atlet athlete kejuaraan championship')

add(key='d12', kind='D', slug='multiple-entry-visa-d12', id_slug='visa-kunjungan-pra-investasi-d12', codes='D12',
    name=('Multiple Entry Pre-Investment Visit Visa (D12)', 'Visa Kunjungan Pra-Investasi Multiple Entry (D12)'),
    sub=('Visa Kunjungan Pra-Investasi Beberapa Kali Perjalanan', 'Multiple Entry Pre-Investment Visit Visa'),
    short=('Multiple-entry pre-investment visa with up to 180 days on each arrival.',
           'Visa pra-investasi multiple entry dengan hingga 180 hari pada setiap kedatangan.'),
    intro=(['The D12 visa is the multiple-entry version of the pre-investment visa, for investors who explore Indonesia over several trips, with a stay of up to 180 days per arrival.',
            'The stay can be extended once, up to 12 months in total, or 2 years depending on the term of the visa you chose.'],
           ['Visa D12 adalah versi multiple entry dari visa pra-investasi, untuk investor yang menjajaki Indonesia melalui beberapa perjalanan, dengan masa tinggal hingga 180 hari per kedatangan.',
            'Masa tinggal dapat diperpanjang satu kali, hingga total 12 bulan, atau 2 tahun tergantung jangka visa yang dipilih.']),
    stay=('Up to 180 days on each arrival', 'Hingga 180 hari pada setiap kedatangan'),
    ext=('Extendable once, up to 12 months in total (or 2 years, depending on the visa term chosen)',
         'Dapat diperpanjang satu kali, hingga total 12 bulan (atau 2 tahun, tergantung jangka visa yang dipilih)'),
    purpose=('Repeated pre-investment visits and surveys', 'Kunjungan prainvestasi dan survei berulang'),
    who=(['Investors visiting several regions over time', 'Founders preparing a PT PMA across multiple trips', 'Teams with long feasibility studies'],
         ['Investor yang mengunjungi beberapa daerah secara bertahap', 'Pendiri yang menyiapkan PT PMA melalui beberapa perjalanan', 'Tim dengan studi kelayakan panjang']),
    reqs=(['Letter, invitation or correspondence from a government agency or private institution explaining the applicant\'s relationship and plans in Indonesia'],
          ['Surat, undangan, atau korespondensi dari instansi pemerintah atau lembaga swasta yang menjelaskan hubungan dan rencana pemohon di Indonesia']),
    warn=(['Operating the company or taking a salary is not covered: use the investor or work stay permit once the company is established.'],
          ['Menjalankan perusahaan atau menerima gaji tidak tercakup: gunakan izin tinggal investor atau kerja setelah perusahaan berdiri.']),
    faq=([['What is the difference between C12 and D12?', 'C12 allows one entry; D12 allows repeated entries and up to 180 days per arrival.']],
         [['Apa beda C12 dan D12?', 'C12 untuk satu kali masuk; D12 untuk masuk berulang dan hingga 180 hari per kedatangan.']]),
    related=['pre-investment-visa-c12', 'pt-pma-company-setup', 'investor-kitas'],
    kw='d12 visa pra investasi pre investment multiple entry investor survei feasibility berulang')

add(key='d14', kind='D', slug='multiple-entry-visa-d14', id_slug='visa-kunjungan-produksi-film-d14', codes='D14',
    name=('Multiple Entry Film Production Visit Visa (D14)', 'Visa Kunjungan Produksi Film Multiple Entry (D14)'),
    sub=('Visa Kunjungan Pembuatan dan Produksi Film Beberapa Kali Perjalanan', 'Multiple Entry Film Production Visit Visa'),
    short=('Multiple-entry visa for productions that need several shooting trips to Indonesia.',
           'Visa multiple entry untuk produksi yang membutuhkan beberapa kali perjalanan syuting ke Indonesia.'),
    intro=(['The D14 visa is the multiple-entry version of the film production visit visa, for crews that make repeated shooting trips to Indonesia for films, music videos, documentaries and similar productions.',
            'A filming permit from the relevant government agency for the locations is part of the file.'],
           ['Visa D14 adalah versi multiple entry dari visa kunjungan produksi film, untuk kru yang melakukan perjalanan syuting berulang ke Indonesia untuk film, video musik, dokumenter, dan produksi sejenis.',
            'Izin penggunaan lokasi dari instansi pemerintah terkait menjadi bagian dari berkas.']),
    purpose=('Repeated film and media production trips', 'Perjalanan produksi film dan media berulang'),
    who=(['Production companies shooting a series', 'Documentary crews with several shooting blocks', 'Recurring TV or travel-show productions'],
         ['Rumah produksi yang syuting serial', 'Kru dokumenter dengan beberapa blok syuting', 'Produksi acara TV atau travel yang berulang']),
    reqs=(['Permit from the relevant government agency for using the filming locations in Indonesia'],
          ['Surat izin dari instansi pemerintah terkait penggunaan lokasi pengambilan gambar atau pembuatan film di Indonesia']),
    warn=D_COMMON_WARN,
    faq=([['What is the difference between C14 and D14?', 'C14 allows one entry; D14 allows repeated entries over its validity.']],
         [['Apa beda C14 dan D14?', 'C14 untuk satu kali masuk; D14 untuk masuk berulang selama masa berlakunya.']]),
    related=['film-production-visa-c14', 'multiple-entry-visa-d1', 'media-press-visa-c5'],
    kw='d14 visa film produksi multiple entry syuting shooting dokumenter crew berulang')

add(key='d17', kind='D', slug='multiple-entry-visa-d17', id_slug='visa-kunjungan-audit-inspeksi-d17', codes='D17',
    name=('Multiple Entry Audit & Inspection Visit Visa (D17)', 'Visa Kunjungan Audit dan Inspeksi Multiple Entry (D17)'),
    sub=('Visa Kunjungan Audit, Kendali Mutu, dan Inspeksi Beberapa Kali Perjalanan', 'Multiple Entry Audit & Inspection Visit Visa'),
    short=('Multiple-entry visa for auditors and inspectors who visit branches and factories regularly.',
           'Visa multiple entry untuk auditor dan inspektur yang rutin mengunjungi cabang dan pabrik.'),
    intro=(['The D17 visa is the multiple-entry version of the audit and inspection visit visa, for auditors, quality-control staff and inspectors who visit Indonesian branches or factories on a regular schedule.',
            'The invitation should state the audit or inspection activities to be done in Indonesia.'],
           ['Visa D17 adalah versi multiple entry dari visa kunjungan audit dan inspeksi, untuk auditor, staf kendali mutu, dan inspektur yang berkunjung ke cabang atau pabrik di Indonesia secara berkala.',
            'Surat undangan sebaiknya menyebutkan kegiatan audit atau inspeksi yang akan dilakukan di Indonesia.']),
    purpose=('Recurring audit, quality control and inspection visits', 'Kunjungan audit, kendali mutu, dan inspeksi berkala'),
    who=(['Head-office auditors with a regular audit calendar', 'Quality inspectors for several Indonesian sites', 'Compliance assessors visiting subsidiaries'],
         ['Auditor kantor pusat dengan kalender audit rutin', 'Inspektur mutu untuk beberapa lokasi di Indonesia', 'Asesor kepatuhan yang mengunjungi anak perusahaan']),
    reqs=(['Invitation from a government agency or private institution (the organiser) describing the foreigner\'s activities in Indonesia'],
          ['Surat undangan dari instansi pemerintah atau lembaga swasta (penyelenggara) yang menjelaskan kegiatan orang asing di Indonesia']),
    warn=D_COMMON_WARN,
    faq=([['What is the difference between C17 and D17?', 'C17 allows one entry; D17 allows repeated entries over its validity.']],
         [['Apa beda C17 dan D17?', 'C17 untuk satu kali masuk; D17 untuk masuk berulang selama masa berlakunya.']]),
    related=['audit-inspection-visa-c17', 'multiple-entry-visa-d1', 'business-visa-c2'],
    kw='d17 visa audit inspeksi inspection multiple entry auditor kendali mutu quality control berulang')


# ---------------------------------------------------------------- builder
def build(g):
    kind = g['kind']
    stay = g.get('stay') or (C_STAY if kind == 'C' else D_STAY)
    ext = g.get('ext') or (C_EXT if kind == 'C' else D_EXT)
    entry = ('Single entry', 'Satu kali masuk') if kind == 'C' else ('Multiple entry', 'Beberapa kali masuk')
    steps_en, steps_id = steps(
        ['Purpose consultation', 'We confirm that this visa matches your planned activities and the sponsor you will use, so you never breach visa conditions.'],
        ['Konsultasi tujuan', 'Kami memastikan visa ini sesuai dengan kegiatan yang direncanakan dan penjamin yang akan dipakai, agar Anda tidak melanggar ketentuan visa.'],
        kind)

    def facts(lang):
        i = 0 if lang == 'en' else 1
        rows = [
            ['Immigration index' if i == 0 else 'Indeks Imigrasi', g['codes']],
            ['Entry type' if i == 0 else 'Jenis masuk', entry[i]],
            ['Initial stay' if i == 0 else 'Masa tinggal', stay[i]],
            ['Extension' if i == 0 else 'Perpanjangan', ext[i]],
        ]
        if kind == 'D':
            rows.append(['Visa validity' if i == 0 else 'Masa berlaku visa', D_VALID[i]])
        rows += [
            ['Purpose' if i == 0 else 'Tujuan', g['purpose'][i]],
            ['Right to work' if i == 0 else 'Boleh bekerja',
             'No: only the activity named in the visa' if i == 0 else 'Tidak: hanya kegiatan yang tertera pada visa'],
            ['Sponsor' if i == 0 else 'Penjamin',
             'Required: an Indonesian sponsor files online' if i == 0 else 'Wajib: penjamin di Indonesia mengajukan secara online'],
            ['Estimated timeline' if i == 0 else 'Estimasi proses',
             'Immigration targets about 5 working days after payment; allow extra time to prepare documents' if i == 0
             else 'Target Imigrasi sekitar 5 hari kerja setelah pembayaran; sediakan waktu tambahan untuk menyiapkan dokumen'],
        ]
        return rows

    def lang_block(i):
        en = (i == 0)
        steps_ = steps_en if en else steps_id
        warn_common = (
            ['This visa does not allow you to sell goods or services, or to receive pay or fees from individuals or companies in Indonesia.',
             'The e-Visa must be used within 90 days of issue. Visa validity and length of stay are different things: always check the stay printed on your visa.']
            if en else
            ['Visa ini tidak mengizinkan menjual barang atau jasa, maupun menerima upah atau imbalan dari perorangan atau perusahaan di Indonesia.',
             'e-Visa harus digunakan dalam 90 hari sejak diterbitkan. Masa berlaku visa berbeda dengan lama masa tinggal: selalu periksa masa tinggal yang tertera pada visa Anda.'])
        faq_common = (
            [['Can I work on this visa?', 'No. It covers the activity described above only. Paid work needs a work permit and a work stay permit.'],
             ['Do I need a sponsor?', 'Yes. An Indonesian sponsor (company, agency or individual) files the application online. We help prepare and check the sponsor and applicant documents.']]
            if en else
            [['Bolehkah bekerja dengan visa ini?', 'Tidak. Visa ini hanya mencakup kegiatan yang diuraikan di atas. Pekerjaan berbayar memerlukan izin kerja dan izin tinggal kerja.'],
             ['Apakah perlu penjamin?', 'Perlu. Penjamin di Indonesia (perusahaan, instansi, atau perorangan) mengajukan permohonan secara online. Kami membantu menyiapkan dan memeriksa dokumen penjamin dan pemohon.']])
        return {
            'name': g['name'][i],
            'sub': g['sub'][i],
            'short': g['short'][i],
            'intro': g['intro'][i],
            'facts': facts('en' if en else 'id'),
            'who': g['who'][i],
            'reqs': [
                ['Specific for this visa' if en else 'Khusus untuk visa ini', g['reqs'][i]],
                ['Applicant documents' if en else 'Dokumen pemohon', COMMON_REQS_EN if en else COMMON_REQS_ID],
                ['Sponsor documents' if en else 'Dokumen penjamin', SPONSOR_REQS_EN if en else SPONSOR_REQS_ID],
            ],
            'steps': steps_,
            'warn': g['warn'][i] + warn_common,
            'faqs': g['faq'][i] + faq_common,
            'law': LAW[i],
        }

    return {
        'id_slug': g['id_slug'],
        'slug': g['slug'],
        'cat': 'visa',
        'tag': 'Kunjungan',
        'tag_en': 'Visit',
        'keywords': g['kw'],
        'related': g['related'],
        'en': lang_block(0),
        'id': lang_block(1),
    }


ARTICLES = os.path.join(ROOT, 'wp-content', 'plugins', 'easykitas-core', 'data', 'articles.json')
ART_SLUG = 'indonesia-visit-visa-index-c-d-complete-list'


def article():
    """Panduan blog: daftar lengkap indeks visa kunjungan C dan D (Inggris)."""
    def table(kind):
        rows = ''
        for g in G:
            if g['kind'] != kind:
                continue
            stay = g.get('stay') or (C_STAY if kind == 'C' else D_STAY)
            rows += ('<tr><th scope="row"><a href="/services/%s/">%s</a></th><td>%s</td><td>%s</td></tr>'
                     % (g['slug'], g['codes'], g['purpose'][0], stay[0]))
        return rows

    c_core = ('<tr><th scope="row"><a href="/services/single-entry-visa-c1/">C1</a></th><td>Tourism, family visits, meetings and events as a participant</td><td>60 days from arrival</td></tr>'
              '<tr><th scope="row"><a href="/services/business-visa-c2/">C2</a></th><td>Business meetings, negotiations, purchasing</td><td>60 days from arrival</td></tr>')
    d_core = '<tr><th scope="row"><a href="/services/multiple-entry-visa-d1/">D1</a></th><td>Tourism, family visits, events and transit</td><td>Up to 60 days on each arrival</td></tr>'
    html = (
        '<p>Indonesia classifies visit visas by an index code. The letter tells you the type: B and F are visa on arrival, <strong>C is single entry</strong> and <strong>D is multiple entry</strong>. The number tells you the purpose. Choosing the code that matches what you will actually do in Indonesia is the most important decision on a visit visa.</p>'
        '<h2>What every C and D visa has in common</h2>'
        '<ul><li>An Indonesian sponsor (company, agency or individual) files the application online on the official Immigration e-Visa portal.</li>'
        '<li>The passport must be valid for at least 6 months (12 months for travel documents other than a national passport), with proof of funds such as a 3-month bank statement.</li>'
        '<li>The e-Visa must be used within 90 days of issue, and the visa validity is not the same as the length of stay.</li>'
        '<li>You may not sell goods or services, or receive pay or fees from individuals or companies in Indonesia.</li>'
        '<li>Immigration\'s official processing target is about 5 working days after payment.</li></ul>'
        '<h2>Single-entry (C) visit visas</h2>'
        '<p>Most C visas give 60 days from arrival and can be extended in 60-day steps up to 180 days in total. The exceptions are the C4 government visa (extendable to 12 months), the C7 arts and music family (30 days, no extension), C12 pre-investment and the C22 internship family (longer initial stays, extendable to 12 months) and C18 work trial (short fixed stay).</p>'
        '<table><thead><tr><th>Index</th><th>Purpose</th><th>Initial stay</th></tr></thead><tbody>' + c_core + table('C') + '</tbody></table>'
        '<h2>Multiple-entry (D) visit visas</h2>'
        '<p>D visas allow repeated entries during the visa term, usually 1 or 2 years (the D1 tourist visa can go up to 5 years). Each arrival has its own stay limit, normally up to 60 days and extendable to 180 days per stay. D7 allows 30 days per arrival without extension and D12 allows up to 180 days per arrival.</p>'
        '<table><thead><tr><th>Index</th><th>Purpose</th><th>Stay per arrival</th></tr></thead><tbody>' + d_core + table('D') + '</tbody></table>'
        '<h2>Single entry or multiple entry?</h2>'
        '<p>Choose single entry when you will visit once. Choose multiple entry when you will return several times within a year or two for the same purpose, for example repeat business trips (D2), treatment visits (D3) or recurring shoots (D14). A multiple-entry visa costs more upfront but avoids a new application for every trip.</p>'
        '<h2>Mistakes to avoid</h2>'
        '<ul><li>Using a tourist visa (C1 or D1) for business, coverage, filming or internship activity.</li>'
        '<li>Assuming that leaving and re-entering resets a stay that is still running.</li>'
        '<li>Planning around an extension on visas that cannot be extended, such as the C7 and D7 family.</li>'
        '<li>Working or being paid locally. A work permit and a work stay permit are needed for that.</li></ul>'
        '<h2>Next steps</h2>'
        '<p>Browse the <a href="/price-list/">price list</a>, estimate your total with the <a href="/cost-calculator/">cost calculator</a>, or <a href="/contact/">talk to our team</a> to confirm which index fits your plans. Immigration updates these rules from time to time, so we confirm the current terms for your nationality and purpose before filing. This guide follows the public visa pages of the Directorate General of Immigration as of December 2026.</p>'
    )
    return {
        'slug': ART_SLUG,
        'title': 'Indonesia Visit Visa Index: Complete List of C (Single Entry) and D (Multiple Entry) Visas',
        'excerpt': 'Every Indonesian visit visa index explained: C1 to C22B single entry and D1 to D17 multiple entry, with purpose, stay length and extension rules.',
        'content': html,
    }


def update_articles():
    with open(ARTICLES, encoding='utf-8') as f:
        arts = json.load(f)
    a = article()
    arts = [x for x in arts if x['slug'] != a['slug']]
    arts.insert(7, a)
    with open(ARTICLES, 'w', encoding='utf-8') as f:
        json.dump(arts, f, ensure_ascii=False, indent=1)
        f.write('\n')
    return len(arts)


def main():
    with open(PATH, encoding='utf-8') as f:
        data = json.load(f)
    services = data['services']
    new = [build(g) for g in G]
    new_slugs = {s['slug'] for s in new}
    # buang entri lama dengan slug sama (idempotent)
    services = [s for s in services if s['slug'] not in new_slugs]
    # sisipkan setelah multiple-entry-visa-d1 agar urutan kategori visa rapi
    pos = next((i for i, s in enumerate(services) if s['slug'] == 'multiple-entry-visa-d1'), len(services) - 1)
    services[pos + 1:pos + 1] = new
    data['services'] = services
    for c in data['categories']:
        if c['id'] == 'visa':
            c['blurb_id'] = 'Visa on Arrival dan semua visa kunjungan: single entry C1\u2013C22B, multiple entry D1\u2013D17, visa bisnis, serta perpanjangan izin kunjungan.'
            c['blurb_en'] = 'Visa on Arrival and every visit visa: single entry C1\u2013C22B, multiple entry D1\u2013D17, business visas and visit-stay extensions.'
    all_slugs = {s['slug'] for s in services}
    bad = [(s['slug'], r) for s in services for r in s.get('related', []) if r not in all_slugs]
    if bad:
        print('PERINGATAN related tidak dikenal:', bad)
        sys.exit(1)
    with open(PATH, 'w', encoding='utf-8') as f:
        json.dump(data, f, ensure_ascii=False, indent=1)
        f.write('\n')
    print('Layanan total:', len(services), '| baru/diperbarui:', len(new), '| artikel:', update_articles())


if __name__ == '__main__':
    main()
