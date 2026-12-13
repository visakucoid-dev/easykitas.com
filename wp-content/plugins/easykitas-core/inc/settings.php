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
						if ( in_array( $k, array( 'instagram', 'facebook', 'linkedin', 'youtube', 'tiktok', 'maps_url' ), true ) ) {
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
		printf(
			'<tr><th scope="row"><label for="ek_%1$s">%2$s</label></th><td><input class="regular-text" id="ek_%1$s" name="ek_settings[%1$s]" value="%3$s"></td></tr>',
			esc_attr( $k ),
			esc_html( $label ),
			esc_attr( $val )
		);
	}
	echo '</table>';
	submit_button();
	echo '</form></div>';
}
