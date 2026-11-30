<?php
/**
 * Internal linking otomatis, redirect manager (301), dan log 404.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Frasa → slug layanan (EN) untuk auto-link di artikel blog. */
function ek_seo_link_phrases() {
	return array(
		'work KITAS'              => 'work-kitas',
		'working KITAS'           => 'work-kitas',
		'investor KITAS'          => 'investor-kitas',
		'retirement KITAS'        => 'retirement-kitas',
		'family KITAS'            => 'family-kitas',
		'student KITAS'           => 'student-kitas',
		'KITAS renewal'           => 'kitas-renewal',
		'Visa on Arrival'         => 'visa-on-arrival',
		'VOA'                     => 'visa-on-arrival',
		'visa extension'          => 'visa-extension',
		'business visa'           => 'business-visa-c2',
		'multiple entry visa'     => 'multiple-entry-visa-d1',
		'single entry visa'       => 'single-entry-visa-c1',
		'Golden Visa'             => 'golden-visa-indonesia',
		'Second Home Visa'        => 'second-home-visa',
		'digital nomad visa'      => 'remote-worker-visa',
		'remote worker visa'      => 'remote-worker-visa',
		'KITAP'                   => 'kitap-permanent-stay-permit',
		'RPTKA'                   => 'rptka-work-permit',
		'DKP-TKA'                 => 'imta-notification-dkp-tka',
		'PT PMA'                  => 'pt-pma-company-setup',
		'MERP'                    => 'merp-multiple-re-entry-permit',
		're-entry permit'         => 'erp-re-entry-permit',
		'naturalization'          => 'naturalization-indonesian-citizenship',
		'change of sponsor'       => 'change-of-sponsor',
		'NIB'                     => 'business-licensing-nib-kbli',
		'police report'           => 'police-report-stm',
	);
}

add_filter(
	'the_content',
	function ( $html ) {
		if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || ! function_exists( 'ek_service_url' ) ) {
			return $html;
		}
		$max   = 6;
		$done  = 0;
		$used  = array();
		$skip  = 0;
		$parts = preg_split( '/(<[^>]+>)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
		foreach ( $parts as $i => $p ) {
			if ( '' !== $p && '<' === $p[0] ) {
				if ( preg_match( '/^<(a|h[1-6]|script|style|code|pre|button)\b/i', $p ) ) {
					$skip++;
				} elseif ( preg_match( '/^<\/(a|h[1-6]|script|style|code|pre|button)\b/i', $p ) ) {
					$skip = max( 0, $skip - 1 );
				}
				continue;
			}
			if ( $skip || $done >= $max || '' === trim( $p ) ) {
				continue;
			}
			foreach ( ek_seo_link_phrases() as $phrase => $slug ) {
				if ( isset( $used[ $slug ] ) ) {
					continue;
				}
				$re = '/(?<![\w-])(' . preg_quote( $phrase, '/' ) . ')(?![\w-])/u';
				if ( preg_match( $re, $p ) ) {
					$parts[ $i ] = preg_replace( $re, '<a href="' . esc_url( ek_service_url( $slug, 'en' ) ) . '">$1</a>', $p, 1 );
					$used[ $slug ] = 1;
					$done++;
					break;
				}
			}
		}
		return implode( '', $parts );
	},
	20
);

/* ------------------------------------------------------------------ Redirect manager */
add_action(
	'template_redirect',
	function () {
		$rules = (string) ek_seo_opt( 'redirects' );
		if ( '' === trim( $rules ) || empty( $_SERVER['REQUEST_URI'] ) ) {
			return;
		}
		$req = untrailingslashit( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) );
		foreach ( preg_split( '/\r\n|\r|\n/', $rules ) as $line ) {
			$pair = array_map( 'trim', explode( '=>', $line ) );
			if ( 2 !== count( $pair ) || '' === $pair[0] || '' === $pair[1] ) {
				continue;
			}
			if ( untrailingslashit( $pair[0] ) === $req ) {
				$to = 0 === strpos( $pair[1], 'http' ) ? $pair[1] : home_url( $pair[1] );
				wp_redirect( esc_url_raw( $to ), 301 ); // phpcs:ignore WordPress.Security.SafeRedirect
				exit;
			}
		}
	},
	1
);

/* ------------------------------------------------------------------ Log 404 */
add_action(
	'template_redirect',
	function () {
		if ( ! is_404() || empty( $_SERVER['REQUEST_URI'] ) ) {
			return;
		}
		$path = (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
		if ( preg_match( '#(\.php|\.env|wp-login|xmlrpc|\.git)#i', $path ) || strlen( $path ) > 200 ) {
			return;
		}
		$log = (array) get_option( 'ek_404_log', array() );
		if ( isset( $log[ $path ] ) ) {
			$log[ $path ]['n']++;
			$log[ $path ]['t'] = time();
		} else {
			if ( count( $log ) >= 150 ) {
				uasort(
					$log,
					function ( $a, $b ) {
						return $a['n'] <=> $b['n'];
					}
				);
				array_shift( $log );
			}
			$log[ $path ] = array( 'n' => 1, 't' => time() );
		}
		update_option( 'ek_404_log', $log, false );
	},
	99
);
