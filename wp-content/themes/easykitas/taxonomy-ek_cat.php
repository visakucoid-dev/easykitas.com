<?php
/** Halaman kategori layanan. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$term = get_queried_object();
$cat  = null;
foreach ( ek_categories() as $x ) {
	if ( $x['slug_en'] === $term->slug ) {
		$cat = $x;
	}
}
$cn = $cat ? ek_cat_name( $cat ) : $term->name;
?>
<section class="ek-page-hero">
	<div class="ek-wrap">
		<nav class="ek-crumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( ek_home_url() ); ?>"><?php ek_e( 'Home', 'Beranda' ); ?></a><span>/</span>
			<a href="<?php echo esc_url( ek_services_url() ); ?>"><?php ek_e( 'Services', 'Layanan' ); ?></a><span>/</span>
			<span aria-current="page"><?php echo esc_html( $cn ); ?></span>
		</nav>
		<h1><?php echo esc_html( $cn ); ?><?php echo esc_html( ek_tr( ' in Indonesia', ' di Indonesia' ) ); ?></h1>
		<p class="ek-lead"><?php echo esc_html( $cat ? ek_cat_blurb( $cat ) : $term->description ); ?></p>
	</div>
</section>

<section class="ek-section">
	<div class="ek-wrap">
		<div class="ek-grid ek-grid-3">
			<?php foreach ( $cat ? ek_services_in( $cat['id'] ) : array() as $s ) : ?>
				<a class="ek-card ek-svc" href="<?php echo esc_url( ek_service_url( $s['slug'] ) ); ?>">
					<?php if ( $s['tag'] ) : ?><span class="ek-badge"><?php echo esc_html( 'id' === ek_lang() ? $s['tag'] : $s['tag_en'] ); ?></span><?php endif; ?>
					<h2><?php echo esc_html( ek_sv( $s, 'name' ) ); ?></h2>
					<p><?php echo esc_html( ek_sv( $s, 'short' ) ); ?></p>
					<span class="ek-more"><?php ek_e( 'Requirements & process', 'Syarat & proses' ); ?> <?php echo ek_icon( 'arrow', 16 ); // phpcs:ignore ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="ek-section ek-alt">
	<div class="ek-wrap">
		<h2 class="center"><?php ek_e( 'Explore other categories', 'Jelajahi kategori lain' ); ?></h2>
		<div class="ek-chips-row">
			<?php foreach ( ek_categories() as $c ) : ?>
				<?php if ( ! $cat || $c['id'] !== $cat['id'] ) : ?>
					<a class="ek-chip-link" href="<?php echo esc_url( ek_cat_url( $c['id'] ) ); ?>"><?php echo ek_icon( $c['icon'], 16 ); // phpcs:ignore ?> <?php echo esc_html( ek_cat_name( $c ) ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="ek-cta-band">
	<div class="ek-wrap ek-cta-in">
		<div>
			<p class="ek-eyebrow light"><?php ek_e( 'Free consultation', 'Konsultasi gratis' ); ?></p>
			<h2><?php ek_e( 'Not sure which one fits you?', 'Belum yakin mana yang cocok?' ); ?></h2>
			<p><?php ek_e( 'Tell us your situation and we will recommend the right permit and documents.', 'Ceritakan kondisi Anda dan kami rekomendasikan izin serta dokumen yang tepat.' ); ?></p>
		</div>
		<div class="ek-formbox"><?php echo ek_lead_form_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	</div>
</section>
<?php
get_footer();
