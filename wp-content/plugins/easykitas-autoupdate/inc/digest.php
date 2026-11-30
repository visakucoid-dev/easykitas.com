<?php
/**
 * Ringkasan mingguan otomatis: judul berita (tautan ke sumber) + pengingat nyata dari data layanan kami
 * + (opsional) ulasan editorial EN/ID yang ditulis Claude API hanya dari judul yang tersedia.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Ulasan editorial via Claude API (opsional, butuh API key). Return array('en'=>..,'id'=>..) atau null. */
function ek_au_ai_editorial( array $items ) {
	$key = (string) ek_au_opt( 'anthropic_key' );
	if ( '' === $key || ! $items ) {
		return null;
	}
	$list = '';
	foreach ( $items as $i => $it ) {
		$list .= ( $i + 1 ) . '. ' . $it['title'] . ' (' . $it['src'] . ', ' . gmdate( 'Y-m-d', $it['ts'] ) . ")\n";
	}
	$system = 'You write short, neutral editorial notes for an Indonesian immigration-services website. Use ONLY the headlines given. '
		. 'Never invent facts, numbers, dates, fees or rules. If a headline is vague, say that details need confirmation on imigrasi.go.id. '
		. 'No promises of approval, no legal advice. Output exactly two sections separated by a line containing only ===: first English (120-160 words), then Indonesian (the same content, natural Bahasa Indonesia). Plain text paragraphs, no markdown headings.';
	$res    = wp_remote_post(
		'https://api.anthropic.com/v1/messages',
		array(
			'timeout' => 60,
			'headers' => array(
				'x-api-key'         => $key,
				'anthropic-version' => '2023-06-01',
				'content-type'      => 'application/json',
			),
			'body'    => wp_json_encode(
				array(
					'model'      => ek_au_opt( 'anthropic_model', 'claude-sonnet-5-5' ),
					'max_tokens' => 900,
					'system'     => $system,
					'messages'   => array( array( 'role' => 'user', 'content' => "This week's headlines about Indonesian visas, KITAS and immigration:\n\n" . $list . "\nWrite the editorial note." ) ),
				)
			),
		)
	);
	if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
		update_option( 'ek_au_ai_error', is_wp_error( $res ) ? $res->get_error_message() : 'HTTP ' . wp_remote_retrieve_response_code( $res ), false );
		return null;
	}
	$j = json_decode( wp_remote_retrieve_body( $res ), true );
	$t = isset( $j['content'][0]['text'] ) ? trim( (string) $j['content'][0]['text'] ) : '';
	if ( '' === $t ) {
		return null;
	}
	delete_option( 'ek_au_ai_error' );
	$parts = preg_split( '/^\s*===\s*$/m', $t );
	return array(
		'en' => trim( $parts[0] ),
		'id' => isset( $parts[1] ) ? trim( $parts[1] ) : '',
	);
}

/** Buat (atau lewati bila sudah ada) ringkasan minggu ini. Return post ID | 0 | WP_Error. */
function ek_au_build_digest( $force = false ) {
	$since = time() - 8 * DAY_IN_SECONDS;
	$items = array_values(
		array_filter(
			(array) get_option( 'ek_au_items', array() ),
			function ( $i ) use ( $since ) {
				return $i['ts'] >= $since;
			}
		)
	);
	if ( count( $items ) < 3 ) {
		return 0;
	}
	// EN dulu, lalu ID; maksimal 10.
	usort(
		$items,
		function ( $a, $b ) {
			return ( $a['lang'] === $b['lang'] ) ? ( $b['ts'] <=> $a['ts'] ) : ( 'en' === $a['lang'] ? -1 : 1 );
		}
	);
	$items = array_slice( $items, 0, 10 );

	$monday = gmdate( 'Y-m-d', strtotime( 'monday this week' ) );
	$slug   = 'indonesia-visa-kitas-update-' . $monday;
	if ( ! $force && get_page_by_path( $slug, OBJECT, 'post' ) ) {
		return 0;
	}

	$h  = '<p>' . esc_html( sprintf( 'A weekly roundup of Indonesian visa, KITAS and immigration headlines, collected automatically from public news sources and checked against our service guides. Week of %s.', wp_date( 'j F Y', strtotime( $monday ) ) ) ) . "</p>\n";
	$ed = ek_au_ai_editorial( $items );
	if ( $ed ) {
		$h .= "<h2>Editorial note</h2>\n";
		foreach ( preg_split( '/\n{2,}/', $ed['en'] ) as $p ) {
			$h .= '<p>' . esc_html( trim( $p ) ) . "</p>\n";
		}
		if ( $ed['id'] ) {
			$h .= "<h2>Ringkasan (Bahasa Indonesia)</h2>\n";
			foreach ( preg_split( '/\n{2,}/', $ed['id'] ) as $p ) {
				$h .= '<p>' . esc_html( trim( $p ) ) . "</p>\n";
			}
		}
	}

	$h .= "<h2>This week's headlines</h2>\n<ul>\n";
	$tags = array();
	foreach ( $items as $it ) {
		$h   .= sprintf(
			'<li><a href="%s" target="_blank" rel="nofollow noopener">%s</a> <small>- %s, %s</small></li>' . "\n",
			esc_url( $it['url'] ),
			esc_html( $it['title'] ),
			esc_html( $it['src'] ),
			esc_html( wp_date( 'j M Y', $it['ts'] ) )
		);
		$tags = array_merge( $tags, $it['tags'] );
	}
	$h .= "</ul>\n";

	// Pengingat nyata dari data layanan (unik & berguna).
	$count = array_count_values( $tags );
	arsort( $count );
	$slugs = array_slice( array_keys( $count ), 0, 4 );
	foreach ( array( 'visa-on-arrival', 'work-kitas', 'kitas-renewal' ) as $d ) {
		if ( count( $slugs ) >= 4 ) {
			break;
		}
		if ( ! in_array( $d, $slugs, true ) ) {
			$slugs[] = $d;
		}
	}
	$rem = '';
	foreach ( $slugs as $sl ) {
		$s = function_exists( 'ek_service' ) ? ek_service( $sl ) : null;
		if ( ! $s || empty( $s['en']['warn'][0] ) ) {
			continue;
		}
		$rem .= sprintf(
			'<li><strong><a href="%s">%s</a></strong>: %s</li>' . "\n",
			esc_url( ek_service_url( $sl, 'en' ) ),
			esc_html( $s['en']['name'] ),
			esc_html( $s['en']['warn'][0] )
		);
	}
	if ( $rem ) {
		$h .= "<h2>Reminders for permit holders</h2>\n<ul>\n" . $rem . "</ul>\n";
	}
	$h .= '<p><em>Headlines link to the original publishers. Immigration rules change often - always confirm current requirements with the Directorate General of Immigration (imigrasi.go.id) or ask us for a free consultation. This is general information, not legal advice.</em></p>';

	$term = term_exists( 'visa-news', 'category' );
	if ( ! $term ) {
		$term = wp_insert_term( 'Visa & KITAS News', 'category', array( 'slug' => 'visa-news' ) );
	}
	$cat = is_array( $term ) ? (int) $term['term_id'] : (int) $term;

	$status = ( 'draft' === ek_au_opt( 'publish_mode', 'publish' ) ) ? 'draft' : 'publish';
	$id     = wp_insert_post(
		array(
			'post_type'     => 'post',
			'post_status'   => $status,
			'post_title'    => sprintf( 'Indonesia Visa & KITAS Update - Week of %s', wp_date( 'j F Y', strtotime( $monday ) ) ),
			'post_name'     => $slug,
			'post_content'  => $h,
			'post_excerpt'  => sprintf( 'Weekly roundup of Indonesian visa, KITAS and immigration news - %d headlines plus practical reminders for permit holders.', count( $items ) ),
			'post_category' => array( $cat ),
		),
		true
	);
	if ( ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_ek_au_digest', $monday );
	}
	return $id;
}
add_action( 'ek_au_digest', function () {
	if ( '0' === ek_au_opt( 'enabled', '1' ) ) {
		return;
	}
	ek_au_fetch_now();
	ek_au_build_digest();
} );
