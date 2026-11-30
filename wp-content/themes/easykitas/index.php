<?php
/** Daftar artikel (Insights), arsip, pencarian. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
if ( is_search() ) {
	$h = sprintf( ek_tr( 'Search results for "%s"', 'Hasil pencarian untuk "%s"' ), get_search_query() );
} elseif ( is_archive() ) {
	$h = get_the_archive_title();
} else {
	$h = ek_tr( 'Indonesia visa & KITAS news and guides', 'Berita & panduan visa dan KITAS Indonesia' );
}
?>
<section class="ek-page-hero">
	<div class="ek-wrap">
		<h1><?php echo esc_html( $h ); ?></h1>
		<?php if ( is_home() ) : ?><p class="ek-lead"><?php ek_e( 'Weekly updates and practical guides on Indonesian immigration.', 'Kabar mingguan dan panduan praktis keimigrasian Indonesia.' ); ?></p><?php endif; ?>
	</div>
</section>
<section class="ek-section">
	<div class="ek-wrap">
		<?php if ( have_posts() ) : ?>
			<div class="ek-grid ek-grid-3">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<a class="ek-card ek-post" href="<?php the_permalink(); ?>">
						<?php if ( has_post_thumbnail() ) : ?><?php the_post_thumbnail( 'ek-card', array( 'loading' => 'lazy' ) ); ?><?php endif; ?>
						<span class="ek-date"><?php echo esc_html( get_the_date() ); ?></span>
						<h2><?php the_title(); ?></h2>
						<p><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
						<span class="ek-more"><?php ek_e( 'Read more', 'Baca selengkapnya' ); ?> <?php echo ek_icon( 'arrow', 16 ); // phpcs:ignore ?></span>
					</a>
				<?php endwhile; ?>
			</div>
			<div class="ek-pager"><?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?></div>
		<?php else : ?>
			<p class="center"><?php ek_e( 'Nothing here yet - new updates are published automatically every week.', 'Belum ada tulisan - kabar baru terbit otomatis setiap minggu.' ); ?></p>
			<p class="center"><a class="ek-btn ek-btn-outline" href="<?php echo esc_url( ek_services_url() ); ?>"><?php ek_e( 'Browse services', 'Lihat layanan' ); ?></a></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
