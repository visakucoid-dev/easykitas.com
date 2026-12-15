<?php
/**
 * Halaman Settings → EasyKitas (kontak, alamat, sosial). Dipakai tema, schema & footer.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		add_options_page( 'EasyKitas', 'EasyKitas', 'manage_options', 'easykitas', 'ek_settings_page' );
	}
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'ek_settings_group',
			'ek_settings',
			array(
				'sanitize_callback' => function ( $in ) {
					$out = array();
					foreach ( ek_defaults() as $k => $v ) {
						$val = isset( $in[ $k ] ) ? $in[ $k ] : '';
						if ( 'smtp_pass' === $k ) {
							$old       = (array) get_option( 'ek_settings', array() );
							$out[ $k ] = '' !== $val ? preg_replace( '/[\x00-\x1F\x7F]/', '', (string) $val ) : ( isset( $old['smtp_pass'] ) ? $old['smtp_pass'] : '' ); // kosong = pertahankan.
						} elseif ( 'smtp_user' === $k ) {
							$out[ $k ] = sanitize_email( $val );
						} elseif ( 'smtp_secure' === $k ) {
							$out[ $k ] = in_array( $val, array( 'ssl', 'tls', 'none' ), true ) ? $val : 'ssl';
						} elseif ( in_array( $k, array( 'instagram', 'facebook', 'linkedin', 'youtube', 'tiktok', 'maps_url', 'maps_url2' ), true ) ) {
							$out[ $k ] = esc_url_raw( $val );
						} elseif ( 'email' === $k ) {
							$out[ $k ] = sanitize_email( $val );
						} else {
							$out[ $k ] = sanitize_text_field( $val );
						}
					}
					return $out;
				},
			)
		);
	}
);

add_action(
	'update_option_ek_settings',
	function () {
		delete_transient( 'ek_sitemap_xml' );
	}
);

function ek_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$labels = array(
		'brand'      => 'Brand name',
		'legal_name' => 'Legal company name',
		'whatsapp'   => 'WhatsApp number (with country code, e.g. 62812xxxxxxx)',
		'whatsapp2'  => 'Second WhatsApp number (with country code, optional)',
		'email'      => 'Contact email (leads are sent here)',
		'phone'      => 'Phone',
		'address'    => 'Street address',
		'city'       => 'City',
		'region'     => 'Province / region',
		'postal'     => 'Postal code',
		'address2'   => 'Second office (Jakarta): street address',
		'city2'      => 'Second office: city',
		'region2'    => 'Second office: province / region',
		'postal2'    => 'Second office: postal code',
		'maps_url2'  => 'Second office: Google Maps URL',
		'country'    => 'Country code',
		'hours'      => 'Opening hours (text)',
		'founded'    => 'Founded (year)',
		'instagram'  => 'Instagram URL',
		'facebook'   => 'Facebook URL',
		'linkedin'   => 'LinkedIn URL',
		'youtube'    => 'YouTube URL',
		'tiktok'     => 'TikTok URL',
		'maps_url'   => 'Google Maps / Business Profile URL',
		'lat'        => 'Latitude',
		'lng'        => 'Longitude',
		'smtp_host'  => 'SMTP host (incoming enquiries are emailed through it)',
		'smtp_port'  => 'SMTP port (465 for SSL, 587 for TLS)',
		'smtp_secure' => 'SMTP security: ssl, tls or none',
		'smtp_user'  => 'SMTP username (the full mailbox address)',
		'smtp_pass'  => 'SMTP password (leave blank to keep the saved one)',
		'show_prices' => 'Show prices on the website: 1 = show, 0 = hide (price list, calculator, menu and search prices disappear)',
		'price_markup' => 'Price markup added to every service price, in IDR (digits only, e.g. 1000000)',
		'work_fee_usd' => 'DPKK levy for Work KITAS, USD per year per worker, max 2 years (digits only, e.g. 1200)',
	);
	echo '<div class="wrap"><h1>EasyKitas - Business Settings</h1>';
	echo '<p>These details power the header/footer, contact page, WhatsApp buttons and the structured data (Schema.org) that search engines read. Fill in <strong>WhatsApp, email, address</strong> first.</p>';
	echo '<form method="post" action="options.php">';
	settings_fields( 'ek_settings_group' );
	echo '<table class="form-table" role="presentation">';
	foreach ( $labels as $k => $label ) {
		$o   = (array) get_option( 'ek_settings', array() );
		$def = ek_defaults();
		$val = isset( $o[ $k ] ) ? $o[ $k ] : $def[ $k ];
		if ( 'smtp_host' === $k ) {
			echo '<tr><th colspan="2"><h2 style="margin:18px 0 0">Email delivery (SMTP)</h2><p style="font-weight:400">The hosting has PHP mail() switched off, so enquiries can only be emailed through an SMTP mailbox. Create the mailbox in cPanel, then enter its password below.</p></th></tr>';
		}
		$is_pass = ( 'smtp_pass' === $k );
		printf(
			'<tr><th scope="row"><label for="ek_%1$s">%2$s</label></th><td><input class="regular-text" id="ek_%1$s" name="ek_settings[%1$s]" type="%4$s" value="%3$s" autocomplete="%5$s" placeholder="%6$s"></td></tr>',
			esc_attr( $k ),
			esc_html( $label ),
			$is_pass ? '' : esc_attr( $val ),
			$is_pass ? 'password' : 'text',
			$is_pass ? 'new-password' : 'off',
			$is_pass && '' !== (string) $val ? esc_attr( '(saved)' ) : ''
		);
	}
	echo '</table>';
	submit_button();
	echo '</form>';
	$res = get_transient( 'ek_mail_test' );
	if ( $res ) {
		delete_transient( 'ek_mail_test' );
		printf( '<div class="notice notice-%s"><p>%s</p></div>', ( 0 === strpos( $res, 'OK' ) ) ? 'success' : 'error', esc_html( $res ) );
	}
	echo '<h2>Send a test email</h2><p>Sends a message to the contact email above using the settings last saved.</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="ek_test_mail">';
	wp_nonce_field( 'ek_test_mail' );
	submit_button( 'Send test email', 'secondary', 'submit', false );
	echo '</form></div>';
}

/* Kirim email lewat SMTP bila host, user, dan password terisi. */
add_action(
	'phpmailer_init',
	function ( $m ) {
		$host = (string) ek_opt( 'smtp_host' );
		$user = (string) ek_opt( 'smtp_user' );
		$pass = (string) ek_opt( 'smtp_pass' );
		if ( '' === $host || '' === $user || '' === $pass ) {
			return;
		}
		$sec            = (string) ek_opt( 'smtp_secure', 'ssl' );
		$m->isSMTP();
		$m->Host        = $host;
		$m->Port        = (int) ek_opt( 'smtp_port', '465' );
		$m->SMTPAuth    = true;
		$m->Username    = $user;
		$m->Password    = $pass;
		$m->SMTPSecure  = ( 'tls' === $sec ) ? 'tls' : ( 'none' === $sec ? '' : 'ssl' );
		$m->SMTPAutoTLS = ( 'none' !== $sec );
		$m->Timeout     = 15;
		$m->setFrom( $user, (string) ek_opt( 'brand', 'EasyKitas' ), false ); // pengirim = mailbox (SPF/DMARC).
	}
);

/* Tombol "Send test email". */
add_action(
	'admin_post_ek_test_mail',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'No permission.' );
		}
		check_admin_referer( 'ek_test_mail' );
		$to  = (string) ek_opt( 'email', get_option( 'admin_email' ) );
		$err = '';
		$cap = function ( $e ) use ( &$err ) {
			$err = is_wp_error( $e ) ? $e->get_error_message() : 'unknown error';
		};
		add_action( 'wp_mail_failed', $cap );
		$ok = false;
		try {
			$ok = wp_mail( $to, '[EasyKitas] Test email', "This is a test email from easykitas.com.\nIf you can read this, enquiry notifications will reach you.\n" );
		} catch ( \Throwable $e ) {
			$err = $e->getMessage();
		}
		remove_action( 'wp_mail_failed', $cap );
		set_transient( 'ek_mail_test', $ok ? 'OK: test email sent to ' . $to . '. Check the inbox (and spam).' : 'FAILED to send to ' . $to . ' - ' . ( $err ? $err : 'unknown error' ), 120 );
		wp_safe_redirect( admin_url( 'options-general.php?page=easykitas' ) );
		exit;
	}
);
