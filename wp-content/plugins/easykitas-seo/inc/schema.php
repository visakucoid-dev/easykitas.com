<?php
/**
 * Schema.org JSON-LD (@graph): Organization/ProfessionalService, WebSite, WebPage, BreadcrumbList,
 * Service, FAQPage, HowTo, BlogPosting. Dibaca Google, Bing, dan mesin AI.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ek_seo_org_node() {
	$brand = ek_seo_brand();
	$home  = home_url( '/' );
	$org   = array(
		'@type'        => array( 'Organization', 'ProfessionalService' ),
		'@id'          => $home . '#organization',
		'name'         => $brand,
		'url'          => $home,
		'areaServed'   => array( '@type' => 'Country', 'name' => 'Indonesia' ),
		'description'  => 'Indonesian visa, KITAS/KITAP stay permit, RPTKA work permit and company set-up assistance for foreigners and companies.',
		'knowsAbout'   => array( 'Indonesian visas', 'KITAS', 'KITAP', 'ITAS', 'RPTKA', 'PT PMA', 'Golden Visa', 'Immigration law of Indonesia' ),
		'knowsLanguage' => array( 'en', 'id' ),
	);
	$logo = get_theme_file_uri( 'assets/img/logo-icon.png' );
	$org['logo']  = array( '@type' => 'ImageObject', '@id' => $home . '#logo', 'url' => $logo, 'width' => 512, 'height' => 512 );
	$org['image'] = $logo;

	if ( function_exists( 'ek_opt' ) ) {
		$same = array_filter( array( ek_opt( 'instagram' ), ek_opt( 'facebook' ), ek_opt( 'linkedin' ), ek_opt( 'youtube' ), ek_opt( 'tiktok' ), ek_opt( 'maps_url' ) ) );
		if ( $same ) {
			$org['sameAs'] = array_values( $same );
		}
		if ( ek_opt( 'legal_name' ) ) {
			$org['legalName'] = ek_opt( 'legal_name' );
		}
		if ( ek_opt( 'founded' ) ) {
			$org['foundingDate'] = ek_opt( 'founded' );
		}
		$cp = array( '@type' => 'ContactPoint', 'contactType' => 'customer service', 'availableLanguage' => array( 'English', 'Indonesian' ) );
		if ( ek_opt( 'email' ) ) {
			$cp['email'] = ek_opt( 'email' );
			$org['email'] = ek_opt( 'email' );
		}
		$tel = ek_opt( 'phone' ) ? ek_opt( 'phone' ) : ( ek_opt( 'whatsapp' ) ? '+' . ltrim( preg_replace( '/\D+/', '', ek_opt( 'whatsapp' ) ), '+' ) : '' );
		if ( $tel ) {
			$cp['telephone']  = $tel;
			$org['telephone'] = $tel;
		}
		if ( count( $cp ) > 3 ) {
			$org['contactPoint'] = $cp;
			if ( ek_opt( 'whatsapp2' ) ) { // dua nomor: dua titik kontak.
				$cp2              = $cp;
				$cp2['telephone'] = '+' . ltrim( preg_replace( '/\D+/', '', ek_opt( 'whatsapp2' ) ), '+' );
				$org['contactPoint'] = array( $cp, $cp2 );
			}
		}
		if ( ek_opt( 'address' ) ) {
			$addr = array(
				array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => ek_opt( 'address' ),
					'addressLocality' => ek_opt( 'city' ),
					'addressRegion'   => ek_opt( 'region' ),
					'postalCode'      => ek_opt( 'postal' ),
					'addressCountry'  => ek_opt( 'country', 'ID' ),
				),
			);
			if ( ek_opt( 'address2' ) ) {
				$a2 = array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => ek_opt( 'address2' ),
					'addressLocality' => ek_opt( 'city2' ),
					'addressRegion'   => ek_opt( 'region2' ),
					'addressCountry'  => ek_opt( 'country', 'ID' ),
				);
				if ( ek_opt( 'postal2' ) ) {
					$a2['postalCode'] = ek_opt( 'postal2' );
				}
				$addr[] = $a2;
			}
			$org['address'] = ( 1 === count( $addr ) ) ? $addr[0] : $addr;
			if ( ek_opt( 'lat' ) && ek_opt( 'lng' ) ) {
				$org['geo'] = array( '@type' => 'GeoCoordinates', 'latitude' => (float) ek_opt( 'lat' ), 'longitude' => (float) ek_opt( 'lng' ) );
			}
		}
	}
	return $org;
}

function ek_seo_graph() {
	$c     = ek_seo_ctx();
	$home  = home_url( '/' );
	$brand = ek_seo_brand();
	$lang  = 'id' === $c['lang'] ? 'id-ID' : 'en-US';
	$g     = array();

	$g[] = ek_seo_org_node();
	$g[] = array(
		'@type'           => 'WebSite',
		'@id'             => $home . '#website',
		'url'             => $home,
		'name'            => $brand,
		'inLanguage'      => array( 'en-US', 'id-ID' ),
		'publisher'       => array( '@id' => $home . '#organization' ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array( '@type' => 'EntryPoint', 'urlTemplate' => $home . '?s={search_term_string}' ),
			'query-input' => 'required name=search_term_string',
		),
	);

	if ( $c['noindex'] || ! $c['url'] ) {
		return array( '@context' => 'https://schema.org', '@graph' => $g );
	}

	$page_id = $c['url'] . '#webpage';
	$page    = array(
		'@type'       => $c['type'],
		'@id'         => $page_id,
		'url'         => $c['url'],
		'name'        => $c['title'],
		'description' => $c['desc'],
		'inLanguage'  => $lang,
		'isPartOf'    => array( '@id' => $home . '#website' ),
		'about'       => array( '@id' => $home . '#organization' ),
	);
	if ( $c['type'] === 'BlogPosting' ) {
		$page['headline']      = get_the_title( $c['post_id'] );
		$page['author']        = array( '@id' => $home . '#organization' );
		$page['publisher']     = array( '@id' => $home . '#organization' );
		$page['datePublished'] = $c['published'];
		$page['dateModified']  = $c['modified'];
		$page['mainEntityOfPage'] = $c['url'];
	} elseif ( $c['modified'] ) {
		$page['dateModified'] = $c['modified'];
	}
	if ( $c['image'] ) {
		$page['primaryImageOfPage'] = array( '@type' => 'ImageObject', 'url' => $c['image'] );
		$page['image']              = $c['image'];
	}
	if ( count( $c['crumbs'] ) > 1 ) {
		$page['breadcrumb'] = array( '@id' => $c['url'] . '#breadcrumb' );
	}
	$g[] = $page;

	// Breadcrumb.
	if ( count( $c['crumbs'] ) > 1 ) {
		$items = array();
		foreach ( $c['crumbs'] as $i => $cr ) {
			$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $cr[0], 'item' => $cr[1] );
		}
		$g[] = array( '@type' => 'BreadcrumbList', '@id' => $c['url'] . '#breadcrumb', 'itemListElement' => $items );
	}

	// Service + HowTo + FAQ.
	if ( $c['service'] ) {
		$s    = $c['service'];
		$name = ek_sv( $s, 'name' );
		$g[]  = array(
			'@type'       => 'Service',
			'@id'         => $c['url'] . '#service',
			'name'        => $name,
			'serviceType' => ek_sv( $s, 'name', 'en' ),
			'description' => ek_sv( $s, 'short' ),
			'url'         => $c['url'],
			'inLanguage'  => $lang,
			'provider'    => array( '@id' => $home . '#organization' ),
			'areaServed'  => array( '@type' => 'Country', 'name' => 'Indonesia' ),
			'audience'    => array( '@type' => 'Audience', 'audienceType' => 'Foreign nationals, expatriates, investors and companies in Indonesia' ),
			'mainEntityOfPage' => array( '@id' => $page_id ),
		);
		$steps = (array) ek_sv( $s, 'steps' );
		if ( $steps ) {
			$st = array();
			foreach ( $steps as $i => $step ) {
				$st[] = array( '@type' => 'HowToStep', 'position' => $i + 1, 'name' => $step[0], 'text' => $step[1] );
			}
			$g[] = array(
				'@type' => 'HowTo',
				'@id'   => $c['url'] . '#howto',
				'name'  => 'id' === $c['lang'] ? "Cara mengurus $name" : "How to get: $name",
				'step'  => $st,
			);
		}
	}
	$faqs = array();
	if ( $c['faqs'] ) {
		$faqs = $c['faqs'];
	} elseif ( is_page( 'faq' ) && function_exists( 'ek_services' ) ) {
		foreach ( ek_services() as $s ) {
			foreach ( (array) ek_sv( $s, 'faqs' ) as $f ) {
				$faqs[] = $f;
			}
		}
		$faqs = array_slice( $faqs, 0, 40 );
	}
	if ( $faqs ) {
		$q = array();
		foreach ( $faqs as $f ) {
			$q[] = array( '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ) );
		}
		$g[] = array( '@type' => 'FAQPage', '@id' => $c['url'] . '#faq', 'mainEntity' => $q, 'inLanguage' => $lang );
	}

	return array( '@context' => 'https://schema.org', '@graph' => $g );
}

add_action(
	'wp_head',
	function () {
		$graph = ek_seo_graph();
		echo '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput
	},
	5
);
