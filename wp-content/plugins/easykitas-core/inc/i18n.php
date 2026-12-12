<?php
/**
 * Bilingual EN (default, di akar situs) + ID (di /id/...).
 *
 *  EN  /                         ID  /id/
 *  EN  /services/                ID  /id/layanan/
 *  EN  /services/{slug}/         ID  /id/layanan/{slug}/
 *  EN  /service-category/{c}/    ID  /id/kategori/{c}/
 *  EN  /about/ /contact/ /faq/   ID  /id/tentang/ /id/kontak/ /id/faq/
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Peta slug halaman EN => slug ID. */
function ek_page_slug_map() {
	return array(
		'services'       => 'layanan',
		'about'          => 'tentang',
		'contact'        => 'kontak',
		'faq'            => 'faq',
		'blog'           => 'wawasan',
		'how-it-works'   => 'cara-kerja',
		'privacy-policy' => 'kebijakan-privasi',
		'terms'          => 'syarat-ketentuan',
		'price-list'     => 'daftar-harga',
		'cost-calculator' => 'kalkulator-biaya',
	);
}

/** Bahasa aktif: 'en' | 'id'. */
function ek_lang() {
	static $cache = null;
	if ( null !== $cache && did_action( 'wp' ) ) {
		return $cache;
	}
	$lang = 'en';
	$qv   = isset( $GLOBALS['wp_query'] ) ? get_query_var( 'ek_lang' ) : '';
	if ( 'id' === $qv ) {
		$lang = 'id';
	} elseif ( '' === $qv && ! did_action( 'wp' ) && isset( $_SERVER['REQUEST_URI'] ) ) {
		$path = (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
		$base = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		if ( 0 === strpos( $path, $base . 'id/' ) || rtrim( $path, '/' ) === rtrim( $base . 'id', '/' ) ) {
			$lang = 'id';
		}
	}
	if ( did_action( 'wp' ) ) {
		$cache = $lang;
	}
	return $lang;
}

/** Terjemah inline: ek_tr('English','Indonesia'). */
function ek_tr( $en, $id ) {
	return 'id' === ek_lang() ? $id : $en;
}
function ek_e( $en, $id ) {
	echo esc_html( ek_tr( $en, $id ) );
}

/* ------------------------------------------------------------------ URL builders */

function ek_home_url( $lang = null ) {
	$lang = $lang ? $lang : ek_lang();
	return 'id' === $lang ? home_url( '/id/' ) : home_url( '/' );
}

function ek_page_url( $slug_en, $lang = null ) {
	$lang = $lang ? $lang : ek_lang();
	if ( 'id' === $lang ) {
		$map = ek_page_slug_map();
		return home_url( '/id/' . ( isset( $map[ $slug_en ] ) ? $map[ $slug_en ] : $slug_en ) . '/' );
	}
	return home_url( '/' . $slug_en . '/' );
}

function ek_services_url( $lang = null ) {
	return ek_page_url( 'services', $lang );
}

function ek_service_url( $slug, $lang = null ) {
	$lang = $lang ? $lang : ek_lang();
	if ( 'id' === $lang ) {
		return home_url( '/id/layanan/' . $slug . '/' );
	}
	return home_url( '/services/' . $slug . '/' );
}

function ek_cat_url( $cat_id, $lang = null ) {
	$lang = $lang ? $lang : ek_lang();
	$c    = ek_category( $cat_id );
	$slug = $c ? $c['slug_en'] : $cat_id;
	return 'id' === $lang ? home_url( '/id/kategori/' . $slug . '/' ) : home_url( '/service-category/' . $slug . '/' );
}

/**
 * URL "kembaran" halaman saat ini untuk tiap bahasa (hreflang + language switcher).
 * Mengembalikan array('en'=>url, 'id'=>url) atau hanya bahasa yang tersedia.
 */
function ek_alternates() {
	$out = array();
	if ( is_front_page() ) {
		$out = array( 'en' => ek_home_url( 'en' ), 'id' => ek_home_url( 'id' ) );
	} elseif ( is_singular( 'layanan' ) ) {
		$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
		$out  = array( 'en' => ek_service_url( $slug, 'en' ), 'id' => ek_service_url( $slug, 'id' ) );
	} elseif ( is_tax( 'ek_cat' ) ) {
		$t   = get_queried_object();
		$out = array( 'en' => ek_cat_url_by_term( $t, 'en' ), 'id' => ek_cat_url_by_term( $t, 'id' ) );
	} elseif ( is_page() ) {
		$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
		$map  = ek_page_slug_map();
		if ( isset( $map[ $slug ] ) ) {
			$out = array( 'en' => ek_page_url( $slug, 'en' ), 'id' => ek_page_url( $slug, 'id' ) );
		}
	}
	return $out;
}

function ek_cat_url_by_term( $term, $lang ) {
	foreach ( ek_categories() as $c ) {
		if ( $c['slug_en'] === $term->slug ) {
			return ek_cat_url( $c['id'], $lang );
		}
	}
	return ek_home_url( $lang );
}

/** Saklar bahasa untuk header. */
function ek_lang_switcher() {
	$alt = ek_alternates();
	$cur = ek_lang();
	$en  = isset( $alt['en'] ) ? $alt['en'] : ek_home_url( 'en' );
	$id  = isset( $alt['id'] ) ? $alt['id'] : ek_home_url( 'id' );
	return sprintf(
		'<nav class="ek-lang" aria-label="Language"><a href="%1$s" hreflang="en" lang="en"%2$s>EN</a><a href="%3$s" hreflang="id" lang="id"%4$s>ID</a></nav>',
		esc_url( $en ),
		'en' === $cur ? ' aria-current="true" class="on"' : '',
		esc_url( $id ),
		'id' === $cur ? ' aria-current="true" class="on"' : ''
	);
}

/* ------------------------------------------------------------------ rewrite */

function ek_register_rewrites() {
	add_rewrite_tag( '%ek_lang%', '(en|id)' );

	$front = (int) get_option( 'page_on_front' );
	if ( $front ) {
		add_rewrite_rule( '^id/?$', 'index.php?page_id=' . $front . '&ek_lang=id', 'top' );
	}
	add_rewrite_rule( '^id/layanan/([^/]+)/?$', 'index.php?layanan=$matches[1]&ek_lang=id', 'top' );
	add_rewrite_rule( '^id/kategori/([^/]+)/?$', 'index.php?ek_cat=$matches[1]&ek_lang=id', 'top' );
	foreach ( ek_page_slug_map() as $en => $id_slug ) {
		add_rewrite_rule( '^id/' . preg_quote( $id_slug, '/' ) . '/?$', 'index.php?pagename=' . $en . '&ek_lang=id', 'top' );
	}
}
add_action( 'init', 'ek_register_rewrites', 20 );

add_filter(
	'query_vars',
	function ( $v ) {
		$v[] = 'ek_lang';
		return $v;
	}
);

/** Jangan paksa redirect /id/... ke URL kanonik EN. */
add_filter(
	'redirect_canonical',
	function ( $redirect ) {
		if ( 'id' === get_query_var( 'ek_lang' ) ) {
			return false;
		}
		return $redirect;
	}
);

add_filter(
	'language_attributes',
	function ( $out ) {
		if ( is_admin() ) {
			return $out;
		}
		$lang = ek_lang();
		return preg_replace( '/lang="[^"]*"/', 'lang="' . ( 'id' === $lang ? 'id-ID' : 'en-US' ) . '"', $out );
	}
);

add_filter(
	'body_class',
	function ( $c ) {
		$c[] = 'ek-lang-' . ek_lang();
		return $c;
	}
);
