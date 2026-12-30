<?php
/**
 * Template Name: תרומה
 *
 * Donations by bank transfer, until online donations are available: the
 * bank details (edited under "הדר ופוטר") and a form where donors leave
 * their details so the Foundation can send them a receipt.
 */
get_header();
$hallel_bank = array(
	'donate_bank_holder'  => hallel_t( 'שם בעל החשבון', 'Account name' ),
	'donate_bank_name'    => hallel_t( 'בנק', 'Bank' ),
	'donate_bank_branch'  => hallel_t( 'סניף', 'Branch' ),
	'donate_bank_account' => hallel_t( 'מספר חשבון', 'Account number' ),
	'donate_iban'         => 'IBAN',
	'donate_swift'        => 'SWIFT / BIC',
);
?>
<main class="inner-page contact-page donate-page">
	<section class="contact-stage">
		<div class="contact-stage__intro">
			<p class="inner-kicker"><?php echo esc_html( hallel_t( 'תרומה', 'Donate' ) ); ?></p>
			<h1><?php echo esc_html( hallel_t( 'עוזרים לסיפור', 'Help the next story' ) ); ?><br><span><?php echo esc_html( hallel_t( 'הבא להגיע למסך.', 'reach the screen.' ) ); ?></span></h1>
			<p><?php echo esc_html( hallel_t( 'אפשרות התרומה המקוונת באתר עדיין בבנייה. בינתיים אפשר לתרום בהעברה בנקאית בלבד, לחשבון הקרן שמופיע כאן.', 'Online donations are still being set up. In the meantime, you can donate by bank transfer only, to the Foundation\'s account below.' ) ); ?></p>
			<div class="donate-bank" aria-labelledby="donate-bank-title">
				<h2 id="donate-bank-title"><?php echo esc_html( hallel_t( 'פרטי החשבון להעברה', 'Bank transfer details' ) ); ?></h2>
				<dl>
					<?php foreach ( $hallel_bank as $hallel_key => $hallel_label ) :
						$hallel_value = trim( (string) hallel_content_value( $hallel_key ) );
						if ( '' === $hallel_value ) { continue; } ?>
					<div><dt><?php echo esc_html( $hallel_label ); ?></dt><dd dir="ltr"><?php echo esc_html( $hallel_value ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
			</div>
			<div class="contact-stage__note"><p><?php echo esc_html( hallel_t( 'אחרי ההעברה, מלאו את הפרטים בטופס ונשלח לכם קבלה למייל.', 'After your transfer, fill in the form and we will email you a receipt.' ) ); ?></p></div>
		</div>
		<div class="contact-card" id="donate-form">
			<h2 class="donate-form__title"><?php echo esc_html( hallel_t( 'פרטי התורם', 'Your details' ) ); ?></h2>
			<?php if ( isset( $_GET['donation'] ) ) :
				$hallel_is_sent = 'sent' === sanitize_key( wp_unslash( $_GET['donation'] ) );
				$hallel_notice  = $hallel_is_sent
					? hallel_t( 'תודה רבה על התרומה! קיבלנו את הפרטים, והקבלה תישלח למייל שמסרתם אחרי שנאשר את קבלת ההעברה.', 'Thank you for your donation! We have your details and will email your receipt once we confirm the transfer.' )
					: hallel_t( 'משהו לא הסתדר בשליחה. נסו שוב או כתבו לנו דרך עמוד צור קשר.', 'Something went wrong. Please try again or write to us through the contact page.' );
			?>
			<p class="contact-card__notice" role="status"><?php echo esc_html( $hallel_notice ); ?></p>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="hallel_donation">
				<input type="hidden" name="return_url" value="<?php echo esc_url( get_permalink() ); ?>">
				<?php wp_nonce_field( 'hallel_donation', 'hallel_donation_nonce' ); ?>
				<div class="apply-form__trap" aria-hidden="true"><label for="donor-website"><?php echo esc_html( hallel_t( 'אתר', 'Website' ) ); ?></label><input type="text" id="donor-website" name="donor-website" tabindex="-1" autocomplete="off"></div>
				<label for="donor-name"><?php echo esc_html( hallel_t( 'שם מלא', 'Full name' ) ); ?></label><input id="donor-name" name="donor-name" type="text" autocomplete="name" required>
				<label for="donor-phone"><?php echo esc_html( hallel_t( 'טלפון', 'Phone' ) ); ?></label><input id="donor-phone" name="donor-phone" type="tel" autocomplete="tel" required>
				<label for="donor-email"><?php echo esc_html( hallel_t( 'אימייל (לשליחת הקבלה)', 'Email (for your receipt)' ) ); ?></label><input id="donor-email" name="donor-email" type="email" autocomplete="email" required>
				<label for="donor-amount"><?php echo esc_html( hallel_t( 'סכום התרומה', 'Donation amount' ) ); ?></label><input id="donor-amount" name="donor-amount" type="text" inputmode="decimal" required>
				<label for="donor-date"><?php echo esc_html( hallel_t( 'תאריך ההעברה', 'Transfer date' ) ); ?></label><input id="donor-date" name="donor-date" type="date">
				<label for="donor-reference"><?php echo esc_html( hallel_t( 'מספר אסמכתא (לא חובה)', 'Transfer reference (optional)' ) ); ?></label><input id="donor-reference" name="donor-reference" type="text">
				<label for="donor-message"><?php echo esc_html( hallel_t( 'הערה (לא חובה)', 'Note (optional)' ) ); ?></label><textarea id="donor-message" name="donor-message" rows="3"></textarea>
				<p class="donate-form__privacy"><?php echo wp_kses_post( sprintf( hallel_t( 'הפרטים משמשים רק לאישור התרומה ולשליחת הקבלה. פרטים נוספים ב<a href="%s">מדיניות הפרטיות</a>.', 'Your details are used only to confirm the donation and send your receipt. See our <a href="%s">privacy policy</a>.' ), esc_url( hallel_legal_url( 'footer_privacy' ) ) ) ); ?></p>
				<button class="inner-button" type="submit"><?php echo esc_html( hallel_t( 'שליחת הפרטים', 'Send details' ) ); ?> <span aria-hidden="true"><?php echo hallel_arrow(); ?></span></button>
			</form>
		</div>
	</section>
</main>
<?php get_footer(); ?>
