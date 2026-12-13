<?php
/** Header: topbar + sticky nav + mega menu Layanan + saklar bahasa. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="ek-skip" href="#main"><?php ek_e( 'Skip to content', 'Lewati ke konten' ); ?></a>

<div class="ek-topbar">
	<div class="ek-wrap ek-topbar-in">
		<p class="ek-tagline"><?php ek_e( 'You bring the plans. We navigate the visa & KITAS paperwork.', 'Anda punya rencana. Kami urus visa & KITAS-nya.' ); ?></p>
		<div class="ek-topbar-r">
			<?php if ( ek_opt( 'whatsapp' ) ) : ?>
				<a href="<?php echo esc_url( ek_wa_url() ); ?>" target="_blank" rel="noopener"><?php echo ek_icon( 'whatsapp', 15 ); // phpcs:ignore ?> <?php echo esc_html( ek_phone_fmt( ek_opt( 'whatsapp' ) ) ); ?></a>
				<?php if ( ek_opt( 'whatsapp2' ) ) : ?><a href="<?php echo esc_url( ek_wa_url( '', 'whatsapp2' ) ); ?>" target="_blank" rel="noopener"><?php echo ek_icon( 'whatsapp', 15 ); // phpcs:ignore ?> <?php echo esc_html( ek_phone_fmt( ek_opt( 'whatsapp2' ) ) ); ?></a><?php endif; ?>
			<?php endif; ?>
			<?php if ( ek_opt( 'email' ) ) : ?>
				<a href="mailto:<?php echo esc_attr( ek_opt( 'email' ) ); ?>"><?php echo ek_icon( 'mail', 15 ); // phpcs:ignore ?> <?php echo esc_html( ek_opt( 'email' ) ); ?></a>
			<?php endif; ?>
			<?php echo ek_lang_switcher(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</div>
</div>

<header class="ek-header" id="top">
	<div class="ek-wrap ek-header-in">
		<a class="ek-logo" href="<?php echo esc_url( ek_home_url() ); ?>" aria-label="EasyKitas - <?php ek_e( 'Home', 'Beranda' ); ?>">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-icon.png' ) ); ?>" width="38" height="38" alt="">
			<span class="ek-logo-t">Easy<b>Kitas</b></span>
		</a>

		<button class="ek-burger" type="button" aria-expanded="false" aria-controls="ek-nav" aria-label="Menu"><?php echo ek_icon( 'menu', 24 ); // phpcs:ignore ?></button>

		<nav class="ek-nav" id="ek-nav" aria-label="<?php esc_attr_e( 'Primary', 'easykitas' ); ?>">
			<ul>
				<?php foreach ( ek_primary_nav() as $i => $n ) : ?>
					<li class="<?php echo 0 === $i ? 'has-mega' : ''; ?>">
						<a href="<?php echo esc_url( $n[1] ); ?>"<?php echo 0 === $i ? ' aria-haspopup="true"' : ''; ?>><?php echo esc_html( $n[0] ); ?><?php echo 0 === $i ? ek_icon( 'plus', 12 ) : ''; // phpcs:ignore ?></a>
						<?php if ( 0 === $i ) : ?>
							<div class="ek-mega" role="region" aria-label="<?php esc_attr_e( 'Services', 'easykitas' ); ?>">
								<div class="ek-mega-grid">
									<?php foreach ( ek_categories() as $c ) : ?>
										<div class="ek-mega-col">
											<a class="ek-mega-h" href="<?php echo esc_url( ek_cat_url( $c['id'] ) ); ?>"><?php echo ek_icon( $c['icon'], 18 ); // phpcs:ignore ?> <?php echo esc_html( ek_cat_name( $c ) ); ?></a>
											<ul>
												<?php foreach ( array_slice( ek_services_in( $c['id'] ), 0, 5 ) as $s ) : ?>
													<li><a href="<?php echo esc_url( ek_service_url( $s['slug'] ) ); ?>"><?php echo esc_html( ek_sv( $s, 'name' ) ); ?></a></li>
												<?php endforeach; ?>
											</ul>
										</div>
									<?php endforeach; ?>
								</div>
								<a class="ek-mega-all" href="<?php echo esc_url( ek_services_url() ); ?>"><?php ek_e( 'View all services', 'Lihat semua layanan' ); ?> <?php echo ek_icon( 'arrow', 16 ); // phpcs:ignore ?></a>
							</div>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
			<div class="ek-nav-cta">
				<?php echo ek_cta_link( 'Free consultation', 'Konsultasi gratis', 'ek-btn ek-btn-primary ek-btn-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		</nav>
	</div>
</header>

<main id="main">
