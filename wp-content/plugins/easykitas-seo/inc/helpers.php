<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Opsi plugin SEO. */
function ek_seo_opt( $key, $default = '' ) {
	$o = (array) get_option( 'ek_seo', array() );
	return isset( $o[ $key ] ) && '' !== $o[ $key ] ? $o[ $key ] : $default;
}

/** Bahasa aktif (fallback 'en' bila plugin core tidak aktif). */
function ek_seo_lang() {
	return function_exists( 'ek_lang' ) ? ek_lang() : 'en';
}

function ek_seo_brand() {
	return function_exists( 'ek_opt' ) ? ek_opt( 'brand', 'EasyKitas' ) : 'EasyKitas';
}

/** Potong teks rapi di batas kata. */
function ek_seo_trim( $s, $max ) {
	$s = trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( (string) $s ), ENT_QUOTES, 'UTF-8' ) ) );
	if ( mb_strlen( $s ) <= $max ) {
		return $s;
	}
	$cut = mb_substr( $s, 0, $max - 1 );
	$sp  = mb_strrpos( $cut, ' ' );
	if ( false !== $sp && $sp > $max * 0.6 ) {
		$cut = mb_substr( $cut, 0, $sp );
	}
	return rtrim( $cut, " ,.;:-–" ) . '…';
}

/** Daftar URL situs yang boleh diindeks, beserta bahasa & kembarannya (dipakai sitemap & IndexNow). */
function ek_seo_all_urls() {
	$urls  = array();
	$count = function_exists( 'ek_services' );
	$push  = function ( $en, $id, $mod, $img = '', $prio = '0.6', $freq = 'monthly' ) use ( &$urls ) {
		$urls[] = compact( 'en', 'id', 'mod', 'img', 'prio', 'freq' );
	};

	if ( $count ) {
		$front = (int) get_option( 'page_on_front' );
		$push( ek_home_url( 'en' ), ek_home_url( 'id' ), $front ? get_post_modified_time( 'c', true, $front ) : gmdate( 'c' ), '', '1.0', 'weekly' );

		foreach ( ek_page_slug_map() as $slug => $x ) {
			if ( ! ek_show_prices() && in_array( $slug, array( 'price-list', 'cost-calculator' ), true ) ) {
				continue;
			}
			$p = get_page_by_path( $slug );
			if ( ! $p || 'publish' !== $p->post_status ) {
				continue;
			}
			$in_idx = 'blog' === $slug;
			$push( ek_page_url( $slug, 'en' ), $in_idx ? '' : ek_page_url( $slug, 'id' ), get_post_modified_time( 'c', true, $p ), '', 'services' === $slug ? '0.9' : '0.5', 'monthly' );
		}
		foreach ( ek_categories() as $c ) {
			$push( ek_cat_url( $c['id'], 'en' ), ek_cat_url( $c['id'], 'id' ), gmdate( 'c' ), '', '0.8', 'monthly' );
		}
		$svc = get_posts( array( 'post_type' => 'layanan', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
		foreach ( $svc as $p ) {
			$img = get_the_post_thumbnail_url( $p, 'large' );
			$push( ek_service_url( $p->post_name, 'en' ), ek_service_url( $p->post_name, 'id' ), get_post_modified_time( 'c', true, $p ), $img ? $img : '', '0.9', 'monthly' );
		}
	}

	$posts = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1000 ) );
	foreach ( $posts as $p ) {
		$img = get_the_post_thumbnail_url( $p, 'large' );
		$push( get_permalink( $p ), '', get_post_modified_time( 'c', true, $p ), $img ? $img : '', '0.6', 'weekly' );
	}
	return $urls;
}
