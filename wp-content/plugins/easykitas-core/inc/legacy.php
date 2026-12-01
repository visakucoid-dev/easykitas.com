<?php
/**
 * Bersihkan sisa template lama (Elementor / Jeg Kit / MetForm, halaman Pricing & 404) dan pasang artikel panduan.
 * Semua reversibel: plugin hanya dinonaktifkan, halaman masuk Trash (30 hari).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Nonaktifkan plugin template lama yang menimpa header/footer/CSS tema. */
function ek_legacy_cleanup() {
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	$log    = array();
	$active = (array) get_option( 'active_plugins', array() );
	foreach ( $active as $p ) {
		if ( 0 === strpos( $p, 'easykitas' ) ) {
			continue;
		}
		if ( preg_match( '/elementor|jeg|jkit|metform|elementskit|profecient/i', $p ) ) {
			deactivate_plugins( $p, true );
			$log[] = 'Dinonaktifkan: ' . $p;
		}
	}
	foreach ( array( 'pricing', '404-page', 'sample-page' ) as $slug ) {
		$pg = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $pg && 'trash' !== $pg->post_status ) {
			wp_trash_post( $pg->ID );
			$log[] = 'Ke Trash: halaman ' . $slug;
		}
	}
	update_option( 'ek_legacy_log', $log, false );
	return $log;
}

/** Pasang/perbarui artikel panduan dari data/articles.json. */
function ek_seed_articles() {
	$f = EK_CORE_DIR . 'data/articles.json';
	if ( ! is_readable( $f ) ) {
		return 0;
	}
	$arts = json_decode( (string) file_get_contents( $f ), true );
	if ( ! is_array( $arts ) ) {
		return 0;
	}
	$term = term_exists( 'guides', 'category' );
	if ( ! $term ) {
		$term = wp_insert_term( 'Visa & KITAS Guides', 'category', array( 'slug' => 'guides' ) );
	}
	$cat    = is_array( $term ) ? (int) $term['term_id'] : (int) $term;
	$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
	$author = $admins ? (int) $admins[0] : 1;
	$n      = 0;
	foreach ( $arts as $a ) {
		$existing = get_posts(
			array(
				'post_type'      => 'post',
				'post_status'    => 'any',
				'meta_key'       => '_ek_article',
				'meta_value'     => $a['slug'],
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		$args = array(
			'post_type'    => 'post',
			'post_status'  => 'publish',
			'post_content' => $a['content'],
			'post_excerpt' => $a['excerpt'],
		);
		if ( $existing ) {
			$args['ID'] = $existing[0];
			$id         = wp_update_post( $args );
		} else {
			$args['post_title']    = $a['title'];
			$args['post_name']     = $a['slug'];
			$args['post_author']   = $author;
			$args['post_category'] = array( $cat );
			$id                    = wp_insert_post( $args );
		}
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_ek_article', $a['slug'] );
			$n++;
		}
	}
	return $n;
}

add_action(
	'admin_notices',
	function () {
		$log = get_option( 'ek_legacy_log' );
		if ( ! $log || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		echo '<div class="notice notice-info is-dismissible"><p><strong>EasyKitas:</strong> template lama dibersihkan - ' . esc_html( implode( '; ', $log ) ) . '. (Plugin hanya dinonaktifkan, bisa diaktifkan lagi; halaman ada di Trash.)</p></div>';
		delete_option( 'ek_legacy_log' );
	}
);
