<?php
/** Router halaman: pakai template-parts/page-{slug}.php bila ada. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
while ( have_posts() ) :
	the_post();
	$slug = (string) get_post_field( 'post_name' );
	$file = get_theme_file_path( 'template-parts/page-' . sanitize_file_name( $slug ) . '.php' );
	if ( is_readable( $file ) ) {
		include $file;
	} else {
		include get_theme_file_path( 'template-parts/page-default.php' );
	}
endwhile;
get_footer();
