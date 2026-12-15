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
		'whatsapp'   => '6288999988688',
		'whatsapp2'  => '6281770999968',
		'email'      => 'customer@easykitas.com',
		'phone'      => '',
		'address'    => 'Jl. Pemuda No.118, Sekayu, Kec. Semarang Tengah',
		'city'       => 'Kota Semarang',
		'region'     => 'Jawa Tengah',
		'postal'     => '50132',
		'country'    => 'ID',
		'hours'      => 'Mon-Sun 08:00-20:00 WIB',
		'founded'    => '',
		'instagram'  => '',
		'facebook'   => '',
		'linkedin'   => '',
		'youtube'    => '',
		'tiktok'     => '',
		'maps_url'   => 'https://www.google.com/maps/search/?api=1&query=Jl.+Pemuda+No.118%2C+Sekayu%2C+Kec.+Semarang+Tengah%2C+Kota+Semarang%2C+Jawa+Tengah+50132',
		'address2'   => 'Rukan Sudirman Park Blok B/06, Jl. K.H. Mas Mansyur Kav.35, RT.12/RW.11, Karet Tengsin, Kecamatan Tanah Abang',
		'city2'      => 'Kota Jakarta Pusat',
		'region2'    => 'Daerah Khusus Ibukota Jakarta',
		'postal2'    => '',
		'maps_url2'  => 'https://www.google.com/maps/search/?api=1&query=Rukan+Sudirman+Park+Blok+B%2F06%2C+Jl.+K.H.+Mas+Mansyur+Kav.35%2C+Karet+Tengsin%2C+Tanah+Abang%2C+Jakarta+Pusat',
		'lat'        => '',
		'lng'        => '',
		'smtp_host'    => 'mail.easykitas.com',
		'smtp_port'    => '465',
		'smtp_secure'  => 'ssl',
		'smtp_user'    => 'customer@easykitas.com',
		'smtp_pass'    => '',
		'show_prices'  => '0',
		'price_markup' => '1000000',
		'work_fee_usd' => '1200',
	);
}

function ek_opt( $key, $default = '' ) {
	$o = wp_parse_args( (array) get_option( 'ek_settings', array() ), ek_defaults() );
	if ( isset( $o[ $key ] ) && '' !== $o[ $key ] ) {
		return $o[ $key ];
	}
	$d = ek_defaults(); // nilai kosong yang tersimpan: pakai default kode, bukan kosong.
	return ( isset( $d[ $key ] ) && '' !== $d[ $key ] ) ? $d[ $key ] : $default;
}

/** Format nomor Indonesia untuk ditampilkan: 6288999988688 -> +62 889-9998-8688. */
function ek_phone_fmt( $raw ) {
	$d = preg_replace( '/\D+/', '', (string) $raw );
	if ( 0 === strpos( $d, '62' ) && 11 === strlen( $d ) - 2 ) {
		$n = substr( $d, 2 );
		return '+62 ' . substr( $n, 0, 3 ) . '-' . substr( $n, 3, 4 ) . '-' . substr( $n, 7 );
	}
	return '' === $d ? '' : '+' . $d;
}

/** Link WhatsApp dengan pesan awal. */
function ek_wa_url( $text = '', $key = 'whatsapp' ) {
	$n = preg_replace( '/\D+/', '', (string) ek_opt( $key ) );
	if ( '' === $n ) {
		return ek_page_url( 'contact' );
	}
	return 'https://wa.me/' . $n . ( $text ? '?text=' . rawurlencode( $text ) : '' );
}
