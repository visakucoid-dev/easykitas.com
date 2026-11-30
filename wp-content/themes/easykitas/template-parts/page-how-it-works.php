<?php
/** Cara kerja. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$ref   = ek_service( 'work-kitas' );
$steps = $ref ? (array) ek_sv( $ref, 'steps' ) : array();
?>
<section class="ek-page-hero">
	<div class="ek-wrap">
		<nav class="ek-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( ek_home_url() ); ?>"><?php ek_e( 'Home', 'Beranda' ); ?></a><span>/</span><span aria-current="page"><?php ek_e( 'How it works', 'Cara kerja' ); ?></span></nav>
		<h1><?php ek_e( 'How Indonesian KITAS & visa applications work with us', 'Cara kerja pengurusan KITAS & visa bersama kami' ); ?></h1>
		<p class="ek-lead"><?php ek_e( 'A clear, five-step flow - so you always know where your file is and what comes next.', 'Alur lima langkah yang jelas - Anda selalu tahu posisi berkas dan langkah berikutnya.' ); ?></p>
	</div>
</section>
<section class="ek-section">
	<div class="ek-wrap ek-narrow">
		<ol class="ek-timeline">
			<?php foreach ( $steps as $i => $st ) : ?>
				<li><span class="ek-step-n"><?php echo (int) ( $i + 1 ); ?></span><div><h2><?php echo esc_html( $st[0] ); ?></h2><p><?php echo esc_html( $st[1] ); ?></p></div></li>
			<?php endforeach; ?>
		</ol>
		<div class="ek-callout">
			<h2><?php echo ek_icon( 'shield', 22 ); // phpcs:ignore ?> <?php ek_e( 'What we promise - and do not', 'Yang kami janjikan - dan tidak' ); ?></h2>
			<ul>
				<li><?php ek_e( 'We promise: honest advice, a tailored checklist, careful document review, official-channel filing and regular status updates.', 'Kami janjikan: saran jujur, checklist khusus, pemeriksaan dokumen teliti, pengajuan lewat kanal resmi, dan kabar status berkala.' ); ?></li>
				<li><?php ek_e( 'We do not promise approval or fixed outcomes: decisions belong to the Indonesian authorities, and timelines are estimates.', 'Kami tidak menjanjikan persetujuan atau hasil pasti: keputusan ada pada otoritas Indonesia, dan estimasi waktu bersifat perkiraan.' ); ?></li>
			</ul>
		</div>
		<p class="center"><?php echo ek_cta_link( 'Start with a free consultation', 'Mulai konsultasi gratis' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
	</div>
</section>
