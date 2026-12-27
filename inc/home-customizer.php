<?php
/**
 * WordPress Customizer settings for the Cyberried custom Homepage.
 *
 * Allows store admins to update Hero slides, Category slugs, Offers,
 * Reviews, Featured product heading, and Instagram links without editing code.
 *
 * @package Motta_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Helper to register a text/url/textarea setting + control concisely.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @param string               $id           Setting ID.
 * @param string               $section      Section ID.
 * @param string               $label        Control label.
 * @param mixed                $default      Default value.
 * @param string               $type         Control type (text, url, textarea).
 */
function cyberried_add_customizer_field( $wp_customize, $id, $section, $label, $default = '', $type = 'text' ) {
	$sanitize = 'sanitize_text_field';
	if ( 'url' === $type ) {
		$sanitize = 'esc_url_raw';
	} elseif ( 'textarea' === $type ) {
		$sanitize = 'sanitize_textarea_field';
	}

	$wp_customize->add_setting(
		$id,
		array(
			'default'           => $default,
			'sanitize_callback' => $sanitize,
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		$id,
		array(
			'label'   => $label,
			'section' => $section,
			'type'    => $type,
		)
	);
}

/**
 * Helper to register a media image picker setting + control.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @param string               $id           Setting ID.
 * @param string               $section      Section ID.
 * @param string               $label        Control label.
 */
function cyberried_add_customizer_image( $wp_customize, $id, $section, $label ) {
	$wp_customize->add_setting(
		$id,
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			$id,
			array(
				'label'     => $label,
				'section'   => $section,
				'mime_type' => 'image',
			)
		)
	);
}

/**
 * Register the Cyberried Home Redesign panel & sections in Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function cyberried_register_home_customizer( $wp_customize ) {
	$wp_customize->add_panel(
		'cyberried_home_panel',
		array(
			'title'       => __( 'Cyberried Home Redesign', 'motta-child' ),
			'description' => __( 'Edit Hero Slider, Categories, Reviews, Offers, Trending Items, and Instagram feed.', 'motta-child' ),
			'priority'    => 35,
		)
	);

	// 1. Hero Slider Section.
	$wp_customize->add_section(
		'cyberried_home_hero',
		array(
			'title' => __( '1. Hero Slider (New / CR7 / Messi)', 'motta-child' ),
			'panel' => 'cyberried_home_panel',
		)
	);

	$hero_defaults = array(
		1 => array(
			'badge'    => 'New Collections 2025/26',
			'title'    => 'Latest Season Jerseys',
			'subtitle' => 'Match-grade embroidery, breathable fabric & iconic club kits delivered across India.',
			'cta'      => 'Shop New Arrivals',
			'slug'     => 'season-jerseys',
		),
		2 => array(
			'badge'    => 'CR7 Legacy Collection',
			'title'    => 'Cristiano Ronaldo Jerseys',
			'subtitle' => 'Iconic Sporting, Manchester, Madrid & Portugal kits curated for true CR7 fans.',
			'cta'      => 'Explore Ronaldo Kits',
			'slug'     => 'cr7-jersey',
		),
		3 => array(
			'badge'    => 'GOAT Edition',
			'title'    => 'Lionel Messi Jerseys',
			'subtitle' => 'Classic Barcelona, Argentina champions & special edition Messi jerseys.',
			'cta'      => 'Explore Messi Kits',
			'slug'     => 'messi-jersey',
		),
	);

	foreach ( $hero_defaults as $i => $defaults ) {
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_badge", 'cyberried_home_hero', "Slide {$i}: Badge", $defaults['badge'] );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_title", 'cyberried_home_hero', "Slide {$i}: Title", $defaults['title'] );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_subtitle", 'cyberried_home_hero', "Slide {$i}: Subtitle", $defaults['subtitle'], 'textarea' );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_cta", 'cyberried_home_hero', "Slide {$i}: Button Text", $defaults['cta'] );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_cat_slug", 'cyberried_home_hero', "Slide {$i}: Category Slug (auto-links if URL empty)", $defaults['slug'] );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_url", 'cyberried_home_hero', "Slide {$i}: Custom Link URL (Optional)", '', 'url' );
		cyberried_add_customizer_image( $wp_customize, "cr_hero_{$i}_image", 'cyberried_home_hero', "Slide {$i}: Banner Image (Recommended 1400x700 WebP)" );
	}

	// 2. Explore Categories Section.
	$wp_customize->add_section(
		'cyberried_home_explore',
		array(
			'title' => __( '2. Explore Categories', 'motta-child' ),
			'panel' => 'cyberried_home_panel',
		)
	);
	cyberried_add_customizer_field( $wp_customize, 'cr_explore_title', 'cyberried_home_explore', 'Section Heading', 'Explore by Category' );
	cyberried_add_customizer_field( $wp_customize, 'cr_explore_subtitle', 'cyberried_home_explore', 'Section Subtitle', 'Jump straight into your favourite club, player, or edition' );
	cyberried_add_customizer_field(
		$wp_customize,
		'cr_explore_slugs',
		'cyberried_home_explore',
		'Category Slugs (comma-separated)',
		'season-jerseys,cr7-jersey,messi-jersey,retro-jersey,embroidery-jersey,special-edition,world-cup-jersey,real-madrid,barcelona-jersey,cricket-jersey'
	);

	// 3. Reviews Section.
	$wp_customize->add_section(
		'cyberried_home_reviews',
		array(
			'title' => __( '3. Customer Reviews', 'motta-child' ),
			'panel' => 'cyberried_home_panel',
		)
	);
	cyberried_add_customizer_field( $wp_customize, 'cr_reviews_title', 'cyberried_home_reviews', 'Section Heading', 'Loved by Jersey Collectors' );
	cyberried_add_customizer_field( $wp_customize, 'cr_reviews_subtitle', 'cyberried_home_reviews', 'Section Subtitle', 'Verified feedback from real football & cricket fans' );

	for ( $i = 1; $i <= 4; $i++ ) {
		cyberried_add_customizer_field( $wp_customize, "cr_review_{$i}_name", 'cyberried_home_reviews', "Review {$i}: Customer Name (Optional override)", '' );
		cyberried_add_customizer_field( $wp_customize, "cr_review_{$i}_text", 'cyberried_home_reviews', "Review {$i}: Quote (Optional override)", '', 'textarea' );
		cyberried_add_customizer_field( $wp_customize, "cr_review_{$i}_tag", 'cyberried_home_reviews', "Review {$i}: Product / City Tag", '' );
	}

	// 4. Offers Slider Section.
	$wp_customize->add_section(
		'cyberried_home_offers',
		array(
			'title' => __( '4. Offers Slider', 'motta-child' ),
			'panel' => 'cyberried_home_panel',
		)
	);
	cyberried_add_customizer_field( $wp_customize, 'cr_offers_title', 'cyberried_home_offers', 'Section Heading', 'Exclusive Store Offers' );

	$offer_defaults = array(
		1 => array(
			'badge' => 'Clearance Deal',
			'title' => 'Clearance Sale Jerseys',
			'desc'  => 'Limited stock retro & club classics at special drop prices.',
			'code'  => '',
			'cta'   => 'Shop Clearance',
			'url'   => '/product-category/clearance-sale/',
		),
		2 => array(
			'badge' => 'Season Drop',
			'title' => '2025/26 New Arrivals',
			'desc'  => 'Freshly stocked embroidered & player-version jerseys.',
			'code'  => '',
			'cta'   => 'View New Drops',
			'url'   => '/product-category/season-jerseys/',
		),
		3 => array(
			'badge' => 'Fan Favourites',
			'title' => 'Retro & Classic Kits',
			'desc'  => 'Timeless football nostalgia from 90s & 2000s legends.',
			'code'  => '',
			'cta'   => 'Browse Retro',
			'url'   => '/product-category/retro-jersey/',
		),
		4 => array(
			'badge' => 'Special Edition',
			'title' => 'World Cup & Cricket',
			'desc'  => 'International tournament kits & IPL fan editions.',
			'code'  => '',
			'cta'   => 'Explore All',
			'url'   => '/product-category/special-edition/',
		),
	);

	foreach ( $offer_defaults as $i => $defaults ) {
		cyberried_add_customizer_field( $wp_customize, "cr_offer_{$i}_badge", 'cyberried_home_offers', "Offer {$i}: Badge", $defaults['badge'] );
		cyberried_add_customizer_field( $wp_customize, "cr_offer_{$i}_title", 'cyberried_home_offers', "Offer {$i}: Title", $defaults['title'] );
		cyberried_add_customizer_field( $wp_customize, "cr_offer_{$i}_desc", 'cyberried_home_offers', "Offer {$i}: Description", $defaults['desc'] );
		cyberried_add_customizer_field( $wp_customize, "cr_offer_{$i}_code", 'cyberried_home_offers', "Offer {$i}: Coupon Code (Optional)", $defaults['code'] );
		cyberried_add_customizer_field( $wp_customize, "cr_offer_{$i}_cta", 'cyberried_home_offers', "Offer {$i}: Button Label", $defaults['cta'] );
		cyberried_add_customizer_field( $wp_customize, "cr_offer_{$i}_url", 'cyberried_home_offers', "Offer {$i}: Link Path or URL", $defaults['url'] );
	}

	// 5. Featured / Trending Products Section.
	$wp_customize->add_section(
		'cyberried_home_trending',
		array(
			'title' => __( '5. Featured / Trending Items', 'motta-child' ),
			'panel' => 'cyberried_home_panel',
		)
	);
	cyberried_add_customizer_field( $wp_customize, 'cr_trending_title', 'cyberried_home_trending', 'Section Heading', 'Trending & Featured Kits' );
	cyberried_add_customizer_field( $wp_customize, 'cr_trending_subtitle', 'cyberried_home_trending', 'Section Subtitle', 'Most-picked jerseys right now on Cyberried Store' );

	// 6. Instagram Community Section.
	$wp_customize->add_section(
		'cyberried_home_instagram',
		array(
			'title' => __( '6. Instagram Feed (Bottom)', 'motta-child' ),
			'panel' => 'cyberried_home_panel',
		)
	);
	cyberried_add_customizer_field( $wp_customize, 'cr_ig_title', 'cyberried_home_instagram', 'Section Heading', 'Spotted on Instagram' );
	cyberried_add_customizer_field( $wp_customize, 'cr_ig_handle', 'cyberried_home_instagram', 'Instagram Handle', '@cyberried_store' );
	cyberried_add_customizer_field( $wp_customize, 'cr_ig_profile_url', 'cyberried_home_instagram', 'Instagram Profile URL', 'https://www.instagram.com/cyberried_store/', 'url' );

	for ( $i = 1; $i <= 6; $i++ ) {
		cyberried_add_customizer_image( $wp_customize, "cr_ig_{$i}_image", 'cyberried_home_instagram', "Instagram Tile {$i}: Image (Optional)" );
		cyberried_add_customizer_field( $wp_customize, "cr_ig_{$i}_url", 'cyberried_home_instagram', "Instagram Tile {$i}: Post/Reel URL (Optional)", '', 'url' );
	}
}
add_action( 'customize_register', 'cyberried_register_home_customizer' );
