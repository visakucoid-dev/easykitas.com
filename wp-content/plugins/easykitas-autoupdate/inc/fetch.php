<?php
/**
 * Pengambil kabar: Google News RSS (judul + sumber + link saja - tidak menyalin isi artikel).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ek_au_default_queries() {
	return "Indonesia visa | en\nKITAS OR ITAS Indonesia | en\nIndonesia immigration foreigners rules | en\nGolden Visa Indonesia | en\nvisa KITAS imigrasi aturan baru | id\nizin tinggal WNA imigrasi | id";
}

function ek_au_queries() {
	$raw = trim( (string) ek_au_opt( 'queries', ek_au_default_queries() ) );
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
		$p = array_map( 'trim', explode( '|', $line ) );
		if ( '' === $p[0] ) {
			continue;
		}
		$out[] = array( $p[0], ( isset( $p[1] ) && 'id' === $p[1] ) ? 'id' : 'en' );
	}
	return $out;
}

/** Peta kata kunci → slug layanan (untuk tag & "related updates"). */
function ek_au_tag_rules() {
	return array(
		'/golden visa/i'                       => 'golden-visa-indonesia',
		'/second home/i'                       => 'second-home-visa',
		'/digital nomad|remote work|e33g/i'    => 'remote-worker-visa',
		'/visa on arrival|\bVOA\b/i'           => 'visa-on-arrival',
		'/overstay|extension|perpanjang/i'     => 'visa-extension',
		'/rptka|tka\b|foreign worker|tenaga kerja asing|work permit/i' => 'rptka-work-permit',
		'/investor|pma|investment|penanaman modal/i' => 'pt-pma-company-setup',
		'/kitap|permanent/i'                   => 'kitap-permanent-stay-permit',
		'/retire|lansia|pension/i'             => 'retirement-kitas',
		'/student|pelajar|mahasiswa/i'         => 'student-kitas',
		'/kitas|itas|stay permit|izin tinggal/i' => 'work-kitas',
	);
}

function ek_au_tags( $title ) {
	$tags = array();
	foreach ( ek_au_tag_rules() as $re => $slug ) {
		if ( preg_match( $re, $title ) && ! in_array( $slug, $tags, true ) ) {
			$tags[] = $slug;
		}
	}
	return array_slice( $tags, 0, 3 );
}

function ek_au_is_relevant( $title ) {
	return (bool) preg_match( '/visa|kitas|itas|kitap|imigrasi|immigration|rptka|\btka\b|golden|izin tinggal|overstay|deport|expat|foreigner|WNA/i', $title )
		&& (bool) preg_match( '/indonesia|bali|jakarta|imigrasi|kitas|rptka|WNA|batam/i', $title );
}

/** Ambil & simpan kabar baru. Return jumlah item baru. */
function ek_au_fetch_now() {
	$items = (array) get_option( 'ek_au_items', array() );
	$seen  = array();
	foreach ( $items as $it ) {
		$seen[ $it['id'] ] = true;
	}
	$new   = 0;
	$start = time();
	foreach ( ek_au_queries() as $q ) {
		if ( time() - $start > 20 ) {
			break; // jaga agar tidak melewati batas waktu PHP di hosting bersama.
		}
		list( $query, $lang ) = $q;
		$url = 'https://news.google.com/rss/search?q=' . rawurlencode( $query . ' when:14d' )
			. '&hl=' . ( 'id' === $lang ? 'id' : 'en-ID' ) . '&gl=ID&ceid=ID:' . ( 'id' === $lang ? 'id' : 'en' );
		$res = wp_remote_get( $url, array( 'timeout' => 8, 'user-agent' => 'Mozilla/5.0 (compatible; EasyKitasBot/1.0; +' . home_url( '/' ) . ')' ) );
		if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
			continue;
		}
		$prev = libxml_use_internal_errors( true );
		$xml  = simplexml_load_string( wp_remote_retrieve_body( $res ), 'SimpleXMLElement', LIBXML_NOCDATA | LIBXML_NONET );
		libxml_use_internal_errors( $prev );
		if ( ! $xml || ! isset( $xml->channel->item ) ) {
			continue;
		}
		foreach ( $xml->channel->item as $it ) {
			$title = trim( html_entity_decode( (string) $it->title, ENT_QUOTES, 'UTF-8' ) );
			$link  = esc_url_raw( (string) $it->link );
			$src   = trim( (string) $it->source );
			$ts    = strtotime( (string) $it->pubDate );
			if ( '' === $title || '' === $link || ! $ts ) {
				continue;
			}
			if ( $src && ' - ' . $src === substr( $title, -strlen( $src ) - 3 ) ) {
				$title = substr( $title, 0, -strlen( $src ) - 3 );
			}
			$id = md5( $link );
			if ( isset( $seen[ $id ] ) || ! ek_au_is_relevant( $title ) ) {
				continue;
			}
			$seen[ $id ] = true;
			$items[]     = array(
				'id'    => $id,
				'title' => wp_strip_all_tags( $title ),
				'url'   => $link,
				'src'   => wp_strip_all_tags( $src ),
				'ts'    => $ts,
				'lang'  => $lang,
				'tags'  => ek_au_tags( $title ),
			);
			$new++;
			if ( $new >= 60 ) {
				break 2;
			}
		}
	}
	usort(
		$items,
		function ( $a, $b ) {
			return $b['ts'] <=> $a['ts'];
		}
	);
	// buang yang lebih dari 120 hari & batasi 200.
	$cut   = time() - 120 * DAY_IN_SECONDS;
	$items = array_slice(
		array_values(
			array_filter(
				$items,
				function ( $i ) use ( $cut ) {
					return $i['ts'] >= $cut;
				}
			)
		),
		0,
		200
	);
	update_option( 'ek_au_items', $items, false );
	update_option( 'ek_au_last_fetch', array( 'time' => time(), 'new' => $new, 'total' => count( $items ) ), false );
	return $new;
}
add_action( 'ek_au_fetch', function () {
	if ( '0' === ek_au_opt( 'enabled', '1' ) ) {
		return;
	}
	ek_au_fetch_now();
} );

/** Item terbaru (opsional filter bahasa). */
function ek_au_latest( $n = 6, $lang = '' ) {
	$items = (array) get_option( 'ek_au_items', array() );
	if ( $lang ) {
		$items = array_values(
			array_filter(
				$items,
				function ( $i ) use ( $lang ) {
					return $i['lang'] === $lang;
				}
			)
		);
	}
	return array_slice( $items, 0, $n );
}

/** Kabar terkait suatu layanan (60 hari terakhir). */
function ek_au_for_service( $slug, $n = 3 ) {
	$cut = time() - 60 * DAY_IN_SECONDS;
	$out = array();
	foreach ( (array) get_option( 'ek_au_items', array() ) as $i ) {
		if ( $i['ts'] >= $cut && in_array( $slug, $i['tags'], true ) ) {
			$out[] = $i;
			if ( count( $out ) >= $n ) {
				break;
			}
		}
	}
	return $out;
}

/** Shortcode [ek_latest_updates count="6"]. */
add_shortcode(
	'ek_latest_updates',
	function ( $a ) {
		$a = shortcode_atts( array( 'count' => 6, 'lang' => '' ), $a );
		$h = '<ul class="ek-news">';
		foreach ( ek_au_latest( (int) $a['count'], $a['lang'] ) as $i ) {
			$h .= sprintf(
				'<li><a href="%s" target="_blank" rel="nofollow noopener">%s</a> <small>%s · %s</small></li>',
				esc_url( $i['url'] ),
				esc_html( $i['title'] ),
				esc_html( $i['src'] ),
				esc_html( wp_date( 'j M Y', $i['ts'] ) )
			);
		}
		return $h . '</ul>';
	}
);
