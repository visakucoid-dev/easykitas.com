<?php
/** FAQ lengkap, dikelompokkan per kategori. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$faqs = ek_all_faqs();
?>
<section class="ek-page-hero">
	<div class="ek-wrap">
		<nav class="ek-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( ek_home_url() ); ?>"><?php ek_e( 'Home', 'Beranda' ); ?></a><span>/</span><span aria-current="page">FAQ</span></nav>
		<h1><?php ek_e( 'Indonesia visa & KITAS - frequently asked questions', 'Visa & KITAS Indonesia - pertanyaan yang sering diajukan' ); ?></h1>
		<p class="ek-lead"><?php ek_e( 'Straight answers on visas, KITAS, KITAP, RPTKA, MERP, renewals and company set-up.', 'Jawaban lugas tentang visa, KITAS, KITAP, RPTKA, MERP, perpanjangan, dan pendirian usaha.' ); ?></p>
	</div>
</section>
<section class="ek-section">
	<div class="ek-wrap ek-narrow">
		<?php
		foreach ( ek_categories() as $c ) :
			if ( empty( $faqs[ $c['id'] ] ) ) {
				continue;
			}
			?>
			<h2 class="ek-faq-h"><?php echo ek_icon( $c['icon'], 24 ); // phpcs:ignore ?> <?php echo esc_html( ek_cat_name( $c ) ); ?></h2>
			<?php foreach ( $faqs[ $c['id'] ] as $f ) : ?>
				<details class="ek-acc">
					<summary><?php echo esc_html( $f[0] ); ?><?php echo ek_icon( 'plus', 18 ); // phpcs:ignore ?></summary>
					<div class="ek-acc-body"><p><?php echo esc_html( $f[1] ); ?></p><p class="ek-fine"><a href="<?php echo esc_url( ek_service_url( $f[2]['slug'] ) ); ?>"><?php echo esc_html( ek_sv( $f[2], 'name' ) ); ?> &rarr;</a></p></div>
				</details>
			<?php endforeach; ?>
		<?php endforeach; ?>
		<div class="ek-callout"><h2><?php ek_e( 'Still have questions?', 'Masih ada pertanyaan?' ); ?></h2><p><?php ek_e( 'Ask our team - the first consultation is free.', 'Tanyakan kepada tim kami - konsultasi pertama gratis.' ); ?></p><p><?php echo ek_cta_link( 'Get in touch', 'Hubungi kami' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p></div>
	</div>
</section>
