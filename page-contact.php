<?php
/**
 * Template Name: צור קשר
 */
get_header();
?>
<main class="inner-page contact-page">
	<section class="contact-stage">
		<div class="contact-stage__intro">
			<p class="inner-kicker"><?php echo esc_html( hallel_t( 'צור קשר', 'Contact Us' ) ); ?></p>
			<h1><?php echo esc_html( hallel_t( 'יש לכם משהו', 'Have something' ) ); ?><br><span><?php echo esc_html( hallel_t( 'שאתם רוצים לספר?', 'you want to tell us?' ) ); ?></span></h1>
			<p><?php echo esc_html( hallel_t( 'כתבו לנו. לא צריך ניסוח מושלם ולא צריך להגיע עם הכול סגור. מספיק להתחיל משיחה.', 'Write to us. You don\'t need perfect wording or to have it all figured out. Let\'s start with a conversation.' ) ); ?></p>
			<div class="contact-stage__note"><p><?php echo esc_html( hallel_t( 'אנחנו קוראים כל פנייה וחוזרים בהקדם.', 'We read every message and will get back to you soon.' ) ); ?></p></div>
		</div>
		<div class="contact-card">
			<?php if ( isset( $_GET['application'] ) ) :
				$hallel_is_sent = 'sent' === sanitize_key( wp_unslash( $_GET['application'] ) );
				$hallel_notice  = $hallel_is_sent ? hallel_t( 'ההודעה הגיעה אלינו. תודה שכתבתם.', 'Your message reached us. Thank you for writing.' ) : hallel_t( 'משהו לא הסתדר בשליחה. נסו שוב או כתבו לנו ישירות.', 'Something went wrong. Please try again or write to us directly.' );
			?>
			<p class="contact-card__notice" role="status"><?php echo esc_html( $hallel_notice ); ?></p>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="hallel_application">
				<input type="hidden" name="return_url" value="<?php echo esc_url( get_permalink() ); ?>">
				<?php wp_nonce_field( 'hallel_application', 'hallel_application_nonce' ); ?>
				<div class="apply-form__trap" aria-hidden="true"><label for="contact-website"><?php echo esc_html( hallel_t( 'אתר', 'Website' ) ); ?></label><input type="text" id="contact-website" name="apply-website" tabindex="-1" autocomplete="off"></div>
				<label for="contact-name"><?php echo esc_html( hallel_t( 'שם', 'Name' ) ); ?></label><input id="contact-name" name="apply-name" type="text" autocomplete="name" required>
				<label for="contact-phone"><?php echo esc_html( hallel_t( 'טלפון', 'Phone' ) ); ?></label><input id="contact-phone" name="apply-phone" type="tel" autocomplete="tel" required>
				<label for="contact-email"><?php echo esc_html( hallel_t( 'אימייל', 'Email' ) ); ?></label><input id="contact-email" name="apply-email" type="email" autocomplete="email" required>
				<label for="contact-message"><?php echo esc_html( hallel_t( 'מה תרצו לספר לנו?', 'What would you like to tell us?' ) ); ?></label><textarea id="contact-message" name="apply-message" rows="5" required></textarea>
				<button class="inner-button" type="submit"><?php echo esc_html( hallel_t( 'שליחה', 'Send' ) ); ?> <span aria-hidden="true"><?php echo hallel_arrow(); ?></span></button>
			</form>
		</div>
	</section>
</main>
<?php get_footer(); ?>
