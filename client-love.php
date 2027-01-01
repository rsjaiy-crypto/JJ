<?php
/*
 * Template Name: Client Love
 *
 * Reviews live in inc/client-love.php.
 */

get_header();

$love_groups = [
    [ 'group-osaka', 'Osaka, Japan', 'Steph\'s group posing under the neon signs in Dotonbori, Osaka' ],
    [ 'group-huacachina', 'The desert, Peru', 'Steph\'s group together on a sand dune at sunset' ],
];
?>

<main id="main-content" class="site-main">

  <section class="love-hero" aria-label="<?php esc_attr_e( 'Client love', 'jaiye-journeys' ); ?>">
    <div class="love-hero__words">
      <h1 class="overline"><?php esc_html_e( 'Client Love', 'jaiye-journeys' ); ?></h1>
      <p class="love-hero__quote"><?php esc_html_e( '“You were born to do this!”', 'jaiye-journeys' ); ?></p>
      <p class="love-hero__name"><?php esc_html_e( 'Anca B, from my group in Medellín', 'jaiye-journeys' ); ?></p>
    </div>
    <img
      class="love-hero__img"
      src="<?php echo esc_url( jj_client_love_photo( 'group-machu-picchu' ) ); ?>"
      alt="<?php esc_attr_e( 'Steph and her group at Machu Picchu, Peru', 'jaiye-journeys' ); ?>"
      width="1363" height="886" fetchpriority="high" decoding="async"
    >
  </section>

  <section class="love-reviews" aria-label="<?php esc_attr_e( 'Reviews', 'jaiye-journeys' ); ?>">
    <div class="container container--wide">
      <?php foreach ( jj_client_love_reviews() as $r ) :
          $photo = jj_client_love_photo( $r['photo'] );
      ?>
        <figure class="love-review">
          <figcaption class="love-review__who">
            <?php if ( $photo ) : ?>
              <img class="love-review__img" src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( $r['alt'] ); ?>" loading="lazy" decoding="async">
            <?php endif; ?>
            <span class="love-review__name"><?php echo esc_html( $r['name'] ); ?></span>
            <span><?php echo esc_html( $r['from'] ); ?></span>
            <span class="love-review__trip"><?php echo esc_html( $r['trip'] ); ?></span>
          </figcaption>
          <blockquote class="love-review__quote"><p>“<?php echo esc_html( $r['quote'] ); ?>”</p></blockquote>
        </figure>
      <?php endforeach; ?>
      <p class="love-reviews__note"><?php esc_html_e( 'Some of these are from travellers I looked after while leading trips with Remote Year, before I started Jaiye Journeys.', 'jaiye-journeys' ); ?></p>
    </div>
  </section>

  <section class="love-groups" aria-label="<?php esc_attr_e( 'Groups Steph has led', 'jaiye-journeys' ); ?>">
    <?php foreach ( $love_groups as $g ) : ?>
      <figure>
        <img src="<?php echo esc_url( jj_client_love_photo( $g[0] ) ); ?>" alt="<?php echo esc_attr( $g[2] ); ?>" loading="lazy" decoding="async">
        <figcaption><?php echo esc_html( $g[1] ); ?></figcaption>
      </figure>
    <?php endforeach; ?>
  </section>

  <section class="ab-cta" aria-label="<?php esc_attr_e( 'Come on a trip', 'jaiye-journeys' ); ?>">
    <div class="container">
      <div class="ab-cta__inner">
        <h2 class="ab-cta__heading"><?php esc_html_e( 'Come with us?', 'jaiye-journeys' ); ?></h2>
        <p class="ab-cta__sub"><?php esc_html_e( 'Pick a trip, or ask me anything you want to know before you do.', 'jaiye-journeys' ); ?></p>
        <div class="ab-cta__buttons">
          <a href="<?php echo esc_url( home_url( '/our-journeys/' ) ); ?>" class="btn btn--ghost"><?php esc_html_e( 'See the Trips', 'jaiye-journeys' ); ?></a>
          <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--ghost btn--ghost-outline"><?php esc_html_e( 'Ask Me a Question', 'jaiye-journeys' ); ?></a>
        </div>
        <p class="love-sister">
          <?php esc_html_e( 'Planning a trip of your own?', 'jaiye-journeys' ); ?>
          <a href="https://thejaiyeconcierge.com/client-love/"><?php esc_html_e( 'Read the client love at The Jaiye Concierge', 'jaiye-journeys' ); ?></a>
        </p>
      </div>
    </div>
  </section>

</main><!-- /#main-content -->

<?php get_footer(); ?>
