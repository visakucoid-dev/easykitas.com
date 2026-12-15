<?php
/**
 * Plugin Name:       EasyKitas Core
 * Plugin URI:        https://easykitas.com
 * Description:       Inti situs EasyKitas: 72 layanan KITAS/Visa/TKA/Legalitas (EN + ID), routing bilingual /id/, form lead + WhatsApp, pengaturan bisnis. Data layanan ikut ter-update otomatis saat plugin diperbarui.
 * Version:           1.0.15
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            EasyKitas
 * License:           GPL-2.0-or-later
 * Text Domain:       easykitas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EK_CORE_VER', '1.0.15' );
define( 'EK_CORE_FILE', __FILE__ );
define( 'EK_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'EK_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once EK_CORE_DIR . 'inc/data.php';
require_once EK_CORE_DIR . 'inc/i18n.php';
require_once EK_CORE_DIR . 'inc/cpt.php';
require_once EK_CORE_DIR . 'inc/pricing.php';
require_once EK_CORE_DIR . 'inc/seed.php';
require_once EK_CORE_DIR . 'inc/legacy.php';
require_once EK_CORE_DIR . 'inc/leads.php';
require_once EK_CORE_DIR . 'inc/settings.php';
require_once EK_CORE_DIR . 'inc/shortcodes.php';

/**
 * Aktivasi: daftarkan CPT/rewrite, seed halaman + layanan, flush rewrite.
 */
function ek_core_activate() {
	ek_register_cpt();
	ek_seed_pages();
	ek_seed_services( true );
	ek_legacy_cleanup();
	ek_seed_articles();
	ek_register_rewrites();
	flush_rewrite_rules();
}
register_activation_hook( EK_CORE_FILE, 'ek_core_activate' );

function ek_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( EK_CORE_FILE, 'ek_core_deactivate' );

/**
 * Auto-sync: bila versi plugin berubah (mis. data layanan diperbarui), seed ulang otomatis.
 */
add_action(
	'init',
	function () {
		if ( get_option( 'ek_core_ver' ) !== EK_CORE_VER ) {
			ek_seed_pages(); // halaman baru (mis. Price List) dibuat saat versi berubah, bukan hanya saat aktivasi.
			ek_seed_services( true );
			ek_legacy_cleanup();
			ek_seed_articles();
			$ek_o = (array) get_option( 'ek_settings', array() );
			if ( $ek_o ) {
				foreach ( array( 'address', 'city', 'region', 'postal', 'maps_url' ) as $ek_k ) {
					if ( isset( $ek_o[ $ek_k ] ) && ( '' === $ek_o[ $ek_k ] || in_array( $ek_o[ $ek_k ], array( 'Jakarta', 'DKI Jakarta' ), true ) ) ) {
						unset( $ek_o[ $ek_k ] );
					}
				}
				if ( isset( $ek_o['whatsapp2'] ) && '6281770999968' === preg_replace( '/\D+/', '', (string) $ek_o['whatsapp2'] ) ) {
					$ek_o['whatsapp2'] = ''; // nomor kedua dihapus atas permintaan pemilik.
				}
				update_option( 'ek_settings', $ek_o );
			}
			update_option( 'ek_core_ver', EK_CORE_VER );
			delete_transient( 'ek_sitemap_xml' );
			update_option( 'ek_flush_needed', 1 );
		}
		if ( get_option( 'ek_flush_needed' ) ) {
			delete_option( 'ek_flush_needed' );
			flush_rewrite_rules( false );
		}
	},
	99
);
