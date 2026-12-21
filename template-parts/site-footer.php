	<!-- Footer -->
	<footer class="site-footer">
		<div class="site-footer__stage">

			<p class="site-footer__legal">
				<?php // A legal link shows only once it points to a real page (not "#"). ?>
				<?php foreach ( array( 'footer_accessibility', 'footer_privacy' ) as $hallel_legal ) : $hallel_legal_url = trim( (string) hallel_content_value( $hallel_legal . '_url' ) ); if ( '' === $hallel_legal_url || '#' === $hallel_legal_url ) { continue; } ?>
				<a href="<?php echo esc_url( hallel_content_url( $hallel_legal . '_url' ) ); ?>"><?php echo esc_html( hallel_content_value( $hallel_legal ) ); ?></a>
				<?php endforeach; ?>
			</p>

			<div class="site-footer__center">
				<nav class="site-footer__nav">
					<?php foreach ( array( 'home', 'about', 'projects' ) as $item ) : ?>
					<a <?php echo hallel_nav_is_current( hallel_nav_url( $item ) ) ? 'class="is-current" aria-current="page"' : ''; ?> href="<?php echo esc_url( hallel_nav_url( $item ) ); ?>"><?php echo esc_html( hallel_content_value( 'nav_' . $item ) ); ?></a>
					<?php endforeach; ?>
<a <?php echo (is_post_type_archive("hallel_article") || is_singular("hallel_article")) ? 'class="is-current" aria-current="page"' : ''; ?> href="<?php echo esc_url(hallel_lang_url(home_url("/articles/"))); ?>"><?php echo esc_html( hallel_t( 'מאמרים', 'Articles' ) ); ?></a>
<a <?php echo hallel_nav_is_current(hallel_nav_url('contact')) ? 'class="is-current" aria-current="page"' : ''; ?> href="<?php echo esc_url(hallel_nav_url('contact')); ?>"><?php echo esc_html(hallel_content_value("nav_contact")); ?></a>
				</nav>
				<div class="site-footer__social">
					<a href="<?php echo esc_url( hallel_content_url( 'footer_facebook' ) ); ?>" aria-label="Facebook"><img src="<?php echo esc_url( hallel_content_url( 'footer_facebook_icon' ) ); ?>" alt=""></a>
					<a href="<?php echo esc_url( hallel_content_url( 'footer_twitter' ) ); ?>" aria-label="Twitter"><img src="<?php echo esc_url( hallel_content_url( 'footer_twitter_icon' ) ); ?>" alt=""></a>
					<a href="<?php echo esc_url( hallel_content_url( 'footer_youtube' ) ); ?>" aria-label="YouTube"><img src="<?php echo esc_url( hallel_content_url( 'footer_youtube_icon' ) ); ?>" alt=""></a>
				</div>
			</div>

			<div class="site-footer__photo" aria-hidden="true">
				<img src="<?php echo esc_url( hallel_content_url( 'footer_reel' ) ); ?>" alt="">
			</div>

			<div class="site-footer__logo">
				<img src="<?php echo esc_url( hallel_content_url( 'footer_logo' ) ); ?>" alt="<?php echo esc_attr( hallel_t( 'קרן הלל', 'Hallel Foundation' ) ); ?>">
			</div>

		</div>
	</footer>
