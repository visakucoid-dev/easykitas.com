<?php
/**
 * IndexNow: beri tahu Bing, Yandex, Naver, Seznam, Yep (& DuckDuckGo via Bing) setiap konten berubah.
 * Google tidak memakai IndexNow → pakai sitemap.xml di Search Console (lihat dokumentasi).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ek_indexnow_key() {
	$k = get_option( 'ek_indexnow_key' );
	if ( ! $k || ! preg_match( '/^[a-f0-9]{32}$/', $k ) ) {
		$k = md5( wp_generate_password( 40, true, true ) . microtime( true ) );
		update_option( 'ek_indexnow_key', $k, false );
	}
	return $k;
}

function ek_indexnow_log( $count, $code, $note = '' ) {
	$log = (array) get_option( 'ek_indexnow_log', array() );
	array_unshift( $log, array( 'time' => current_time( 'mysql' ), 'count' => $count, 'code' => $code, 'note' => $note ) );
	update_option( 'ek_indexnow_log', array_slice( $log, 0, 20 ), false );
}

/** Kirim daftar URL (maks 10.000 per request). */
function ek_indexnow_submit( array $urls ) {
	$urls = array_values( array_unique( array_filter( array_map( 'esc_url_raw', $urls ) ) ) );
	if ( ! $urls || ! ek_seo_opt( 'indexnow', '1' ) ) {
		return;
	}
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	foreach ( array_chunk( $urls, 10000 ) as $chunk ) {
		$r = wp_remote_post(
			'https://api.indexnow.org/IndexNow',
			array(
				'timeout' => 10,
				'headers' => array( 'Content-Type' => 'application/json; charset=utf-8' ),
				'body'    => wp_json_encode(
					array(
						'host'        => $host,
						'key'         => ek_indexnow_key(),
						'keyLocation' => home_url( '/' . ek_indexnow_key() . '.txt' ),
						'urlList'     => $chunk,
					)
				),
			)
		);
		if ( is_wp_error( $r ) ) {
			ek_indexnow_log( count( $chunk ), 0, $r->get_error_message() );
		} else {
			ek_indexnow_log( count( $chunk ), wp_remote_retrieve_response_code( $r ) );
		}
	}
}

/** Antrian URL yang berubah selama request ini. */
function ek_indexnow_queue( $url = null ) {
	static $q = array();
	if ( null === $url ) {
		return $q;
	}
	$q[] = $url;
	return $q;
}

add_action(
	'transition_post_status',
	function ( $new, $old, $post ) {
		if ( 'publish' !== $new && 'publish' !== $old ) {
			return;
		}
		if ( ! in_array( $post->post_type, array( 'post', 'page', 'layanan' ), true ) || wp_is_post_revision( $post ) ) {
			return;
		}
		if ( 'layanan' === $post->post_type && function_exists( 'ek_service_url' ) ) {
			ek_indexnow_queue( ek_service_url( $post->post_name, 'en' ) );
			ek_indexnow_queue( ek_service_url( $post->post_name, 'id' ) );
		} else {
			ek_indexnow_queue( get_permalink( $post ) );
		}
		ek_indexnow_queue( home_url( '/sitemap.xml' ) );
	},
	10,
	3
);

add_action(
	'shutdown',
	function () {
		$q = ek_indexnow_queue();
		if ( $q ) {
			if ( function_exists( 'fastcgi_finish_request' ) ) {
				fastcgi_finish_request();
			}
			ek_indexnow_submit( $q );
		}
	}
);

/** Harian: kirim URL yang berubah dalam 36 jam terakhir (jaring pengaman). */
add_action(
	'init',
	function () {
		if ( ! wp_next_scheduled( 'ek_indexnow_daily' ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'ek_indexnow_daily' );
		}
	}
);
add_action(
	'ek_indexnow_daily',
	function () {
		$since = time() - 36 * HOUR_IN_SECONDS;
		$urls  = array();
		foreach ( ek_seo_all_urls() as $u ) {
			if ( $u['mod'] && strtotime( $u['mod'] ) >= $since ) {
				$urls[] = $u['en'];
				if ( $u['id'] ) {
					$urls[] = $u['id'];
				}
			}
		}
		$urls[] = home_url( '/sitemap.xml' );
		ek_indexnow_submit( $urls );
	}
);
