<?php
/**
 * Shortcode + aset front-end (form lead & Visa Finder).
 *   [ek_lead_form service="work-kitas"]   [ek_visa_finder]   [ek_services category="stay-permits"]
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode(
	'ek_lead_form',
	function ( $a ) {
		$a = shortcode_atts( array( 'service' => '' ), $a );
		return ek_lead_form_html( sanitize_title( $a['service'] ) );
	}
);

add_shortcode(
	'ek_services',
	function ( $a ) {
		$a   = shortcode_atts( array( 'category' => '' ), $a );
		$out = '<ul class="ek-svc-list">';
		foreach ( ek_services() as $s ) {
			$c = ek_category( $s['cat'] );
			if ( $a['category'] && $c && $c['slug_en'] !== $a['category'] ) {
				continue;
			}
			$out .= sprintf( '<li><a href="%s">%s</a></li>', esc_url( ek_service_url( $s['slug'] ) ), esc_html( ek_sv( $s, 'name' ) ) );
		}
		return $out . '</ul>';
	}
);

/**
 * Peta tujuan → layanan untuk Visa Finder.
 * Setiap pilihan: label EN/ID, daftar slug yang direkomendasikan (urut dari paling relevan).
 */
function ek_finder_map() {
	return array(
		array( 'k' => 'holiday', 'en' => 'Holiday / tourism', 'id' => 'Liburan / wisata', 'svc' => array( 'visa-on-arrival', 'single-entry-visa-c1', 'visa-extension' ) ),
		array( 'k' => 'meetings', 'en' => 'Business meetings (no work)', 'id' => 'Pertemuan bisnis (tanpa bekerja)', 'svc' => array( 'business-visa-c2', 'multiple-entry-visa-d1', 'visa-on-arrival' ) ),
		array( 'k' => 'work', 'en' => 'Work for an Indonesian company', 'id' => 'Bekerja di perusahaan Indonesia', 'svc' => array( 'work-kitas', 'rptka-work-permit', 'imta-notification-dkp-tka', 'merp-multiple-re-entry-permit' ) ),
		array( 'k' => 'invest', 'en' => 'Invest / set up a company', 'id' => 'Investasi / mendirikan perusahaan', 'svc' => array( 'pt-pma-company-setup', 'investor-kitas', 'business-licensing-nib-kbli', 'golden-visa-indonesia' ) ),
		array( 'k' => 'remote', 'en' => 'Work remotely (digital nomad)', 'id' => 'Kerja remote (digital nomad)', 'svc' => array( 'remote-worker-visa', 'second-home-visa', 'multiple-entry-visa-d1' ) ),
		array( 'k' => 'family', 'en' => 'Join family / spouse', 'id' => 'Bergabung dengan keluarga / pasangan', 'svc' => array( 'family-kitas', 'mixed-marriage-citizenship', 'kitap-permanent-stay-permit' ) ),
		array( 'k' => 'retire', 'en' => 'Retire in Indonesia (55+)', 'id' => 'Pensiun di Indonesia (55+)', 'svc' => array( 'retirement-kitas', 'second-home-visa', 'kitap-permanent-stay-permit' ) ),
		array( 'k' => 'study', 'en' => 'Study', 'id' => 'Belajar / kuliah', 'svc' => array( 'student-kitas', 'research-training-kitas' ) ),
		array( 'k' => 'extend', 'en' => 'Extend or change my current permit', 'id' => 'Perpanjang / ubah izin saya saat ini', 'svc' => array( 'kitas-renewal', 'visa-extension', 'change-of-stay-status', 'change-of-sponsor' ) ),
		array( 'k' => 'permanent', 'en' => 'Stay permanently', 'id' => 'Menetap permanen', 'svc' => array( 'kitap-permanent-stay-permit', 'golden-visa-indonesia', 'naturalization-indonesian-citizenship' ) ),
	);
}

add_shortcode(
	'ek_visa_finder',
	function () {
		$map = array();
		foreach ( ek_finder_map() as $o ) {
			$items = array();
			foreach ( $o['svc'] as $slug ) {
				$s = ek_service( $slug );
				if ( $s ) {
					$items[] = array( 'n' => ek_sv( $s, 'name' ), 'u' => ek_service_url( $slug ), 's' => ek_sv( $s, 'short' ) );
				}
			}
			$map[ $o['k'] ] = array( 'label' => ek_tr( $o['en'], $o['id'] ), 'items' => $items );
		}
		ob_start();
		?>
		<div class="ek-finder" data-map="<?php echo esc_attr( wp_json_encode( $map ) ); ?>" data-cta="<?php echo esc_attr( ek_tr( 'Talk to an expert about this', 'Bicara dengan ahli kami' ) ); ?>" data-cta-url="<?php echo esc_url( ek_page_url( 'contact' ) ); ?>">
			<label class="ek-finder-label" for="ek-finder-sel"><?php ek_e( 'I want to come to Indonesia to...', 'Saya ingin ke Indonesia untuk...' ); ?></label>
			<div class="ek-finder-chips" role="group" aria-label="<?php esc_attr_e( 'Purpose', 'easykitas' ); ?>">
				<?php foreach ( $map as $k => $m ) : ?>
					<button type="button" class="ek-chip" data-k="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $m['label'] ); ?></button>
				<?php endforeach; ?>
			</div>
			<div class="ek-finder-out" aria-live="polite"></div>
		</div>
		<?php
		return ob_get_clean();
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_script( 'ek-front', EK_CORE_URL . 'assets/ek-front.js', array(), EK_CORE_VER, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
);
