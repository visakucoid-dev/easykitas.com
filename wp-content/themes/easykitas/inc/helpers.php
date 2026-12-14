<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Nama kategori sesuai bahasa. */
function ek_cat_name( $c ) {
	return 'id' === ek_lang() ? $c['name_id'] : $c['name_en'];
}
function ek_cat_blurb( $c ) {
	return 'id' === ek_lang() ? $c['blurb_id'] : $c['blurb_en'];
}

/** Tombol WhatsApp / kontak. */
function ek_cta_link( $label_en = 'Free consultation', $label_id = 'Konsultasi gratis', $class = 'ek-btn ek-btn-primary', $msg = '' ) {
	$wa = (string) ek_opt( 'whatsapp' );
	$u  = $wa ? ek_wa_url( $msg ? $msg : ek_tr( "Hello EasyKitas, I'd like a free consultation.", 'Halo EasyKitas, saya ingin konsultasi gratis.' ) ) : ek_page_url( 'contact' );
	return sprintf(
		'<a class="%s" href="%s"%s>%s<span>%s</span></a>',
		esc_attr( $class ),
		esc_url( $u ),
		$wa ? ' target="_blank" rel="noopener"' : '',
		$wa ? ek_icon( 'whatsapp', 18 ) : '',
		esc_html( ek_tr( $label_en, $label_id ) )
	);
}

/** Layanan populer (bertag) untuk beranda. */
function ek_popular_services( $n = 8 ) {
	$out = array();
	foreach ( ek_services() as $s ) {
		if ( ! empty( $s['tag'] ) ) {
			$out[] = $s;
		}
	}
	return array_slice( $out, 0, $n );
}

/** Semua FAQ digabung, dengan kategori. */
function ek_all_faqs() {
	$out = array();
	foreach ( ek_categories() as $c ) {
		foreach ( ek_services_in( $c['id'] ) as $s ) {
			foreach ( (array) ek_sv( $s, 'faqs' ) as $f ) {
				$out[ $c['id'] ][] = array( $f[0], $f[1], $s );
			}
		}
	}
	return $out;
}

/** Tanggal "terakhir ditinjau" jujur = tanggal modifikasi file data layanan. */
function ek_data_reviewed() {
	$f = EK_CORE_DIR . 'data/services.json';
	return is_readable( $f ) ? wp_date( 'j F Y', filemtime( $f ) ) : '';
}

/** Konten FAQ accordion (details/summary - tanpa JS, aksesibel). */
function ek_faq_items( array $faqs ) {
	foreach ( $faqs as $f ) {
		printf(
			'<details class="ek-acc"><summary>%s%s</summary><div class="ek-acc-body"><p>%s</p></div></details>',
			esc_html( $f[0] ),
			ek_icon( 'plus', 18 ),
			esc_html( $f[1] )
		);
	}
}

/** Nav utama. */
function ek_primary_nav() {
	$nav = array(
		array( ek_tr( 'Services', 'Layanan' ), ek_services_url(), 'services' ),
		array( ek_tr( 'How it works', 'Cara kerja' ), ek_page_url( 'how-it-works' ), 'how-it-works' ),
		array( ek_tr( 'Pricing', 'Harga' ), ek_page_url( 'price-list' ), 'price-list' ),
		array( ek_tr( 'About', 'Tentang' ), ek_page_url( 'about' ), 'about' ),
		array( 'FAQ', ek_page_url( 'faq' ), 'faq' ),
		array( ek_tr( 'Insights', 'Wawasan' ), get_permalink( (int) get_option( 'page_for_posts' ) ), 'blog' ),
	);
	if ( ! ek_show_prices() ) {
		$nav = array_values( array_filter( $nav, function ( $i ) { return 'price-list' !== $i[2]; } ) );
	}
	return $nav;
}
