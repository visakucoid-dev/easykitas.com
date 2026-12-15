<?php
/** Tentang. Isi berupa prinsip & pendekatan - tinjau dan sesuaikan dengan profil perusahaan. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="ek-page-hero">
	<div class="ek-wrap">
		<nav class="ek-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( ek_home_url() ); ?>"><?php ek_e( 'Home', 'Beranda' ); ?></a><span>/</span><span aria-current="page"><?php ek_e( 'About', 'Tentang' ); ?></span></nav>
		<h1><?php ek_e( 'Your trusted partner for Indonesian immigration', 'Mitra tepercaya untuk keimigrasian Indonesia' ); ?></h1>
		<p class="ek-lead"><?php ek_e( 'Planning to visit, work, invest or live in Indonesia? EasyKitas helps you understand the requirements and navigate the process with clear information and practical support.', 'Berencana berkunjung, bekerja, berinvestasi, atau menetap di Indonesia? EasyKitas membantu Anda memahami persyaratan dan menjalani prosesnya dengan informasi jelas dan dukungan praktis.' ); ?></p>
	</div>
</section>
<section class="ek-section">
	<div class="ek-wrap ek-narrow ek-prose">
		<h2><?php ek_e( 'Less paperwork. More Indonesia.', 'Lebih sedikit berkas. Lebih banyak Indonesia.' ); ?></h2>
		<p><?php ek_e( 'Immigration procedures involve details, requirements and decisions that matter. We help you understand them, prepare the necessary documents and approach each application with greater clarity - so you can focus on what brought you here.', 'Prosedur keimigrasian penuh detail, persyaratan, dan keputusan penting. Kami membantu Anda memahaminya, menyiapkan dokumen, dan menjalani setiap permohonan dengan lebih jelas - agar Anda bisa fokus pada tujuan Anda ke Indonesia.' ); ?></p>
		<h2><?php ek_e( 'How we work', 'Prinsip kerja kami' ); ?></h2>
		<ul class="ek-check">
			<li><?php echo ek_icon( 'check', 18 ); // phpcs:ignore ?> <span><?php ek_e( 'Official channels only: e-Visa, Immigration offices and the Ministry of Manpower systems.', 'Hanya kanal resmi: e-Visa, kantor Imigrasi, dan sistem Kementerian Ketenagakerjaan.' ); ?></span></li>
			<li><?php echo ek_icon( 'check', 18 ); // phpcs:ignore ?> <span><?php ek_e( 'No jargon, no hidden steps, no guaranteed-approval promises.', 'Tanpa jargon, tanpa langkah tersembunyi, tanpa janji persetujuan.' ); ?></span></li>
			<li><?php echo ek_icon( 'check', 18 ); // phpcs:ignore ?> <span><?php ek_e( 'Every document reviewed before filing; every fee explained before you pay.', 'Setiap dokumen diperiksa sebelum diajukan; setiap biaya dijelaskan sebelum Anda membayar.' ); ?></span></li>
			<li><?php echo ek_icon( 'check', 18 ); // phpcs:ignore ?> <span><?php ek_e( 'Your data stays private and is shared only with the authorities that need it.', 'Data Anda terjaga dan hanya dibagikan ke instansi yang memerlukan.' ); ?></span></li>
		</ul>
		<figure class="ek-figure"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/photos/about.jpg' ) ); ?>" width="1400" height="788" alt="<?php echo esc_attr( ek_tr( 'Colleagues discussing a visa application over a table', 'Rekan kerja berdiskusi tentang permohonan visa di meja rapat' ) ); ?>" loading="lazy"></figure>
		<h2><?php ek_e( 'Who we help', 'Siapa yang kami bantu' ); ?></h2>
		<p><?php ek_e( 'Business travellers, professionals taking up a job, investors, remote workers, retirees, students and families - plus companies that employ foreign staff and need RPTKA, KITAS and compliance handled correctly.', 'Pebisnis, profesional yang bekerja, investor, pekerja remote, pensiunan, pelajar, dan keluarga - serta perusahaan yang mempekerjakan tenaga kerja asing dan membutuhkan RPTKA, KITAS, dan kepatuhan yang benar.' ); ?></p>
		<?php if ( ek_opt( 'address' ) || ek_opt( 'address2' ) ) : ?>
		<h2><?php ek_e( 'Our offices', 'Kantor kami' ); ?></h2>
		<?php foreach ( array( array( 'Semarang', '' ), array( 'Jakarta', '2' ) ) as $ek_of ) : $ek_s = $ek_of[1]; if ( ! ek_opt( 'address' . $ek_s ) ) { continue; } ?>
		<p><strong><?php echo esc_html( $ek_of[0] ); ?></strong><br><?php echo esc_html( trim( ek_opt( 'address' . $ek_s ) . ', ' . ek_opt( 'city' . $ek_s ) . ', ' . ek_opt( 'region' . $ek_s ) . ' ' . ek_opt( 'postal' . $ek_s ) ) ); ?><?php if ( ek_opt( 'maps_url' . $ek_s ) ) : ?><br><a href="<?php echo esc_url( ek_opt( 'maps_url' . $ek_s ) ); ?>" target="_blank" rel="noopener">Google Maps</a><?php endif; ?></p>
		<?php endforeach; ?>
		<?php endif; ?>
		<?php if ( ek_opt( 'whatsapp' ) ) : ?>
		<h2><?php ek_e( 'Call or message us', 'Hubungi kami' ); ?></h2>
		<p><strong>WhatsApp</strong>
		<?php foreach ( array( 'whatsapp', 'whatsapp2' ) as $ek_wk ) : if ( ! ek_opt( $ek_wk ) ) { continue; } ?>
		<br><a href="<?php echo esc_url( ek_wa_url( '', $ek_wk ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( ek_phone_fmt( ek_opt( $ek_wk ) ) ); ?></a>
		<?php endforeach; ?></p>
		<?php endif; ?>
		<p class="center"><?php echo ek_cta_link( 'Talk to our team', 'Bicara dengan tim kami' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
	</div>
</section>
