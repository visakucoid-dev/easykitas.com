<?php
/**
 * EasyKitas theme bootstrap.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EK_THEME_VER', '1.0.12' );

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'responsive-embeds' );
		add_image_size( 'ek-card', 640, 400, true );
	}
);

// Tema ini membutuhkan plugin EasyKitas Core.
if ( ! defined( 'EK_CORE_VER' ) ) {
	add_action(
		'admin_notices',
		function () {
			echo '<div class="notice notice-error"><p><strong>Tema EasyKitas</strong> membutuhkan plugin <strong>EasyKitas Core</strong>. Aktifkan plugin tersebut agar halaman layanan tampil.</p></div>';
		}
	);
	add_filter(
		'template_include',
		function () {
			return get_theme_file_path( 'fallback.php' );
		}
	);
	return;
}

require_once get_theme_file_path( 'inc/icons.php' );
require_once get_theme_file_path( 'inc/helpers.php' );
require_once get_theme_file_path( 'inc/search.php' );

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style(
			'ek-fonts',
			'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
			array(),
			null
		);
		// Versi aset = waktu ubah file, supaya browser/cache otomatis memuat CSS/JS terbaru setiap tema diperbarui.
		$css_v = EK_THEME_VER . '.' . (int) @filemtime( get_theme_file_path( 'assets/css/main.css' ) );
		$js_v  = EK_THEME_VER . '.' . (int) @filemtime( get_theme_file_path( 'assets/js/main.js' ) );
		wp_enqueue_style( 'ek-main', get_theme_file_uri( 'assets/css/main.css' ), array( 'ek-fonts' ), $css_v );
		wp_enqueue_script( 'ek-main', get_theme_file_uri( 'assets/js/main.js' ), array(), $js_v, array( 'strategy' => 'defer', 'in_footer' => true ) );

		// Animasi "jaringan" (Three.js dimuat malas oleh network.js saat seksi mendekati layar) - hanya di beranda.
		if ( is_front_page() ) {
			$net_v = EK_THEME_VER . '.' . (int) @filemtime( get_theme_file_path( 'assets/js/network.js' ) );
			wp_enqueue_script( 'ek-net', get_theme_file_uri( 'assets/js/network.js' ), array(), $net_v, array( 'strategy' => 'defer', 'in_footer' => true ) );
		}

		// Pencarian visa & izin tinggal di beranda.
		if ( is_front_page() ) {
			$search_v = EK_THEME_VER . '.' . (int) @filemtime( get_theme_file_path( 'assets/js/search.js' ) );
			wp_enqueue_script( 'ek-search', get_theme_file_uri( 'assets/js/search.js' ), array(), $search_v, array( 'strategy' => 'defer', 'in_footer' => true ) );
		}

		// Kalkulator biaya - hanya di halamannya.
		if ( is_page( 'cost-calculator' ) ) {
			$calc_v = EK_THEME_VER . '.' . (int) @filemtime( get_theme_file_path( 'assets/js/calc.js' ) );
			wp_enqueue_script( 'ek-calc', get_theme_file_uri( 'assets/js/calc.js' ), array(), $calc_v, array( 'strategy' => 'defer', 'in_footer' => true ) );
		}

		// Bersihkan CSS bawaan WP / Elementor lama yang tidak dipakai tema ini.
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
		// Buang semua aset sisa Elementor / Jeg Kit / MetForm agar tidak menimpa desain.
		foreach ( array( wp_styles()->queue, wp_scripts()->queue ) as $i => $queue ) {
			foreach ( (array) $queue as $h ) {
				if ( preg_match( '/^(elementor|e-|jkit|jeg|metform|elementskit|swiper|font-awesome|fontawesome)/i', $h ) ) {
					0 === $i ? wp_dequeue_style( $h ) : wp_dequeue_script( $h );
				}
			}
		}
	},
	100
);

// Preload logo (LCP ringan) + favicon dari logo asli.
add_action(
	'wp_head',
	function () {
		echo '<link rel="preload" as="image" href="' . esc_url( get_theme_file_uri( 'assets/img/logo-icon.png' ) ) . '">' . "\n";
		echo '<meta name="theme-color" content="#EE4B2B">' . "\n";
	},
	2
);
add_action(
	'wp_head',
	function () {
		if ( has_site_icon() ) {
			return;
		}
		$u = get_theme_file_uri( 'assets/img/logo-icon.png' );
		echo '<link rel="icon" type="image/png" sizes="512x512" href="' . esc_url( $u ) . '">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( $u ) . '">' . "\n";
	},
	4
);

// Class .ek-lang-xx sudah di plugin; tambahkan pembungkus bahasa ke <html lang> melalui plugin core.

// Excerpt untuk kartu blog.
add_filter(
	'excerpt_length',
	function () {
		return 28;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);
