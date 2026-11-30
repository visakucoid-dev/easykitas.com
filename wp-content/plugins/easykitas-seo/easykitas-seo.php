<?php
/**
 * Plugin Name:       EasyKitas SEO Engine
 * Plugin URI:        https://easykitas.com
 * Description:       Mesin SEO all-in-one yang jalan otomatis tanpa setting & tanpa ubah DNS/hosting: meta + canonical + hreflang (EN/ID), schema JSON-LD (Organization, Service, FAQ, HowTo, Breadcrumb, Article), sitemap + gambar, robots.txt, llms.txt (AI search), IndexNow (Bing, DuckDuckGo, Yandex, Naver, Seznam), internal link otomatis, redirect manager, log 404, dan tweak performa.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            EasyKitas
 * License:           GPL-2.0-or-later
 * Text Domain:       easykitas-seo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EK_SEO_VER', '1.0.0' );
define( 'EK_SEO_FILE', __FILE__ );
define( 'EK_SEO_DIR', plugin_dir_path( __FILE__ ) );

require_once EK_SEO_DIR . 'inc/helpers.php';
require_once EK_SEO_DIR . 'inc/context.php';
require_once EK_SEO_DIR . 'inc/meta.php';
require_once EK_SEO_DIR . 'inc/schema.php';
require_once EK_SEO_DIR . 'inc/sitemap.php';
require_once EK_SEO_DIR . 'inc/indexnow.php';
require_once EK_SEO_DIR . 'inc/links.php';
require_once EK_SEO_DIR . 'inc/perf.php';
require_once EK_SEO_DIR . 'inc/admin.php';

register_activation_hook(
	EK_SEO_FILE,
	function () {
		ek_indexnow_key(); // buat key.
		ek_seo_register_rewrites();
		flush_rewrite_rules();
	}
);
register_deactivation_hook( EK_SEO_FILE, 'flush_rewrite_rules' );
