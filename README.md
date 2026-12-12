# EasyKitas.com - Tema + 3 Plugin WordPress

Website jasa visa, KITAS/KITAP, RPTKA, dan legalitas usaha Indonesia. Berjalan di WordPress yang sudah ada di
**Rumahweb** - **tanpa ubah DNS dan tanpa pindah hosting**. Bilingual: Inggris (default) + Indonesia (`/id/`).

| Paket | Isi |
|---|---|
| `themes/easykitas` | Tema elegan oranye (logo asli EasyKitas), mega-menu, Visa Finder, halaman layanan super detail. |
| `plugins/easykitas-core` | 72 layanan (EN+ID) lengkap, termasuk 33 visa kunjungan C/D: syarat, proses, peringatan, FAQ; routing `/id/`; form lead + WhatsApp; pengaturan bisnis. |
| `plugins/easykitas-seo` | Mesin SEO: meta, canonical, hreflang, Schema.org, sitemap, robots, `llms.txt`, IndexNow, internal link otomatis, redirect, log 404. |
| `plugins/easykitas-autoupdate` | Konten segar otomatis: pantau berita visa/KITAS tiap 6 jam, ringkasan mingguan terbit sendiri (opsional ditulis Claude API). |

## Pasang - cara tercepat (1 file)

1. WordPress admin → **Plugins → Add New → Upload Plugin** → pilih **`easykitas-installer.zip`** (ada di `dist/` atau di artifact CI GitHub) → **Install Now → Activate**.
2. Selesai: tema + 3 plugin terpasang & aktif otomatis, 72 layanan terisi.
3. **Settings → EasyKitas** (isi WhatsApp/email/alamat) → **Settings → Permalinks → Save**. Plugin installer boleh dihapus.

Cara manual per-ZIP ada di bawah.

## Pasang manual (±10 menit)

1. `python scripts/build_zips.py` → hasil di folder `dist/`.
2. WordPress admin → **Appearance → Themes → Add New → Upload** → `easykitas-theme.zip` → Activate.
3. **Plugins → Add New → Upload** → pasang & aktifkan, **urut**: `easykitas-core.zip` → `easykitas-seo.zip` → `easykitas-autoupdate.zip`.
   Saat `easykitas-core` aktif, otomatis: halaman Home/Services/About/FAQ/Contact/Insights dibuat, 72 layanan diisi,
   template placeholder lama (lorem ipsum, harga SEO agency) di-*draft*-kan (bisa dikembalikan).
4. **Settings → EasyKitas** → isi **WhatsApp, email, alamat** (dipakai header, footer, kontak, dan Schema).
5. **Settings → Permalinks → Save** sekali (memastikan URL `/services/…` dan `/id/…` aktif).
6. Nonaktifkan Elementor dan plugin template lama (Jeg Kit, MetForm, dll.) agar situs lebih cepat - tema ini tidak membutuhkannya.
7. Pilihan cepat tanpa dashboard: unggah `easykitas-all-in-one.zip` lewat cPanel File Manager ke `public_html/` (isi zip = `wp-content/...`), lalu aktifkan di WP admin.

## Yang berjalan OTOMATIS setelah aktif (tanpa setting)

- Judul, deskripsi, canonical, Open Graph/Twitter untuk **semua** halaman (dioptimalkan per jenis halaman, EN & ID).
- Schema JSON-LD: Organization, WebSite, WebPage, Breadcrumb, **Service**, **HowTo**, **FAQPage**, BlogPosting.
- `hreflang` EN/ID + `x-default`; `sitemap.xml` (hreflang + gambar + lastmod) menggantikan `wp-sitemap.xml`.
- `robots.txt` rapi + izin crawler AI; `/llms.txt` dan `/llms-full.txt` (untuk ChatGPT/Claude/Perplexity).
- **IndexNow** (Bing, **DuckDuckGo** lewat Bing, Yandex, Naver, Seznam) tiap konten terbit/berubah + jaring pengaman harian.
- Auto-link internal di artikel blog, log 404, manajer redirect 301, tweak performa (Core Web Vitals).
- Pantau berita imigrasi tiap 6 jam → widget "Latest news" di beranda + "Recent news" di halaman layanan terkait →
  **ringkasan mingguan** terbit tiap Senin 09:00 WIB.

## Yang tetap perlu Anda lakukan (tidak bisa diotomasi dari dalam situs)

1. **Google Search Console** (Google tidak memakai IndexNow): tambah properti `https://easykitas.com`, verifikasi (tempel kode di *Settings → EasyKitas SEO*), lalu **kirim `sitemap.xml`**.
2. **Bing Webmaster Tools**: impor dari Search Console (1 klik) - ini juga menutup DuckDuckGo.
3. **Google Business Profile** untuk kantor (jika ada alamat fisik) + minta ulasan asli dari klien.
4. Isi data bisnis nyata di *Settings → EasyKitas* dan tinjau halaman **About** (teks berisi prinsip kerja generik).
5. Cron asli di cPanel (opsional tapi disarankan) - lihat *Settings → EasyKitas Auto Updates*.

Panduan lengkap & ekspektasi ranking yang jujur: [`docs/SEO-PLAYBOOK.md`](docs/SEO-PLAYBOOK.md).

## Memperbarui konten layanan

Data layanan ada di `wp-content/plugins/easykitas-core/data/services.json` (dihasilkan oleh `scripts/export_services.py`
dari riset). Ubah/tambah layanan di sana, naikkan `EK_CORE_VER` di `easykitas-core.php`, unggah plugin → situs **seed ulang otomatis**
(judul yang Anda edit manual tetap dipertahankan). Ringkasan mingguan membaca peringatan dari data ini, jadi menjaga data tetap mutakhir = konten otomatis ikut benar.

## Sinkronisasi GitHub & server

- `git` lokal sudah siap. CI (`.github/workflows/ci.yml`) menjalankan `php -l` + membangun ZIP di setiap push.
- Deploy otomatis ke Rumahweb via FTP **opsional**: `.github/workflows/deploy-ftp.yml` (manual; isi Secrets `FTP_HOST/FTP_USER/FTP_PASS`). Kredensial tidak pernah masuk repo.
- Uji lokal: `docker compose up -d` → http://localhost:8080 (butuh Docker Desktop).

## Catatan penting

- Kode ditulis tanpa PHP terpasang di komputer ini, jadi **belum dijalankan** - hanya diperiksa statis (`scripts/php_lint_lite.py`). CI GitHub menjalankan `php -l` sungguhan; lakukan uji di WordPress staging/lokal dulu sebelum dipasang di situs live.
- Konten legal (Privacy/Terms) dan halaman About adalah draf dasar - tinjau oleh konsultan hukum / sesuaikan profil perusahaan.
- Aturan imigrasi sering berubah; data layanan memuat tanda "terakhir ditinjau" dan disclaimer. Verifikasi berkala ke imigrasi.go.id.
