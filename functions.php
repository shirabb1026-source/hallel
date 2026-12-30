<?php
/**
 * Hallel theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_stylesheet_directory() . '/inc/i18n.php';
require_once get_stylesheet_directory() . '/inc/content-fields.php';
require_once get_stylesheet_directory() . '/inc/about-fields.php';
require_once get_stylesheet_directory() . '/inc/articles.php';
require_once get_stylesheet_directory() . '/inc/project-fields.php';

function hallel_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
	add_theme_support( 'automatic-feed-links' );

	register_nav_menus( array(
		'primary' => __( 'תפריט ראשי', 'hallel' ),
	) );
}
add_action( 'after_setup_theme', 'hallel_setup' );

function hallel_enqueue_assets() {
	$style_path = get_stylesheet_directory() . '/style.css';
	$version    = file_exists( $style_path ) ? filemtime( $style_path ) : wp_get_theme()->get( 'Version' );
	// English (left-to-right) pages load a mirrored copy of style.css, generated
	// by tools/build-ltr-css.sh — never edit style-ltr.css by hand.
	$ltr_path = get_stylesheet_directory() . '/style-ltr.css';
	if ( ! is_rtl() && file_exists( $ltr_path ) ) {
		wp_enqueue_style( 'hallel-style', get_stylesheet_directory_uri() . '/style-ltr.css', array(), filemtime( $ltr_path ) );
	} else {
		wp_enqueue_style( 'hallel-style', get_stylesheet_uri(), array(), $version );
	}
	$story_scroll_path = get_stylesheet_directory() . '/assets/js/story-scroll.js';
	wp_enqueue_script( 'hallel-story-scroll', get_stylesheet_directory_uri() . '/assets/js/story-scroll.js', array(), file_exists( $story_scroll_path ) ? filemtime( $story_scroll_path ) : $version, true );
	$intro_path = get_stylesheet_directory() . '/assets/js/site-intro.js';
	wp_enqueue_script( 'hallel-site-intro', get_stylesheet_directory_uri() . '/assets/js/site-intro.js', array(), file_exists( $intro_path ) ? filemtime( $intro_path ) : $version, true );
	$nav_toggle_path = get_stylesheet_directory() . '/assets/js/nav-toggle.js';
	wp_enqueue_script( 'hallel-nav-toggle', get_stylesheet_directory_uri() . '/assets/js/nav-toggle.js', array(), file_exists( $nav_toggle_path ) ? filemtime( $nav_toggle_path ) : $version, true );
}
add_action( 'wp_enqueue_scripts', 'hallel_enqueue_assets' );

/** The About page in either language (template "אודותינו", or the original 'about' slug). */
function hallel_is_about_page() {
	return is_page( 'about' ) || is_page_template( 'page-about.php' );
}

function hallel_body_classes( $classes ) {
	// Based on the page template, not the slug, so the English pages (which
	// need their own slugs) get the same styling as the Hebrew ones.
	if ( hallel_is_about_page() ) {
		$classes[] = 'hallel-about-page';
	}
	if ( is_page( array( 'projects', 'kamim-mehadash', 'contact' ) ) || is_page_template( array( 'page-projects.php', 'page-contact.php', 'page-donate.php' ) ) || is_post_type_archive('hallel_article') || is_singular('hallel_article') || is_singular('hallel_project') || is_post_type_archive('hallel_project') ) {
		$classes[] = 'hallel-inner-page';
	}
	// Plain text pages (page.php) share the inner-page header styling.
	if ( is_page() && ! is_front_page() && isset( $GLOBALS['template'] ) && 'page.php' === basename( (string) $GLOBALS['template'] ) ) {
		$classes[] = 'hallel-inner-page';
	}
	return $classes;
}
add_filter( 'body_class', 'hallel_body_classes' );

/** Deliver the front-page application to the site's configured admin address. */
function hallel_handle_application() {
	$return_url = isset( $_POST['return_url'] ) ? wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['return_url'] ) ), home_url( '/contact/' ) ) : home_url( '/#contact' );
	$redirect = add_query_arg( 'application', 'error', $return_url );
	if ( ! isset( $_POST['hallel_application_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hallel_application_nonce'] ) ), 'hallel_application' ) ) {
		wp_safe_redirect( $redirect );
		exit;
	}
	if ( ! empty( $_POST['apply-website'] ) ) {
		wp_safe_redirect( add_query_arg( 'application', 'sent', $return_url ) );
		exit;
	}
	$name    = isset( $_POST['apply-name'] ) ? sanitize_text_field( wp_unslash( $_POST['apply-name'] ) ) : '';
	$phone   = isset( $_POST['apply-phone'] ) ? sanitize_text_field( wp_unslash( $_POST['apply-phone'] ) ) : '';
	$email   = isset( $_POST['apply-email'] ) ? sanitize_email( wp_unslash( $_POST['apply-email'] ) ) : '';
	$message = isset( $_POST['apply-message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['apply-message'] ) ) : '';
	if ( '' === $name || '' === $phone || ! is_email( $email ) || '' === $message ) {
		wp_safe_redirect( $redirect );
		exit;
	}
	$body = sprintf( "שם: %s\nטלפון: %s\nאימייל: %s\n\nהודעה:\n%s", $name, $phone, $email, $message );
	$sent = wp_mail( get_option( 'admin_email' ), 'פנייה חדשה מאתר קרן הלל', $body, array( 'Reply-To: ' . $email ) );
	wp_safe_redirect( add_query_arg( 'application', $sent ? 'sent' : 'error', $return_url ) );
	exit;
}
/** Donor details after a bank transfer: sent to the site's admin address so a receipt can be issued. */
function hallel_handle_donation() {
	$return_url = isset( $_POST['return_url'] ) ? wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['return_url'] ) ), home_url( '/' ) ) : home_url( '/' );
	$redirect = add_query_arg( 'donation', 'error', $return_url ) . '#donate-form';
	if ( ! isset( $_POST['hallel_donation_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hallel_donation_nonce'] ) ), 'hallel_donation' ) ) {
		wp_safe_redirect( $redirect );
		exit;
	}
	if ( ! empty( $_POST['donor-website'] ) ) {
		wp_safe_redirect( add_query_arg( 'donation', 'sent', $return_url ) . '#donate-form' );
		exit;
	}
	$field = function ( $key, $textarea = false ) {
		if ( ! isset( $_POST[ $key ] ) ) { return ''; }
		$value = wp_unslash( $_POST[ $key ] );
		return $textarea ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
	};
	$name    = $field( 'donor-name' );
	$phone   = $field( 'donor-phone' );
	$email   = isset( $_POST['donor-email'] ) ? sanitize_email( wp_unslash( $_POST['donor-email'] ) ) : '';
	$amount  = $field( 'donor-amount' );
	$date    = $field( 'donor-date' );
	$ref     = $field( 'donor-reference' );
	$message = $field( 'donor-message', true );
	if ( '' === $name || '' === $phone || ! is_email( $email ) || '' === $amount ) {
		wp_safe_redirect( $redirect );
		exit;
	}
	$body = sprintf(
		"תרומה בהעברה בנקאית — פרטי התורם לשליחת קבלה\n\nשם: %s\nטלפון: %s\nאימייל לקבלה: %s\nסכום: %s\nתאריך ההעברה: %s\nאסמכתא: %s\n\nהערה:\n%s",
		$name, $phone, $email, $amount, $date ? $date : '—', $ref ? $ref : '—', $message ? $message : '—'
	);
	$sent = wp_mail( get_option( 'admin_email' ), 'תרומה בהעברה בנקאית מאתר קרן הלל', $body, array( 'Reply-To: ' . $email ) );
	wp_safe_redirect( add_query_arg( 'donation', $sent ? 'sent' : 'error', $return_url ) . '#donate-form' );
	exit;
}
add_action( 'admin_post_nopriv_hallel_donation', 'hallel_handle_donation' );
add_action( 'admin_post_hallel_donation', 'hallel_handle_donation' );

add_action( 'admin_post_nopriv_hallel_application', 'hallel_handle_application' );
add_action( 'admin_post_hallel_application', 'hallel_handle_application' );

/**
 * Echo a string as one <span> per character, each carrying a
 * --i custom property (its index) so CSS can stagger a
 * per-character reveal animation (typewriter-style). Spaces
 * are rendered as &nbsp; so their width survives at line/box
 * edges. Multibyte-safe (Hebrew, punctuation, etc).
 */
function hallel_char_spans( $text, $class = 'hero__char' ) {
	// Letters of one word are kept together in a .hero__word so a line can
	// only wrap between words (English words are long enough to break otherwise).
	$chars   = mb_str_split( (string) $text );
	$in_word = false;
	foreach ( $chars as $i => $char ) {
		if ( ' ' === $char ) {
			if ( $in_word ) { echo '</span>'; $in_word = false; }
			echo ' ';
			continue;
		}
		if ( ! $in_word ) { echo '<span class="hero__word">'; $in_word = true; }
		printf( '<span class="%1$s" style="--i:%2$d">%3$s</span>', esc_attr( $class ), (int) $i, esc_html( $char ) );
	}
	if ( $in_word ) { echo '</span>'; }
}

/** Match navigation links, including project detail pages under Projects. */
function hallel_nav_is_current( $url ) {
 if ( wp_parse_url( $url, PHP_URL_FRAGMENT ) ) return false;
 $target = trailingslashit( wp_parse_url( $url, PHP_URL_PATH ) ?: '/' );
 $current_url = is_post_type_archive('hallel_article') ? get_post_type_archive_link('hallel_article') : get_permalink();
 $current = trailingslashit( wp_parse_url( $current_url, PHP_URL_PATH ) ?: '/' );
 // The (English) home page, e.g. /en/, is a prefix of every page in that language: match it exactly.
 $home = trailingslashit( wp_parse_url( function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' ), PHP_URL_PATH ) ?: '/' );
 return $target === $current || ( $target !== '/' && $target !== $home && strpos( $current, $target ) === 0 );
}
add_filter( 'wp_nav_menu_objects', function ( $items, $args ) {
 if ( $args->theme_location !== 'primary' ) return $items;
 return array_filter( $items, function ( $item ) {
   return trim( wp_strip_all_tags( $item->title ) ) !== 'שיתופי פעולה';
 } );
}, 10, 2 );
add_filter( 'nav_menu_link_attributes', function ( $attrs, $item, $args ) {
 if ( $args->theme_location === 'primary' && hallel_nav_is_current( $item->url ) ) {
   $attrs['class'] = trim( ( $attrs['class'] ?? '' ) . ' is-current' );
   $attrs['aria-current'] = 'page';
 }
 return $attrs;
}, 10, 3 );

/** Branded tab icon, shared by every page. */
add_action('wp_head', function(){
 $path=get_stylesheet_directory().'/assets/images/favicon.svg';
 $url=get_stylesheet_directory_uri().'/assets/images/favicon.svg?v='.filemtime($path);
 echo '<link rel="icon" type="image/svg+xml" href="'.esc_url($url).'">'."\n";
},99);
