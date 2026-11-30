<?php
/** Semua layanan, dikelompokkan per kategori + pencarian cepat. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="ek-page-hero">
	<div class="ek-wrap">
		<nav class="ek-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( ek_home_url() ); ?>"><?php ek_e( 'Home', 'Beranda' ); ?></a><span>/</span><span aria-current="page"><?php ek_e( 'Services', 'Layanan' ); ?></span></nav>
		<h1><?php ek_e( 'Indonesia visa, KITAS & business services', 'Layanan visa, KITAS & legalitas usaha Indonesia' ); ?></h1>
		<p class="ek-lead"><?php echo esc_html( count( ek_services() ) ); ?> <?php ek_e( 'services with requirements, step-by-step process and FAQs - in English and Bahasa Indonesia.', 'layanan lengkap dengan persyaratan, proses langkah demi langkah, dan FAQ - dalam bahasa Inggris dan Indonesia.' ); ?></p>
		<div class="ek-search">
			<?php echo ek_icon( 'search', 20 ); // phpcs:ignore ?>
			<input type="search" id="ek-svc-filter" placeholder="<?php echo esc_attr( ek_tr( 'Search: KITAS, VOA, RPTKA, PT PMA...', 'Cari: KITAS, VOA, RPTKA, PT PMA...' ) ); ?>" aria-label="<?php esc_attr_e( 'Filter services', 'easykitas' ); ?>">
		</div>
		<div class="ek-chips-row">
			<?php foreach ( ek_categories() as $c ) : ?>
				<a class="ek-chip-link" href="#cat-<?php echo esc_attr( $c['id'] ); ?>"><?php echo ek_icon( $c['icon'], 16 ); // phpcs:ignore ?> <?php echo esc_html( ek_cat_name( $c ) ); ?></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php foreach ( ek_categories() as $i => $c ) : ?>
<section class="ek-section<?php echo $i % 2 ? ' ek-alt' : ''; ?> ek-cat-sec" id="cat-<?php echo esc_attr( $c['id'] ); ?>">
	<div class="ek-wrap">
		<div class="ek-sec-head">
			<h2><a href="<?php echo esc_url( ek_cat_url( $c['id'] ) ); ?>"><?php echo ek_icon( $c['icon'], 26 ); // phpcs:ignore ?> <?php echo esc_html( ek_cat_name( $c ) ); ?></a></h2>
			<p><?php echo esc_html( ek_cat_blurb( $c ) ); ?></p>
		</div>
		<div class="ek-grid ek-grid-3">
			<?php foreach ( ek_services_in( $c['id'] ) as $s ) : ?>
				<a class="ek-card ek-svc" data-q="<?php echo esc_attr( strtolower( ek_sv( $s, 'name', 'en' ) . ' ' . ek_sv( $s, 'name', 'id' ) . ' ' . $s['keywords'] ) ); ?>" href="<?php echo esc_url( ek_service_url( $s['slug'] ) ); ?>">
					<?php if ( $s['tag'] ) : ?><span class="ek-badge"><?php echo esc_html( 'id' === ek_lang() ? $s['tag'] : $s['tag_en'] ); ?></span><?php endif; ?>
					<h3><?php echo esc_html( ek_sv( $s, 'name' ) ); ?></h3>
					<p><?php echo esc_html( ek_sv( $s, 'short' ) ); ?></p>
					<span class="ek-more"><?php ek_e( 'Requirements & process', 'Syarat & proses' ); ?> <?php echo ek_icon( 'arrow', 16 ); // phpcs:ignore ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endforeach; ?>

<section class="ek-cta-band">
	<div class="ek-wrap ek-cta-in">
		<div>
			<p class="ek-eyebrow light"><?php ek_e( 'Cannot find it?', 'Tidak menemukan?' ); ?></p>
			<h2><?php ek_e( 'Ask us - we handle more than what is listed.', 'Tanyakan kepada kami - layanan kami lebih dari yang tercantum.' ); ?></h2>
		</div>
		<div class="ek-formbox"><?php echo ek_lead_form_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	</div>
</section>
