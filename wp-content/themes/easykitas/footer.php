<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>

<footer class="ek-footer">
	<div class="ek-wrap ek-footer-grid">
		<div class="ek-footer-brand">
			<a class="ek-logo ek-logo-light" href="<?php echo esc_url( ek_home_url() ); ?>">
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-icon.png' ) ); ?>" width="40" height="40" alt="" loading="lazy">
				<span class="ek-logo-t">Easy<b>Kitas</b></span>
			</a>
			<p><?php ek_e( 'Indonesian visa, KITAS/KITAP, RPTKA and company set-up - explained clearly and handled through official channels.', 'Visa, KITAS/KITAP, RPTKA, dan pendirian usaha di Indonesia - dijelaskan jelas dan diurus lewat kanal resmi.' ); ?></p>
			<ul class="ek-contact-mini">
				<?php if ( ek_opt( 'whatsapp' ) ) : ?><li><?php echo ek_icon( 'whatsapp', 16 ); // phpcs:ignore ?> <a href="<?php echo esc_url( ek_wa_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( ek_phone_fmt( ek_opt( 'whatsapp' ) ) ); ?></a></li><?php endif; ?>
				<?php if ( ek_opt( 'whatsapp2' ) ) : ?><li><?php echo ek_icon( 'whatsapp', 16 ); // phpcs:ignore ?> <a href="<?php echo esc_url( ek_wa_url( '', 'whatsapp2' ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( ek_phone_fmt( ek_opt( 'whatsapp2' ) ) ); ?></a></li><?php endif; ?>
				<?php if ( ek_opt( 'email' ) ) : ?><li><?php echo ek_icon( 'mail', 16 ); // phpcs:ignore ?> <a href="mailto:<?php echo esc_attr( ek_opt( 'email' ) ); ?>"><?php echo esc_html( ek_opt( 'email' ) ); ?></a></li><?php endif; ?>
				<?php if ( ek_opt( 'address' ) ) : ?><li><?php echo ek_icon( 'pin', 16 ); // phpcs:ignore ?> <?php echo esc_html( ek_opt( 'address' ) . ', ' . ek_opt( 'city' ) . ', ' . ek_opt( 'region' ) . ' ' . ek_opt( 'postal' ) ); ?></li><?php endif; ?>
				<?php if ( ek_opt( 'address2' ) ) : ?><li><?php echo ek_icon( 'pin', 16 ); // phpcs:ignore ?> <?php echo esc_html( ek_opt( 'address2' ) . ', ' . ek_opt( 'city2' ) . ', ' . ek_opt( 'region2' ) . ' ' . ek_opt( 'postal2' ) ); ?></li><?php endif; ?>
			</ul>
		</div>

		<?php
		$cols = array( 'izin-tinggal', 'visa', 'tka' );
		foreach ( $cols as $cid ) :
			$c = ek_category( $cid );
			if ( ! $c ) {
				continue;
			}
			?>
			<nav class="ek-footer-col" aria-label="<?php echo esc_attr( ek_cat_name( $c ) ); ?>">
				<h2><a href="<?php echo esc_url( ek_cat_url( $cid ) ); ?>"><?php echo esc_html( ek_cat_name( $c ) ); ?></a></h2>
				<ul>
					<?php foreach ( array_slice( ek_services_in( $cid ), 0, 7 ) as $s ) : ?>
						<li><a href="<?php echo esc_url( ek_service_url( $s['slug'] ) ); ?>"><?php echo esc_html( ek_sv( $s, 'name' ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endforeach; ?>

		<nav class="ek-footer-col" aria-label="<?php esc_attr_e( 'Company', 'easykitas' ); ?>">
			<h2><?php ek_e( 'Company', 'Perusahaan' ); ?></h2>
			<ul>
				<li><a href="<?php echo esc_url( ek_services_url() ); ?>"><?php ek_e( 'All services', 'Semua layanan' ); ?></a></li>
				<li><a href="<?php echo esc_url( ek_page_url( 'how-it-works' ) ); ?>"><?php ek_e( 'How it works', 'Cara kerja' ); ?></a></li>
				<?php if ( ek_show_prices() ) : ?>
				<li><a href="<?php echo esc_url( ek_page_url( 'price-list' ) ); ?>"><?php ek_e( 'Price list', 'Daftar harga' ); ?></a></li>
				<li><a href="<?php echo esc_url( ek_page_url( 'cost-calculator' ) ); ?>"><?php ek_e( 'Cost calculator', 'Kalkulator biaya' ); ?></a></li>
				<?php endif; ?>
				<li><a href="<?php echo esc_url( ek_page_url( 'about' ) ); ?>"><?php ek_e( 'About us', 'Tentang kami' ); ?></a></li>
				<li><a href="<?php echo esc_url( ek_page_url( 'faq' ) ); ?>">FAQ</a></li>
				<li><a href="<?php echo esc_url( get_permalink( (int) get_option( 'page_for_posts' ) ) ); ?>"><?php ek_e( 'Insights', 'Wawasan' ); ?></a></li>
				<li><a href="<?php echo esc_url( ek_page_url( 'contact' ) ); ?>"><?php ek_e( 'Contact', 'Kontak' ); ?></a></li>
				<li><a href="<?php echo esc_url( ek_page_url( 'privacy-policy' ) ); ?>"><?php ek_e( 'Privacy', 'Privasi' ); ?></a></li>
				<li><a href="<?php echo esc_url( ek_page_url( 'terms' ) ); ?>"><?php ek_e( 'Terms', 'Syarat' ); ?></a></li>
			</ul>
		</nav>
	</div>

	<div class="ek-wrap ek-footer-legal">
		<p><?php ek_e( 'EasyKitas is a private service provider, not a government agency. We do not guarantee approvals - decisions rest with the Indonesian authorities. Information is general and may change; always confirm current rules at imigrasi.go.id.', 'EasyKitas adalah penyedia jasa swasta, bukan instansi pemerintah. Kami tidak menjamin persetujuan - keputusan ada pada otoritas Indonesia. Informasi bersifat umum dan dapat berubah; selalu konfirmasi aturan terbaru di imigrasi.go.id.' ); ?></p>
		<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> EasyKitas. <?php ek_e( 'All rights reserved.', 'Hak cipta dilindungi.' ); ?></p>
	</div>
</footer>

<?php if ( ek_opt( 'whatsapp' ) ) : ?>
	<a class="ek-wa-float" href="<?php echo esc_url( ek_wa_url() ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo ek_icon( 'whatsapp', 28 ); // phpcs:ignore ?></a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
