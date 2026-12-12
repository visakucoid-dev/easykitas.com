<?php
/** Kolom pencarian beranda: semua visa, izin tinggal & layanan (dicari langsung di browser). */
defined( 'ABSPATH' ) || exit;

$ek_items = ek_search_index();
$ek_n     = array( 'svc' => 0, 'visa' => 0, 'guide' => 0 );
foreach ( $ek_items as $ek_it ) {
	++$ek_n[ $ek_it['t'] ];
}
$ek_ask = ek_opt( 'whatsapp' ) ? ek_wa_url( ek_tr( "Hello EasyKitas, I couldn't find my visa in the search. Can you help?", 'Halo EasyKitas, saya tidak menemukan visa saya di pencarian. Bisa dibantu?' ) ) : ek_page_url( 'contact' );
$ek_cfg   = array(
	'lang'  => ek_lang(),
	'n'     => $ek_n,
	'ask'   => $ek_ask,
	'i'     => array(
		'all'     => ek_tr( 'All', 'Semua' ),
		'svc'     => ek_tr( 'Services', 'Layanan' ),
		'visa'    => ek_tr( 'Visa & permit types', 'Jenis visa & izin' ),
		'guide'   => ek_tr( 'Guides', 'Panduan' ),
		'tsvc'    => ek_tr( 'Service', 'Layanan' ),
		'tvisa'   => ek_tr( 'Visa / permit', 'Visa / izin' ),
		'tguide'  => ek_tr( 'Guide', 'Panduan' ),
		'from'    => ek_tr( 'from', 'mulai' ),
		'more'    => ek_tr( 'Show more results', 'Tampilkan hasil lainnya' ),
		'none'    => ek_tr( 'No match yet. Try a visa code (C1, D1, E23), a permit name (KITAS, KITAP, VOA) or a goal (work, retire, marry, invest).', 'Belum ada yang cocok. Coba kode visa (C1, D1, E23), nama izin (KITAS, KITAP, VOA), atau tujuan (kerja, pensiun, menikah, investasi).' ),
		'ask'     => ek_tr( 'Ask our team', 'Tanya tim kami' ),
		'results' => ek_tr( 'results', 'hasil' ),
		'result'  => ek_tr( 'result', 'hasil' ),
		'clear'   => ek_tr( 'Clear search', 'Hapus pencarian' ),
	),
);
$ek_chips = ek_tr( 'KITAS|VOA|C1 tourist|D1 multiple entry|E23 work|Golden Visa|Remote worker|Retirement|Family|KITAP|RPTKA|Renewal', 'KITAS|VOA|C1 wisata|D1 multiple entry|E23 kerja|Golden Visa|Remote worker|Pensiun|Keluarga|KITAP|RPTKA|Perpanjang' );
?>
<section class="ek-section ek-search-sec" id="cari" aria-labelledby="ek-s-h">
	<div class="ek-wrap ek-search-wrap">
		<p class="ek-eyebrow"><?php ek_e( 'Search', 'Pencarian' ); ?></p>
		<h2 id="ek-s-h"><?php ek_e( 'Find any Indonesian visa or permit', 'Temukan visa atau izin tinggal Indonesia apa pun' ); ?></h2>
		<p class="ek-search-lead"><?php ek_e( 'Type a visa code (C1, D1, E23), a permit (KITAS, KITAP, VOA) or what you need (work, retire, marry, invest).', 'Ketik kode visa (C1, D1, E23), nama izin (KITAS, KITAP, VOA), atau kebutuhan Anda (kerja, pensiun, menikah, investasi).' ); ?></p>

		<form class="ek-search" role="search" action="#" onsubmit="return false">
			<label class="ek-sr" for="ek-q"><?php ek_e( 'Search visas, permits and services', 'Cari visa, izin tinggal, dan layanan' ); ?></label>
			<svg class="ek-search-ico" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.500-3.500"/></svg>
			<input id="ek-q" class="ek-search-in" type="search" inputmode="search" enterkeyhint="search" autocomplete="off" spellcheck="false" role="combobox" aria-expanded="false" aria-controls="ek-results" aria-autocomplete="list" placeholder="<?php echo esc_attr( ek_tr( 'Search visas, permits & services, e.g. "C1", "work KITAS"', 'Cari visa, izin & layanan, mis. "C1", "KITAS kerja"' ) ); ?>">
			<button type="button" class="ek-search-x" id="ek-qx" hidden aria-label="<?php echo esc_attr( $ek_cfg['i']['clear'] ); ?>">&times;</button>
		</form>

		<div class="ek-search-chips" id="ek-chips" aria-label="<?php echo esc_attr( ek_tr( 'Popular searches', 'Pencarian populer' ) ); ?>">
			<?php foreach ( explode( '|', $ek_chips ) as $ek_ch ) : ?>
				<button type="button" class="ek-chip" data-q="<?php echo esc_attr( $ek_ch ); ?>"><?php echo esc_html( $ek_ch ); ?></button>
			<?php endforeach; ?>
		</div>

		<div class="ek-search-panel" id="ek-panel" hidden>
			<div class="ek-search-tabs" id="ek-tabs" role="tablist"></div>
			<p class="ek-search-count" id="ek-count" aria-live="polite"></p>
			<ul class="ek-search-list" id="ek-results" role="listbox" aria-label="<?php echo esc_attr( ek_tr( 'Search results', 'Hasil pencarian' ) ); ?>"></ul>
			<button type="button" class="ek-btn ek-btn-outline ek-search-more" id="ek-more" hidden></button>
			<div class="ek-search-none" id="ek-none" hidden>
				<p></p>
				<a class="ek-btn ek-btn-primary" href="<?php echo esc_url( $ek_ask ); ?>"<?php echo ek_opt( 'whatsapp' ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $ek_cfg['i']['ask'] ); ?></a>
			</div>
		</div>

		<p class="ek-search-foot">
			<?php
			echo esc_html(
				sprintf(
					/* translators: 1 services, 2 visa types, 3 guides */
					ek_tr( 'Searching %1$d services, %2$d visa and permit types and %3$d guides.', 'Mencari di %1$d layanan, %2$d jenis visa & izin, dan %3$d panduan.' ),
					$ek_n['svc'],
					$ek_n['visa'],
					$ek_n['guide']
				)
			);
			?>
		</p>
	</div>
	<script type="application/json" id="ek-search-data"><?php echo wp_json_encode( array( 'cfg' => $ek_cfg, 'items' => $ek_items ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); // phpcs:ignore WordPress.Security.EscapeOutput ?></script>
</section>
