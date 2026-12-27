<?php
/**
 * WordPress Customizer settings for the Cyberried custom Homepage.
 *
 * Allows store admins to upload custom Hero photos (Desktop & Mobile),
 * choose Split vs Full-Bleed Banner layout, and edit Categories, Reviews,
 * Offers, Trending heading, and Instagram tiles without editing code.
 *
 * @package Motta_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Helper to register a text/url/textarea/select setting + control concisely.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @param string               $id           Setting ID.
 * @param string               $section      Section ID.
 * @param string               $label        Control label.
 * @param mixed                $default      Default value.
 * @param string               $type         Control type (text, url, textarea, select).
 * @param array                $choices      Optional select choices.
 */
function cyberried_add_customizer_field( $wp_customize, $id, $section, $label, $default = '', $type = 'text', $choices = array() ) {
	$sanitize = 'sanitize_text_field';
	if ( 'url' === $type ) {
		$sanitize = 'esc_url_raw';
	} elseif ( 'textarea' === $type ) {
		$sanitize = 'sanitize_textarea_field';
	} elseif ( 'select' === $type ) {
		$sanitize = 'sanitize_key';
	}

	$wp_customize->add_setting(
		$id,
		array(
			'default'           => $default,
			'sanitize_callback' => $sanitize,
			'transport'         => 'refresh',
		)
	);

	$args = array(
		'label'   => $label,
		'section' => $section,
		'type'    => $type,
	);

	if ( 'select' === $type && ! empty( $choices ) ) {
		$args['choices'] = $choices;
	}

	$wp_customize->add_control( $id, $args );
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
			'description' => __( 'Upload custom Hero photos, edit Categories, Reviews, Offers, Trending Items, and Instagram feed.', 'motta-child' ),
			'priority'    => 35,
		)
	);

	// 1. Hero Slider Section (up to 5 slides).
	$wp_customize->add_section(
		'cyberried_home_hero',
		array(
			'title'       => __( '1. Hero Slider (Photos & Collections)', 'motta-child' ),
			'description' => __( 'Slides 1-3 are active by default. Slides 4-5 appear automatically when you add a Title or Image.', 'motta-child' ),
			'panel'       => 'cyberried_home_panel',
		)
	);

	$hero_defaults = array(
		1 => array(
			'badge'    => 'New season 2025/26',
			'title'    => 'Latest matchday & fan jerseys',
			'subtitle' => 'Match-grade embroidery, breathable fabric, and fresh club drops shipped across India.',
			'cta'      => 'Shop new arrivals',
			'slug'     => 'season-jerseys',
			'layout'   => 'split',
		),
		2 => array(
			'badge'    => 'CR7 collection',
			'title'    => 'Cristiano Ronaldo iconic kits',
			'subtitle' => 'Classic Sporting, Manchester, Madrid, and Portugal editions curated for CR7 fans.',
			'cta'      => 'Explore Ronaldo kits',
			'slug'     => 'cr7-jersey',
			'layout'   => 'split',
		),
		3 => array(
			'badge'    => 'Messi collection',
			'title'    => 'Lionel Messi legacy jerseys',
			'subtitle' => 'Barcelona retro classics, Argentina world champion kits, and special player editions.',
			'cta'      => 'Explore Messi kits',
			'slug'     => 'messi-jersey',
			'layout'   => 'split',
		),
		4 => array(
			'badge'    => '',
			'title'    => '',
			'subtitle' => '',
			'cta'      => 'Shop collection',
			'slug'     => '',
			'layout'   => 'banner',
		),
		5 => array(
			'badge'    => '',
			'title'    => '',
			'subtitle' => '',
			'cta'      => 'Shop collection',
			'slug'     => '',
			'layout'   => 'banner',
		),
	);

	$layout_choices = array(
		'split'  => __( 'Split Showcase (Text left + Kit photo right)', 'motta-child' ),
		'banner' => __( 'Full-Bleed Photo Banner (Custom wide photo background)', 'motta-child' ),
	);

	foreach ( $hero_defaults as $i => $defaults ) {
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_layout", 'cyberried_home_hero', "Slide {$i}: Display Style", $defaults['layout'], 'select', $layout_choices );
		cyberried_add_customizer_image( $wp_customize, "cr_hero_{$i}_image", 'cyberried_home_hero', "Slide {$i}: Desktop Photo (1440x620 for Banner / 800x600 for Split)" );
		cyberried_add_customizer_image( $wp_customize, "cr_hero_{$i}_mobile_image", 'cyberried_home_hero', "Slide {$i}: Mobile Photo (Optional, e.g. 800x900)" );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_badge", 'cyberried_home_hero', "Slide {$i}: Small Label", $defaults['badge'] );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_title", 'cyberried_home_hero', "Slide {$i}: Headline", $defaults['title'] );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_subtitle", 'cyberried_home_hero', "Slide {$i}: Subtitle", $defaults['subtitle'], 'textarea' );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_cta", 'cyberried_home_hero', "Slide {$i}: Button Label", $defaults['cta'] );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_cat_slug", 'cyberried_home_hero', "Slide {$i}: Category Slug (auto-links if URL empty)", $defaults['slug'] );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_url", 'cyberried_home_hero', "Slide {$i}: Custom Link URL (Optional)", '', 'url' );
	}

	// 2. Explore Categories Section.
	$wp_customize->add_section(
		'cyberried_home_explore',
		array(
			'title' => __( '2. Explore Categories', 'motta-child' ),
			'panel' => 'cyberried_home_panel',
		)
	);
	cyberried_add_customizer_field( $wp_customize, 'cr_explore_title', 'cyberried_home_explore', 'Section Heading', 'Explore by category' );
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
	cyberried_add_customizer_field( $wp_customize, 'cr_reviews_title', 'cyberried_home_reviews', 'Section Heading', 'Loved by jersey collectors' );
	cyberried_add_customizer_field( $wp_customize, 'cr_reviews_subtitle', 'cyberried_home_reviews', 'Section Subtitle', 'Verified feedback from football and cricket fans across India' );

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
	cyberried_add_customizer_field( $wp_customize, 'cr_offers_title', 'cyberried_home_offers', 'Section Heading', 'Current store offers' );

	$offer_defaults = array(
		1 => array(
			'badge' => 'Clearance deal',
			'title' => 'Clearance sale jerseys',
			'desc'  => 'Limited-stock retro and club kits at reduced drop prices.',
			'code'  => '',
			'cta'   => 'Shop clearance',
			'url'   => '/product-category/clearance-sale/',
		),
		2 => array(
			'badge' => 'Season drop',
			'title' => '2025/26 new arrivals',
			'desc'  => 'Freshly stocked embroidered and player-version jerseys.',
			'code'  => '',
			'cta'   => 'View new drops',
			'url'   => '/product-category/season-jerseys/',
		),
		3 => array(
			'badge' => 'Retro archive',
			'title' => 'Classic 90s & 2000s kits',
			'desc'  => 'Timeless football nostalgia recreated with crisp crest detail.',
			'code'  => '',
			'cta'   => 'Browse retro',
			'url'   => '/product-category/retro-jersey/',
		),
		4 => array(
			'badge' => 'Special edition',
			'title' => 'World Cup & cricket kits',
			'desc'  => 'International tournament jerseys and IPL fan editions.',
			'code'  => '',
			'cta'   => 'Explore editions',
			'url'   => '/product-category/special-edition/',
		),
	);

	foreach ( $offer_defaults as $i => $defaults ) {
		cyberried_add_customizer_field( $wp_customize, "cr_offer_{$i}_badge", 'cyberried_home_offers', "Offer {$i}: Label", $defaults['badge'] );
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
	cyberried_add_customizer_field( $wp_customize, 'cr_trending_title', 'cyberried_home_trending', 'Section Heading', 'Trending & featured kits' );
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
