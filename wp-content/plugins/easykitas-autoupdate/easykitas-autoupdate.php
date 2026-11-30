<?php
/**
 * Plugin Name:       EasyKitas Auto Updates
 * Plugin URI:        https://easykitas.com
 * Description:       Konten segar otomatis: memantau kabar terbaru visa/KITAS/imigrasi Indonesia (Google News RSS) tiap 6 jam, menayangkan widget "Latest updates", dan menerbitkan ringkasan mingguan otomatis (opsional ditulis oleh Claude API). Tanpa setting wajib.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            EasyKitas
 * License:           GPL-2.0-or-later
 * Text Domain:       easykitas-autoupdate
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EK_AU_VER', '1.0.0' );
define( 'EK_AU_FILE', __FILE__ );
define( 'EK_AU_DIR', plugin_dir_path( __FILE__ ) );

require_once EK_AU_DIR . 'inc/fetch.php';
require_once EK_AU_DIR . 'inc/digest.php';
require_once EK_AU_DIR . 'inc/admin.php';

/** Opsi plugin. */
function ek_au_opt( $key, $default = '' ) {
	$o = (array) get_option( 'ek_au', array() );
	return isset( $o[ $key ] ) && '' !== $o[ $key ] ? $o[ $key ] : $default;
}

add_filter(
	'cron_schedules',
	function ( $s ) {
		$s['ek_6h'] = array( 'interval' => 6 * HOUR_IN_SECONDS, 'display' => 'Every 6 hours' );
		return $s;
	}
);

function ek_au_schedule() {
	if ( ! wp_next_scheduled( 'ek_au_fetch' ) ) {
		wp_schedule_event( time() + 300, 'ek_6h', 'ek_au_fetch' );
	}
	if ( ! wp_next_scheduled( 'ek_au_digest' ) ) {
		wp_schedule_event( strtotime( 'next monday 02:00 UTC' ), 'weekly', 'ek_au_digest' );
	}
}
add_action( 'init', 'ek_au_schedule' );

register_activation_hook(
	EK_AU_FILE,
	function () {
		ek_au_schedule();
		// Isi awal supaya widget langsung berisi.
		wp_schedule_single_event( time() + 60, 'ek_au_fetch' );
	}
);
register_deactivation_hook(
	EK_AU_FILE,
	function () {
		wp_clear_scheduled_hook( 'ek_au_fetch' );
		wp_clear_scheduled_hook( 'ek_au_digest' );
	}
);
