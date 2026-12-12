<?php
/**
 * Seed halaman wajib + 44 layanan (idempotent) + bersihkan konten template placeholder.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Slug halaman yang dirender oleh tema EasyKitas (bukan Elementor). */
function ek_managed_page_slugs() {
	return array( 'home', 'services', 'how-it-works', 'about', 'faq', 'contact', 'blog', 'privacy-policy', 'terms', 'price-list', 'cost-calculator' );
}

/**
 * Halaman lama dari template Elementor memakai template halaman "elementor_header_footer/canvas"
 * yang mengalahkan template tema. Untuk halaman yang kita kelola, paksa template default & matikan mode Elementor.
 */
add_filter(
	'get_post_metadata',
	function ( $value, $object_id, $meta_key, $single ) {
		if ( is_admin() || ! in_array( $meta_key, array( '_wp_page_template', '_elementor_edit_mode' ), true ) ) {
			return $value;
		}
		$slug = (string) get_post_field( 'post_name', $object_id );
		if ( 'page' !== get_post_type( $object_id ) || ! in_array( $slug, ek_managed_page_slugs(), true ) ) {
			return $value;
		}
		$v = ( '_wp_page_template' === $meta_key ) ? 'default' : '';
		return $single ? $v : array( $v );
	},
	10,
	4
);

/** Buat/rapikan halaman wajib. */
function ek_seed_pages() {
	$pages = array(
		'home'           => array( 'Home', '' ),
		'services'       => array( 'Services', '' ),
		'how-it-works'   => array( 'How It Works', '' ),
		'about'          => array( 'About EasyKitas', '' ),
		'faq'            => array( 'Visa & KITAS FAQ', '' ),
		'contact'        => array( 'Contact', '' ),
		'blog'           => array( 'Insights', '' ),
		'price-list'     => array( 'Price List', '' ),
		'cost-calculator' => array( 'Cost Calculator', '' ),
		'privacy-policy' => array( 'Privacy Policy', ek_legal_text( 'privacy' ) ),
		'terms'          => array( 'Terms of Service', ek_legal_text( 'terms' ) ),
	);
	$ids = array();
	foreach ( $pages as $slug => $def ) {
		$p = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $p ) {
			$ids[ $slug ] = $p->ID;
			if ( 'publish' !== $p->post_status ) {
				wp_update_post( array( 'ID' => $p->ID, 'post_status' => 'publish' ) );
			}
			continue;
		}
		$ids[ $slug ] = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $def[0],
				'post_name'    => $slug,
				'post_content' => $def[1],
			)
		);
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );
	update_option( 'page_for_posts', $ids['blog'] );

	ek_cleanup_placeholders();
}

/** Template SEO-agency bawaan (lorem ipsum, harga $39/bln dll.) → draft (bisa dikembalikan). */
function ek_cleanup_placeholders() {
	$n = 0;
	foreach ( array( 'sample-page', 'pricing', '404-page' ) as $slug ) {
		$p = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $p && 'draft' !== $p->post_status ) {
			wp_update_post( array( 'ID' => $p->ID, 'post_status' => 'draft' ) );
			$n++;
		}
	}
	$posts = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 100, 's' => 'Lorem ipsum' ) );
	$seo   = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 100, 'category_name' => 'uncategorized' ) );
	foreach ( array_merge( $posts, $seo ) as $p ) {
		if ( preg_match( '/lorem ipsum|\bSEO\b|link building|local search/i', $p->post_content . ' ' . $p->post_title ) ) {
			wp_update_post( array( 'ID' => $p->ID, 'post_status' => 'draft' ) );
			$n++;
		}
	}
	update_option( 'ek_placeholders_hidden', $n );
	return $n;
}

/** Seed layanan dari services.json. $update_existing=true → perbarui konten/meta/term. */
function ek_seed_services( $update_existing = true ) {
	if ( ! post_type_exists( 'layanan' ) ) {
		ek_register_cpt();
	}
	$cat_term = array();
	foreach ( ek_categories() as $c ) {
		$t = term_exists( $c['slug_en'], 'ek_cat' );
		if ( ! $t ) {
			$t = wp_insert_term( $c['name_en'], 'ek_cat', array( 'slug' => $c['slug_en'], 'description' => $c['blurb_en'] ) );
		}
		if ( ! is_wp_error( $t ) ) {
			$cat_term[ $c['id'] ] = (int) ( is_array( $t ) ? $t['term_id'] : $t );
		}
	}

	$order = 0;
	foreach ( ek_services() as $s ) {
		$order++;
		$existing = get_posts(
			array(
				'post_type'      => 'layanan',
				'post_status'    => 'any',
				'meta_key'       => '_ek_slug',
				'meta_value'     => $s['slug'],
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		$intro   = '';
		foreach ( (array) $s['en']['intro'] as $para ) {
			$intro .= '<p>' . esc_html( $para ) . '</p>' . "\n";
		}
		$args = array(
			'post_type'    => 'layanan',
			'post_status'  => 'publish',
			'post_content' => $intro,
			'post_excerpt' => $s['en']['short'],
			'menu_order'   => $order,
		);
		if ( $existing ) {
			if ( ! $update_existing ) {
				continue;
			}
			$args['ID'] = $existing[0];
			$id         = wp_update_post( $args );
		} else {
			$args['post_title'] = $s['en']['name'];
			$args['post_name']  = $s['slug'];
			$id                 = wp_insert_post( $args );
		}
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_ek_slug', $s['slug'] );
			update_post_meta( $id, '_ek_keywords', $s['keywords'] );
			if ( isset( $cat_term[ $s['cat'] ] ) ) {
				wp_set_object_terms( $id, array( $cat_term[ $s['cat'] ] ), 'ek_cat' );
			}
		}
	}
}

/** Ambil data layanan untuk post saat ini (atau ID tertentu). */
function ek_service_for_post( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$slug    = (string) get_post_meta( $post_id, '_ek_slug', true );
	if ( ! $slug ) {
		$slug = (string) get_post_field( 'post_name', $post_id );
	}
	return ek_service( $slug );
}

/** Teks legal dasar (bilingual); sebaiknya direview konsultan hukum. */
function ek_legal_text( $type ) {
	if ( 'privacy' === $type ) {
		return "<h2>Privacy Policy</h2>\n<p>EasyKitas collects only the information you submit through our forms or WhatsApp (name, contact details, nationality, and details of your immigration enquiry). We use it solely to respond to your request, prepare quotations and deliver the services you ask for. We do not sell personal data. Documents are shared only with the authorities and partners required to process your application. You may ask us to access, correct or delete your data at any time by contacting us.</p>\n<h2>Kebijakan Privasi</h2>\n<p>EasyKitas hanya mengumpulkan data yang Anda kirim melalui formulir atau WhatsApp (nama, kontak, kewarganegaraan, dan rincian kebutuhan keimigrasian). Data digunakan hanya untuk menjawab permintaan, menyusun penawaran, dan menjalankan layanan. Kami tidak menjual data pribadi. Dokumen hanya dibagikan kepada instansi dan mitra yang diperlukan untuk memproses permohonan. Anda dapat meminta akses, koreksi, atau penghapusan data kapan saja.</p>\n";
	}
	return "<h2>Terms of Service</h2>\n<p>EasyKitas provides administrative assistance and information for Indonesian visa and stay-permit procedures. We are not a government agency and cannot guarantee approval; decisions rest with the Indonesian authorities. Information on this website is general and may change - always confirm current requirements before applying. Fees quoted are agreed in writing before work starts.</p>\n<h2>Syarat &amp; Ketentuan</h2>\n<p>EasyKitas menyediakan bantuan administrasi dan informasi untuk prosedur visa dan izin tinggal Indonesia. Kami bukan instansi pemerintah dan tidak dapat menjamin persetujuan; keputusan ada pada otoritas Indonesia. Informasi di situs ini bersifat umum dan dapat berubah - selalu konfirmasi persyaratan terbaru sebelum mengajukan. Biaya disepakati tertulis sebelum pekerjaan dimulai.</p>\n";
}
