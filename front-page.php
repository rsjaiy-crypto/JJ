<?php
/**
 * Homepage template.
 * WordPress loads this file for the front page when a static page is set.
 * Hero background: set the Featured Image on this page in WP Admin → the image
 * is retrieved via get_the_post_thumbnail_url() - no inline styles needed.
 *
 * Static section images live in /assets/images/ inside the theme folder.
 */

get_header();

?>

<main id="main-content" class="site-main">

  <!-- ============================================================
       1. HERO
       Full-viewport Ken Burns slideshow + dark overlay.
       Mobile: text centred, smaller scale.
       Desktop: text left-aligned, generous breathing room.
       ============================================================ -->
  <section
    class="fp-hero"
    aria-label="<?php esc_attr_e( 'Welcome to Jaiye Journeys', 'jaiye-journeys' ); ?>"
  >
    <div class="fp-hero__slideshow" aria-hidden="true">
      <div class="fp-hero__slide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/hero-japan.jpg');"></div>
      <div class="fp-hero__slide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/hero-colombia.jpg');"></div>
      <div class="fp-hero__slide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/hero-peru.jpg');"></div>
      <div class="fp-hero__slide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/hero-desert.jpg');"></div>
    </div>
    <div class="fp-hero__overlay" aria-hidden="true"></div>

    <div class="container fp-hero__inner">
      <div class="fp-hero__content">
        <h1 class="fp-hero__heading">
          <?php esc_html_e( 'Group Travel', 'jaiye-journeys' ); ?><br>
          <?php esc_html_e( 'to Enjoy Life.', 'jaiye-journeys' ); ?>
        </h1>
        <p class="fp-hero__sub">
          <?php esc_html_e( 'Small group trips and reading retreats, hosted by Steph. Come on your own and go home with new friends.', 'jaiye-journeys' ); ?>
        </p>
        <a
          href="<?php echo esc_url( home_url( '/our-journeys/' ) ); ?>"
          class="btn btn--plan-trip"
        >
          <?php esc_html_e( 'See the Trips', 'jaiye-journeys' ); ?>
        </a>
      </div>
    </div>
  </section><!-- /.fp-hero -->


  <!-- ============================================================
       2. TWO PATHWAYS
       Stacked on mobile. Side-by-side on desktop.
       Forest green overlay transitions in on hover.
       ============================================================ -->
  <section
    class="fp-pathways"
    aria-label="<?php esc_attr_e( 'Ways to travel with us', 'jaiye-journeys' ); ?>"
  >
    <div class="fp-pathways__grid">

      <article class="fp-pathway">
        <div class="fp-pathway__media">
          <img
            src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/pathway-group.jpg' ); ?>"
            alt="<?php esc_attr_e( 'Group of travellers celebrating at a destination', 'jaiye-journeys' ); ?>"
            class="fp-pathway__img"
            loading="lazy"
          >
        </div>
        <div class="fp-pathway__content">
          <h2 class="fp-pathway__title">
            <?php esc_html_e( 'Join a Group Trip', 'jaiye-journeys' ); ?>
          </h2>
          <p class="fp-pathway__desc">
            <?php esc_html_e( 'Somewhere worth the flight, with a small group, good food and time to take it all in.', 'jaiye-journeys' ); ?>
          </p>
          <a
            href="<?php echo esc_url( home_url( '/our-journeys/#group-trips' ) ); ?>"
            class="btn btn--ghost"
          >
            <?php esc_html_e( 'See the Group Trips', 'jaiye-journeys' ); ?>
          </a>
        </div>
      </article>

      <article class="fp-pathway">
        <div class="fp-pathway__media">
          <img
            src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/btl-reading-pool.jpg' ); ?>"
            alt="<?php esc_attr_e( 'An open book beside a clear blue pool', 'jaiye-journeys' ); ?>"
            class="fp-pathway__img"
            loading="lazy"
          >
        </div>
        <div class="fp-pathway__content">
          <h2 class="fp-pathway__title">
            <?php esc_html_e( 'Join a Reading Retreat', 'jaiye-journeys' ); ?>
          </h2>
          <p class="fp-pathway__desc">
            <?php esc_html_e( 'Between the Lines is our six-day retreat for readers. Bring a book, and find people to talk to about it.', 'jaiye-journeys' ); ?>
          </p>
          <a
            href="<?php echo esc_url( home_url( '/between-the-lines/' ) ); ?>"
            class="btn btn--ghost"
          >
            <?php esc_html_e( 'See the Retreats', 'jaiye-journeys' ); ?>
          </a>
        </div>
      </article>

    </div><!-- /.fp-pathways__grid -->
  </section><!-- /.fp-pathways -->


  <!-- ============================================================
       3. WHY COME WITH US
       Accordion on mobile (js/services.js).
       3-column grid on tablet, 5-column on desktop.
       ============================================================ -->
  <section
    class="fp-services"
    aria-label="<?php esc_attr_e( 'What a trip with us is like', 'jaiye-journeys' ); ?>"
  >
    <div class="container">

      <header class="section-header section-header--center">
        <p class="overline">
          <?php esc_html_e( 'Why Come With Us', 'jaiye-journeys' ); ?>
        </p>
        <h2 class="section-header__title">
          <?php esc_html_e( 'You Bring Yourself', 'jaiye-journeys' ); ?>
        </h2>
      </header>

      <?php
      // On phones these become an accordion (js/services.js): the title
      // opens the description, with a link through to more about it.
      $services = [
          [
              'title' => __( 'Come On Your Own', 'jaiye-journeys' ),
              'url'   => home_url( '/faq/' ),
              'desc'  => __( 'You don\'t need to wait for the group chat to agree on dates. Book your place, and meet everyone when you get there.', 'jaiye-journeys' ),
          ],
          [
              'title' => __( 'Find Your People', 'jaiye-journeys' ),
              'url'   => home_url( '/our-journeys/' ),
              'desc'  => __( 'Shared dinners, long journeys and days out are where the friendships start. The groups are small enough to get to know everyone.', 'jaiye-journeys' ),
          ],
          [
              'title' => __( 'Hosted by Steph', 'jaiye-journeys' ),
              'url'   => home_url( '/about/' ),
              'desc'  => __( 'Steph plans the trip and comes with you, so there\'s always a familiar face to ask.', 'jaiye-journeys' ),
          ],
          [
              'title' => __( 'It\'s All Arranged', 'jaiye-journeys' ),
              'url'   => home_url( '/our-journeys/' ),
              'desc'  => __( 'Your stay, airport transfers and the group days out are included. Each trip page lists exactly what\'s in and what isn\'t.', 'jaiye-journeys' ),
          ],
          [
              'title' => __( 'Time to Rest', 'jaiye-journeys' ),
              'url'   => home_url( '/our-journeys/' ),
              'desc'  => __( 'There\'s room in the plan for a slow morning, a nap or a wander by yourself. You\'re on holiday.', 'jaiye-journeys' ),
          ],
      ];
      ?>
      <ul class="fp-services__grid js-services" role="list">

        <?php foreach ( $services as $i => $service ) : ?>
          <?php
          $popular  = ! empty( $service['popular'] );
          $new_tab  = ! empty( $service['new_tab'] );
          $panel_id = 'fp-service-' . ( $i + 1 );
          ?>
          <li class="fp-service-tile<?php echo $popular ? '' : ' fp-service-tile--no-badge'; ?>">
            <?php if ( $popular ) : ?>
              <span class="fp-service-popular"><?php esc_html_e( 'Popular', 'jaiye-journeys' ); ?></span>
            <?php endif; ?>
            <h3 class="fp-service-tile__title">
              <a href="<?php echo esc_url( $service['url'] ); ?>"<?php echo $new_tab ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $service['title'] ); ?></a>
              <button type="button" class="fp-service-tile__toggle" aria-expanded="false" aria-controls="<?php echo esc_attr( $panel_id ); ?>" hidden>
                <span class="sr-only"><?php echo esc_html( $service['title'] ); ?></span>
              </button>
            </h3>
            <div class="fp-service-tile__panel" id="<?php echo esc_attr( $panel_id ); ?>">
              <div class="fp-service-tile__panel-inner">
                <p class="fp-service-tile__desc"><?php echo esc_html( $service['desc'] ); ?></p>
                <a class="fp-service-tile__more" href="<?php echo esc_url( $service['url'] ); ?>"<?php echo $new_tab ? ' target="_blank" rel="noopener"' : ''; ?>>
                  <?php esc_html_e( 'Find out more', 'jaiye-journeys' ); ?> <span aria-hidden="true">&rarr;</span>
                </a>
              </div>
            </div>
          </li>
        <?php endforeach; ?>

      </ul><!-- /.fp-services__grid -->
    </div><!-- /.container -->
  </section><!-- /.fp-services -->


  <!-- ============================================================
       4. ABOUT STRIP
       Desktop: photo left, text right.
       Mobile: text first (via CSS order), photo below.
       ============================================================ -->
  <section
    class="fp-about"
    aria-label="<?php esc_attr_e( 'About Jaiye Journeys', 'jaiye-journeys' ); ?>"
  >
    <div class="container">
      <div class="fp-about__inner">

        <figure class="fp-about__photo">
          <img
            src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/steph.jpg?v=3' ); ?>"
            alt="<?php esc_attr_e( 'Steph, founder of Jaiye Journeys', 'jaiye-journeys' ); ?>"
            class="fp-about__img"
            loading="lazy"
          >
        </figure>

        <div class="fp-about__text">
          <p class="overline fp-about__eyebrow">
            <?php esc_html_e( 'About Jaiye Journeys', 'jaiye-journeys' ); ?>
          </p>
          <h2 class="fp-about__heading">
            <?php esc_html_e( 'Enjoy Life, Together', 'jaiye-journeys' ); ?>
          </h2>
          <p class="fp-about__body">
            <?php esc_html_e( 'Jaiye means enjoy life. Steph started Jaiye Journeys to create trips people will talk about for the rest of their lives, after a year of leading groups through 12 countries with Remote Year.', 'jaiye-journeys' ); ?>
          </p>
          <p class="fp-about__body">
            <?php esc_html_e( 'The trips are designed with women in mind, and everyone is welcome. We want you to come home rested, with new friends, a new perspective and one question: where are we going next?', 'jaiye-journeys' ); ?>
          </p>
          <a
            href="<?php echo esc_url( home_url( '/about/' ) ); ?>"
            class="btn btn--ghost fp-about__cta"
          >
            <?php esc_html_e( 'Meet Steph', 'jaiye-journeys' ); ?>
          </a>
        </div>

      </div><!-- /.fp-about__inner -->
    </div><!-- /.container -->
  </section><!-- /.fp-about -->


  <!-- ============================================================
       5. TESTIMONIALS
       Mobile: CSS scroll-snap carousel (no JS needed).
       Desktop: three-column grid.
       Cream bg, forest green text, salmon on quotation marks.
       ============================================================ -->
  <section
    class="fp-testimonials"
    aria-label="<?php esc_attr_e( 'What our travellers say', 'jaiye-journeys' ); ?>"
  >
    <div class="container">

      <header class="section-header section-header--center">
        <p class="overline">
          <?php esc_html_e( 'Testimonials', 'jaiye-journeys' ); ?>
        </p>
        <h2 class="fp-testimonials__headline">
          <?php esc_html_e( '“You were born to do this!”', 'jaiye-journeys' ); ?>
        </h2>
        <p class="fp-testimonials__headline-name">
          <?php esc_html_e( '-Anca B.', 'jaiye-journeys' ); ?>
        </p>
      </header>

      <div
        class="fp-testimonials__track"
        role="list"
        aria-label="<?php esc_attr_e( 'Guest testimonials', 'jaiye-journeys' ); ?>"
      >

        <article class="fp-testimonial" role="listitem">
          <blockquote class="fp-testimonial__quote">
            <p><?php esc_html_e( 'Working with Jaiye Journeys took the stress away from planning all the logistics and allowed me to just be excited to travel.', 'jaiye-journeys' ); ?></p>
            <footer class="fp-testimonial__footer">
              <cite class="fp-testimonial__cite">Caroline S, Denver, Colorado</cite>
              <p class="fp-testimonial__stars" role="img" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'jaiye-journeys' ); ?>">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
            </footer>
          </blockquote>
        </article>

        <article class="fp-testimonial" role="listitem">
          <blockquote class="fp-testimonial__quote">
            <p><?php esc_html_e( 'Steph gave me the feeling that I could truly enjoy my holiday because everything was taken care of. Even when things go awry, Steph made sure the experience was seamless.', 'jaiye-journeys' ); ?></p>
            <footer class="fp-testimonial__footer">
              <cite class="fp-testimonial__cite">Anca B, Vancouver, Canada</cite>
              <p class="fp-testimonial__stars" role="img" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'jaiye-journeys' ); ?>">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
            </footer>
          </blockquote>
        </article>

        <article class="fp-testimonial" role="listitem">
          <blockquote class="fp-testimonial__quote">
            <p><?php esc_html_e( 'Steph helped me navigate almost everything a traveller considers a nightmare, including a stolen passport in a foreign country where we didn\'t speak the language. We needed an emergency visa and an emergency passport, sorted within 24 to 36 hours.', 'jaiye-journeys' ); ?></p>
            <footer class="fp-testimonial__footer">
              <cite class="fp-testimonial__cite">Ron S, Nitro, West Virginia</cite>
              <p class="fp-testimonial__stars" role="img" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'jaiye-journeys' ); ?>">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
            </footer>
          </blockquote>
        </article>

      </div><!-- /.fp-testimonials__track -->

      <p class="fp-testimonials__more">
        <a href="<?php echo esc_url( home_url( '/client-love/' ) ); ?>"><?php esc_html_e( 'Read more client love', 'jaiye-journeys' ); ?></a>
      </p>
    </div><!-- /.container -->
  </section><!-- /.fp-testimonials -->


  <!-- ============================================================
       6. UPCOMING TRIPS
       Mobile: single column.
       Tablet: two columns.
       Desktop: three columns.
       Card: image, destination, dates, CTA.
       ============================================================ -->
  <section
    class="fp-trips"
    aria-label="<?php esc_attr_e( 'Upcoming group trips', 'jaiye-journeys' ); ?>"
  >
    <div class="container">

      <header class="section-header section-header--center">
        <p class="overline">
          <?php esc_html_e( 'Join Us Next', 'jaiye-journeys' ); ?>
        </p>
        <h2 class="section-header__title">
          <?php esc_html_e( 'Upcoming Trips', 'jaiye-journeys' ); ?>
        </h2>
      </header>

      <ul class="fp-trips__grid" role="list">
        <?php
        // Built from the trips themselves (ticked "Show on homepage"), so the
        // title, dates and tags always match the trip page.
        foreach ( jj_homepage_trip_ids() as $fp_trip_id ) :
            $fp_btl   = ( 'btl' === jj_trip_field( 'brand', $fp_trip_id, 'jj-edit' ) );
            $fp_title = jj_trip_volume_title( $fp_trip_id );
            $fp_name  = $fp_btl ? jj_trip_field( 'volume_name', $fp_trip_id ) : '';
            $fp_dest  = jj_trip_field( 'destination', $fp_trip_id );
            $fp_when  = jj_trip_first_departure_label( $fp_trip_id );
            ?>
          <li>
            <article class="trip-card">
              <?php if ( has_post_thumbnail( $fp_trip_id ) ) : ?>
                <div class="trip-card__media">
                  <?php
                  echo get_the_post_thumbnail( $fp_trip_id, 'medium_large', [
                      'class'   => 'trip-card__img',
                      'loading' => 'lazy',
                  ] );
                  ?>
                </div>
              <?php endif; ?>
              <div class="trip-card__body">
                <?php jj_trip_status_tag( $fp_trip_id ); ?>
                <p class="trip-card__type">
                  <span class="overline">
                    <?php echo esc_html( $fp_btl ? __( 'Between the Lines', 'jaiye-journeys' ) : __( 'Group Trip', 'jaiye-journeys' ) ); ?>
                  </span>
                </p>
                <h3 class="trip-card__title">
                  <?php echo esc_html( $fp_name ? $fp_title . ', ' . $fp_name : $fp_title ); ?>
                </h3>
                <?php jj_render_trip_vibe_tags( $fp_trip_id, false ); ?>
                <?php if ( $fp_dest ) : ?>
                  <p class="trip-card__destination"><?php echo esc_html( $fp_dest ); ?></p>
                <?php endif; ?>
                <?php if ( $fp_when ) : ?>
                  <p class="trip-card__dates"><?php echo esc_html( $fp_when ); ?></p>
                <?php endif; ?>
                <a
                  href="<?php echo esc_url( get_permalink( $fp_trip_id ) ); ?>"
                  class="btn btn--secondary btn--sm trip-card__cta"
                >
                  <?php esc_html_e( 'Step inside', 'jaiye-journeys' ); ?>
                </a>
              </div>
            </article>
          </li>
        <?php endforeach; ?>

      </ul><!-- /.fp-trips__grid -->

      <div class="fp-trips__footer">
        <a
          href="<?php echo esc_url( home_url( '/our-journeys/' ) ); ?>"
          class="btn btn--primary"
        >
          <?php esc_html_e( 'View All Trips', 'jaiye-journeys' ); ?>
        </a>
      </div>

    </div><!-- /.container -->
  </section><!-- /.fp-trips -->

</main><!-- /#main-content -->

<?php get_footer(); ?>
