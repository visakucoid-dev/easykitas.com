<?php
/** Kontak. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="ek-page-hero">
	<div class="ek-wrap">
		<nav class="ek-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( ek_home_url() ); ?>"><?php ek_e( 'Home', 'Beranda' ); ?></a><span>/</span><span aria-current="page"><?php ek_e( 'Contact', 'Kontak' ); ?></span></nav>
		<h1><?php ek_e( 'Talk to our team', 'Bicara dengan tim kami' ); ?></h1>
		<p class="ek-lead"><?php ek_e( 'Tell us your plans and get a free consultation on the right Indonesian visa or KITAS. We reply within one business day.', 'Ceritakan rencana Anda dan dapatkan konsultasi gratis untuk visa atau KITAS yang tepat. Kami balas dalam 1 hari kerja.' ); ?></p>
	</div>
</section>
<section class="ek-section">
	<div class="ek-wrap ek-contact-grid">
		<div class="ek-formbox"><?php echo ek_lead_form_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		<div class="ek-contact-info">
			<h2><?php ek_e( 'Reach us directly', 'Hubungi langsung' ); ?></h2>
			<ul class="ek-contact-list">
				<?php if ( ek_opt( 'whatsapp' ) ) : ?><li><?php echo ek_icon( 'whatsapp', 22 ); // phpcs:ignore ?><div><strong>WhatsApp</strong><a href="<?php echo esc_url( ek_wa_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( ek_phone_fmt( ek_opt( 'whatsapp' ) ) ); ?></a><?php if ( ek_opt( 'whatsapp2' ) ) : ?><br><a href="<?php echo esc_url( ek_wa_url( '', 'whatsapp2' ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( ek_phone_fmt( ek_opt( 'whatsapp2' ) ) ); ?></a><?php endif; ?></div></li><?php endif; ?>
				<?php if ( ek_opt( 'email' ) ) : ?><li><?php echo ek_icon( 'mail', 22 ); // phpcs:ignore ?><div><strong>Email</strong><a href="mailto:<?php echo esc_attr( ek_opt( 'email' ) ); ?>"><?php echo esc_html( ek_opt( 'email' ) ); ?></a></div></li><?php endif; ?>
				<?php if ( ek_opt( 'phone' ) ) : ?><li><?php echo ek_icon( 'phone', 22 ); // phpcs:ignore ?><div><strong><?php ek_e( 'Phone', 'Telepon' ); ?></strong><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', ek_opt( 'phone' ) ) ); ?>"><?php echo esc_html( ek_opt( 'phone' ) ); ?></a></div></li><?php endif; ?>
				<?php if ( ek_opt( 'address' ) ) : ?><li><?php echo ek_icon( 'pin', 22 ); // phpcs:ignore ?><div><strong><?php ek_e( 'Office - Semarang', 'Kantor Semarang' ); ?></strong><span><?php echo esc_html( ek_opt( 'address' ) . ', ' . ek_opt( 'city' ) . ', ' . ek_opt( 'region' ) . ' ' . ek_opt( 'postal' ) ); ?></span><?php if ( ek_opt( 'maps_url' ) ) : ?> <a href="<?php echo esc_url( ek_opt( 'maps_url' ) ); ?>" target="_blank" rel="noopener">Google Maps</a><?php endif; ?></div></li><?php endif; ?>
				<?php if ( ek_opt( 'address2' ) ) : ?><li><?php echo ek_icon( 'pin', 22 ); // phpcs:ignore ?><div><strong><?php ek_e( 'Office - Jakarta', 'Kantor Jakarta' ); ?></strong><span><?php echo esc_html( ek_opt( 'address2' ) . ', ' . ek_opt( 'city2' ) . ', ' . ek_opt( 'region2' ) . ' ' . ek_opt( 'postal2' ) ); ?></span><?php if ( ek_opt( 'maps_url2' ) ) : ?> <a href="<?php echo esc_url( ek_opt( 'maps_url2' ) ); ?>" target="_blank" rel="noopener">Google Maps</a><?php endif; ?></div></li><?php endif; ?>
				<li><?php echo ek_icon( 'clock', 22 ); // phpcs:ignore ?><div><strong><?php ek_e( 'Hours', 'Jam layanan' ); ?></strong><span><?php echo esc_html( ek_opt( 'hours' ) ); ?></span></div></li>
			</ul>
			<?php if ( ! ek_opt( 'whatsapp' ) && ! ek_opt( 'email' ) && current_user_can( 'manage_options' ) ) : ?>
				<p class="ek-fine"><strong>Admin:</strong> isi kontak di <a href="<?php echo esc_url( admin_url( 'options-general.php?page=easykitas' ) ); ?>">Settings &rarr; EasyKitas</a>.</p>
			<?php endif; ?>
		</div>
	</div>
</section>
