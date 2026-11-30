<?php
/** Artikel. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
while ( have_posts() ) :
	the_post();
	?>
<section class="ek-page-hero">
	<div class="ek-wrap ek-narrow">
		<nav class="ek-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( ek_home_url() ); ?>"><?php ek_e( 'Home', 'Beranda' ); ?></a><span>/</span><a href="<?php echo esc_url( get_permalink( (int) get_option( 'page_for_posts' ) ) ); ?>"><?php ek_e( 'Insights', 'Wawasan' ); ?></a></nav>
		<h1><?php the_title(); ?></h1>
		<p class="ek-fine"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time> · <?php ek_e( 'Updated', 'Diperbarui' ); ?> <time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( get_the_modified_date() ); ?></time></p>
	</div>
</section>
<section class="ek-section">
	<div class="ek-wrap ek-narrow">
		<?php if ( has_post_thumbnail() ) : ?><div class="ek-post-img"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
		<article class="ek-prose"><?php the_content(); ?></article>

		<div class="ek-callout">
			<h2><?php ek_e( 'Need help with your visa or KITAS?', 'Butuh bantuan visa atau KITAS?' ); ?></h2>
			<p><?php ek_e( 'Our team will confirm the right permit and documents for your situation.', 'Tim kami akan memastikan izin dan dokumen yang tepat untuk situasi Anda.' ); ?></p>
			<p><?php echo ek_cta_link( 'Free consultation', 'Konsultasi gratis' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		</div>

		<h2><?php ek_e( 'Popular services', 'Layanan populer' ); ?></h2>
		<ul class="ek-check">
			<?php foreach ( ek_popular_services( 6 ) as $s ) : ?>
				<li><?php echo ek_icon( 'arrow', 18 ); // phpcs:ignore ?> <a href="<?php echo esc_url( ek_service_url( $s['slug'], 'en' ) ); ?>"><?php echo esc_html( $s['en']['name'] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
	<?php
endwhile;
get_footer();
