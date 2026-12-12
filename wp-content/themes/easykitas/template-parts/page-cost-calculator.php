<?php
/** Kalkulator biaya: pilih layanan + kecepatan + jumlah orang, total dihitung langsung. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$ek_pr = ek_prices();
$ek_ln = ek_lang();
$ek_c  = array();
foreach ( $ek_pr['cats'] as $c ) {
	$items = array();
	foreach ( $c['items'] as $it ) {
		$items[] = array(
			'id' => $it['id'],
			'n'  => ek_price_label( $it['name'], $ek_ln ),
			'r'  => $it['regular'],
			'e'  => $it['express'],
			'u'  => $it['unit'] ? 1 : 0,
			'f'  => (int) $it['fee'],
		);
	}
	$ek_c[] = array( 'name' => 'id' === $ek_ln ? $c['name_id'] : $c['name_en'], 'items' => $items );
}
$ek_wa = preg_replace( '/\D+/', '', (string) ek_opt( 'whatsapp' ) );
$ek_data = array(
	'lang'    => $ek_ln,
	'cats'    => $ek_c,
	'wa'      => $ek_wa,
	'contact' => ek_page_url( 'contact' ),
	'brand'   => ek_opt( 'brand', 'EasyKitas' ),
	't'       => array(
		'service'  => ek_tr( 'Service', 'Layanan' ),
		'choose'   => ek_tr( 'Choose a service...', 'Pilih layanan...' ),
		'speed'    => ek_tr( 'Speed', 'Kecepatan' ),
		'regular'  => 'Regular',
		'express'  => 'Express',
		'qty'      => ek_tr( 'People', 'Jumlah orang' ),
		'qtyPage'  => ek_tr( 'Pages', 'Jumlah halaman' ),
		'add'      => ek_tr( 'Add another service', 'Tambah layanan lain' ),
		'remove'   => ek_tr( 'Remove', 'Hapus' ),
		'total'    => ek_tr( 'Estimated total', 'Perkiraan total' ),
		'empty'    => ek_tr( 'Choose a service to see your estimate.', 'Pilih layanan untuk melihat perkiraan biaya.' ),
		'eta'      => ek_tr( 'Regular: 1-2 months. Express: 14-21 working days, counted from complete documents.', 'Regular: 1-2 bulan. Express: 14-21 hari kerja, dihitung sejak dokumen lengkap.' ),
		'waBtn'    => ek_tr( 'Send this estimate on WhatsApp', 'Kirim perkiraan ini lewat WhatsApp' ),
		'quoteBtn' => ek_tr( 'Request a formal quote', 'Minta penawaran resmi' ),
		'msgHead'  => ek_tr( 'Hello, I would like a quote for:', 'Halo, saya ingin meminta penawaran untuk:' ),
		'msgTotal' => ek_tr( 'Estimated total', 'Perkiraan total' ),
		'notAvail' => ek_tr( 'Express not available', 'Express tidak tersedia' ),
		'years'    => ek_tr( 'Years', 'Tahun' ),
		'perYear'  => ek_tr( '/ year', '/ tahun' ),
		'feeNote'  => ek_tr( 'Mandatory Work KITAS fee, paid in USD', 'Biaya wajib KITAS Kerja, dibayar dalam USD' ),
		'perPage'  => ek_tr( 'per page', 'per halaman' ),
	),
);
?>
<section class="ek-page-hero">
	<div class="ek-wrap">
		<nav class="ek-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( ek_home_url() ); ?>"><?php ek_e( 'Home', 'Beranda' ); ?></a><span>/</span><span aria-current="page"><?php ek_e( 'Cost calculator', 'Kalkulator biaya' ); ?></span></nav>
		<h1><?php ek_e( 'Visa & KITAS cost calculator', 'Kalkulator biaya visa & KITAS' ); ?></h1>
		<p class="ek-lead"><?php ek_e( 'Pick your services, choose Regular or Express, add the number of people - and see your estimated total instantly.', 'Pilih layanan, tentukan Regular atau Express, isi jumlah orang - perkiraan total muncul seketika.' ); ?></p>
	</div>
</section>

<section class="ek-section">
	<div class="ek-wrap ek-narrow">
		<div class="ek-calc" id="ek-calc" data-ek-calc>
			<noscript><p><?php ek_e( 'The calculator needs JavaScript. You can still read every price in the', 'Kalkulator membutuhkan JavaScript. Anda tetap dapat melihat semua harga di' ); ?> <a href="<?php echo esc_url( ek_page_url( 'price-list' ) ); ?>"><?php ek_e( 'price list', 'daftar harga' ); ?></a>.</p></noscript>
		</div>
		<script type="application/json" id="ek-calc-data"><?php echo wp_json_encode( $ek_data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ); // phpcs:ignore WordPress.Security.EscapeOutput ?></script>

		<div class="ek-callout">
			<h2><?php ek_e( 'How this estimate works', 'Cara kerja perkiraan ini' ); ?></h2>
			<ul class="ek-pterms">
				<?php foreach ( ek_price_terms() as $t ) : ?>
					<li><?php echo esc_html( ek_tr( $t[0], $t[1] ) ); ?></li>
				<?php endforeach; ?>
			</ul>
			<p><a class="ek-btn ek-btn-ghost" href="<?php echo esc_url( ek_page_url( 'price-list' ) ); ?>"><?php ek_e( 'See the full price list', 'Lihat daftar harga lengkap' ); ?></a></p>
		</div>
	</div>
</section>
