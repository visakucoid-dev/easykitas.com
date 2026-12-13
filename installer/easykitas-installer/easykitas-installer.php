<?php
/**
 * Plugin Name: EasyKitas Installer
 * Description: Pasang-sekali-klik: saat diaktifkan, memasang & mengaktifkan tema EasyKitas + plugin Core, SEO, Auto Updates. Setelah selesai plugin ini boleh dinonaktifkan/dihapus.
 * Version:     1.0.33
 * Author:      EasyKitas
 * License:     GPL-2.0-or-later
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ek_inst_run() {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	WP_Filesystem();

	$dir = plugin_dir_path( __FILE__ ) . 'bundle/';
	$log = array();

	$r = unzip_file( $dir . 'easykitas-theme.zip', get_theme_root() );
	$log[] = 'theme: ' . ( is_wp_error( $r ) ? $r->get_error_message() : 'ok' );

	$plugins = array( 'easykitas-core', 'easykitas-seo', 'easykitas-autoupdate' );
	foreach ( $plugins as $p ) {
		$r     = unzip_file( $dir . $p . '.zip', WP_PLUGIN_DIR );
		$log[] = $p . ': ' . ( is_wp_error( $r ) ? $r->get_error_message() : 'ok' );
	}

	// File baru ada di disk: segarkan cache daftar plugin/tema sebelum diaktifkan.
	wp_clean_plugins_cache( false );
	wp_clean_themes_cache( false );
	if ( wp_get_theme( 'easykitas' )->exists() ) {
		switch_theme( 'easykitas' );
	}
	foreach ( $plugins as $p ) { // urutan penting: core dulu.
		$f = $p . '/' . $p . '.php';
		if ( file_exists( WP_PLUGIN_DIR . '/' . $f ) && ! is_plugin_active( $f ) ) {
			$e     = activate_plugin( $f );
			$log[] = 'activate ' . $p . ': ' . ( is_wp_error( $e ) ? $e->get_error_message() : 'ok' );
		}
	}
	flush_rewrite_rules();
	update_option( 'ek_installer_log', $log, false );
}
register_activation_hook( __FILE__, 'ek_inst_run' );

// Bila installer versi baru diunggah (menimpa yang lama), jalankan ulang otomatis di login admin berikutnya.
add_action(
	'admin_init',
	function () {
		if ( get_option( 'ek_installer_ver' ) !== '1.0.33' && current_user_can( 'activate_plugins' ) ) {
			update_option( 'ek_installer_ver', '1.0.33', false );
			ek_inst_run();
		}
	}
);

add_action(
	'admin_notices',
	function () {
		$log = get_option( 'ek_installer_log' );
		if ( ! $log || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$bad = array_filter(
			$log,
			function ( $l ) {
				return substr( $l, -2 ) !== 'ok';
			}
		);
		echo '<div class="notice notice-' . ( $bad ? 'error' : 'success' ) . '"><p><strong>EasyKitas Installer:</strong> ' . ( $bad ? esc_html( implode( ' | ', $bad ) ) : 'selesai. Tema & 3 plugin aktif. Langkah berikut: <a href="' . esc_url( admin_url( 'options-general.php?page=easykitas' ) ) . '">isi data bisnis</a>, lalu Settings → Permalinks → Simpan. Plugin installer ini boleh dihapus.' ) . '</p></div>';
		delete_option( 'ek_installer_log' );
	}
);
