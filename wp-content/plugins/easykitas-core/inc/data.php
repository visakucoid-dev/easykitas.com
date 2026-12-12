<?php
/**
 * Akses data layanan (services.json) + pengaturan bisnis.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Seluruh dataset (kategori + layanan). */
function ek_data() {
	static $d = null;
	if ( null === $d ) {
		$f = EK_CORE_DIR . 'data/services.json';
		$d = array( 'categories' => array(), 'services' => array() );
		if ( is_readable( $f ) ) {
			$j = json_decode( (string) file_get_contents( $f ), true );
			if ( is_array( $j ) ) {
				$d = $j;
			}
		}
	}
	return $d;
}

function ek_categories() {
	$d = ek_data();
	return $d['categories'];
}

function ek_services() {
	$d = ek_data();
	return $d['services'];
}

/** Satu layanan berdasar slug EN. */
function ek_service( $slug ) {
	static $map = null;
	if ( null === $map ) {
		$map = array();
		foreach ( ek_services() as $s ) {
			$map[ $s['slug'] ] = $s;
		}
	}
	return isset( $map[ $slug ] ) ? $map[ $slug ] : null;
}

/** Layanan dalam kategori tertentu. */
function ek_services_in( $cat_id ) {
	return array_values(
		array_filter(
			ek_services(),
			function ( $s ) use ( $cat_id ) {
				return $s['cat'] === $cat_id;
			}
		)
	);
}

function ek_category( $cat_id ) {
	foreach ( ek_categories() as $c ) {
		if ( $c['id'] === $cat_id ) {
			return $c;
		}
	}
	return null;
}

/** Ambil field bahasa dari layanan: ek_sv($s,'name') memakai bahasa aktif. */
function ek_sv( $s, $field, $lang = null ) {
	$lang = $lang ? $lang : ek_lang();
	if ( isset( $s[ $lang ][ $field ] ) ) {
		return $s[ $lang ][ $field ];
	}
	return isset( $s['en'][ $field ] ) ? $s['en'][ $field ] : null;
}

/** Pengaturan bisnis (Settings → EasyKitas). */
function ek_defaults() {
	return array(
		'brand'      => 'EasyKitas',
		'legal_name' => 'EasyKitas',
		'whatsapp'   => '',
		'email'      => '',
		'phone'      => '',
		'address'    => '',
		'city'       => 'Jakarta',
		'region'     => 'DKI Jakarta',
		'country'    => 'ID',
		'hours'      => 'Mon-Sun 08:00-20:00 WIB',
		'founded'    => '',
		'instagram'  => '',
		'facebook'   => '',
		'linkedin'   => '',
		'youtube'    => '',
		'tiktok'     => '',
		'maps_url'   => '',
		'lat'        => '',
		'lng'        => '',
		'price_markup' => '1000000',
		'work_fee_usd' => '1200',
	);
}

function ek_opt( $key, $default = '' ) {
	$o = wp_parse_args( (array) get_option( 'ek_settings', array() ), ek_defaults() );
	return isset( $o[ $key ] ) && '' !== $o[ $key ] ? $o[ $key ] : $default;
}

/** Link WhatsApp dengan pesan awal. */
function ek_wa_url( $text = '' ) {
	$n = preg_replace( '/\D+/', '', (string) ek_opt( 'whatsapp' ) );
	if ( '' === $n ) {
		return ek_page_url( 'contact' );
	}
	return 'https://wa.me/' . $n . ( $text ? '?text=' . rawurlencode( $text ) : '' );
}
