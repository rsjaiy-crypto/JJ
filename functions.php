<?php

// ============================================================
// Google Analytics 4
// ============================================================

define( 'JAIYE_GA4_ID', 'G-13CW9QRTBE' );
define( 'JAIYE_KLAVIYO_COMPANY_ID', 'RujwSB' );


// ============================================================
// Includes
// Trip custom post type, its field schema, meta box UI and the
// one-click seeder for sample trips.
// ============================================================

require_once get_template_directory() . '/inc/fx-rate.php';
require_once get_template_directory() . '/inc/vibe-tags.php';
require_once get_template_directory() . '/inc/trip-fields.php';
require_once get_template_directory() . '/inc/trip-cpt.php';
require_once get_template_directory() . '/inc/trip-meta.php';
require_once get_template_directory() . '/inc/trip-booking.php';
require_once get_template_directory() . '/inc/manage.php';
require_once get_template_directory() . '/inc/btl-waitlist.php';
require_once get_template_directory() . '/inc/journal.php';
require_once get_template_directory() . '/inc/client-love.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/trip-seed.php';


// ============================================================
// Theme Setup
// ============================================================

function jaiye_theme_setup() {
    load_theme_textdomain( 'jaiye-journeys', get_template_directory() . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ] );

    add_theme_support( 'custom-logo', [
        'height'               => 80,
        'width'                => 220,
        'flex-height'          => true,
        'flex-width'           => true,
        'unlink-homepage-logo' => false,
        'header-text'          => [ 'site-title', 'site-description' ],
    ] );

    register_nav_menus( [
        'primary' => __( 'Primary Navigation', 'jaiye-journeys' ),
        'footer'  => __( 'Footer Navigation', 'jaiye-journeys' ),
    ] );
}
add_action( 'after_setup_theme', 'jaiye_theme_setup' );


// ============================================================
// Enqueue Assets
// ============================================================

function jaiye_enqueue_assets() {
    $theme   = wp_get_theme();
    $version = $theme->get( 'Version' );

    // Google Fonts
    wp_enqueue_style(
        'jaiye-fonts',
        'https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,wght@0,400;0,600;1,400;1,600&family=Jost:wght@300;400;600&display=swap',
        [],
        null
    );

    // Global CSS foundation
    wp_enqueue_style(
        'jaiye-global',
        get_template_directory_uri() . '/global.css',
        [ 'jaiye-fonts' ],
        filemtime( get_template_directory() . '/global.css' )
    );

    // Main theme stylesheet (style.css — WordPress requirement)
    wp_enqueue_style(
        'jaiye-style',
        get_stylesheet_uri(),
        [ 'jaiye-global' ],
        $version
    );

    // Testimonials carousel
    wp_enqueue_script(
        'jaiye-carousel',
        get_template_directory_uri() . '/js/carousel.js',
        [],
        filemtime( get_template_directory() . '/js/carousel.js' ),
        true
    );

    // Cookie consent banner
    wp_enqueue_script(
        'jaiye-cookie-consent',
        get_template_directory_uri() . '/js/cookie-consent.js',
        [],
        filemtime( get_template_directory() . '/js/cookie-consent.js' ),
        true
    );

    // Homepage services: accordion on phones.
    if ( is_front_page() ) {
        wp_enqueue_script(
            'jaiye-services',
            get_template_directory_uri() . '/js/services.js',
            [],
            filemtime( get_template_directory() . '/js/services.js' ),
            true
        );
    }

    // Journeys hub: filter/sort UI.
    if ( is_page_template( 'our-journeys.php' ) ) {
        wp_enqueue_style(
            'jaiye-journeys-hub',
            get_template_directory_uri() . '/css/journeys.css',
            [ 'jaiye-global' ],
            filemtime( get_template_directory() . '/css/journeys.css' )
        );

        wp_enqueue_script(
            'jaiye-journeys-hub',
            get_template_directory_uri() . '/js/journeys.js',
            [],
            filemtime( get_template_directory() . '/js/journeys.js' ),
            true
        );
    }

    // Client Love page.
    if ( is_page_template( 'client-love.php' ) ) {
        wp_enqueue_style(
            'jaiye-client-love',
            get_template_directory_uri() . '/css/client-love.css',
            [ 'jaiye-global' ],
            filemtime( get_template_directory() . '/css/client-love.css' )
        );
    }

    // Trip singles only.
    // The trip template is large; loading its CSS/JS sitewide would add weight
    // to every other page for no benefit, so it is gated on the trip CPT.
    if ( is_singular( 'trip' ) ) {
        wp_enqueue_style(
            'jaiye-trip',
            get_template_directory_uri() . '/css/trip.css',
            [ 'jaiye-global' ],
            filemtime( get_template_directory() . '/css/trip.css' )
        );

        wp_enqueue_script(
            'jaiye-trip',
            get_template_directory_uri() . '/js/trip.js',
            [],
            filemtime( get_template_directory() . '/js/trip.js' ),
            true
        );
    }

    // Trip booking page (/trips/<slug>/book/), on top of the trip assets.
    if ( jj_is_trip_booking_page() ) {
        wp_enqueue_style(
            'jaiye-booking',
            get_template_directory_uri() . '/css/booking.css',
            [ 'jaiye-trip' ],
            filemtime( get_template_directory() . '/css/booking.css' )
        );

        wp_enqueue_script(
            'jaiye-booking',
            get_template_directory_uri() . '/js/booking.js',
            [],
            filemtime( get_template_directory() . '/js/booking.js' ),
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'jaiye_enqueue_assets' );


// ============================================================
// Google Fonts Preconnect
// ============================================================

function jaiye_resource_hints( $hints, $relation_type ) {
    if ( 'preconnect' !== $relation_type ) {
        return $hints;
    }

    $hints[] = [ 'href' => 'https://fonts.googleapis.com' ];
    $hints[] = [
        'href'        => 'https://fonts.gstatic.com',
        'crossorigin' => 'anonymous',
    ];

    return $hints;
}
add_filter( 'wp_resource_hints', 'jaiye_resource_hints', 10, 2 );


// ============================================================
// Fallback Nav Menu
// Renders when no menu is assigned to the 'primary' location.
// ============================================================

function jaiye_fallback_nav_menu() {
    $leading_items = [
        'our-journeys'      => 'Our Journeys',
        'between-the-lines' => 'Between the Lines',
    ];

    $trailing_items = [
        'about'   => 'About',
        'contact' => 'Contact',
    ];

    echo '<ul class="site-nav__list">';

    foreach ( $leading_items as $slug => $label ) {
        $page = get_page_by_path( $slug );
        $url  = $page ? get_permalink( $page->ID ) : home_url( '/' . $slug . '/' );
        printf(
            '<li class="menu-item"><a href="%s">%s</a></li>',
            esc_url( $url ),
            esc_html( $label )
        );
    }

    foreach ( $trailing_items as $slug => $label ) {
        // The Journal sits before Contact once a Posts page is set.
        if ( 'contact' === $slug && jj_journal_ready() ) {
            printf(
                '<li class="menu-item"><a href="%s">%s</a></li>',
                esc_url( jj_journal_url() ),
                esc_html__( 'Journal', 'jaiye-journeys' )
            );
        }
        $page = get_page_by_path( $slug );
        $url  = $page ? get_permalink( $page->ID ) : home_url( '/' . $slug . '/' );
        printf(
            '<li class="menu-item"><a href="%s">%s</a></li>',
            esc_url( $url ),
            esc_html( $label )
        );
    }
    printf(
        '<li class="menu-item"><a href="%s" target="_blank" rel="noopener">%s</a></li>',
        esc_url( 'https://thejaiyeconcierge.com' ),
        esc_html( 'The Jaiye Concierge' )
    );
    echo '</ul>';
}


// ============================================================
// Excerpt
// ============================================================

function jaiye_excerpt_length() {
    return 24;
}
add_filter( 'excerpt_length', 'jaiye_excerpt_length' );

function jaiye_excerpt_more() {
    return '&hellip;';
}
add_filter( 'excerpt_more', 'jaiye_excerpt_more' );


// ============================================================
// Body Classes
// ============================================================

function jaiye_body_classes( $classes ) {
    if ( ! is_singular() ) {
        $classes[] = 'archive-view';
    }
    if ( is_front_page() ) {
        $classes[] = 'is-front-page';
    }
    return $classes;
}
add_filter( 'body_class', 'jaiye_body_classes' );


// ============================================================
// Favicon
// ============================================================

function jaiye_favicon() {
    echo '<link rel="icon" type="image/png" href="' . esc_url( get_template_directory_uri() . '/assets/images/favicon.png' ) . '">' . "\n";
}
add_action( 'wp_head', 'jaiye_favicon' );


// ============================================================
// Site verification
// Public tags that prove ownership of jaiyejourneys.com to other
// services. Leave them in place after verifying: some services
// re-check later.
// ============================================================

function jaiye_site_verification() {
    // ChatGPT business profile (chatgpt.com/business-hub)
    echo '<meta name="business-profile-verification" content="ikQYc-RM_2Plb28uiXiOeeSvV_nsPsUeFti5dn120kk">' . "\n";
}
add_action( 'wp_head', 'jaiye_site_verification', 1 );


// ============================================================
// GA4 Tracking
// Gated by cookie consent — only fires once the visitor has
// accepted via the cookie banner. Won't retroactively fire if
// consent is given after this page has already loaded; the
// consent script forces a reload on Accept to cover that case.
// ============================================================

function jaiye_ga4_tracking() {
    if ( ! defined( 'JAIYE_GA4_ID' ) || empty( JAIYE_GA4_ID ) ) {
        return;
    }
    if ( ! isset( $_COOKIE['jj_cookie_consent'] ) || $_COOKIE['jj_cookie_consent'] !== 'accepted' ) {
        return;
    }
    ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( JAIYE_GA4_ID ); ?>"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '<?php echo esc_js( JAIYE_GA4_ID ); ?>');
    </script>
    <?php
}
add_action( 'wp_head', 'jaiye_ga4_tracking' );


// ============================================================
// Klaviyo Onsite Tracking
// Company ID: RujwSB
// Gated by cookie consent — same rule as GA4 above. Klaviyo's
// onsite script sets tracking cookies and profiles browsing
// behaviour, so it only fires once a visitor has accepted via
// the cookie banner. Loaded in the footer (Klaviyo's own install
// instructions say "before </body>") rather than the head, so it
// never blocks the page render.
// ============================================================

function jaiye_klaviyo_tracking() {
    if ( ! defined( 'JAIYE_KLAVIYO_COMPANY_ID' ) || empty( JAIYE_KLAVIYO_COMPANY_ID ) ) {
        return;
    }
    if ( ! isset( $_COOKIE['jj_cookie_consent'] ) || $_COOKIE['jj_cookie_consent'] !== 'accepted' ) {
        return;
    }
    ?>
    <script async type="text/javascript" src="https://static.klaviyo.com/onsite/js/<?php echo esc_attr( JAIYE_KLAVIYO_COMPANY_ID ); ?>/klaviyo.js?company_id=<?php echo esc_attr( JAIYE_KLAVIYO_COMPANY_ID ); ?>"></script>
    <script type="text/javascript">
    //Initialize Klaviyo object on page load
    !function(){if(!window.klaviyo){window._klOnsite=window._klOnsite||[];try{window.klaviyo=new Proxy({},{get:function(n,i){return"push"===i?function(){var n;(n=window._klOnsite).push.apply(n,arguments)}:function(){for(var n=arguments.length,o=new Array(n),w=0;w<n;w++)o[w]=arguments[w];var t="function"==typeof o[o.length-1]?o.pop():void 0,e=new Promise((function(n){window._klOnsite.push([i].concat(o,[function(i){t&&t(i),n(i)}]))}));return e}}})}catch(n){window.klaviyo=window.klaviyo||[],window.klaviyo.push=function(){var n;(n=window._klOnsite).push.apply(n,arguments)}}}}();
    </script>
    <?php
}
add_action( 'wp_footer', 'jaiye_klaviyo_tracking' );


// ============================================================
// Redirects
// Old addresses that should send visitors (and Google) to a
// new page for good. Add a line to the list: old path => new
// path, both starting and ending with a slash. Any ?query on
// the old address (e.g. UTM tags) is carried across. A new
// address on another site is written out in full.
// ============================================================

function jaiye_redirects() {
    return [
        '/btl-essaouira-edit/' => '/trips/btl-marrakech/',
        // Personal, private group and corporate travel moved to The Jaiye Concierge.
        '/private-groups-celebrations/' => 'https://thejaiyeconcierge.com/services/#groups',
        '/business-desk/'               => 'https://thejaiyeconcierge.com/services/#business',
    ];
}

function jaiye_do_redirects() {
    $path = strtolower( (string) wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) );
    $path = '/' . trim( $path, '/' ) . '/';

    foreach ( jaiye_redirects() as $from => $to ) {
        if ( '/' . trim( strtolower( $from ), '/' ) . '/' !== $path ) {
            continue;
        }
        $query = wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_QUERY );
        if ( 0 === strpos( $to, 'https://' ) ) {
            list( $url, $hash ) = array_pad( explode( '#', $to, 2 ), 2, '' );
            // wp_redirect: these go to our own other site, from the fixed list above.
            wp_redirect( $url . ( $query ? '?' . $query : '' ) . ( $hash ? '#' . $hash : '' ), 301 ); // phpcs:ignore WordPress.Security.SafeRedirect
            exit;
        }
        wp_safe_redirect( home_url( $to ) . ( $query ? '?' . $query : '' ), 301 );
        exit;
    }
}
// Before WordPress's own canonical redirect, which might otherwise send an
// old address somewhere else first.
add_action( 'template_redirect', 'jaiye_do_redirects', 1 );

// Keep redirected addresses out of Rank Math's sitemap.
function jaiye_redirects_out_of_sitemap( $url ) {
    if ( ! is_array( $url ) || empty( $url['loc'] ) ) {
        return $url;
    }
    $path = '/' . trim( strtolower( (string) wp_parse_url( $url['loc'], PHP_URL_PATH ) ), '/' ) . '/';
    return isset( jaiye_redirects()[ $path ] ) ? false : $url;
}
add_filter( 'rank_math/sitemap/entry', 'jaiye_redirects_out_of_sitemap' );
