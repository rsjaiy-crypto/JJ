<?php
/**
 * Client Love page: the reviews, and a one-off step that adds the page.
 *
 * To add someone's photo, save it as assets/images/love/{photo}.jpg using the
 * 'photo' name below, and describe it in 'alt'. Until the file is there, the
 * review shows as words only. Only use a photo of the person who wrote it.
 *
 * Quotes are the clients' own words and spelling. Shorten them, but don't
 * reword them.
 */

defined( 'ABSPATH' ) || exit;

function jj_client_love_reviews() {
    return [
        [
            'quote' => 'Steph gave me the feeling that I could truly enjoy my holiday because everything was taken care of. She communicated everything in a timely fashion and really helped us relax and enjoy the destination. Even when things go awry, and they always do while traveling, Steph made sure that for all of us the experience was seamless. And besides all that, she was an absolute joy to be around.',
            'name'  => 'Anca B',
            'from'  => 'Vancouver, Canada',
            'trip'  => 'Group trip · Medellín, Colombia, with Remote Year',
            'photo' => 'anca',
            'alt'   => 'Anca on the trip',
        ],
        [
            'quote' => 'Steph helped me navigate through almost everything a traveler deems a nightmare, including a stolen passport in a foreign land where we didn\'t speak the language, which required an emergency visa and an emergency passport, all within 24-36 hours.',
            'name'  => 'Ron S',
            'from'  => 'West Virginia, USA',
            'trip'  => 'Six months of group travel · Vietnam to Mexico, with Remote Year',
            'photo' => 'ron',
            'alt'   => 'Ron on the trip',
        ],
        [
            'quote' => 'They coordinated the boring stuff but also recommended and organized unique experiences that allowed me to connect with the culture of wherever I was and saved me from having a cookie cutter experience. They really listened to what I wanted out of my trip and made it just what I hoped for!',
            'name'  => 'Caroline S',
            'from'  => 'Denver, Colorado, USA',
            'trip'  => 'Solo and group travel · Lisbon and Valencia',
            'photo' => 'caroline',
            'alt'   => 'Caroline on the trip',
        ],
        [
            'quote' => 'You took the stress off me and saved me time. Your knowledge was helpful and made the process effortless. Would highly recommend to others.',
            'name'  => 'Vash N',
            'from'  => 'Scotland',
            'trip'  => 'Group travel · Hanoi, Chiang Mai, Bali, Osaka and Buenos Aires, with Remote Year',
            'photo' => 'vash',
            'alt'   => 'Vash on the trip',
        ],
    ];
}

/** The address of a photo in assets/images/love, or '' if it isn't there yet. */
function jj_client_love_photo( $name ) {
    $file = '/assets/images/love/' . $name . '.jpg';
    $path = get_template_directory() . $file;
    return file_exists( $path ) ? get_template_directory_uri() . $file . '?v=' . filemtime( $path ) : '';
}

/** Adds the page once. If Steph later edits or removes it, it's left alone. */
function jj_client_love_add_page() {
    if ( get_option( 'jj_client_love_page_added' ) ) {
        return;
    }
    update_option( 'jj_client_love_page_added', 1 );
    if ( get_page_by_path( 'client-love' ) ) {
        return;
    }
    wp_insert_post( [
        'post_type'      => 'page',
        'post_status'    => 'publish',
        'post_title'     => 'Client Love',
        'post_name'      => 'client-love',
        'comment_status' => 'closed',
        'page_template'  => 'client-love.php',
        'meta_input'     => [
            'rank_math_description' => 'What travellers say about group trips with Steph, the founder and host of Jaiye Journeys, in their own words.',
        ],
    ] );
}
add_action( 'init', 'jj_client_love_add_page', 20 );

/**
 * A plainer Client Love page was made by hand in WordPress on 1 January 2027,
 * just before this design went live. Steph chose this design, so this switches
 * that page to it, once. The page's own text stays saved in WordPress.
 */
function jj_client_love_use_template() {
    if ( get_option( 'jj_client_love_template_set' ) ) {
        return;
    }
    $page = get_page_by_path( 'client-love' );
    if ( ! $page ) {
        return;
    }
    update_option( 'jj_client_love_template_set', 1 );
    update_post_meta( $page->ID, '_wp_page_template', 'client-love.php' );
    clean_post_cache( $page->ID );
}
add_action( 'init', 'jj_client_love_use_template', 21 );
