<?php
/**
 * Settings → EasyKitas Auto Updates.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		add_options_page( 'EasyKitas Auto Updates', 'EasyKitas Auto Updates', 'manage_options', 'easykitas-au', 'ek_au_admin_page' );
	}
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'ek_au_group',
			'ek_au',
			array(
				'sanitize_callback' => function ( $in ) {
					return array(
						'enabled'         => empty( $in['enabled'] ) ? '0' : '1',
						'publish_mode'    => ( isset( $in['publish_mode'] ) && 'draft' === $in['publish_mode'] ) ? 'draft' : 'publish',
						'queries'         => sanitize_textarea_field( isset( $in['queries'] ) ? $in['queries'] : '' ),
						'anthropic_key'   => sanitize_text_field( isset( $in['anthropic_key'] ) ? $in['anthropic_key'] : '' ),
						'anthropic_model' => sanitize_text_field( isset( $in['anthropic_model'] ) ? $in['anthropic_model'] : 'claude-sonnet-5-5' ),
					);
				},
			)
		);
	}
);

add_action(
	'admin_post_ek_au_tool',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'ek_au_tool' ) ) {
			wp_die( 'Not allowed' );
		}
		$t   = isset( $_POST['tool'] ) ? sanitize_key( wp_unslash( $_POST['tool'] ) ) : '';
		$msg = '';
		if ( 'fetch' === $t ) {
			$msg = 'Fetched. New items: ' . ek_au_fetch_now();
		} elseif ( 'digest' === $t ) {
			$id  = ek_au_build_digest( true );
			$msg = is_wp_error( $id ) ? $id->get_error_message() : ( $id ? 'Digest created (ID ' . $id . ').' : 'Not enough fresh items yet (need at least 3). Run "Fetch now" first.' );
		}
		wp_safe_redirect( add_query_arg( 'msg', rawurlencode( $msg ), admin_url( 'options-general.php?page=easykitas-au' ) ) );
		exit;
	}
);

function ek_au_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>EasyKitas Auto Updates</h1>';
	if ( ! empty( $_GET['msg'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-info is-dismissible"><p>' . esc_html( sanitize_text_field( wp_unslash( $_GET['msg'] ) ) ) . '</p></div>';
	}
	$last = (array) get_option( 'ek_au_last_fetch', array() );
	echo '<p>Cron berjalan otomatis: <strong>ambil kabar tiap 6 jam</strong>, <strong>ringkasan mingguan tiap Senin 09:00 WIB</strong>. ';
	echo $last ? 'Pengambilan terakhir: ' . esc_html( wp_date( 'Y-m-d H:i', $last['time'] ) ) . ' (baru: ' . (int) $last['new'] . ', total tersimpan: ' . (int) $last['total'] . ').' : 'Belum pernah berjalan.';
	echo '</p>';

	foreach ( array( 'fetch' => 'Fetch now', 'digest' => 'Buat ringkasan sekarang' ) as $tool => $label ) {
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline-block;margin-right:8px">';
		wp_nonce_field( 'ek_au_tool' );
		echo '<input type="hidden" name="action" value="ek_au_tool"><input type="hidden" name="tool" value="' . esc_attr( $tool ) . '">';
		submit_button( $label, 'secondary', '', false );
		echo '</form>';
	}

	echo '<form method="post" action="options.php">';
	settings_fields( 'ek_au_group' );
	echo '<table class="form-table" role="presentation">';
	printf( '<tr><th>Aktif</th><td><label><input type="checkbox" name="ek_au[enabled]" value="1" %s> Jalankan pemantauan & ringkasan otomatis</label></td></tr>', checked( ek_au_opt( 'enabled', '1' ), '1', false ) );
	printf(
		'<tr><th>Mode terbit ringkasan</th><td><select name="ek_au[publish_mode]"><option value="publish" %s>Terbit otomatis</option><option value="draft" %s>Simpan sebagai draft (saya tinjau dulu)</option></select></td></tr>',
		selected( ek_au_opt( 'publish_mode', 'publish' ), 'publish', false ),
		selected( ek_au_opt( 'publish_mode', 'publish' ), 'draft', false )
	);
	printf( '<tr><th>Kata kunci pantauan</th><td><textarea name="ek_au[queries]" rows="7" class="large-text code">%s</textarea><p class="description">Satu per baris: <code>kata kunci | en</code> atau <code>| id</code>.</p></td></tr>', esc_textarea( ek_au_opt( 'queries', ek_au_default_queries() ) ) );
	printf( '<tr><th>Claude API key (opsional)</th><td><input type="password" name="ek_au[anthropic_key]" value="%s" class="regular-text" autocomplete="off"><p class="description">Bila diisi, ringkasan mingguan mendapat ulasan editorial EN+ID yang ditulis Claude <em>hanya dari judul berita</em> (tanpa mengarang fakta). Kosongkan = ringkasan standar tanpa AI.</p></td></tr>', esc_attr( ek_au_opt( 'anthropic_key' ) ) );
	printf( '<tr><th>Model</th><td><input type="text" name="ek_au[anthropic_model]" value="%s" class="regular-text"></td></tr>', esc_attr( ek_au_opt( 'anthropic_model', 'claude-sonnet-5-5' ) ) );
	echo '</table>';
	if ( get_option( 'ek_au_ai_error' ) ) {
		echo '<p style="color:#b32d2e">Error Claude API terakhir: ' . esc_html( get_option( 'ek_au_ai_error' ) ) . '</p>';
	}
	submit_button();
	echo '</form>';

	echo '<h2>Kabar tersimpan (30 terbaru)</h2><table class="widefat striped"><thead><tr><th>Tanggal</th><th>Judul</th><th>Sumber</th><th>Bhs</th><th>Tag layanan</th></tr></thead><tbody>';
	foreach ( ek_au_latest( 30 ) as $i ) {
		printf(
			'<tr><td>%s</td><td><a href="%s" target="_blank" rel="noopener">%s</a></td><td>%s</td><td>%s</td><td>%s</td></tr>',
			esc_html( wp_date( 'Y-m-d', $i['ts'] ) ),
			esc_url( $i['url'] ),
			esc_html( $i['title'] ),
			esc_html( $i['src'] ),
			esc_html( $i['lang'] ),
			esc_html( implode( ', ', $i['tags'] ) )
		);
	}
	echo '</tbody></table>';
	echo '<h2>Tips hosting (Rumahweb/cPanel)</h2><p>WP-Cron berjalan saat ada pengunjung. Agar tepat waktu, di cPanel → <em>Cron Jobs</em> tambahkan tiap 15 menit: <code>wget -q -O - ' . esc_html( home_url( '/wp-cron.php?doing_wp_cron' ) ) . ' &gt;/dev/null 2&gt;&amp;1</code></p></div>';
}
