<?php
/**
 * Output <head>: title, description, canonical, robots, hreflang, Open Graph, Twitter, verifikasi, analytics.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
	}
);

// Judul dokumen.
add_filter(
	'pre_get_document_title',
	function ( $t ) {
		$c = ek_seo_ctx();
		return $c['title'] ? $c['title'] : $t;
	},
	20
);

// Canonical bawaan WP dimatikan → kita keluarkan sendiri.
remove_action( 'wp_head', 'rel_canonical' );

// Robots (WP 5.7+): index penuh + snippet/preview maksimal, noindex bila perlu.
add_filter(
	'wp_robots',
	function ( $r ) {
		$c = ek_seo_ctx();
		if ( $c['noindex'] ) {
			$r['noindex']  = true;
			$r['follow']   = true;
			unset( $r['max-image-preview'] );
		} else {
			$r['index']              = true;
			$r['follow']             = true;
			$r['max-image-preview']  = 'large';
			$r['max-snippet']        = '-1';
			$r['max-video-preview']  = '-1';
		}
		return $r;
	},
	20
);

add_action(
	'wp_head',
	function () {
		$c     = ek_seo_ctx();
		$brand = ek_seo_brand();
		$lang  = $c['lang'];

		if ( $c['desc'] ) {
			echo '<meta name="description" content="' . esc_attr( $c['desc'] ) . '">' . "\n";
		}
		if ( $c['url'] ) {
			echo '<link rel="canonical" href="' . esc_url( $c['url'] ) . '">' . "\n";
		}

		// hreflang EN/ID + x-default.
		if ( function_exists( 'ek_alternates' ) && ! $c['noindex'] ) {
			$alt = ek_alternates();
			if ( count( $alt ) > 1 ) {
				foreach ( array( 'en' => 'en', 'id' => 'id' ) as $k => $code ) {
					if ( ! empty( $alt[ $k ] ) ) {
						echo '<link rel="alternate" hreflang="' . esc_attr( $code ) . '" href="' . esc_url( $alt[ $k ] ) . '">' . "\n";
					}
				}
				echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( $alt['en'] ) . '">' . "\n";
			}
		}

		// Open Graph + Twitter.
		$og = array(
			'og:locale'      => 'id' === $lang ? 'id_ID' : 'en_US',
			'og:type'        => $c['og_type'],
			'og:title'       => $c['title'],
			'og:description' => $c['desc'],
			'og:url'         => $c['url'],
			'og:site_name'   => $brand,
		);
		if ( 'id' === $lang ) {
			$og['og:locale:alternate'] = 'en_US';
		} else {
			$og['og:locale:alternate'] = 'id_ID';
		}
		if ( $c['image'] ) {
			$og['og:image']     = $c['image'];
			$og['og:image:alt'] = $c['title'];
		}
		if ( 'article' === $c['og_type'] ) {
			$og['article:published_time'] = $c['published'];
			$og['article:modified_time']  = $c['modified'];
		}
		foreach ( $og as $k => $v ) {
			if ( $v ) {
				echo '<meta property="' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . '">' . "\n";
			}
		}
		$tw = array(
			'twitter:card'        => $c['image'] ? 'summary_large_image' : 'summary',
			'twitter:title'       => $c['title'],
			'twitter:description' => $c['desc'],
			'twitter:image'       => $c['image'],
		);
		foreach ( $tw as $k => $v ) {
			if ( $v ) {
				echo '<meta name="' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . '">' . "\n";
			}
		}

		// Verifikasi mesin pencari.
		$ver = array(
			'google-site-verification' => 'verify_google',
			'msvalidate.01'            => 'verify_bing',
			'yandex-verification'      => 'verify_yandex',
			'baidu-site-verification'  => 'verify_baidu',
			'naver-site-verification'  => 'verify_naver',
			'p:domain_verify'          => 'verify_pinterest',
		);
		foreach ( $ver as $name => $opt ) {
			$v = ek_seo_opt( $opt );
			if ( $v ) {
				echo '<meta name="' . esc_attr( $name ) . '" content="' . esc_attr( $v ) . '">' . "\n";
			}
		}

		// Feed discovery & RSS hint.
		echo '<link rel="alternate" type="application/rss+xml" title="' . esc_attr( $brand ) . ' RSS" href="' . esc_url( get_feed_link() ) . '">' . "\n";
		echo '<link rel="sitemap" type="application/xml" title="Sitemap" href="' . esc_url( home_url( '/sitemap.xml' ) ) . '">' . "\n";
	},
	1
);

// Analytics opsional (GA4 / GTM) - hanya bila diisi di Settings.
add_action(
	'wp_head',
	function () {
		if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
			return;
		}
		$gtm = ek_seo_opt( 'gtm_id' );
		$ga  = ek_seo_opt( 'ga4_id' );
		if ( $gtm && preg_match( '/^GTM-[A-Z0-9]+$/', $gtm ) ) {
			echo "<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','" . esc_js( $gtm ) . "');</script>\n";
		} elseif ( $ga && preg_match( '/^G-[A-Z0-9]+$/', $ga ) ) {
			echo '<script async src="https://www.googletagmanager.com/gtag/js?id=' . esc_attr( $ga ) . '"></script>' . "\n";
			echo "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','" . esc_js( $ga ) . "');</script>\n";
		}
	},
	3
);

/* ----------------------------------------------------------- Metabox per-post */
add_action(
	'add_meta_boxes',
	function () {
		foreach ( array( 'post', 'page', 'layanan' ) as $pt ) {
			add_meta_box(
				'ek_seo_box',
				'EasyKitas SEO',
				function ( $p ) {
					wp_nonce_field( 'ek_seo_save', 'ek_seo_nonce' );
					$t = (string) get_post_meta( $p->ID, '_ek_seo_title', true );
					$d = (string) get_post_meta( $p->ID, '_ek_seo_desc', true );
					$n = (string) get_post_meta( $p->ID, '_ek_seo_noindex', true );
					echo '<p style="margin:0 0 6px">Kosongkan untuk memakai judul & deskripsi <strong>otomatis</strong> (sudah dioptimalkan).</p>';
					echo '<p><label>SEO title (≤ 60)<br><input type="text" name="ek_seo_title" value="' . esc_attr( $t ) . '" class="widefat"></label></p>';
					echo '<p><label>Meta description (≤ 155)<br><textarea name="ek_seo_desc" rows="3" class="widefat">' . esc_textarea( $d ) . '</textarea></label></p>';
					echo '<p><label><input type="checkbox" name="ek_seo_noindex" value="1" ' . checked( $n, '1', false ) . '> Noindex halaman ini</label></p>';
				},
				$pt,
				'normal',
				'default'
			);
		}
	}
);
add_action(
	'save_post',
	function ( $id ) {
		if ( ! isset( $_POST['ek_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ek_seo_nonce'] ) ), 'ek_seo_save' ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		update_post_meta( $id, '_ek_seo_title', sanitize_text_field( wp_unslash( isset( $_POST['ek_seo_title'] ) ? $_POST['ek_seo_title'] : '' ) ) );
		update_post_meta( $id, '_ek_seo_desc', sanitize_textarea_field( wp_unslash( isset( $_POST['ek_seo_desc'] ) ? $_POST['ek_seo_desc'] : '' ) ) );
		update_post_meta( $id, '_ek_seo_noindex', isset( $_POST['ek_seo_noindex'] ) ? '1' : '' );
	}
);
