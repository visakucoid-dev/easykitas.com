<?php
/**
 * Konteks SEO halaman saat ini: judul, deskripsi, URL kanonik, gambar, noindex, breadcrumb, layanan.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Judul & deskripsi default per halaman statis. */
function ek_seo_page_defaults( $slug, $lang ) {
	$n = function_exists( 'ek_services' ) ? count( ek_services() ) : 72;
	$d = array(
		'services'     => array(
			'en' => array( 'All Indonesia Visa, KITAS & Business Services', "Browse $n services: entry visas, work / investor / family KITAS, KITAP, RPTKA, PT PMA, MERP, reporting and citizenship. Step-by-step guidance." ),
			'id' => array( 'Semua Layanan Visa, KITAS & Legalitas Usaha Indonesia', "Telusuri $n layanan: visa masuk, KITAS kerja/investor/keluarga, KITAP, RPTKA, PT PMA, MERP, pelaporan & kewarganegaraan. Panduan langkah demi langkah." ),
		),
		'how-it-works' => array(
			'en' => array( 'How Indonesian KITAS & Visa Applications Work', 'A clear 5-step process: eligibility check, document review, official filing, PNBP payment and tracking, until your permit is in hand.' ),
			'id' => array( 'Cara Kerja Pengurusan KITAS & Visa Indonesia', 'Alur 5 langkah yang jelas: cek kelayakan, verifikasi dokumen, pengajuan resmi, pembayaran PNBP & pemantauan, hingga izin terbit.' ),
		),
		'about'        => array(
			'en' => array( 'About EasyKitas - Indonesian Immigration Specialists', 'EasyKitas helps expats, investors and companies navigate Indonesian visa, KITAS/KITAP, RPTKA and company set-up with clear, honest guidance.' ),
			'id' => array( 'Tentang EasyKitas - Spesialis Keimigrasian Indonesia', 'EasyKitas membantu ekspatriat, investor, dan perusahaan mengurus visa, KITAS/KITAP, RPTKA, dan legalitas usaha dengan panduan jelas dan jujur.' ),
		),
		'contact'      => array(
			'en' => array( 'Contact EasyKitas - Free Visa & KITAS Consultation', 'Tell us your plans and get a free consultation on the right Indonesian visa or KITAS. WhatsApp, email or send an enquiry - we reply within one business day.' ),
			'id' => array( 'Hubungi EasyKitas - Konsultasi Visa & KITAS Gratis', 'Ceritakan rencana Anda dan dapatkan konsultasi gratis untuk visa atau KITAS yang tepat. WhatsApp, email, atau kirim pesan - dibalas 1 hari kerja.' ),
		),
		'faq'          => array(
			'en' => array( 'Indonesia Visa & KITAS FAQ - Your Questions Answered', 'Answers to the most common questions about Indonesian visas, KITAS, KITAP, RPTKA, MERP, renewals, penalties and company set-up.' ),
			'id' => array( 'FAQ Visa & KITAS Indonesia - Pertanyaan Umum', 'Jawaban atas pertanyaan umum tentang visa Indonesia, KITAS, KITAP, RPTKA, MERP, perpanjangan, sanksi, dan pendirian perusahaan.' ),
		),
		'price-list'   => array(
			'en' => array( 'Indonesia Visa & KITAS Price List - Regular & Express', 'Transparent prices for every Indonesian visa, KITAS and immigration service, with Regular and Express options. Fees, PNBP and timelines explained.' ),
			'id' => array( 'Daftar Harga Visa & KITAS Indonesia - Regular & Express', 'Harga transparan untuk semua visa, KITAS, dan layanan imigrasi Indonesia, pilihan Regular dan Express. Biaya, PNBP, dan estimasi waktu dijelaskan.' ),
		),
		'cost-calculator' => array(
			'en' => array( 'Visa & KITAS Cost Calculator - Estimate Your Total', 'Choose your visa or KITAS services, Regular or Express, and the number of people - get an instant estimate of your total cost in Rupiah.' ),
			'id' => array( 'Kalkulator Biaya Visa & KITAS - Hitung Total Biaya', 'Pilih layanan visa atau KITAS, Regular atau Express, dan jumlah orang - dapatkan perkiraan total biaya dalam Rupiah seketika.' ),
		),
		'privacy-policy' => array(
			'en' => array( 'Privacy Policy', 'How EasyKitas collects, uses and protects the personal data you share when you ask about Indonesian visas, KITAS and related services.' ),
			'id' => array( 'Kebijakan Privasi', 'Cara EasyKitas mengumpulkan, menggunakan, dan melindungi data pribadi yang Anda berikan saat bertanya tentang visa, KITAS, dan layanan terkait.' ),
		),
		'terms'        => array(
			'en' => array( 'Terms of Service', 'The terms that apply when you use the EasyKitas website and our visa, KITAS and document assistance services.' ),
			'id' => array( 'Syarat & Ketentuan', 'Syarat yang berlaku saat Anda memakai situs EasyKitas dan layanan bantuan visa, KITAS, dan dokumen kami.' ),
		),
		'blog'         => array(
			'en' => array( 'Indonesia Visa & KITAS News and Guides', 'Latest updates and practical guides on Indonesian visas, KITAS, immigration rules and doing business in Indonesia.' ),
			'id' => array( 'Berita & Panduan Visa dan KITAS Indonesia', 'Kabar terbaru dan panduan praktis tentang visa, KITAS, aturan imigrasi, dan berbisnis di Indonesia.' ),
		),
	);
	return isset( $d[ $slug ][ $lang ] ) ? $d[ $slug ][ $lang ] : null;
}

function ek_seo_ctx() {
	static $c = null;
	if ( null !== $c ) {
		return $c;
	}
	$lang  = ek_seo_lang();
	$brand = ek_seo_brand();
	$core  = function_exists( 'ek_service' );
	$ctx   = array(
		'type'      => 'WebPage',
		'title'     => '',
		'desc'      => '',
		'url'       => '',
		'image'     => '',
		'noindex'   => false,
		'og_type'   => 'website',
		'lang'      => $lang,
		'crumbs'    => array(),
		'service'   => null,
		'faqs'      => array(),
		'published' => '',
		'modified'  => '',
		'post_id'   => 0,
	);
	$home_label = ek_seo_lang() === 'id' ? 'Beranda' : 'Home';
	$home_url   = $core ? ek_home_url( $lang ) : home_url( '/' );
	$crumbs     = array( array( $home_label, $home_url ) );

	if ( is_front_page() ) {
		$ctx['title'] = 'id' === $lang
			? "$brand | Jasa KITAS, Visa & Izin Tinggal Indonesia"
			: "$brand | KITAS, Visa & Stay Permit Services in Indonesia";
		$ctx['desc']  = 'id' === $lang
			? 'Jasa pengurusan visa & KITAS Indonesia: KITAS kerja, investor, lansia, keluarga, RPTKA, PT PMA & KITAP. Konsultasi gratis, proses jelas.'
			: 'Indonesia visa & KITAS made simple: work, investor, retirement and family stay permits, RPTKA, PT PMA and KITAP. Free consultation.';
		$ctx['url']   = $home_url;
		$crumbs       = array( array( $home_label, $home_url ) );
		$ctx['type']  = 'WebPage';
	} elseif ( $core && is_singular( 'layanan' ) ) {
		$pid  = get_queried_object_id();
		$s    = ek_service_for_post( $pid );
		$name = $s ? ek_sv( $s, 'name' ) : get_the_title( $pid );
		$t    = 'id' === $lang ? "$name: Syarat, Proses & FAQ | $brand" : "$name: Requirements, Process & FAQs | $brand";
		if ( mb_strlen( $t ) > 62 ) {
			$t = "$name | $brand";
		}
		$short        = $s ? ek_sv( $s, 'short' ) : get_the_excerpt( $pid );
		$ctx['title'] = $t;
		$ctx['desc']  = ek_seo_trim( $short . ( 'id' === $lang ? ' Syarat, proses & FAQ.' : ' Requirements, process & FAQs.' ), 158 );
		$ctx['url']   = ek_service_url( get_post_field( 'post_name', $pid ), $lang );
		$ctx['type']  = 'WebPage';
		$ctx['service'] = $s;
		$ctx['faqs']    = $s ? (array) ek_sv( $s, 'faqs' ) : array();
		$ctx['post_id'] = $pid;
		$cat = $s ? ek_category( $s['cat'] ) : null;
		$crumbs[] = array( 'id' === $lang ? 'Layanan' : 'Services', ek_services_url( $lang ) );
		if ( $cat ) {
			$crumbs[] = array( 'id' === $lang ? $cat['name_id'] : $cat['name_en'], ek_cat_url( $cat['id'], $lang ) );
		}
		$crumbs[] = array( $name, $ctx['url'] );
	} elseif ( $core && is_tax( 'ek_cat' ) ) {
		$term = get_queried_object();
		$cat  = null;
		foreach ( ek_categories() as $x ) {
			if ( $x['slug_en'] === $term->slug ) {
				$cat = $x;
			}
		}
		$cn           = $cat ? ( 'id' === $lang ? $cat['name_id'] : $cat['name_en'] ) : $term->name;
		$ctx['title'] = 'id' === $lang ? "$cn di Indonesia - Layanan & Panduan | $brand" : "$cn in Indonesia - Services & Guides | $brand";
		$ctx['desc']  = ek_seo_trim( $cat ? ( 'id' === $lang ? $cat['blurb_id'] : $cat['blurb_en'] ) : $term->description, 158 );
		$ctx['url']   = $cat ? ek_cat_url( $cat['id'], $lang ) : get_term_link( $term );
		$ctx['type']  = 'CollectionPage';
		$crumbs[]     = array( 'id' === $lang ? 'Layanan' : 'Services', ek_services_url( $lang ) );
		$crumbs[]     = array( $cn, $ctx['url'] );
	} elseif ( is_page() ) {
		$pid  = get_queried_object_id();
		$slug = (string) get_post_field( 'post_name', $pid );
		$def  = ek_seo_page_defaults( $slug, $lang );
		$ctx['title'] = $def ? $def[0] . " | $brand" : get_the_title( $pid ) . " | $brand";
		$ctx['desc']  = $def ? $def[1] : ek_seo_trim( get_the_excerpt( $pid ), 158 );
		$ctx['url']   = ( $core && isset( ek_page_slug_map()[ $slug ] ) ) ? ek_page_url( $slug, $lang ) : get_permalink( $pid );
		$ctx['type']  = array( 'about' => 'AboutPage', 'contact' => 'ContactPage', 'services' => 'CollectionPage' )[ $slug ] ?? 'WebPage';
		$ctx['post_id'] = $pid;
		$crumbs[]     = array( $def ? explode( ' - ', explode( ' | ', $def[0] )[0] )[0] : get_the_title( $pid ), $ctx['url'] );
	} elseif ( is_home() ) {
		$def          = ek_seo_page_defaults( 'blog', $lang );
		$ctx['title'] = $def[0] . " | $brand";
		$ctx['desc']  = $def[1];
		// Versi /id/ blog memakai kanonik EN (artikel hanya tersedia dalam bahasa Inggris).
		$ctx['url']   = ( 'id' === $lang ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : get_pagenum_link( max( 1, (int) get_query_var( 'paged' ) ) );
		$ctx['type']  = 'CollectionPage';
		$crumbs[]     = array( $def[0], $ctx['url'] );
	} elseif ( is_singular( 'post' ) ) {
		$pid          = get_queried_object_id();
		$pt           = html_entity_decode( wp_strip_all_tags( get_the_title( $pid ) ), ENT_QUOTES, 'UTF-8' );
		$ctx['title'] = ( mb_strlen( $pt ) + mb_strlen( " | $brand" ) <= 66 ) ? "$pt | $brand" : $pt; // judul panjang: tanpa merek agar tidak terpotong.
		$ctx['desc']  = ek_seo_trim( has_excerpt( $pid ) ? get_the_excerpt( $pid ) : get_post_field( 'post_content', $pid ), 158 );
		$ctx['url']   = get_permalink( $pid );
		$ctx['og_type']   = 'article';
		$ctx['type']      = 'BlogPosting';
		$ctx['published'] = get_post_time( 'c', true, $pid );
		$ctx['modified']  = get_post_modified_time( 'c', true, $pid );
		$ctx['post_id']   = $pid;
		$crumbs[]     = array( 'Insights', get_permalink( (int) get_option( 'page_for_posts' ) ) );
		$crumbs[]     = array( get_the_title( $pid ), $ctx['url'] );
	} else {
		// Jangan panggil wp_get_document_title() di sini: itu memicu filter pre_get_document_title → rekursi.
		if ( is_404() ) {
			$ctx['title'] = ( 'id' === $lang ? 'Halaman tidak ditemukan' : 'Page not found' ) . " | $brand";
		} elseif ( is_search() ) {
			$ctx['title'] = ( 'id' === $lang ? 'Hasil pencarian' : 'Search results' ) . " | $brand";
		} else {
			$ctx['title'] = wp_strip_all_tags( get_the_archive_title() ) . " | $brand";
		}
		$ctx['desc']    = '';
		$ctx['url']     = home_url( add_query_arg( array() ) );
		$ctx['noindex'] = is_search() || is_404() || is_author() || is_date() || is_tag() || is_attachment();
		if ( is_category() ) {
			$ctx['noindex'] = false;
			$ctx['url']     = get_category_link( get_queried_object_id() );
			$ctx['title']   = single_cat_title( '', false ) . " | $brand";
			$ctx['desc']    = ek_seo_trim( category_description(), 158 );
		}
	}

	// Override manual per-post (metabox).
	$pid = $ctx['post_id'] ? $ctx['post_id'] : ( is_singular() ? get_queried_object_id() : 0 );
	if ( $pid ) {
		$t = (string) get_post_meta( $pid, '_ek_seo_title', true );
		$d = (string) get_post_meta( $pid, '_ek_seo_desc', true );
		if ( $t ) {
			$ctx['title'] = $t;
		}
		if ( $d ) {
			$ctx['desc'] = $d;
		}
		if ( get_post_meta( $pid, '_ek_seo_noindex', true ) ) {
			$ctx['noindex'] = true;
		}
		$ctx['modified']  = $ctx['modified'] ? $ctx['modified'] : get_post_modified_time( 'c', true, $pid );
		$ctx['published'] = $ctx['published'] ? $ctx['published'] : get_post_time( 'c', true, $pid );
		$img = get_the_post_thumbnail_url( $pid, 'large' );
		if ( $img ) {
			$ctx['image'] = $img;
		}
	}
	if ( ! $ctx['image'] ) {
		$ctx['image'] = ek_seo_default_image();
	}
	if ( is_paged() && ! $ctx['noindex'] ) {
		$ctx['title'] .= ' - Page ' . (int) get_query_var( 'paged' );
	}
	// Potong di batas kata TANPA tanda "…" (judul dengan elipsis terlihat buruk di hasil pencarian).
	$ctx['title'] = html_entity_decode( wp_strip_all_tags( $ctx['title'] ), ENT_QUOTES, 'UTF-8' );
	if ( mb_strlen( $ctx['title'] ) > 70 ) {
		$cut          = mb_substr( $ctx['title'], 0, 70 );
		$sp           = mb_strrpos( $cut, ' ' );
		$ctx['title'] = rtrim( ( false !== $sp && $sp > 40 ) ? mb_substr( $cut, 0, $sp ) : $cut, " ,.;:-–|" );
	}
	$ctx['crumbs'] = $crumbs;
	$c             = $ctx;
	return $c;
}

function ek_seo_default_image() {
	$o = ek_seo_opt( 'og_image' );
	if ( $o ) {
		return $o;
	}
	foreach ( array( 'assets/img/og-default.png', 'assets/img/photos/hero.jpg' ) as $rel ) {
		if ( is_readable( get_theme_file_path( $rel ) ) ) {
			return get_theme_file_uri( $rel );
		}
	}
	return '';
}
