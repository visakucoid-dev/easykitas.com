<?php
/**
 * Halaman admin: Settings → EasyKitas SEO (status, verifikasi, IndexNow, redirect, log 404).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		add_options_page( 'EasyKitas SEO', 'EasyKitas SEO', 'manage_options', 'easykitas-seo', 'ek_seo_admin_page' );
	}
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'ek_seo_group',
			'ek_seo',
			array(
				'sanitize_callback' => function ( $in ) {
					$out = array();
					foreach ( array( 'verify_google', 'verify_bing', 'verify_yandex', 'verify_baidu', 'verify_naver', 'verify_pinterest', 'ga4_id', 'gtm_id' ) as $k ) {
						$out[ $k ] = sanitize_text_field( isset( $in[ $k ] ) ? $in[ $k ] : '' );
					}
					$out['og_image']  = esc_url_raw( isset( $in['og_image'] ) ? $in['og_image'] : '' );
					$out['allow_ai']  = empty( $in['allow_ai'] ) ? '0' : '1';
					$out['indexnow']  = empty( $in['indexnow'] ) ? '0' : '1';
					$out['redirects'] = sanitize_textarea_field( isset( $in['redirects'] ) ? $in['redirects'] : '' );
					delete_transient( 'ek_sitemap_xml' );
					return $out;
				},
			)
		);
	}
);

add_action(
	'admin_post_ek_seo_tool',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'ek_seo_tool' ) ) {
			wp_die( 'Not allowed' );
		}
		$t = isset( $_POST['tool'] ) ? sanitize_key( wp_unslash( $_POST['tool'] ) ) : '';
		if ( 'indexnow_all' === $t ) {
			$urls = array( home_url( '/sitemap.xml' ) );
			foreach ( ek_seo_all_urls() as $u ) {
				$urls[] = $u['en'];
				if ( $u['id'] ) {
					$urls[] = $u['id'];
				}
			}
			ek_indexnow_submit( $urls );
		} elseif ( 'flush' === $t ) {
			ek_seo_sitemap_flush();
			flush_rewrite_rules();
		} elseif ( 'clear404' === $t ) {
			delete_option( 'ek_404_log' );
		}
		wp_safe_redirect( admin_url( 'options-general.php?page=easykitas-seo&done=1' ) );
		exit;
	}
);

function ek_seo_tool_btn( $tool, $label ) {
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline-block;margin:0 8px 8px 0">';
	wp_nonce_field( 'ek_seo_tool' );
	echo '<input type="hidden" name="action" value="ek_seo_tool"><input type="hidden" name="tool" value="' . esc_attr( $tool ) . '">';
	submit_button( $label, 'secondary', '', false );
	echo '</form>';
}

function ek_seo_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$key = ek_indexnow_key();
	$urls = ek_seo_all_urls();
	$n    = 0;
	foreach ( $urls as $u ) {
		$n += $u['id'] ? 2 : 1;
	}
	echo '<div class="wrap"><h1>EasyKitas SEO Engine</h1>';
	if ( isset( $_GET['done'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>Done.</p></div>';
	}

	echo '<h2>Status (otomatis aktif)</h2><table class="widefat striped" style="max-width:880px"><tbody>';
	$rows = array(
		'Sitemap (hreflang + gambar)' => '<a href="' . esc_url( home_url( '/sitemap.xml' ) ) . '" target="_blank">' . esc_html( home_url( '/sitemap.xml' ) ) . '</a> - ' . (int) $n . ' URL',
		'robots.txt'                  => '<a href="' . esc_url( home_url( '/robots.txt' ) ) . '" target="_blank">' . esc_html( home_url( '/robots.txt' ) ) . '</a>',
		'llms.txt (AI search)'        => '<a href="' . esc_url( home_url( '/llms.txt' ) ) . '" target="_blank">/llms.txt</a> · <a href="' . esc_url( home_url( '/llms-full.txt' ) ) . '" target="_blank">/llms-full.txt</a>',
		'IndexNow key file'           => '<a href="' . esc_url( home_url( '/' . $key . '.txt' ) ) . '" target="_blank">' . esc_html( home_url( '/' . $key . '.txt' ) ) . '</a>',
		'Schema JSON-LD'              => 'Organization · WebSite · WebPage · Breadcrumb · Service · HowTo · FAQ · BlogPosting (otomatis per halaman)',
		'Hreflang EN/ID'              => function_exists( 'ek_alternates' ) ? 'Aktif (plugin EasyKitas Core terdeteksi)' : '<strong>Plugin EasyKitas Core tidak aktif</strong>',
	);
	foreach ( $rows as $k => $v ) {
		echo '<tr><th style="width:240px">' . esc_html( $k ) . '</th><td>' . $v . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</tbody></table><p>';
	ek_seo_tool_btn( 'indexnow_all', 'Kirim semua URL ke IndexNow sekarang' );
	ek_seo_tool_btn( 'flush', 'Flush sitemap & rewrite' );
	echo '</p>';

	echo '<form method="post" action="options.php">';
	settings_fields( 'ek_seo_group' );
	$f = function ( $k, $label, $ph = '' ) {
		printf( '<tr><th><label for="ek_seo_%1$s">%2$s</label></th><td><input class="regular-text" id="ek_seo_%1$s" name="ek_seo[%1$s]" value="%3$s" placeholder="%4$s"></td></tr>', esc_attr( $k ), esc_html( $label ), esc_attr( ek_seo_opt( $k ) ), esc_attr( $ph ) );
	};
	echo '<h2>Verifikasi mesin pencari & analytics</h2><p>Isi <em>content</em> kode meta saja. Google Search Console: tambahkan properti <code>' . esc_html( home_url( '/' ) ) . '</code> lalu kirim <code>sitemap.xml</code>.</p><table class="form-table">';
	$f( 'verify_google', 'Google Search Console' );
	$f( 'verify_bing', 'Bing Webmaster (msvalidate.01)' );
	$f( 'verify_yandex', 'Yandex' );
	$f( 'verify_baidu', 'Baidu' );
	$f( 'verify_naver', 'Naver' );
	$f( 'ga4_id', 'Google Analytics 4 ID', 'G-XXXXXXXXXX' );
	$f( 'gtm_id', 'Google Tag Manager ID', 'GTM-XXXXXXX' );
	$f( 'og_image', 'Gambar share default (URL 1200x630)' );
	printf( '<tr><th>Opsi</th><td><label><input type="checkbox" name="ek_seo[allow_ai]" value="1" %s> Izinkan crawler AI (GPTBot, ClaudeBot, PerplexityBot, dll.) di robots.txt</label><br><label><input type="checkbox" name="ek_seo[indexnow]" value="1" %s> Aktifkan IndexNow otomatis</label></td></tr>', checked( ek_seo_opt( 'allow_ai', '1' ), '1', false ), checked( ek_seo_opt( 'indexnow', '1' ), '1', false ) );
	printf( '<tr><th><label for="ek_seo_redirects">Redirect 301</label></th><td><textarea id="ek_seo_redirects" name="ek_seo[redirects]" rows="6" class="large-text code" placeholder="/old-page => /new-page">%s</textarea><p class="description">Satu per baris: <code>/path-lama =&gt; /path-baru</code> atau URL lengkap.</p></td></tr>', esc_textarea( ek_seo_opt( 'redirects' ) ) );
	echo '</table>';
	submit_button();
	echo '</form>';

	$log = (array) get_option( 'ek_indexnow_log', array() );
	echo '<h2>Riwayat IndexNow</h2>';
	if ( $log ) {
		echo '<table class="widefat striped" style="max-width:700px"><thead><tr><th>Waktu</th><th>URL</th><th>HTTP</th><th>Catatan</th></tr></thead><tbody>';
		foreach ( $log as $l ) {
			printf( '<tr><td>%s</td><td>%d</td><td>%s</td><td>%s</td></tr>', esc_html( $l['time'] ), (int) $l['count'], esc_html( (string) $l['code'] ), esc_html( $l['note'] ) );
		}
		echo '</tbody></table><p class="description">HTTP 200/202 = diterima. 403/422 = periksa key file di atas bisa dibuka.</p>';
	} else {
		echo '<p>Belum ada pengiriman. Publikasikan/ubah konten atau klik tombol di atas.</p>';
	}

	$log404 = (array) get_option( 'ek_404_log', array() );
	uasort(
		$log404,
		function ( $a, $b ) {
			return $b['n'] <=> $a['n'];
		}
	);
	echo '<h2>Halaman 404 teratas</h2>';
	if ( $log404 ) {
		echo '<table class="widefat striped" style="max-width:700px"><thead><tr><th>Path</th><th>Hit</th><th>Terakhir</th></tr></thead><tbody>';
		foreach ( array_slice( $log404, 0, 30, true ) as $p => $d ) {
			printf( '<tr><td><code>%s</code></td><td>%d</td><td>%s</td></tr>', esc_html( $p ), (int) $d['n'], esc_html( wp_date( 'Y-m-d H:i', $d['t'] ) ) );
		}
		echo '</tbody></table><p>Buat redirect 301 di kotak di atas untuk URL penting.</p>';
		ek_seo_tool_btn( 'clear404', 'Kosongkan log 404' );
	} else {
		echo '<p>Belum ada 404 tercatat.</p>';
	}
	echo '</div>';
}
