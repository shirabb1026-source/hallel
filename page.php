<?php
/**
 * Plain pages (accessibility statement, privacy policy and other text pages).
 */
get_header(); while ( have_posts() ) : the_post(); ?>
<main class="inner-page article-page legal-page">
 <section class="article-hero site-banner-diagonal">
  <div class="article-hero__copy"><p class="inner-kicker"><?php echo esc_html( hallel_t( 'קרן הלל', 'Hallel Foundation' ) ); ?></p><h1><?php the_title(); ?></h1></div>
 </section>
 <div class="site-banner-filmstrip" aria-hidden="true"></div>
 <article class="article-reading"><div class="article-content"><?php the_content(); ?></div></article>
</main>
<?php endwhile; get_footer(); ?>
