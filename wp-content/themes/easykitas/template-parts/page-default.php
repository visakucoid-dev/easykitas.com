<?php
/** Halaman generik (Privacy, Terms, dll). */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="ek-page-hero">
	<div class="ek-wrap">
		<h1><?php the_title(); ?></h1>
	</div>
</section>
<section class="ek-section">
	<div class="ek-wrap ek-narrow ek-prose">
		<?php the_content(); ?>
	</div>
</section>
