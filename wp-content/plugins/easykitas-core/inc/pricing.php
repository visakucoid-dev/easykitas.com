<?php
/**
 * Daftar harga + data kalkulator biaya.
 *
 * Sumber: data/prices.txt (harga dasar pricelist). Saat ditampilkan, ditambah markup tetap
 * (Pengaturan -> EasyKitas -> "Price markup", default Rp 1.000.000), kecuali tarif per satuan.
 * Format baris: Kategori | Layanan | Regular | Express ("-" bila tidak ada). "!Nama" = on request.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Markup tetap per layanan (IDR). */
/** Harga tampil di situs? Default: disembunyikan (Settings -> EasyKitas -> "Show prices", 1 = tampil). */
function ek_show_prices() {
	return '1' === (string) ek_opt( 'show_prices', '0' );
}

/* Saat harga disembunyikan, halaman daftar harga & kalkulator dialihkan (301) ke halaman Kontak. */
add_action(
	'template_redirect',
	function () {
		if ( ek_show_prices() || is_admin() ) {
			return;
		}
		if ( is_page( 'price-list' ) || is_page( 'cost-calculator' ) ) {
			wp_safe_redirect( ek_page_url( 'contact' ), 301 );
			exit;
		}
	},
	1
);

function ek_price_markup() {
	$v = ek_opt( 'price_markup', '1000000' );
	$v = (int) preg_replace( '/\D+/', '', (string) $v );
	return max( 0, $v );
}

/** Biaya wajib KITAS Kerja, USD per tahun per pekerja (default 1200). */
function ek_work_fee_usd() {
	$v = (int) preg_replace( '/\D+/', '', (string) ek_opt( 'work_fee_usd', '1200' ) );
	return max( 0, $v );
}

/** Format USD: USD 1,200. */
function ek_usd( $n ) {
	return 'USD ' . number_format( (int) $n, 0, '.', ',' );
}

/** Format Rupiah: Rp 15.700.000. */
function ek_idr( $n ) {
	return 'Rp ' . number_format( (int) $n, 0, ',', '.' );
}

/** Nama kategori EN/ID. */
function ek_price_cat_names() {
	return array(
		'Working KITAS'                          => array( 'Work KITAS', 'KITAS Kerja' ),
		'Investor KITAS & Golden Visa'           => array( 'Investor KITAS & Golden Visa', 'KITAS Investor & Golden Visa' ),
		'Student KITAS'                          => array( 'Student KITAS', 'KITAS Pelajar' ),
		'Repatriation KITAS'                     => array( 'Repatriation KITAS', 'KITAS Repatriasi' ),
		'Retirement, Second Home & Remote Worker' => array( 'Retirement, Second Home & Remote Worker', 'Pensiun, Second Home & Remote Worker' ),
		'Family KITAS'                           => array( 'Family KITAS', 'KITAS Keluarga' ),
		'Visa Single Entry'                      => array( 'Single-entry visas', 'Visa sekali masuk' ),
		'Visa Multiple Entry'                    => array( 'Multiple-entry visas', 'Visa berkali-kali masuk' ),
		'Visa China'                             => array( 'China visas', 'Visa Tiongkok' ),
		'Layanan Imigrasi'                       => array( 'Immigration services', 'Layanan imigrasi' ),
		'Layanan Perusahaan'                     => array( 'Company services', 'Layanan perusahaan' ),
	);
}

/** Terjemah label layanan: kunci = bagian setelah " – ". */
function ek_price_label_map() {
	return array(
		// Nama berbahasa Indonesia -> Inggris.
		'en' => array(
			'Suami/istri WNI'                    => 'Spouse of an Indonesian citizen',
			'Pasangan pemegang ITAS/ITAP'        => 'Spouse of an ITAS/ITAP holder',
			'Anak perkawinan campuran'           => 'Child of a mixed marriage',
			'KITAS anak'                         => 'Child KITAS',
			'KITAS orang tua'                    => 'Parent KITAS',
			'Golden Visa / investasi khusus'     => 'Golden Visa / special investment',
			'Ex-WNI 5 tahun'                     => 'Former Indonesian citizen (5 years)',
			'Keturunan Ex-WNI'                   => 'Descendant of a former Indonesian citizen',
			'Ex-WNI 2 tahun'                     => 'Former Indonesian citizen (2 years)',
			'Ex-WNI 1 tahun'                     => 'Former Indonesian citizen (1 year)',
			'Silver Hair 5 tahun'                => 'Silver Hair (5 years)',
			'Retirement 1 tahun'                 => 'Retirement (1 year)',
			'Remote Worker 1 tahun'              => 'Remote Worker (1 year)',
			'Tourist Visa (WNI)'                 => 'Tourist visa (Indonesian citizens)',
			'Business Visa (WNI)'                => 'Business visa (Indonesian citizens)',
			'Tourist Visa (WNA in Indonesia)'    => 'Tourist visa (foreigners in Indonesia)',
			'Business Visa (WNA in Indonesia)'   => 'Business visa (foreigners in Indonesia)',
			'Mutasi Sponsor/Data/Alamat/Paspor'  => 'Change of sponsor / data / address / passport',
			'Alih Status Kitas / Visa'           => 'Change of status (KITAS / visa)',
			'Alih Status Sponsor'                => 'Change of sponsor',
			'BPJS Tk (ketenagakerjaan)'          => 'BPJS Employment',
			'BPJS Kesehatan WNA'                 => 'BPJS Health (foreigners)',
			'Terjemahan Tersumpah per-Halaman'   => 'Sworn translation (per page)',
			'Akun Molina'                        => 'Molina account',
			'Akun TKA Online'                    => 'TKA Online account',
			'Akun Silaporlagi'                   => 'Silaporlagi account',
			'RPTKA baru/perpanjangan'            => 'RPTKA new / extension',
			'Notifikasi Pengesahan/IMTA'         => 'Notification / IMTA',
			'Perubahan/rangkap jabatan TKA'      => 'Change / dual position of a foreign worker',
			'Alih status ITK ke ITAS dan ITAS ke ITAP' => 'Status change: ITK to ITAS and ITAS to ITAP',
			'KITAP baru/perpanjangan'            => 'KITAP new / extension',
			'Pendirian PT PMA'                   => 'PT PMA company set-up',
			'Apostille & legalisasi'             => 'Apostille & legalisation',
		),
		// Nama berbahasa Inggris -> Indonesia (yang tidak tercantum dipakai apa adanya).
		'id' => array(
			'Work KITAS'                         => 'KITAS Kerja',
			'Commissioner KITAS'                 => 'KITAS Komisaris',
			'Director KITAS'                     => 'KITAS Direktur',
			'Maritime KITAS'                     => 'KITAS Maritim',
			'Religious KITAS'                    => 'KITAS Keagamaan',
			'Research KITAS'                     => 'KITAS Penelitian',
			'Investor KITAS'                     => 'KITAS Investor',
			'School KITAS'                       => 'KITAS Sekolah',
			'University KITAS'                   => 'KITAS Universitas',
			'Tourist'                            => 'Wisata',
			'Business'                           => 'Bisnis',
			'Medical'                            => 'Medis',
			'Government'                         => 'Pemerintah',
			'Journalism'                         => 'Jurnalistik',
			'Social'                             => 'Sosial',
			'Art & Music'                        => 'Seni & Musik',
			'Sports'                             => 'Olahraga',
			'Short Course'                       => 'Kursus singkat',
			'Speaker'                            => 'Pembicara',
			'Product Promotion'                  => 'Promosi produk',
			'Pre-Investment'                     => 'Pra-investasi',
			'Joining a Vessel'                   => 'Bergabung di kapal',
			'Film Production'                    => 'Produksi film',
			'Emergency Response'                 => 'Tanggap darurat',
			'Industrial Technology Training'     => 'Pelatihan teknologi industri',
			'Audit, Quality Control & Inspection' => 'Audit, pengendalian mutu & inspeksi',
			'Work Trial'                         => 'Uji coba kerja',
			'After Sales Service'                => 'Layanan purna jual',
			'Machinery Installation & Repair'    => 'Pemasangan & perbaikan mesin',
			'Judicial Proceedings'               => 'Proses peradilan',
			'Internship'                         => 'Magang',
			'Academic Internship'                => 'Magang akademik',
			'Company Internship'                 => 'Magang perusahaan',
			'Art & Culture'                      => 'Seni & budaya',
			'Tourist Visa (WNI)'                 => 'Visa wisata (WNI)',
			'Business Visa (WNI)'                => 'Visa bisnis (WNI)',
			'Tourist Visa (WNA in Indonesia)'    => 'Visa wisata (WNA di Indonesia)',
			'Business Visa (WNA in Indonesia)'   => 'Visa bisnis (WNA di Indonesia)',
			'Silver Hair 5 tahun'                => 'Silver Hair 5 tahun',
		),
	);
}

/** Terjemahkan satu nama layanan ("E23 – Work KITAS") ke bahasa aktif. */
function ek_price_label( $name, $lang ) {
	$map   = ek_price_label_map();
	$parts = explode( ' – ', $name, 2 );
	$code  = count( $parts ) > 1 ? $parts[0] . ' – ' : '';
	$label = count( $parts ) > 1 ? $parts[1] : $parts[0];
	if ( isset( $map[ $lang ][ $label ] ) ) {
		$label = $map[ $lang ][ $label ];
	}
	return $code . $label;
}

/**
 * Seluruh daftar harga (sudah termasuk markup).
 * Mengembalikan array( 'cats' => array( array( 'key','name_en','name_id','items'=>array( array('id','name','regular','express','unit') ) ) ), 'onrequest' => array(...) ).
 */
function ek_prices() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$file = plugin_dir_path( dirname( __FILE__ ) ) . 'data/prices.txt';
	$raw  = is_readable( $file ) ? (string) file_get_contents( $file ) : '';
	$mk   = ek_price_markup();
	$names = ek_price_cat_names();
	$cats  = array();
	$onreq = array();
	$n     = 0;
	foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
		$line = trim( $line );
		if ( '' === $line || '#' === $line[0] ) {
			continue;
		}
		if ( '!' === $line[0] ) {
			$onreq[] = trim( substr( $line, 1 ) );
			continue;
		}
		$p = array_map( 'trim', explode( '|', $line ) );
		if ( count( $p ) < 3 ) {
			continue;
		}
		$cat   = $p[0];
		$name  = $p[1];
		$reg   = (int) preg_replace( '/\D+/', '', $p[2] );
		$exp   = ( isset( $p[3] ) && preg_match( '/\d/', $p[3] ) ) ? (int) preg_replace( '/\D+/', '', $p[3] ) : 0;
		$unit  = ( false !== stripos( $name, 'per-Halaman' ) ); // tarif per satuan: tanpa markup.
		$add   = $unit ? 0 : $mk;
		$fee   = ( 'Working KITAS' === $cat ) ? ek_work_fee_usd() : 0; // USD per tahun, ditagih terpisah.
		if ( ! isset( $cats[ $cat ] ) ) {
			$nm            = isset( $names[ $cat ] ) ? $names[ $cat ] : array( $cat, $cat );
			$cats[ $cat ]  = array(
				'key'     => sanitize_title( $nm[0] ),
				'name_en' => $nm[0],
				'name_id' => $nm[1],
				'items'   => array(),
			);
		}
		++$n;
		$cats[ $cat ]['items'][] = array(
			'id'      => $n,
			'name'    => $name,
			'regular' => $reg + $add,
			'express' => $exp ? $exp + $add : 0,
			'unit'    => $unit,
			'fee'     => $fee,
		);
	}
	$cache = array( 'cats' => array_values( $cats ), 'onrequest' => $onreq );
	return $cache;
}

/** Aturan harga (dipakai halaman daftar harga & kalkulator). */
function ek_price_terms() {
	return array(
		array( 'Work KITAS carries the DPKK levy: USD 1,200 per year, per worker, for a maximum of 2 years. It is paid in US dollars and is shown separately - it is not included in the Rupiah prices.', 'KITAS Kerja dikenai DPKK levy: USD 1.200 per tahun, per pekerja, maksimal 2 tahun. Dibayar dalam dolar AS dan ditampilkan terpisah - tidak termasuk dalam harga Rupiah.' ),
		array( 'Prices are in Indonesian Rupiah (IDR) per person per application and include service fees, PNBP (state fees) and consular fees.', 'Harga dalam Rupiah (IDR) per orang per pengajuan, sudah termasuk biaya jasa, PNBP, dan biaya konsuler.' ),
		array( 'Not included: RPTKA, sponsor costs, taxes and third-party fees. These are confirmed separately.', 'Belum termasuk RPTKA, sponsor, pajak, dan biaya pihak ketiga. Semuanya dikonfirmasi terpisah.' ),
		array( 'Timeline is counted from complete documents: Regular 1-2 months, Express 14-21 working days (excluding weekends and public holidays).', 'Estimasi waktu dihitung sejak dokumen lengkap: Regular 1-2 bulan, Express 14-21 hari kerja (di luar akhir pekan dan libur nasional).' ),
		array( 'Express is internal priority handling, not a guarantee of faster government processing or approval. Decisions rest with the authorities.', 'Express adalah prioritas internal, bukan jaminan percepatan atau persetujuan pemerintah. Keputusan ada pada instansi pemerintah.' ),
		array( 'Companies and group applications are quoted separately. Final price is confirmed after we review your documents.', 'Harga khusus untuk perusahaan dan pengurusan kolektif berdasarkan penawaran. Harga final dikonfirmasi setelah dokumen Anda kami tinjau.' ),
	);
}
