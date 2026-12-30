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
	<section class="article-hero site-banner-diagonal donate-hero">
		<div class="article-hero__copy">
			<p class="inner-kicker"><?php echo esc_html( hallel_t( 'תרומה', 'Donate' ) ); ?></p>
			<h1><?php echo esc_html( hallel_t( 'רוצים להיות', 'Want to be' ) ); ?><br><span><?php echo esc_html( hallel_t( 'חלק מהסיפור?', 'part of the story?' ) ); ?></span></h1>
			<p><?php echo esc_html( hallel_t( 'כל תרומה עוזרת ליוצרים להפוך רעיון לסרט, ולהביא סיפורים חדשים מהחיים כאן אל המסך. אנחנו עדיין מסיימים להכין את אפשרות התרומה המקוונת, אז בינתיים אפשר לתרום בהעברה בנקאית לחשבון של הקרן.', 'Every donation helps creators turn an idea into a film, and brings new stories from life here to the screen. We\'re still finishing our online donation option, so for now you can donate by bank transfer to the Foundation\'s account.' ) ); ?></p>
		</div>
	</section>
	<div class="site-banner-filmstrip" aria-hidden="true"></div>

	<section class="donate-body">
		<ol class="donate-steps">
			<li class="donate-step">
				<span class="donate-step__num" aria-hidden="true">1</span>
				<div class="donate-step__body">
					<h2><?php echo esc_html( hallel_t( 'מעבירים את התרומה', 'Make your transfer' ) ); ?></h2>
					<p><?php echo esc_html( hallel_t( 'אפשר להעביר כל סכום, מהאפליקציה או מהאתר של הבנק, לחשבון של הקרן:', 'Transfer any amount, from your banking app or website, to the Foundation\'s account:' ) ); ?></p>
					<div class="donate-bank">
						<dl>
							<?php foreach ( $hallel_bank as $hallel_key => $hallel_label ) :
								$hallel_value = trim( (string) hallel_content_value( $hallel_key ) );
								if ( '' === $hallel_value ) { continue; } ?>
							<div><dt><?php echo esc_html( $hallel_label ); ?></dt><dd dir="auto"><?php echo esc_html( $hallel_value ); ?></dd></div>
							<?php endforeach; ?>
						</dl>
					</div>
				</div>
			</li>
			<li class="donate-step" id="donate-form">
				<span class="donate-step__num" aria-hidden="true">2</span>
				<div class="donate-step__body">
					<h2><?php echo esc_html( hallel_t( 'כבר העברתם? ספרו לנו', 'Already transferred? Let us know' ) ); ?></h2>
					<p><?php echo esc_html( hallel_t( 'את הטופס ממלאים אחרי שההעברה בוצעה. כך נדע שהתרומה שלכם, נוכל להודות לכם ונשלח לכם קבלה למייל.', 'Fill in this form after you have made the transfer. That way we know the donation is yours, can thank you, and can email you a receipt.' ) ); ?></p>
					<div class="contact-card donate-card">
						<?php if ( isset( $_GET['donation'] ) ) :
							$hallel_is_sent = 'sent' === sanitize_key( wp_unslash( $_GET['donation'] ) );
							$hallel_notice  = $hallel_is_sent
								? hallel_t( 'תודה מכל הלב! קיבלנו את הפרטים, וברגע שנראה שההעברה נכנסה נשלח לכם קבלה למייל.', 'Thank you so much! We have your details, and we\'ll email your receipt as soon as we see the transfer come in.' )
								: hallel_t( 'משהו לא הסתדר בשליחה. נסו שוב או כתבו לנו דרך עמוד צור קשר.', 'Something went wrong. Please try again or write to us through the contact page.' );
						?>
						<p class="contact-card__notice" role="status"><?php echo esc_html( $hallel_notice ); ?></p>
						<?php endif; ?>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<input type="hidden" name="action" value="hallel_donation">
							<input type="hidden" name="return_url" value="<?php echo esc_url( get_permalink() ); ?>">
							<?php wp_nonce_field( 'hallel_donation', 'hallel_donation_nonce' ); ?>
							<div class="apply-form__trap" aria-hidden="true"><label for="donor-website"><?php echo esc_html( hallel_t( 'אתר', 'Website' ) ); ?></label><input type="text" id="donor-website" name="donor-website" tabindex="-1" autocomplete="off"></div>
							<div class="donate-field"><label for="donor-name"><?php echo esc_html( hallel_t( 'שם מלא', 'Full name' ) ); ?></label><input id="donor-name" name="donor-name" type="text" autocomplete="name" required></div>
							<div class="donate-field"><label for="donor-phone"><?php echo esc_html( hallel_t( 'טלפון', 'Phone' ) ); ?></label><input id="donor-phone" name="donor-phone" type="tel" autocomplete="tel" required></div>
							<div class="donate-field"><label for="donor-email"><?php echo esc_html( hallel_t( 'אימייל (לשליחת הקבלה)', 'Email (for your receipt)' ) ); ?></label><input id="donor-email" name="donor-email" type="email" autocomplete="email" required></div>
							<div class="donate-field"><label for="donor-amount"><?php echo esc_html( hallel_t( 'כמה העברתם?', 'Amount transferred' ) ); ?></label><input id="donor-amount" name="donor-amount" type="text" inputmode="decimal" required></div>
							<div class="donate-field"><label for="donor-date"><?php echo esc_html( hallel_t( 'תאריך ההעברה', 'Transfer date' ) ); ?></label><input id="donor-date" name="donor-date" type="date"></div>
							<div class="donate-field"><label for="donor-reference"><?php echo esc_html( hallel_t( 'מספר אסמכתא (לא חובה)', 'Transfer reference (optional)' ) ); ?></label><input id="donor-reference" name="donor-reference" type="text"></div>
							<div class="donate-field donate-field--wide"><label for="donor-message"><?php echo esc_html( hallel_t( 'הערה (לא חובה)', 'Note (optional)' ) ); ?></label><textarea id="donor-message" name="donor-message" rows="3"></textarea></div>
							<p class="donate-form__privacy"><?php echo wp_kses_post( sprintf( hallel_t( 'הפרטים משמשים רק לאישור התרומה ולשליחת הקבלה. פרטים נוספים ב<a href="%s">מדיניות הפרטיות</a>.', 'Your details are used only to confirm the donation and send your receipt. See our <a href="%s">privacy policy</a>.' ), esc_url( hallel_legal_url( 'footer_privacy' ) ) ) ); ?></p>
							<button class="inner-button" type="submit"><?php echo esc_html( hallel_t( 'שליחת הפרטים', 'Send details' ) ); ?> <span aria-hidden="true"><?php echo hallel_arrow(); ?></span></button>
						</form>
					</div>
				</div>
			</li>
		</ol>
	</section>
</main>
<?php get_footer(); ?>
