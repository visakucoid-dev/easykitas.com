<?php
/** Beranda. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$n_svc = count( ek_services() );
$n_cat = count( ek_categories() );
?>

<section class="ek-hero">
	<div class="ek-wrap ek-hero-in">
		<div class="ek-hero-copy">
			<p class="ek-eyebrow"><?php ek_e( 'Indonesian immigration, simplified', 'Keimigrasian Indonesia, dibuat sederhana' ); ?></p>
			<h1><?php echo wp_kses( ek_tr( 'Indonesia visas &amp; KITAS, <em>handled with clarity.</em>', 'Visa &amp; KITAS Indonesia, <em>diurus dengan jelas.</em>' ), array( 'em' => array() ) ); ?></h1>
			<p class="ek-lead"><?php ek_e( 'From entry visas to work, investor and family stay permits, RPTKA and company set-up - one expert team, official channels and step-by-step guidance. No jargon. No guaranteed-approval promises.', 'Dari visa masuk hingga KITAS kerja, investor, dan keluarga, RPTKA, serta pendirian usaha - satu tim ahli, kanal resmi, dan panduan langkah demi langkah. Tanpa istilah rumit. Tanpa janji palsu.' ); ?></p>
			<div class="ek-hero-cta">
				<a class="ek-btn ek-btn-primary" href="#finder"><?php ek_e( 'Find my visa', 'Cari visa saya' ); ?> <?php echo ek_icon( 'arrow', 18 ); // phpcs:ignore ?></a>
				<?php echo ek_cta_link( 'Talk to our team', 'Bicara dengan tim kami', 'ek-btn ek-btn-ghost' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
			<ul class="ek-hero-points">
				<li><?php echo ek_icon( 'check', 18 ); // phpcs:ignore ?> <?php ek_e( 'Official channels only', 'Hanya kanal resmi' ); ?></li>
				<li><?php echo ek_icon( 'check', 18 ); // phpcs:ignore ?> <?php ek_e( 'English & Bahasa Indonesia', 'Bahasa Inggris & Indonesia' ); ?></li>
				<li><?php echo ek_icon( 'check', 18 ); // phpcs:ignore ?> <?php ek_e( 'Transparent steps & timelines', 'Langkah & estimasi transparan' ); ?></li>
			</ul>
		</div>

		<div class="ek-hero-art" aria-hidden="true">
			<?php get_template_part( 'template-parts/hero-scene' ); ?>
			<div class="ek-pass">
				<div class="ek-pass-top"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-icon.png' ) ); ?>" width="34" height="34" alt=""><span>ITAS · <?php ek_e( 'Limited Stay Permit', 'Izin Tinggal Terbatas' ); ?></span></div>
				<div class="ek-pass-lines"><i></i><i></i><i></i></div>
				<div class="ek-pass-foot"><span>REPUBLIK INDONESIA</span><b>KITAS</b></div>
			</div>
			<div class="ek-chipcard ek-cc-1"><?php echo ek_icon( 'check', 18 ); // phpcs:ignore ?> <?php ek_e( 'Documents verified', 'Dokumen terverifikasi' ); ?></div>
			<div class="ek-chipcard ek-cc-2"><?php echo ek_icon( 'clock', 18 ); // phpcs:ignore ?> <?php ek_e( 'Status tracked daily', 'Status dipantau harian' ); ?></div>
		</div>
	</div>
	<div class="ek-wrap">
		<dl class="ek-stats">
			<div><dt><?php echo (int) $n_svc; ?></dt><dd><?php ek_e( 'services covered', 'layanan tercakup' ); ?></dd></div>
			<div><dt><?php echo (int) $n_cat; ?></dt><dd><?php ek_e( 'service categories', 'kategori layanan' ); ?></dd></div>
			<div><dt>2</dt><dd><?php ek_e( 'languages: EN · ID', 'bahasa: EN · ID' ); ?></dd></div>
			<div><dt>5</dt><dd><?php ek_e( 'clear steps, every case', 'langkah jelas, setiap kasus' ); ?></dd></div>
		</dl>
	</div>
</section>

<section class="ek-net" id="jaringan" data-three="<?php echo esc_url( get_theme_file_uri( 'assets/js/three.min.js' ) ); ?>">
	<canvas id="ek-net-3d" aria-hidden="true"></canvas>
	<div class="ek-wrap ek-net-in">
		<div class="ek-net-copy">
			<p class="ek-eyebrow"><?php ek_e( 'One-stop guidance', 'Pendampingan satu pintu' ); ?></p>
			<h2><?php ek_e( 'From one question to a permit that is done.', 'Dari satu pertanyaan, menjadi izin yang beres.' ); ?></h2>
			<p><?php ek_e( 'Every day foreigners and business owners come to us to arrange stay permits, visas and company set-up. We guide you from choosing the right permit to the day your documents are complete.', 'Setiap hari warga negara asing dan pelaku usaha datang kepada kami untuk mengurus izin tinggal, visa, dan legalitas usaha. Kami mendampingi dari memilih jenis izin hingga dokumen selesai.' ); ?></p>
			<ul>
				<li><?php ek_e( 'The right permit chosen for your situation', 'Jenis izin dipilihkan sesuai kebutuhan' ); ?></li>
				<li><?php ek_e( 'Requirements and timeline explained up front', 'Syarat dan estimasi waktu dijelaskan di awal' ); ?></li>
				<li><?php ek_e( 'Documents and process guided end to end', 'Dokumen dan prosesnya didampingi sampai tuntas' ); ?></li>
			</ul>
			<div class="ek-hero-cta">
				<a class="ek-btn ek-btn-primary" href="#finder"><?php ek_e( 'Find my visa', 'Cari visa saya' ); ?> <?php echo ek_icon( 'arrow', 18 ); // phpcs:ignore ?></a>
				<?php echo ek_cta_link( 'Free consultation', 'Konsultasi gratis', 'ek-btn ek-btn-ghost' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		</div>
		<div class="ek-net-stage" id="ek-net-stage" aria-hidden="true">
			<div class="ek-net-enso"><span class="ek-net-logo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-icon.png' ) ); ?>" alt="" width="64" height="64"><span>Easy<b>Kitas</b></span></span></div>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/home-search' ); ?>

<section class="ek-section ek-finder-sec" id="finder">
	<div class="ek-wrap">
		<div class="ek-sec-head center">
			<p class="ek-eyebrow"><?php ek_e( 'Visa finder', 'Pencari visa' ); ?></p>
			<h2><?php ek_e( 'Not sure which visa you need?', 'Belum tahu visa yang cocok?' ); ?></h2>
			<p><?php ek_e( 'Pick your reason for coming and see the permits that usually fit. We confirm the exact route for your nationality and situation.', 'Pilih tujuan Anda dan lihat izin yang umumnya sesuai. Kami pastikan jalur yang tepat untuk kewarganegaraan dan kondisi Anda.' ); ?></p>
		</div>
		<?php echo do_shortcode( '[ek_visa_finder]' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</div>
</section>

<section class="ek-section ek-alt">
	<div class="ek-wrap">
		<div class="ek-sec-head center">
			<p class="ek-eyebrow"><?php ek_e( 'Our services', 'Layanan kami' ); ?></p>
			<h2><?php ek_e( 'Everything under one roof', 'Semua dalam satu atap' ); ?></h2>
			<p><?php ek_e( 'Entry visas, stay permits, work authorization, reporting, business set-up and outbound visas.', 'Visa masuk, izin tinggal, izin kerja, pelaporan, legalitas usaha, dan visa luar negeri.' ); ?></p>
		</div>
		<div class="ek-grid ek-grid-4">
			<?php foreach ( ek_categories() as $c ) : ?>
				<a class="ek-card ek-cat" href="<?php echo esc_url( ek_cat_url( $c['id'] ) ); ?>">
					<span class="ek-ico-wrap"><?php echo ek_icon( $c['icon'], 26 ); // phpcs:ignore ?></span>
					<h3><?php echo esc_html( ek_cat_name( $c ) ); ?></h3>
					<p><?php echo esc_html( ek_cat_blurb( $c ) ); ?></p>
					<span class="ek-more"><?php echo esc_html( count( ek_services_in( $c['id'] ) ) ); ?> <?php ek_e( 'services', 'layanan' ); ?> <?php echo ek_icon( 'arrow', 16 ); // phpcs:ignore ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="ek-section">
	<div class="ek-wrap">
		<div class="ek-sec-head center">
			<p class="ek-eyebrow"><?php ek_e( 'Who we help', 'Siapa yang kami bantu' ); ?></p>
			<h2><?php ek_e( 'Whatever brings you to Indonesia', 'Apa pun tujuan Anda ke Indonesia' ); ?></h2>
		</div>
		<div class="ek-grid ek-grid-4">
			<?php
			$personas = array(
				array( 'photos/work.jpg', 'Professionals', 'Profesional', 'Taking a job with an Indonesian company? RPTKA, work KITAS and MERP, handled end to end.', 'Mulai bekerja di perusahaan Indonesia? RPTKA, KITAS kerja, dan MERP diurus tuntas.', 'work-kitas' ),
				array( 'photos/investor.jpg', 'Investors & founders', 'Investor & pendiri usaha', 'Set up a PT PMA, get your licences and an investor KITAS in the right order.', 'Dirikan PT PMA, urus perizinan, dan KITAS investor dengan urutan yang benar.', 'investor-kitas' ),
				array( 'photos/family.jpg', 'Families', 'Keluarga', 'Joining a spouse or family? Family KITAS, mixed marriage and child registration.', 'Bergabung dengan pasangan/keluarga? KITAS keluarga, perkawinan campur, dan pelaporan anak.', 'family-kitas' ),
				array( 'photos/retire.jpg', 'Retirees & long-stayers', 'Pensiunan & penetap jangka panjang', 'Retirement KITAS, Second Home Visa and long-stay options for 55+.', 'KITAS lansia, Second Home Visa, dan opsi tinggal jangka panjang untuk usia 55+.', 'retirement-kitas' ),
			);
			foreach ( $personas as $pr ) :
				?>
				<a class="ek-card ek-persona" href="<?php echo esc_url( ek_service_url( $pr[5] ) ); ?>">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/' . $pr[0] ) ); ?>" width="800" height="534" alt="<?php echo esc_attr( ek_tr( $pr[1], $pr[2] ) ); ?>" loading="lazy">
					<h3><?php echo esc_html( ek_tr( $pr[1], $pr[2] ) ); ?></h3>
					<p><?php echo esc_html( ek_tr( $pr[3], $pr[4] ) ); ?></p>
					<span class="ek-more"><?php ek_e( 'Learn more', 'Selengkapnya' ); ?> <?php echo ek_icon( 'arrow', 16 ); // phpcs:ignore ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="ek-section">
	<div class="ek-wrap">
		<div class="ek-sec-head">
			<p class="ek-eyebrow"><?php ek_e( 'Most requested', 'Paling dicari' ); ?></p>
			<h2><?php ek_e( 'Popular visas & permits', 'Visa & izin terpopuler' ); ?></h2>
		</div>
		<div class="ek-grid ek-grid-4">
			<?php foreach ( ek_popular_services( 8 ) as $s ) : ?>
				<a class="ek-card ek-svc" href="<?php echo esc_url( ek_service_url( $s['slug'] ) ); ?>">
					<?php if ( $s['tag'] ) : ?><span class="ek-badge"><?php echo esc_html( 'id' === ek_lang() ? $s['tag'] : $s['tag_en'] ); ?></span><?php endif; ?>
					<h3><?php echo esc_html( ek_sv( $s, 'name' ) ); ?></h3>
					<p><?php echo esc_html( ek_sv( $s, 'short' ) ); ?></p>
					<span class="ek-more"><?php ek_e( 'Requirements & process', 'Syarat & proses' ); ?> <?php echo ek_icon( 'arrow', 16 ); // phpcs:ignore ?></span>
				</a>
			<?php endforeach; ?>
		</div>
		<p class="center"><a class="ek-btn ek-btn-outline" href="<?php echo esc_url( ek_services_url() ); ?>"><?php ek_e( 'Browse all services', 'Lihat semua layanan' ); ?></a></p>
	</div>
</section>

<section class="ek-section ek-dark">
	<div class="ek-wrap">
		<div class="ek-sec-head center">
			<p class="ek-eyebrow"><?php ek_e( 'How we work', 'Cara kerja kami' ); ?></p>
			<h2><?php ek_e( 'Five steps. One clear flow.', 'Lima langkah. Satu alur yang jelas.' ); ?></h2>
		</div>
		<ol class="ek-steps">
			<?php
			$steps = ek_service( 'work-kitas' );
			$steps = $steps ? ek_sv( $steps, 'steps' ) : array();
			foreach ( (array) $steps as $i => $st ) :
				?>
				<li><span class="ek-step-n"><?php echo (int) ( $i + 1 ); ?></span><h3><?php echo esc_html( $st[0] ); ?></h3><p><?php echo esc_html( $st[1] ); ?></p></li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="ek-section">
	<div class="ek-wrap">
		<div class="ek-sec-head center">
			<p class="ek-eyebrow"><?php ek_e( 'Why EasyKitas', 'Mengapa EasyKitas' ); ?></p>
			<h2><?php ek_e( 'Less paperwork. More Indonesia.', 'Lebih sedikit berkas. Lebih banyak Indonesia.' ); ?></h2>
		</div>
		<div class="ek-grid ek-grid-3">
			<?php
			$why = array(
				array( 'shield', 'Honest, no-hype advice', 'Saran jujur, tanpa hype', 'We tell you what is possible - and what is not. No guaranteed-approval promises, no hidden steps.', 'Kami jelaskan apa yang mungkin dan tidak. Tanpa janji persetujuan palsu, tanpa langkah tersembunyi.' ),
				array( 'doc', 'Document check before filing', 'Cek dokumen sebelum diajukan', 'Every document is reviewed for completeness, validity and consistency to avoid rejections and re-submissions.', 'Setiap dokumen diperiksa kelengkapan, masa berlaku, dan konsistensinya agar tidak ditolak atau diminta ulang.' ),
				array( 'globe', 'Bilingual support', 'Dukungan dua bahasa', 'Clear communication in English and Bahasa Indonesia, for individuals and for companies.', 'Komunikasi jelas dalam bahasa Inggris dan Indonesia, untuk individu maupun perusahaan.' ),
				array( 'briefcase', 'End-to-end under one roof', 'Dari awal sampai akhir', 'Visa, KITAS, RPTKA, MERP, reporting and company set-up handled in one coordinated flow.', 'Visa, KITAS, RPTKA, MERP, pelaporan, dan pendirian usaha ditangani dalam satu alur terkoordinasi.' ),
				array( 'clock', 'Tracked and transparent', 'Terpantau & transparan', 'You always know where your file is and what comes next, with realistic timelines.', 'Anda selalu tahu posisi berkas dan langkah berikutnya, dengan estimasi waktu yang realistis.' ),
				array( 'users', 'Individuals & companies', 'Individu & perusahaan', 'Expats, families, investors and HR teams - one point of contact for everyone.', 'Ekspatriat, keluarga, investor, dan tim HR - satu pintu kontak untuk semua.' ),
			);
			foreach ( $why as $w ) :
				?>
				<div class="ek-card ek-why">
					<span class="ek-ico-wrap"><?php echo ek_icon( $w[0], 26 ); // phpcs:ignore ?></span>
					<h3><?php echo esc_html( ek_tr( $w[1], $w[2] ) ); ?></h3>
					<p><?php echo esc_html( ek_tr( $w[3], $w[4] ) ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php if ( function_exists( 'ek_au_latest' ) && ek_au_latest( 1 ) ) : ?>
<section class="ek-section ek-alt">
	<div class="ek-wrap ek-news-wrap">
		<div class="ek-sec-head">
			<p class="ek-eyebrow"><?php ek_e( 'Stay informed', 'Tetap terinformasi' ); ?></p>
			<h2><?php ek_e( 'Latest Indonesian immigration news', 'Kabar imigrasi Indonesia terbaru' ); ?></h2>
			<p><?php ek_e( 'Updated automatically from public news sources. Always verify rules with the Directorate General of Immigration.', 'Diperbarui otomatis dari sumber berita publik. Selalu verifikasi aturan ke Ditjen Imigrasi.' ); ?></p>
		</div>
		<?php echo do_shortcode( '[ek_latest_updates count="6"]' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</div>
</section>
<?php endif; ?>

<section class="ek-section">
	<div class="ek-wrap ek-narrow">
		<div class="ek-sec-head center">
			<p class="ek-eyebrow">FAQ</p>
			<h2><?php ek_e( 'Questions we hear every week', 'Pertanyaan yang sering kami terima' ); ?></h2>
		</div>
		<?php
		$home_faqs = array();
		foreach ( array( 'work-kitas', 'visa-on-arrival', 'rptka-work-permit', 'pt-pma-company-setup' ) as $sl ) {
			$s = ek_service( $sl );
			if ( $s ) {
				foreach ( array_slice( (array) ek_sv( $s, 'faqs' ), 0, 2 ) as $f ) {
					$home_faqs[] = $f;
				}
			}
		}
		ek_faq_items( $home_faqs );
		?>
		<p class="center"><a class="ek-btn ek-btn-outline" href="<?php echo esc_url( ek_page_url( 'faq' ) ); ?>"><?php ek_e( 'See all FAQs', 'Lihat semua FAQ' ); ?></a></p>
	</div>
</section>

<section class="ek-cta-band" id="contact-form">
	<div class="ek-wrap ek-cta-in">
		<div>
			<p class="ek-eyebrow light"><?php ek_e( 'Free consultation', 'Konsultasi gratis' ); ?></p>
			<h2><?php ek_e( 'Tell us your plans. We will map the route.', 'Ceritakan rencana Anda. Kami petakan jalurnya.' ); ?></h2>
			<p><?php ek_e( 'Share where you are from, why you are coming and for how long. We reply within one business day with the right permit, documents and a realistic timeline.', 'Beri tahu asal Anda, tujuan, dan lama tinggal. Kami balas dalam 1 hari kerja dengan izin yang tepat, dokumen, dan estimasi waktu realistis.' ); ?></p>
		</div>
		<div class="ek-formbox"><?php echo ek_lead_form_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	</div>
</section>

<?php
get_footer();
