<!DOCTYPE html>
<html lang="<?php echo esc_attr( get_bloginfo( 'language' ) ); ?>" dir="<?php echo is_rtl() ? 'rtl' : 'ltr'; ?>">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<script>document.body.classList.add('site-intro-active');</script>

<div class="site-intro" aria-hidden="true">
	<?php $hallel_intro_logo = hallel_is_en() ? 'logo-en.svg' : 'logo.svg'; ?>
	<img class="site-intro__logo" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/' . $hallel_intro_logo . '?v=' . filemtime( get_stylesheet_directory() . '/assets/images/' . $hallel_intro_logo ) ); ?>" alt="">
</div>

<header class="site-header">
	<div class="site-header__inner">

		<a class="site-donate" href="<?php echo esc_url( hallel_content_url( 'header_cta_url' ) ); ?>">
			<span><?php echo esc_html( hallel_content_value( 'header_cta_text' ) ); ?></span>
			<svg viewBox="0 0 33 8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
				<path d="M32 4H1M1 4L5 1M1 4L5 7" stroke="#01294b" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</a>

		<?php
		if ( function_exists( 'pll_the_languages' ) ) :
			$hallel_langs = pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0 ) );
			if ( $hallel_langs ) :
				$hallel_lang_list    = array_values( $hallel_langs );
				$hallel_current_pos  = 0;
				foreach ( $hallel_lang_list as $hallel_i => $hallel_lang ) {
					if ( ! empty( $hallel_lang['current_lang'] ) ) {
						$hallel_current_pos = $hallel_i;
					}
				}
				?>
				<div class="site-lang-toggle pos-<?php echo esc_attr( $hallel_current_pos ); ?>" role="group" aria-label="<?php echo esc_attr( hallel_t( 'שפה', 'Language' ) ); ?>">
					<span class="site-lang-toggle__thumb" aria-hidden="true"></span>
					<?php foreach ( $hallel_lang_list as $hallel_lang ) : ?>
					<a class="site-lang-toggle__opt<?php echo $hallel_lang['current_lang'] ? ' is-current' : ''; ?>" href="<?php echo esc_url( $hallel_lang['url'] ); ?>" <?php echo $hallel_lang['current_lang'] ? 'aria-current="true"' : ''; ?> lang="<?php echo esc_attr( $hallel_lang['locale'] ); ?>"><?php echo esc_html( strtoupper( $hallel_lang['slug'] ) ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif;
		endif;
		?>

		<a class="site-logo" href="<?php echo esc_url( hallel_lang_url( home_url( '/' ) ) ); ?>">
			<img src="<?php echo esc_url( hallel_content_url( 'header_logo' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>">
		</a>

		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="<?php echo esc_attr( hallel_t( 'פתיחת תפריט', 'Open menu' ) ); ?>"><span></span><span></span><span></span></button>

		<nav class="site-nav" id="site-nav" aria-label="<?php echo esc_attr( hallel_t( 'תפריט ראשי', 'Main menu' ) ); ?>">

			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'items_wrap'     => '<ul>%3$s</ul>',
				) );
			} else {
				?>
				<ul>
					<?php foreach ( array( 'home', 'about', 'projects' ) as $item ) : ?>
					<li><a <?php echo hallel_nav_is_current( hallel_nav_url( $item ) ) ? 'class="is-current" aria-current="page"' : ''; ?> href="<?php echo esc_url( hallel_nav_url( $item ) ); ?>"><?php echo esc_html( hallel_content_value( 'nav_' . $item ) ); ?></a></li>
					<?php endforeach; ?><li>
<a <?php echo (is_post_type_archive("hallel_article") || is_singular("hallel_article")) ? 'class="is-current" aria-current="page"' : ''; ?> href="<?php echo esc_url(hallel_lang_url(home_url("/articles/"))); ?>"><?php echo esc_html( hallel_t( 'מאמרים', 'Articles' ) ); ?></a></li><li>
<a <?php echo hallel_nav_is_current(hallel_nav_url('contact')) ? 'class="is-current" aria-current="page"' : ''; ?> href="<?php echo esc_url(hallel_nav_url('contact')); ?>"><?php echo esc_html(hallel_content_value("nav_contact")); ?></a></li>
				</ul>
				<?php
			}
			?>
		</nav>

	</div>
</header>
