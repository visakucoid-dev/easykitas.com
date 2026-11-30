<?php
/** Dipakai bila plugin EasyKitas Core belum aktif. */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<main style="max-width:760px;margin:60px auto;padding:0 20px;font-family:system-ui,sans-serif">
	<h1><?php bloginfo( 'name' ); ?></h1>
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article><h2><?php the_title(); ?></h2><?php the_content(); ?></article>
	<?php endwhile; endif; ?>
</main>
<?php wp_footer(); ?>
</body></html>
