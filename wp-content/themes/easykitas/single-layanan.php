<?php
/** Halaman layanan (EN/ID): ringkasan, syarat, proses, peringatan, FAQ, terkait. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
while ( have_posts() ) :
	the_post();
	$s = ek_service_for_post();
	if ( ! $s ) {
		echo '<div class="ek-wrap ek-section"><h1>' . esc_html( get_the_title() ) . '</h1>' . apply_filters( 'the_content', get_the_content() ) . '</div>'; // phpcs:ignore
		continue;
	}
	$name  = ek_sv( $s, 'name' );
	$sub   = ek_sv( $s, 'sub' );
	$cat   = ek_category( $s['cat'] );
	$facts = (array) ek_sv( $s, 'facts' );
	$intro = (array) ek_sv( $s, 'intro' );
	$who   = (array) ek_sv( $s, 'who' );
	$reqs  = (array) ek_sv( $s, 'reqs' );
	$steps = (array) ek_sv( $s, 'steps' );
	$warn  = (array) ek_sv( $s, 'warn' );
	$faqs  = (array) ek_sv( $s, 'faqs' );
	$law   = ek_sv( $s, 'law' );
	$alt   = 'id' === ek_lang() ? 'en' : 'id';
	?>

<section class="ek-page-hero ek-svc-hero">
	<div class="ek-wrap">
		<nav class="ek-crumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( ek_home_url() ); ?>"><?php ek_e( 'Home', 'Beranda' ); ?></a><span>/</span>
			<a href="<?php echo esc_url( ek_services_url() ); ?>"><?php ek_e( 'Services', 'Layanan' ); ?></a><span>/</span>
			<?php if ( $cat ) : ?><a href="<?php echo esc_url( ek_cat_url( $cat['id'] ) ); ?>"><?php echo esc_html( ek_cat_name( $cat ) ); ?></a><span>/</span><?php endif; ?>
			<span aria-current="page"><?php echo esc_html( $name ); ?></span>
		</nav>
		<div class="ek-svc-hero-grid">
			<div>
				<?php if ( ! empty( $s['tag'] ) ) : ?><span class="ek-badge"><?php echo esc_html( 'id' === ek_lang() ? $s['tag'] : $s['tag_en'] ); ?></span><?php endif; ?>
				<h1><?php echo esc_html( $name ); ?></h1>
				<?php if ( $sub ) : ?><p class="ek-sub"><?php echo esc_html( $sub ); ?></p><?php endif; ?>
				<p class="ek-lead"><?php echo esc_html( ek_sv( $s, 'short' ) ); ?></p>
				<div class="ek-hero-cta">
					<?php echo ek_cta_link( 'Start with a free consultation', 'Mulai konsultasi gratis', 'ek-btn ek-btn-primary', ek_tr( "Hello EasyKitas, I'd like to ask about: ", 'Halo EasyKitas, saya ingin bertanya tentang: ' ) . $name ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<a class="ek-btn ek-btn-ghost" href="#requirements"><?php ek_e( 'See requirements', 'Lihat syarat' ); ?></a>
				</div>
			</div>
			<?php if ( $facts ) : ?>
			<aside class="ek-facts" aria-label="<?php esc_attr_e( 'Key facts', 'easykitas' ); ?>">
				<h2><?php ek_e( 'At a glance', 'Sekilas' ); ?></h2>
				<dl>
					<?php foreach ( $facts as $f ) : ?>
						<div><dt><?php echo esc_html( $f[0] ); ?></dt><dd><?php echo esc_html( $f[1] ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
			</aside>
			<?php endif; ?>
		</div>
	</div>
</section>

<div class="ek-wrap ek-svc-layout">
	<article class="ek-svc-main">

		<section id="overview" class="ek-block">
			<h2><?php ek_e( 'Overview', 'Gambaran umum' ); ?></h2>
			<?php foreach ( $intro as $p ) : ?><p><?php echo esc_html( $p ); ?></p><?php endforeach; ?>
			<?php if ( $law ) : ?><p class="ek-law"><?php echo ek_icon( 'file', 16 ); // phpcs:ignore ?> <strong><?php ek_e( 'Legal basis:', 'Dasar hukum:' ); ?></strong> <?php echo esc_html( $law ); ?></p><?php endif; ?>
		</section>

		<?php if ( $who ) : ?>
		<section id="who" class="ek-block">
			<h2><?php ek_e( 'Who it is for', 'Untuk siapa' ); ?></h2>
			<ul class="ek-check"><?php foreach ( $who as $w ) : ?><li><?php echo ek_icon( 'check', 18 ); // phpcs:ignore ?> <span><?php echo esc_html( $w ); ?></span></li><?php endforeach; ?></ul>
		</section>
		<?php endif; ?>

		<?php if ( $reqs ) : ?>
		<section id="requirements" class="ek-block">
			<h2><?php ek_e( 'Requirements', 'Persyaratan' ); ?></h2>
			<?php foreach ( $reqs as $g ) : ?>
				<h3><?php echo esc_html( $g[0] ); ?></h3>
				<ul class="ek-check"><?php foreach ( (array) $g[1] as $it ) : ?><li><?php echo ek_icon( 'doc', 18 ); // phpcs:ignore ?> <span><?php echo esc_html( $it ); ?></span></li><?php endforeach; ?></ul>
			<?php endforeach; ?>
			<p class="ek-fine"><?php ek_e( 'Exact documents depend on your nationality, sponsor and the immigration office. We give you a tailored checklist after a free consultation.', 'Dokumen pasti bergantung pada kewarganegaraan, sponsor, dan kantor imigrasi. Kami berikan checklist khusus setelah konsultasi gratis.' ); ?></p>
		</section>
		<?php endif; ?>

		<?php if ( $steps ) : ?>
		<section id="process" class="ek-block">
			<h2><?php ek_e( 'How the process works', 'Alur proses' ); ?></h2>
			<ol class="ek-timeline">
				<?php foreach ( $steps as $i => $st ) : ?>
					<li><span class="ek-step-n"><?php echo (int) ( $i + 1 ); ?></span><div><h3><?php echo esc_html( $st[0] ); ?></h3><p><?php echo esc_html( $st[1] ); ?></p></div></li>
				<?php endforeach; ?>
			</ol>
		</section>
		<?php endif; ?>

		<?php if ( $warn ) : ?>
		<section id="warnings" class="ek-block">
			<div class="ek-callout">
				<h2><?php echo ek_icon( 'alert', 22 ); // phpcs:ignore ?> <?php ek_e( 'Important to know', 'Penting diketahui' ); ?></h2>
				<ul><?php foreach ( $warn as $w ) : ?><li><?php echo esc_html( $w ); ?></li><?php endforeach; ?></ul>
			</div>
		</section>
		<?php endif; ?>

		<?php if ( $faqs ) : ?>
		<section id="faq" class="ek-block">
			<h2><?php ek_e( 'Frequently asked questions', 'Pertanyaan yang sering diajukan' ); ?></h2>
			<?php ek_faq_items( $faqs ); ?>
		</section>
		<?php endif; ?>

		<?php
		$news = function_exists( 'ek_au_for_service' ) ? ek_au_for_service( $s['slug'], 3 ) : array();
		if ( $news ) :
			?>
		<section id="updates" class="ek-block">
			<h2><?php ek_e( 'Recent news that may affect this', 'Kabar terbaru yang dapat berpengaruh' ); ?></h2>
			<ul class="ek-news">
				<?php foreach ( $news as $i ) : ?>
					<li><a href="<?php echo esc_url( $i['url'] ); ?>" target="_blank" rel="nofollow noopener"><?php echo esc_html( $i['title'] ); ?></a> <small><?php echo esc_html( $i['src'] ); ?> · <?php echo esc_html( wp_date( 'j M Y', $i['ts'] ) ); ?></small></li>
				<?php endforeach; ?>
			</ul>
		</section>
		<?php endif; ?>

		<?php if ( ! empty( $s['related'] ) ) : ?>
		<section id="related" class="ek-block">
			<h2><?php ek_e( 'Related services', 'Layanan terkait' ); ?></h2>
			<div class="ek-grid ek-grid-2">
				<?php
				foreach ( $s['related'] as $rs ) :
					$r = ek_service( $rs );
					if ( ! $r ) {
						continue;
					}
					?>
					<a class="ek-card ek-svc" href="<?php echo esc_url( ek_service_url( $r['slug'] ) ); ?>">
						<h3><?php echo esc_html( ek_sv( $r, 'name' ) ); ?></h3>
						<p><?php echo esc_html( ek_sv( $r, 'short' ) ); ?></p>
						<span class="ek-more"><?php ek_e( 'Learn more', 'Selengkapnya' ); ?> <?php echo ek_icon( 'arrow', 16 ); // phpcs:ignore ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
		<?php endif; ?>

		<p class="ek-fine ek-reviewed"><?php echo ek_icon( 'clock', 14 ); // phpcs:ignore ?> <?php ek_e( 'Content last reviewed:', 'Konten terakhir ditinjau:' ); ?> <?php echo esc_html( ek_data_reviewed() ); ?> · <a href="<?php echo esc_url( ek_service_url( $s['slug'], $alt ) ); ?>" hreflang="<?php echo esc_attr( $alt ); ?>"><?php echo 'id' === ek_lang() ? 'Read in English' : 'Baca dalam Bahasa Indonesia'; ?></a> · <?php ek_e( 'Rules change - verify at imigrasi.go.id.', 'Aturan dapat berubah - verifikasi di imigrasi.go.id.' ); ?></p>
	</article>

	<aside class="ek-svc-side">
		<div class="ek-sticky">
			<div class="ek-formbox ek-formbox-side">
				<h2><?php ek_e( 'Free consultation', 'Konsultasi gratis' ); ?></h2>
				<p><?php echo esc_html( ek_tr( 'Ask about', 'Tanya tentang' ) . ' ' . $name ); ?></p>
				<?php echo ek_lead_form_html( $s['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
			<nav class="ek-toc" aria-label="<?php esc_attr_e( 'On this page', 'easykitas' ); ?>">
				<h2><?php ek_e( 'On this page', 'Di halaman ini' ); ?></h2>
				<ul>
					<li><a href="#overview"><?php ek_e( 'Overview', 'Gambaran umum' ); ?></a></li>
					<?php if ( $who ) : ?><li><a href="#who"><?php ek_e( 'Who it is for', 'Untuk siapa' ); ?></a></li><?php endif; ?>
					<?php if ( $reqs ) : ?><li><a href="#requirements"><?php ek_e( 'Requirements', 'Persyaratan' ); ?></a></li><?php endif; ?>
					<?php if ( $steps ) : ?><li><a href="#process"><?php ek_e( 'Process', 'Proses' ); ?></a></li><?php endif; ?>
					<?php if ( $warn ) : ?><li><a href="#warnings"><?php ek_e( 'Important', 'Penting' ); ?></a></li><?php endif; ?>
					<?php if ( $faqs ) : ?><li><a href="#faq">FAQ</a></li><?php endif; ?>
				</ul>
			</nav>
		</div>
	</aside>
</div>

	<?php
endwhile;
get_footer();
