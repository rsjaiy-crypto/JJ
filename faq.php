<?php
/*
 * Template Name: FAQ
 */

get_header();

// The Marrakesh retreat's final payment date, read from the trip so this
// answer always matches the booking page. Left out once no dates are ahead.
$faq_final_payment = '';
$faq_marrakesh     = get_page_by_path( 'btl-marrakech', OBJECT, 'trip' );
if ( $faq_marrakesh && 'open' === jj_trip_public_status( $faq_marrakesh->ID ) ) {
  $faq_plan_dates = jj_trip_plan_dates( $faq_marrakesh->ID );
  if ( $faq_plan_dates ) {
    $faq_final_payment = sprintf(
      /* translators: %s: final payment date, e.g. 8 June 2027 */
      __( 'For Between the Lines Marrakesh, the balance is split into equal monthly payments, with the final one on %s. The earlier you book, the smaller each payment.', 'jaiye-journeys' ),
      wp_date( 'j F Y', end( $faq_plan_dates ) )
    );
  }
}

$faq_categories = [
  [
    'heading' => __( 'Coming on a Trip', 'jaiye-journeys' ),
    'items'   => [
      [
        'q' => __( 'Can I come on my own?', 'jaiye-journeys' ),
        'a' => __( 'Yes. The trips are planned with solo travellers in mind, so you\'ll have company when you want it and time to yourself when you don\'t.', 'jaiye-journeys' ),
      ],
      [
        'q' => __( 'Who are the trips for?', 'jaiye-journeys' ),
        'a' => __( 'They\'re designed with women in mind, and everyone is welcome. Partners, husbands and friends can come too.', 'jaiye-journeys' ),
      ],
      [
        'q' => __( 'Who hosts the trips?', 'jaiye-journeys' ),
        'a' => __( 'I do. I\'m Steph, the founder of Jaiye Journeys. I plan each trip and travel with you.', 'jaiye-journeys' ),
      ],
      [
        'q' => __( 'How many people come?', 'jaiye-journeys' ),
        'a' => __( 'Each trip needs at least 10 guests to go ahead, and places are limited so it still feels like a small group. If a trip doesn\'t reach its minimum, you get a full refund.', 'jaiye-journeys' ),
      ],
      [
        'q' => __( 'Will I have to share a room?', 'jaiye-journeys' ),
        'a' => __( 'Only if you\'d like to. Room options are on each trip page. You can share with a friend, be paired with another guest, or pay more for a room of your own.', 'jaiye-journeys' ),
      ],
      [
        'q' => __( 'What\'s included?', 'jaiye-journeys' ),
        'a' => __( 'Your stay, airport transfers and the group experiences listed on the trip page. Every page has a full list of what\'s included and what isn\'t.', 'jaiye-journeys' ),
        'link' => [ home_url( '/our-journeys/' ), __( 'See the trips', 'jaiye-journeys' ) ],
      ],
      [
        'q' => __( 'How do I join?', 'jaiye-journeys' ),
        'a' => __( 'If a trip is on sale, you can book from its page. If it isn\'t yet, get on The List and you\'ll hear about prices and places first. If you\'d like to ask me something before you decide, get in touch.', 'jaiye-journeys' ),
        'link' => [ home_url( '/contact/' ), __( 'Ask me a question', 'jaiye-journeys' ) ],
      ],
    ],
  ],
  [
    'heading' => __( 'Booking & Payment', 'jaiye-journeys' ),
    'items'   => [
      [
        'q'       => __( 'What do I need to pay to secure my spot?', 'jaiye-journeys' ),
        'a_parts' => [
          __( "A deposit of £500 / $700 holds your place. It's non-refundable once you book, outside the 60-day cool-off period. The rest is due before departure, per your trip's payment schedule. Full detail is on our", 'jaiye-journeys' ),
          'link',
          __( 'page.', 'jaiye-journeys' ),
        ],
      ],
      [
        'q' => __( 'Can I pay in instalments?', 'jaiye-journeys' ),
        'a' => trim( __( 'Yes, with a monthly payment plan and no interest for spreading it out. Your payment dates are confirmed when you book. Life happens, budgets breathe.', 'jaiye-journeys' ) . ' ' . $faq_final_payment ),
      ],
      [
        'q'       => __( 'What if I change my mind right after booking?', 'jaiye-journeys' ),
        'a_parts' => [
          __( "You're covered by our 60-Day Cool-Off Period: if you change your mind within 60 days of booking, we'll refund your deposit in full. Full detail is on our", 'jaiye-journeys' ),
          'link',
          __( 'page.', 'jaiye-journeys' ),
        ],
      ],
      [
        'q'       => __( 'What happens if I need to cancel closer to the trip?', 'jaiye-journeys' ),
        'a_parts' => [
          __( "More than 120 days out, you'll get everything back above your deposit, minus a £50 admin fee. Inside 120 days, it's non-refundable, though if we can resell your spot, we'll get as much of your money back to you as possible. Full detail is on our", 'jaiye-journeys' ),
          'link',
          __( 'page.', 'jaiye-journeys' ),
        ],
      ],
      [
        'q' => __( 'If I\'m coming with friends, do we pay together?', 'jaiye-journeys' ),
        'a' => __( 'You don\'t have to. Each of you can book and pay for your own place, so nobody spends the trip chasing the others for money.', 'jaiye-journeys' ),
      ],
    ],
  ],
  [
    'heading' => __( 'Between the Lines', 'jaiye-journeys' ),
    'items'   => [
      [
        'q' => __( 'What is Between the Lines?', 'jaiye-journeys' ),
        'a' => __( "Our luxury reading retreat brand. Rest, books, and real conversation, at a pace that doesn't leave you needing a holiday from your holiday.", 'jaiye-journeys' ),
      ],
      [
        'q' => __( 'Do I need to be in a book club to join?', 'jaiye-journeys' ),
        'a' => __( 'No. Come as you are. Plenty of guests come through partner communities, but the retreat is open to anyone who wants in.', 'jaiye-journeys' ),
      ],
    ],
  ],
  [
    'heading' => __( 'Before You Travel', 'jaiye-journeys' ),
    'items'   => [
      [
        'q' => __( 'Are flights included?', 'jaiye-journeys' ),
        'a' => __( 'International flights aren\'t included unless the trip page says so, so you can fly from wherever suits you. If you\'d like help booking them, I can do that at The Jaiye Concierge.', 'jaiye-journeys' ),
        'link' => [ 'https://thejaiyeconcierge.com/', __( 'Visit The Jaiye Concierge', 'jaiye-journeys' ) ],
      ],
      [
        'q' => __( 'Can you plan a trip just for me or my group?', 'jaiye-journeys' ),
        'a' => __( 'I can, at my sister brand The Jaiye Concierge. That\'s where I plan personal trips, private groups, birthdays and other celebrations.', 'jaiye-journeys' ),
        'link' => [ 'https://thejaiyeconcierge.com/', __( 'Visit The Jaiye Concierge', 'jaiye-journeys' ) ],
      ],
      [
        'q' => __( 'What if I have dietary requirements or need accessibility accommodations?', 'jaiye-journeys' ),
        'a' => __( "Tell me at least 30 days out and I'll do everything I can. I can't promise a fully allergen-free kitchen every time, since we're often in shared spaces, but I take it seriously and I'll never leave you guessing.", 'jaiye-journeys' ),
      ],
      [
        'q' => __( 'Do I need travel insurance?', 'jaiye-journeys' ),
        'a' => __( "Yes, it's a condition of booking. Sort it as soon as you confirm your spot so you're covered from day one, not just departure day.", 'jaiye-journeys' ),
      ],
      [
        'q' => __( 'What if you have to cancel a trip?', 'jaiye-journeys' ),
        'a' => __( 'Rare, and only for things genuinely out of our control. If it happens, you get everything back, deposit included, within 14 days.', 'jaiye-journeys' ),
      ],
    ],
  ],
];

$faq_item_index = 0;
?>

<style>
/* ------------------------------------------------------------------
   FAQ page — component styles
   ------------------------------------------------------------------ */

.faq-hero {
  background-color: var(--color-forest);
  padding-block: var(--space-16);
  text-align: center;
}

.faq-hero__title {
  font-family: var(--font-heading);
  font-size: var(--text-4xl);
  font-weight: var(--fw-regular);
  color: var(--color-cream);
}

.faq-hero__sub {
  font-family: var(--font-body);
  font-size: var(--text-base);
  font-weight: var(--fw-light);
  color: var(--color-sage);
  max-width: 48ch;
  margin: var(--space-4) auto 0;
}

.faq-content {
  background-color: var(--color-cream);
  padding-block: var(--section-gap);
}

.faq-category + .faq-category {
  margin-top: var(--space-16);
}

.faq-category__heading {
  font-family: var(--font-heading);
  font-size: var(--text-3xl);
  font-weight: var(--fw-regular);
  color: var(--color-forest);
  margin-bottom: var(--space-6);
}

.faq-item {
  border-bottom: 1px solid var(--color-border);
}

.faq-item__trigger {
  all: unset;
  box-sizing: border-box;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: var(--space-4);
  width: 100%;
  padding-block: var(--space-5);
  font-family: var(--font-body);
  font-size: var(--text-base);
  font-weight: var(--fw-regular);
  color: var(--color-forest);
  transition: color var(--duration-fast) var(--ease-out);
}

.faq-item__trigger:hover,
.faq-item.is-open .faq-item__trigger {
  color: var(--color-salmon);
}

.faq-item__icon {
  flex-shrink: 0;
  font-size: var(--text-xl);
  line-height: 1;
}

.faq-item__body {
  max-height: 0;
  overflow: hidden;
  transition: max-height var(--duration-base) var(--ease-out);
}

.faq-item__answer {
  font-family: var(--font-body);
  font-size: var(--text-base);
  font-weight: var(--fw-light);
  line-height: 1.8;
  color: var(--color-text);
  padding-bottom: var(--space-5);
}

.faq-item__answer a {
  color: var(--color-forest);
  text-decoration: underline;
  text-underline-offset: 3px;
  transition: color var(--duration-fast) var(--ease-out);
}

.faq-item__answer a:hover {
  color: var(--color-salmon);
}
</style>

<main id="main-content" class="site-main">

  <!-- ============================================================
       1. HERO
       Forest green background, cream heading. No image.
       ============================================================ -->
  <section
    class="faq-hero"
    aria-label="<?php esc_attr_e( 'Frequently asked questions', 'jaiye-journeys' ); ?>"
  >
    <div class="container">
      <h1 class="faq-hero__title">
        <?php esc_html_e( 'Frequently Asked Questions', 'jaiye-journeys' ); ?>
      </h1>
      <p class="faq-hero__sub">
        <?php esc_html_e( "What people ask before they come, and a few things you might not have thought of.", 'jaiye-journeys' ); ?>
      </p>
    </div>
  </section><!-- /.faq-hero -->


  <!-- ============================================================
       2. FAQ ACCORDION
       Cream background. Grouped by category.
       ============================================================ -->
  <section
    class="faq-content"
    aria-label="<?php esc_attr_e( 'FAQ categories', 'jaiye-journeys' ); ?>"
  >
    <div class="container container--narrow">

      <?php foreach ( $faq_categories as $category ) : ?>
        <div class="faq-category">
          <h2 class="faq-category__heading"><?php echo esc_html( $category['heading'] ); ?></h2>

          <div class="faq-category__list">
            <?php foreach ( $category['items'] as $item ) :
              $faq_item_index++;
              $body_id = 'faq-body-' . $faq_item_index;
            ?>
              <div class="faq-item">
                <button
                  class="faq-item__trigger"
                  type="button"
                  aria-expanded="false"
                  aria-controls="<?php echo esc_attr( $body_id ); ?>"
                >
                  <span class="faq-item__question"><?php echo esc_html( $item['q'] ); ?></span>
                  <span class="faq-item__icon" aria-hidden="true">+</span>
                </button>
                <div class="faq-item__body" id="<?php echo esc_attr( $body_id ); ?>">
                  <p class="faq-item__answer">
                    <?php if ( isset( $item['a_parts'] ) ) : ?>
                      <?php echo esc_html( $item['a_parts'][0] ); ?>
                      <a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'Terms', 'jaiye-journeys' ); ?></a>
                      <?php echo esc_html( $item['a_parts'][2] ); ?>
                    <?php else : ?>
                      <?php echo esc_html( $item['a'] ); ?>
                      <?php if ( isset( $item['link'] ) ) : ?>
                        <a href="<?php echo esc_url( $item['link'][0] ); ?>"><?php echo esc_html( $item['link'][1] ); ?></a>
                      <?php endif; ?>
                    <?php endif; ?>
                  </p>
                </div>
              </div><!-- /.faq-item -->
            <?php endforeach; ?>
          </div><!-- /.faq-category__list -->
        </div><!-- /.faq-category -->
      <?php endforeach; ?>

    </div>
  </section><!-- /.faq-content -->

  <script>
  (function () {
    'use strict';

    var items = document.querySelectorAll('.faq-item');
    if (!items.length) return;

    function openItem(item) {
      var trigger = item.querySelector('.faq-item__trigger');
      var body    = item.querySelector('.faq-item__body');
      var icon    = item.querySelector('.faq-item__icon');
      body.style.maxHeight = body.scrollHeight + 'px';
      trigger.setAttribute('aria-expanded', 'true');
      icon.textContent = '−';
      item.classList.add('is-open');
    }

    function closeItem(item) {
      var trigger = item.querySelector('.faq-item__trigger');
      var body    = item.querySelector('.faq-item__body');
      var icon    = item.querySelector('.faq-item__icon');
      body.style.maxHeight = '0';
      trigger.setAttribute('aria-expanded', 'false');
      icon.textContent = '+';
      item.classList.remove('is-open');
    }

    items.forEach(function (item) {
      item.querySelector('.faq-item__trigger').addEventListener('click', function () {
        if (item.classList.contains('is-open')) {
          closeItem(item);
        } else {
          openItem(item);
        }
      });
    });
  })();
  </script>

</main><!-- /#main-content -->

<?php get_footer(); ?>
