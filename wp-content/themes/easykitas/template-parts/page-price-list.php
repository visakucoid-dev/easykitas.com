<?php
/** Daftar harga lengkap per kategori (Regular & Express). */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$ek_pr  = ek_prices();
$ek_ln  = ek_lang();
$ek_cur = 'id' === $ek_ln ? 1 : 0;
?>
<section class="ek-page-hero">
	<div class="ek-wrap">
		<nav class="ek-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( ek_home_url() ); ?>"><?php ek_e( 'Home', 'Beranda' ); ?></a><span>/</span><span aria-current="page"><?php ek_e( 'Price list', 'Daftar harga' ); ?></span></nav>
		<h1><?php ek_e( 'Indonesia visa & KITAS price list', 'Daftar harga visa & KITAS Indonesia' ); ?></h1>
		<p class="ek-lead"><?php ek_e( 'Clear all-in prices for every visa and stay permit, with Regular and Express options. No hidden steps - add up your total in the cost calculator.', 'Harga jelas untuk setiap visa dan izin tinggal, dengan pilihan Regular dan Express. Hitung total biaya Anda di kalkulator biaya.' ); ?></p>
		<p class="ek-hero-cta">
			<a class="ek-btn ek-btn-primary" href="<?php echo esc_url( ek_page_url( 'cost-calculator' ) ); ?>"><?php echo ek_icon( 'card', 18 ); // phpcs:ignore ?> <?php ek_e( 'Open the cost calculator', 'Buka kalkulator biaya' ); ?></a>
			<?php echo ek_cta_link( 'Ask for a quote', 'Minta penawaran', 'ek-btn ek-btn-ghost' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</p>
	</div>
</section>

<section class="ek-section">
	<div class="ek-wrap ek-narrow">
		<nav class="ek-pricejump" aria-label="<?php esc_attr_e( 'Price categories', 'easykitas' ); ?>">
			<?php foreach ( $ek_pr['cats'] as $c ) : ?>
				<a href="#p-<?php echo esc_attr( $c['key'] ); ?>"><?php echo esc_html( $c[ $ek_cur ? 'name_id' : 'name_en' ] ); ?></a>
			<?php endforeach; ?>
		</nav>

		<?php foreach ( $ek_pr['cats'] as $c ) : ?>
			<h2 class="ek-faq-h" id="p-<?php echo esc_attr( $c['key'] ); ?>"><?php echo esc_html( $c[ $ek_cur ? 'name_id' : 'name_en' ] ); ?></h2>
			<div class="ek-ptable" role="table" aria-label="<?php echo esc_attr( $c[ $ek_cur ? 'name_id' : 'name_en' ] ); ?>">
				<div class="ek-prow ek-phead" role="row" aria-hidden="true"><span><?php ek_e( 'Service', 'Layanan' ); ?></span><span>Regular</span><span>Express</span></div>
				<?php foreach ( $c['items'] as $it ) : ?>
					<div class="ek-prow" role="row">
						<span class="ek-pname" role="cell"><?php
							$ek_pl = function_exists( 'ek_search_service_for' ) ? ek_search_service_for( $it['name'] ) : '';
							if ( $ek_pl && preg_match( '/^[CD]\d/i', $it['name'] ) ) {
								echo '<a href="' . esc_url( ek_service_url( $ek_pl ) ) . '">' . esc_html( ek_price_label( $it['name'], $ek_ln ) ) . '</a>';
							} else {
								echo esc_html( ek_price_label( $it['name'], $ek_ln ) );
							}
						?></span>
						<span class="ek-pval" role="cell" data-label="Regular"><?php echo esc_html( ek_idr( $it['regular'] ) ); ?><?php echo $it['unit'] ? '<em>' . esc_html( ek_tr( '/ page', '/ halaman' ) ) . '</em>' : ''; ?><?php echo ! empty( $it['fee'] ) ? '<small class="ek-pfee">+ ' . esc_html( ek_usd( $it['fee'] ) ) . ' ' . esc_html( ek_tr( '/ year (DPKK levy, max 2 years)', '/ tahun (DPKK levy, maks. 2 tahun)' ) ) . '</small>' : ''; ?></span>
						<span class="ek-pval<?php echo $it['express'] ? '' : ' is-none'; ?>" role="cell" data-label="Express"><?php echo $it['express'] ? esc_html( ek_idr( $it['express'] ) ) : esc_html( ek_tr( 'Not available', 'Tidak tersedia' ) ); ?><?php echo ( $it['express'] && $it['unit'] ) ? '<em>' . esc_html( ek_tr( '/ page', '/ halaman' ) ) . '</em>' : ''; ?><?php echo ( $it['express'] && ! empty( $it['fee'] ) ) ? '<small class="ek-pfee">+ ' . esc_html( ek_usd( $it['fee'] ) ) . ' ' . esc_html( ek_tr( '/ year (DPKK levy, max 2 years)', '/ tahun (DPKK levy, maks. 2 tahun)' ) ) . '</small>' : ''; ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>

		<?php if ( ! empty( $ek_pr['onrequest'] ) ) : ?>
			<h2 class="ek-faq-h" id="p-on-request"><?php ek_e( 'Priced on request', 'Harga berdasarkan penawaran' ); ?></h2>
			<p><?php ek_e( 'These services depend on your company and case, so we quote them individually - free of charge.', 'Layanan ini bergantung pada perusahaan dan kasus Anda, sehingga kami beri penawaran satu per satu - gratis.' ); ?></p>
			<ul class="ek-onreq">
				<?php foreach ( $ek_pr['onrequest'] as $n ) : ?>
					<li><?php echo ek_icon( 'check', 18 ); // phpcs:ignore ?> <?php echo esc_html( ek_price_label( $n, $ek_ln ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<div class="ek-callout">
			<h2><?php ek_e( 'Good to know', 'Perlu diketahui' ); ?></h2>
			<ul class="ek-pterms">
				<?php foreach ( ek_price_terms() as $t ) : ?>
					<li><?php echo esc_html( ek_tr( $t[0], $t[1] ) ); ?></li>
				<?php endforeach; ?>
			</ul>
			<p><a class="ek-btn ek-btn-primary" href="<?php echo esc_url( ek_page_url( 'cost-calculator' ) ); ?>"><?php ek_e( 'Calculate my total cost', 'Hitung total biaya saya' ); ?></a></p>
		</div>
	</div>
</section>
