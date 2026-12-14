<?php
/**
 * Indeks pencarian beranda: semua layanan, setiap kode visa / izin tinggal di daftar harga
 * (C1..C22B, D1..D17, E23..E33, visa China, layanan imigrasi) dan panduan blog.
 * Dibuat di server (ikut bahasa aktif), dicari di browser oleh assets/js/search.js.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Slug layanan yang paling cocok untuk satu baris daftar harga ('' bila tidak ada). */
function ek_search_service_for( $name ) {
	static $rules = array(
		'/^E28B/i'                                                      => 'golden-visa-indonesia',
		'/^E28/i'                                                       => 'investor-kitas',
		'/^E27|^E29|Research|Religious/i'                               => 'research-training-kitas',
		'/^E23|^E25|^E26/i'                                             => 'work-kitas',
		'/^E33G|Remote/i'                                               => 'remote-worker-visa',
		'/^E33F|Retirement/i'                                           => 'retirement-kitas',
		'/^E33|Second Home|Silver Hair/i'                               => 'second-home-visa',
		'/^E32/i'                                                       => 'repatriation-kitas',
		'/^E31/i'                                                       => 'family-kitas',
		'/^E30/i'                                                       => 'student-kitas',
		'/^[LM] /u'                                                     => 'outbound-visa-assistance',
		'/eVOA/i'                                                       => 'visa-on-arrival',
		'/VOA Extension|Bridging/i'                                     => 'visa-extension',
		'/Mutasi Sponsor|Alih Status Sponsor/i'                         => 'change-of-sponsor',
		'/^EPO/i'                                                       => 'exit-permit-only-epo',
		'/^ERP/i'                                                       => 'erp-re-entry-permit',
		'/Alih status ITK|Alih Status/i'                                => 'change-of-stay-status',
		'/WLKP|BPJS|Molina|TKA Online|Silaporlagi|Corporate Immigration/i' => 'tka-compliance',
		'/Terjemahan|Apostille|legalisasi/i'                            => 'legalization-translation-documents',
		'/SKTT/i'                                                       => 'sktt-residence-certificate',
		'/Perubahan|rangkap jabatan/i'                                  => 'rptka-renewal',
		'/Notifikasi|IMTA/i'                                            => 'imta-notification-dkp-tka',
		'/RPTKA/i'                                                      => 'rptka-work-permit',
		'/KITAP/i'                                                      => 'kitap-permanent-stay-permit',
		'/PT PMA/i'                                                     => 'pt-pma-company-setup',
	);
	// Visa kunjungan: kode indeks (C = single entry, D = multiple entry) -> halaman spesifik.
	static $visit = array(
		'C1' => 'single-entry-visa-c1', 'C2' => 'business-visa-c2', 'C3' => 'medical-visit-visa-c3',
		'C4' => 'government-assignment-visa-c4', 'C5' => 'media-press-visa-c5', 'C6' => 'social-activities-visa-c6',
		'C7' => 'arts-culture-performance-visa-c7', 'C8' => 'sports-visa-c8', 'C9' => 'short-study-visa-c9',
		'C10' => 'speaker-visa-c10', 'C11' => 'product-promotion-visa-c11', 'C12' => 'pre-investment-visa-c12',
		'C13' => 'join-vessel-visa-c13', 'C14' => 'film-production-visa-c14', 'C15' => 'emergency-response-visa-c15',
		'C16' => 'industrial-instructor-visa-c16', 'C17' => 'audit-inspection-visa-c17', 'C18' => 'work-trial-visa-c18',
		'C19' => 'after-sales-service-visa-c19', 'C20' => 'machinery-installation-visa-c20',
		'C21' => 'court-proceedings-visa-c21', 'C22' => 'internship-visa-c22',
		'D1' => 'multiple-entry-visa-d1', 'D2' => 'multiple-entry-visa-d2', 'D3' => 'multiple-entry-visa-d3',
		'D4' => 'multiple-entry-visa-d4', 'D7' => 'multiple-entry-visa-d7', 'D8' => 'multiple-entry-visa-d8',
		'D12' => 'multiple-entry-visa-d12', 'D14' => 'multiple-entry-visa-d14', 'D17' => 'multiple-entry-visa-d17',
	);
	if ( preg_match( '/^([CD])(\d+)[A-Z]?\b/i', $name, $m ) ) {
		$k = strtoupper( $m[1] ) . $m[2];
		if ( isset( $visit[ $k ] ) && ek_service( $visit[ $k ] ) ) {
			return $visit[ $k ];
		}
	}
	foreach ( $rules as $re => $slug ) {
		if ( preg_match( $re, $name ) && ek_service( $slug ) ) {
			return $slug;
		}
	}
	return '';
}

/** Daftar entri pencarian: array( 't' => svc|visa|guide, 'n' => judul, 'd' => ringkas, 'u' => url, 'c' => kategori, 'code' => kode, 'p' => harga, 'k' => kata kunci ). */
function ek_search_index() {
	$lang  = ek_lang();
	$is_id = ( 'id' === $lang );
	$out   = array();
	$codes = array();

	// 1) Layanan (halaman detail).
	foreach ( ek_services() as $s ) {
		$cat   = ek_category( $s['cat'] );
		$out[] = array(
			'_s' => $s['slug'],
			't' => 'svc',
			'n' => (string) ek_sv( $s, 'name' ),
			'd' => (string) ek_sv( $s, 'short' ),
			'u' => ek_service_url( $s['slug'] ),
			'c' => $cat ? ek_cat_name( $cat ) : '',
			'k' => (string) $s['keywords'] . ' ' . (string) ek_sv( $s, 'sub', 'en' ) . ' ' . (string) ek_sv( $s, 'sub', 'id' ) . ' ' . (string) ek_sv( $s, 'name', 'en' ) . ' ' . (string) ek_sv( $s, 'name', 'id' ),
		);
	}

	// 2) Setiap jenis visa / izin tinggal dari daftar harga (kode C, D, E, L, M, dst.).
	$prices = ek_prices();
	foreach ( $prices['cats'] as $pc ) {
		$cat_name = $is_id ? $pc['name_id'] : $pc['name_en'];
		foreach ( $pc['items'] as $it ) {
			$slug  = ek_search_service_for( $it['name'] );
			$label = ek_price_label( $it['name'], $lang );
			$parts = explode( ' – ', $it['name'], 2 );
			$code  = ( count( $parts ) > 1 && strlen( $parts[0] ) <= 12 ) ? $parts[0] : '';
			$svc   = $slug ? ek_service( $slug ) : null;
			if ( $slug && $code ) {
				$codes[ $slug ][] = $code;
			}
			$out[] = array(
				't'    => 'visa',
				'n'    => $label,
				'd'    => $svc ? (string) ek_sv( $svc, 'sub' ) : '',
				'u'    => $slug ? ek_service_url( $slug ) : ( ek_show_prices() ? ek_page_url( 'price-list' ) . '#p-' . $pc['key'] : ek_page_url( 'contact' ) ),
				'c'    => $cat_name,
				'code' => $code,
				'p'    => ( $it['unit'] || ! ek_show_prices() ) ? '' : ek_idr( $it['regular'] ),
				'k'    => $it['name'] . ' ' . $pc['name_en'] . ' ' . $pc['name_id'],
			);
		}
	}
	foreach ( $prices['onrequest'] as $name ) {
		$slug  = ek_search_service_for( $name );
		$svc   = $slug ? ek_service( $slug ) : null;
		$out[] = array(
			't' => 'visa',
			'n' => ek_price_label( $name, $lang ),
			'd' => $svc ? (string) ek_sv( $svc, 'sub' ) : '',
			'u' => $slug ? ek_service_url( $slug ) : ( ek_show_prices() ? ek_page_url( 'price-list' ) . '#p-on-request' : ek_page_url( 'contact' ) ),
			'c' => $is_id ? 'Sesuai penawaran' : 'On request',
			'p' => '',
			'k' => $name . ' ' . ( $svc ? (string) $svc['keywords'] : '' ),
		);
	}

	// Kode visa ikut jadi kata kunci layanan induknya (mis. E23, E25A di KITAS Kerja).
	foreach ( $out as $i => $row ) {
		if ( isset( $row['_s'] ) ) {
			if ( ! empty( $codes[ $row['_s'] ] ) ) {
				$out[ $i ]['k'] .= ' ' . implode( ' ', $codes[ $row['_s'] ] );
			}
			unset( $out[ $i ]['_s'] );
		}
	}

	// 3) Panduan blog.
	$posts = get_posts(
		array(
			'post_type'        => 'post',
			'post_status'      => 'publish',
			'numberposts'      => 60,
			'suppress_filters' => true,
		)
	);
	foreach ( $posts as $p ) {
		if ( 'hello-world' === $p->post_name ) {
			continue;
		}
		$title = html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' );
		$out[] = array(
			't' => 'guide',
			'n' => $title,
			'd' => html_entity_decode( wp_trim_words( wp_strip_all_tags( $p->post_excerpt ? $p->post_excerpt : $p->post_content ), 26, '…' ), ENT_QUOTES, 'UTF-8' ),
			'u' => get_permalink( $p ),
			'c' => $is_id ? 'Panduan' : 'Guide',
			'k' => $title,
		);
	}
	return $out;
}
