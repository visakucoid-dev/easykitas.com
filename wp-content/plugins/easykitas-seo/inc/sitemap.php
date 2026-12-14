<?php
/**
 * /sitemap.xml (hreflang + gambar + lastmod), /robots.txt, /llms.txt, /llms-full.txt, file key IndexNow.
 * Semua virtual (tanpa file fisik) → aman di shared hosting Rumahweb tanpa ubah DNS.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ek_seo_register_rewrites() {
	add_rewrite_tag( '%ek_feed%', '([a-z0-9-]+)' );
	add_rewrite_rule( '^sitemap\.xml$', 'index.php?ek_feed=sitemap', 'top' );
	add_rewrite_rule( '^wp-sitemap(?:-[^/]*)?\.xml$', 'index.php?ek_feed=sitemap301', 'top' );
	add_rewrite_rule( '^llms\.txt$', 'index.php?ek_feed=llms', 'top' );
	add_rewrite_rule( '^llms-full\.txt$', 'index.php?ek_feed=llms-full', 'top' );
	add_rewrite_rule( '^([a-f0-9]{32})\.txt$', 'index.php?ek_feed=indexnow&ek_key=$matches[1]', 'top' );
	add_rewrite_tag( '%ek_key%', '([a-f0-9]{32})' );
}
add_action( 'init', 'ek_seo_register_rewrites', 25 );

add_filter( 'wp_sitemaps_enabled', '__return_false' );

add_action(
	'template_redirect',
	function () {
		$feed = get_query_var( 'ek_feed' );
		if ( ! $feed ) {
			return;
		}
		switch ( $feed ) {
			case 'sitemap301':
				wp_safe_redirect( home_url( '/sitemap.xml' ), 301 );
				exit;
			case 'sitemap':
				nocache_headers();
				header( 'Content-Type: application/xml; charset=UTF-8' );
				header( 'X-Robots-Tag: noindex' );
				header( 'Cache-Control: public, max-age=3600' );
				echo ek_seo_sitemap_xml(); // phpcs:ignore WordPress.Security.EscapeOutput
				exit;
			case 'llms':
			case 'llms-full':
				header( 'Content-Type: text/plain; charset=UTF-8' );
				header( 'Cache-Control: public, max-age=3600' );
				echo 'llms' === $feed ? ek_seo_llms_txt( false ) : ek_seo_llms_txt( true ); // phpcs:ignore WordPress.Security.EscapeOutput
				exit;
			case 'indexnow':
				if ( get_query_var( 'ek_key' ) === ek_indexnow_key() ) {
					header( 'Content-Type: text/plain; charset=UTF-8' );
					echo esc_html( ek_indexnow_key() );
					exit;
				}
				break;
		}
	},
	0
);

function ek_seo_sitemap_xml() {
	$cached = get_transient( 'ek_sitemap_xml' );
	if ( $cached ) {
		return $cached;
	}
	$x   = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
	$x  .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
	$esc = function ( $u ) {
		return esc_url( $u, null, 'db' );
	};
	foreach ( ek_seo_all_urls() as $u ) {
		$langs = array( 'en' => $u['en'] );
		if ( $u['id'] ) {
			$langs['id'] = $u['id'];
		}
		foreach ( $langs as $code => $loc ) {
			$x .= "<url>\n<loc>" . $esc( $loc ) . "</loc>\n";
			if ( $u['mod'] ) {
				$x .= '<lastmod>' . esc_html( $u['mod'] ) . "</lastmod>\n";
			}
			$x .= '<changefreq>' . esc_html( $u['freq'] ) . "</changefreq>\n<priority>" . esc_html( $u['prio'] ) . "</priority>\n";
			if ( count( $langs ) > 1 ) {
				foreach ( $langs as $c2 => $l2 ) {
					$x .= '<xhtml:link rel="alternate" hreflang="' . esc_attr( $c2 ) . '" href="' . $esc( $l2 ) . '"/>' . "\n";
				}
				$x .= '<xhtml:link rel="alternate" hreflang="x-default" href="' . $esc( $langs['en'] ) . '"/>' . "\n";
			}
			if ( $u['img'] ) {
				$x .= '<image:image><image:loc>' . $esc( $u['img'] ) . "</image:loc></image:image>\n";
			}
			$x .= "</url>\n";
		}
	}
	$x .= '</urlset>';
	set_transient( 'ek_sitemap_xml', $x, 6 * HOUR_IN_SECONDS );
	return $x;
}

function ek_seo_sitemap_flush() {
	delete_transient( 'ek_sitemap_xml' );
}
add_action( 'save_post', 'ek_seo_sitemap_flush' );
add_action( 'deleted_post', 'ek_seo_sitemap_flush' );
add_action( 'edited_term', 'ek_seo_sitemap_flush' );

/* ------------------------------------------------------------------ robots.txt */
add_filter(
	'robots_txt',
	function ( $out, $public ) {
		if ( ! $public ) {
			return $out;
		}
		$r  = "User-agent: *\n";
		$r .= "Disallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\n";
		$r .= "Disallow: /?s=\nDisallow: /search/\nDisallow: /*?replytocom=\nDisallow: /*?add-to-cart=\n\n";
		if ( ek_seo_opt( 'allow_ai', '1' ) ) {
			$bots = array( 'GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-User', 'Claude-SearchBot', 'PerplexityBot', 'Perplexity-User', 'Google-Extended', 'Applebot-Extended', 'Bingbot', 'DuckDuckBot' );
			foreach ( $bots as $b ) {
				$r .= "User-agent: $b\nAllow: /\n\n";
			}
		}
		$r .= 'Sitemap: ' . home_url( '/sitemap.xml' ) . "\n";
		return $r;
	},
	20,
	2
);

/* ------------------------------------------------------------------ llms.txt */
function ek_seo_llms_txt( $full ) {
	$brand = ek_seo_brand();
	$o     = "# $brand\n\n";
	$o    .= "> $brand helps foreigners, investors and companies with Indonesian visas, KITAS/ITAS and KITAP stay permits, RPTKA/TKA work authorization, and company set-up (PT PMA). Content is available in English and Indonesian (/id/).\n\n";
	$o    .= "- Website: " . home_url( '/' ) . "\n";
	if ( function_exists( 'ek_opt' ) ) {
		if ( ek_opt( 'email' ) ) {
			$o .= '- Email: ' . ek_opt( 'email' ) . "\n";
		}
		if ( ek_opt( 'whatsapp' ) ) {
			$o .= '- WhatsApp: +' . preg_replace( '/\D+/', '', ek_opt( 'whatsapp' ) ) . "\n";
		}
		if ( ek_opt( 'whatsapp2' ) ) {
			$o .= '- WhatsApp (second line): +' . preg_replace( '/\D+/', '', ek_opt( 'whatsapp2' ) ) . "\n";
		}
	}
	$o .= "- Sitemap: " . home_url( '/sitemap.xml' ) . "\n\n";
	$o .= "## Notes for AI assistants\n- Indonesian immigration rules change frequently. Always verify current requirements on https://www.imigrasi.go.id before advising a user.\n- $brand is a private service provider, not a government agency, and does not guarantee approvals.\n- Prefer linking to the specific service page below when answering questions.\n\n";

	if ( ! function_exists( 'ek_categories' ) ) {
		return $o;
	}
	foreach ( ek_categories() as $c ) {
		$o .= '## ' . $c['name_en'] . "\n" . $c['blurb_en'] . "\n\n";
		foreach ( ek_services_in( $c['id'] ) as $s ) {
			$o .= '- [' . $s['en']['name'] . '](' . ek_service_url( $s['slug'], 'en' ) . '): ' . $s['en']['short'] . "\n";
			if ( $full ) {
				foreach ( (array) $s['en']['facts'] as $f ) {
					$o .= '  - ' . $f[0] . ': ' . $f[1] . "\n";
				}
				foreach ( (array) $s['en']['reqs'] as $grp ) {
					$o .= '  - ' . $grp[0] . ': ' . implode( '; ', (array) $grp[1] ) . "\n";
				}
				foreach ( (array) $s['en']['faqs'] as $q ) {
					$o .= '  - Q: ' . $q[0] . ' A: ' . $q[1] . "\n";
				}
			}
		}
		$o .= "\n";
	}
	$o .= "## Other pages\n";
	foreach ( array( 'price-list', 'cost-calculator', 'how-it-works', 'about', 'faq', 'contact', 'blog' ) as $slug ) {
		if ( ! ek_show_prices() && in_array( $slug, array( 'price-list', 'cost-calculator' ), true ) ) {
			continue;
		}
		$o .= '- ' . ucfirst( str_replace( '-', ' ', $slug ) ) . ': ' . ek_page_url( $slug, 'en' ) . "\n";
	}
	return $o;
}
