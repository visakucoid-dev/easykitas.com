<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<section class="ek-page-hero">
	<div class="ek-wrap ek-narrow center">
		<h1>404</h1>
		<p class="ek-lead"><?php ek_e( 'This page could not be found. Try the services below or search.', 'Halaman tidak ditemukan. Coba layanan di bawah atau gunakan pencarian.' ); ?></p>
		<?php get_search_form(); ?>
	</div>
</section>
<section class="ek-section">
	<div class="ek-wrap">
		<div class="ek-grid ek-grid-4">
			<?php foreach ( ek_popular_services( 8 ) as $s ) : ?>
				<a class="ek-card ek-svc" href="<?php echo esc_url( ek_service_url( $s['slug'] ) ); ?>"><h2><?php echo esc_html( ek_sv( $s, 'name' ) ); ?></h2><p><?php echo esc_html( ek_sv( $s, 'short' ) ); ?></p></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php
get_footer();
