<?php
/**
 * Form lead (AJAX) → disimpan sebagai CPT ek_lead + email + link WhatsApp.
 * Anti-spam: honeypot, token waktu (HMAC), rate-limit per IP.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ek_lead_token() {
	$t = time();
	return $t . '.' . hash_hmac( 'sha256', (string) $t, wp_salt( 'nonce' ) );
}

function ek_lead_token_ok( $tok ) {
	$parts = explode( '.', (string) $tok );
	if ( 2 !== count( $parts ) || ! ctype_digit( $parts[0] ) ) {
		return false;
	}
	if ( ! hash_equals( hash_hmac( 'sha256', $parts[0], wp_salt( 'nonce' ) ), $parts[1] ) ) {
		return false;
	}
	$age = time() - (int) $parts[0];
	return $age >= 3 && $age <= 3 * DAY_IN_SECONDS;
}

function ek_client_ip() {
	return isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
}

function ek_lead_submit() {
	$post = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification -- diganti token HMAC + honeypot.
	$lang = ( isset( $post['lang'] ) && 'id' === $post['lang'] ) ? 'id' : 'en';
	$msg  = function ( $en, $id ) use ( $lang ) {
		return 'id' === $lang ? $id : $en;
	};

	if ( ! empty( $post['website'] ) || ! ek_lead_token_ok( isset( $post['tok'] ) ? $post['tok'] : '' ) ) {
		wp_send_json_error( array( 'msg' => $msg( 'Could not send. Please reload the page and try again.', 'Gagal mengirim. Muat ulang halaman dan coba lagi.' ) ), 400 );
	}

	$ip  = ek_client_ip();
	$key = 'ek_rl_' . md5( $ip );
	$cnt = (int) get_transient( $key );
	if ( $cnt >= 5 ) {
		wp_send_json_error( array( 'msg' => $msg( 'Too many requests. Please try again later or WhatsApp us.', 'Terlalu banyak permintaan. Coba lagi nanti atau hubungi WhatsApp kami.' ) ), 429 );
	}

	$name  = sanitize_text_field( isset( $post['name'] ) ? $post['name'] : '' );
	$email = sanitize_email( isset( $post['email'] ) ? $post['email'] : '' );
	$wa    = preg_replace( '/[^0-9+]/', '', isset( $post['whatsapp'] ) ? $post['whatsapp'] : '' );
	$nat   = sanitize_text_field( isset( $post['nationality'] ) ? $post['nationality'] : '' );
	$svc   = sanitize_text_field( isset( $post['service'] ) ? $post['service'] : '' );
	$note  = sanitize_textarea_field( isset( $post['message'] ) ? $post['message'] : '' );
	$page  = esc_url_raw( isset( $post['page'] ) ? $post['page'] : '' );

	if ( strlen( $name ) < 2 || ! is_email( $email ) ) {
		wp_send_json_error( array( 'msg' => $msg( 'Please enter your name and a valid email.', 'Isi nama dan email yang valid.' ) ), 422 );
	}
	set_transient( $key, $cnt + 1, HOUR_IN_SECONDS );

	$svc_name = $svc;
	$s        = $svc ? ek_service( $svc ) : null;
	if ( $s ) {
		$svc_name = $s['en']['name'];
	}

	$id = wp_insert_post(
		array(
			'post_type'   => 'ek_lead',
			'post_status' => 'private',
			'post_title'  => $name . ( $svc_name ? ' - ' . $svc_name : '' ),
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		foreach ( array( 'email' => $email, 'whatsapp' => $wa, 'nationality' => $nat, 'service' => $svc_name, 'message' => $note, 'lang' => $lang, 'page' => $page, 'ip' => $ip ) as $k => $v ) {
			update_post_meta( $id, '_ek_' . $k, $v );
		}
	}

	$to = ek_opt( 'email', get_option( 'admin_email' ) );
	$body = "New EasyKitas enquiry\n\nName: $name\nEmail: $email\nWhatsApp: $wa\nNationality: $nat\nService: $svc_name\nLanguage: $lang\nPage: $page\n\nMessage:\n$note\n";
	// Email tidak boleh mematikan form: lead sudah tersimpan. Hasil/penyebab gagal dicatat di lead.
	$mail_err = '';
	$capture  = function ( $err ) use ( &$mail_err ) {
		$mail_err = is_wp_error( $err ) ? $err->get_error_message() : 'unknown';
	};
	add_action( 'wp_mail_failed', $capture );
	$sent = false;
	try {
		$reply = $name ? preg_replace( '/[^\p{L}\p{N} .\-]+/u', '', $name ) : '';
		$sent  = wp_mail( $to, '[EasyKitas] New enquiry: ' . $name, $body, array( 'Reply-To: ' . trim( $reply . ' <' . $email . '>' ) ) );
	} catch ( \Throwable $e ) {
		$mail_err = get_class( $e ) . ': ' . $e->getMessage() . ' @' . basename( $e->getFile() ) . ':' . $e->getLine();
	}
	remove_action( 'wp_mail_failed', $capture );
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_ek_mail', $sent ? 'sent to ' . $to : 'NOT SENT to ' . $to . ( $mail_err ? ' - ' . $mail_err : '' ) );
	}

	$wa_text = $msg( "Hello EasyKitas, I'm $name. I'd like to ask about: ", "Halo EasyKitas, saya $name. Saya ingin bertanya tentang: " ) . ( $svc_name ? $svc_name : $msg( 'visa / KITAS', 'visa / KITAS' ) );

	wp_send_json_success(
		array(
			'msg' => $msg( 'Thank you! We received your enquiry and will reply shortly.', 'Terima kasih! Pesan Anda sudah kami terima dan akan segera kami balas.' ),
			'wa'  => ek_wa_url( $wa_text ),
		)
	);
}
add_action( 'wp_ajax_nopriv_ek_lead', 'ek_lead_submit' );
add_action( 'wp_ajax_ek_lead', 'ek_lead_submit' );

/** HTML form lead (dipakai tema & shortcode). */
function ek_lead_form_html( $service_slug = '' ) {
	ob_start();
	$id = 'ekf-' . wp_rand( 100, 999999 );
	?>
	<form class="ek-form" id="<?php echo esc_attr( $id ); ?>" method="post" novalidate data-ajax="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
		<input type="hidden" name="action" value="ek_lead">
		<input type="hidden" name="tok" value="<?php echo esc_attr( ek_lead_token() ); ?>">
		<input type="hidden" name="lang" value="<?php echo esc_attr( ek_lang() ); ?>">
		<input type="hidden" name="page" value="">
		<div class="ek-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
		<div class="ek-row">
			<label><span><?php ek_e( 'Full name', 'Nama lengkap' ); ?> *</span><input type="text" name="name" required autocomplete="name"></label>
			<label><span>Email *</span><input type="email" name="email" required autocomplete="email"></label>
		</div>
		<div class="ek-row">
			<label><span>WhatsApp</span><input type="tel" name="whatsapp" placeholder="+62 / +1 ..." autocomplete="tel"></label>
			<label><span><?php ek_e( 'Nationality', 'Kewarganegaraan' ); ?></span><input type="text" name="nationality"></label>
		</div>
		<label><span><?php ek_e( 'Service you need', 'Layanan yang dibutuhkan' ); ?></span>
			<select name="service">
				<option value=""><?php ek_e( 'Not sure yet - help me choose', 'Belum tahu - bantu saya memilih' ); ?></option>
				<?php foreach ( ek_categories() as $c ) : ?>
					<optgroup label="<?php echo esc_attr( 'id' === ek_lang() ? $c['name_id'] : $c['name_en'] ); ?>">
						<?php foreach ( ek_services_in( $c['id'] ) as $s ) : ?>
							<option value="<?php echo esc_attr( $s['slug'] ); ?>" <?php selected( $service_slug, $s['slug'] ); ?>><?php echo esc_html( ek_sv( $s, 'name' ) ); ?></option>
						<?php endforeach; ?>
					</optgroup>
				<?php endforeach; ?>
			</select>
		</label>
		<label><span><?php ek_e( 'Tell us about your plans', 'Ceritakan rencana Anda' ); ?></span><textarea name="message" rows="4"></textarea></label>
		<button type="submit" class="ek-btn ek-btn-primary"><?php ek_e( 'Get my free consultation', 'Konsultasi gratis' ); ?></button>
		<p class="ek-form-msg" role="status" aria-live="polite"></p>
		<p class="ek-fine"><?php ek_e( 'We reply within one business day. No obligation. Your details stay private.', 'Kami membalas dalam 1 hari kerja. Tanpa kewajiban. Data Anda terjaga.' ); ?></p>
	</form>
	<?php
	return ob_get_clean();
}
