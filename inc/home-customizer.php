<?php
/**
 * WordPress Customizer settings for the Cyberried custom Homepage & Top Marquee.
 *
 * Allows store admins to edit the Top Moving Bar text, Hero photos & modes,
 * 3-row Category Icon Grid labels/slugs/View-all links, Reviews, Offers,
 * Trending heading, and Instagram without editing code.
 *
 * @package Motta_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Helper to register a text/url/textarea/select/checkbox/number setting + control concisely.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @param string               $id           Setting ID.
 * @param string               $section      Section ID.
 * @param string               $label        Control label.
 * @param mixed                $default      Default value.
 * @param string               $type         Control type.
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
	} elseif ( 'checkbox' === $type ) {
		$sanitize = 'wp_validate_boolean';
	} elseif ( 'number' === $type ) {
		$sanitize = 'absint';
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
 * Helper to register a WordPress color picker setting + control.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @param string               $id           Setting ID.
 * @param string               $section      Section ID.
 * @param string               $label        Control label.
 * @param string               $default      Default hex color.
 */
function cyberried_add_customizer_color( $wp_customize, $id, $section, $label, $default = '#075bd5' ) {
	$wp_customize->add_setting(
		$id,
		array(
			'default'           => $default,
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			$id,
			array(
				'label'   => $label,
				'section' => $section,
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
			'description' => __( 'Edit Top Moving Bar, Hero Slider photos, Category Icon Grid, Reviews, Offers, Trending, and Instagram.', 'motta-child' ),
			'priority'    => 35,
		)
	);

	// 0. Top Moving Marquee Bar.
	$wp_customize->add_section(
		'cyberried_home_marquee',
		array(
			'title'       => __( '0. Top Moving Bar (Announcement)', 'motta-child' ),
			'description' => __( 'Write messages separated by | (pipe) or one per line. Changes scroll smoothly at the very top.', 'motta-child' ),
			'panel'       => 'cyberried_home_panel',
		)
	);
	cyberried_add_customizer_field( $wp_customize, 'cr_marquee_enabled', 'cyberried_home_marquee', 'Enable Top Moving Bar', true, 'checkbox' );
	cyberried_add_customizer_field(
		$wp_customize,
		'cr_marquee_scope',
		'cyberried_home_marquee',
		'Where to Display',
		'home',
		'select',
		array(
			'home' => __( 'Homepage Only', 'motta-child' ),
			'all'  => __( 'All Store Pages', 'motta-child' ),
		)
	);
	cyberried_add_customizer_field(
		$wp_customize,
		'cr_marquee_text',
		'cyberried_home_marquee',
		'Moving Bar Messages (Separate with | or new line)',
		"FREE SHIPPING ON ORDERS ₹999+ | EMBROIDERED LOGOS, NOT PRINTED | 7-DAY EASY RETURNS | 2026-27 SEASON LIVE NOW | SHIPS PAN-INDIA",
		'textarea'
	);
	cyberried_add_customizer_field( $wp_customize, 'cr_marquee_link', 'cyberried_home_marquee', 'Click Link URL (Optional)', '', 'url' );
	cyberried_add_customizer_field( $wp_customize, 'cr_marquee_speed', 'cyberried_home_marquee', 'Scroll Duration in Seconds (14-60, lower = faster)', 28, 'number' );
	cyberried_add_customizer_field( $wp_customize, 'cr_accent_font_enabled', 'cyberried_home_marquee', 'Use Cyberried Logo-Style Script Accent on Headings', true, 'checkbox' );
	cyberried_add_customizer_field( $wp_customize, 'cr_accent_font_url', 'cyberried_home_marquee', 'Custom Logo Script Font URL (.woff2 / .ttf - Optional)', '', 'url' );

	// 1. Hero Slider Section (up to 5 slides).
	$wp_customize->add_section(
		'cyberried_home_hero',
		array(
			'title'       => __( '1. Hero Slider (Photos & Collections)', 'motta-child' ),
			'description' => __( 'Slides 1-4 are active by default (Slide 4 highlights Custom Team Jerseys · Min. 5 Pieces). Slide 5 activates when you add a Title or Image.', 'motta-child' ),
			'panel'       => 'cyberried_home_panel',
		)
	);

	$hero_defaults = array(
		1 => array(
			'badge'    => 'Season 2026/27 · Just landed',
			'title'    => 'Fresh 2026/27 season kits.',
			'subtitle' => 'Match-grade embroidery, breathable fabric, and fresh club drops shipped across India.',
			'cta'      => 'Shop new arrivals',
			'slug'     => 'season-jerseys',
			'layout'   => 'split',
			'vibe'     => 'cobalt',
		),
		2 => array(
			'badge'    => 'CR7 special edition',
			'title'    => 'Ronaldo. Every iconic club kit.',
			'subtitle' => 'Sporting, Manchester, Real Madrid & Portugal editions curated for CR7 fans.',
			'cta'      => 'Shop CR7 edition',
			'slug'     => 'cr7-jersey',
			'layout'   => 'split',
			'vibe'     => 'gold',
		),
		3 => array(
			'badge'    => 'Messi legacy',
			'title'    => 'Lionel Messi iconic jerseys.',
			'subtitle' => 'Barcelona classics, Argentina world champion kits & rare collector editions.',
			'cta'      => 'Shop Messi edition',
			'slug'     => 'messi-jersey',
			'layout'   => 'split',
			'vibe'     => 'cyan',
		),
		4 => array(
			'badge'    => 'Customization Available · Min. 5 Pcs',
			'title'    => 'Custom team jerseys for your squad.',
			'subtitle' => 'Add custom player names, back numbers, club logos & sponsor prints. Minimum 5 pieces per order.',
			'cta'      => 'Customize Now (5+ Pcs)',
			'slug'     => '',
			'layout'   => 'split',
			'vibe'     => 'emerald',
		),
		5 => array(
			'badge'    => '',
			'title'    => '',
			'subtitle' => '',
			'cta'      => 'Shop collection',
			'slug'     => '',
			'layout'   => 'banner',
			'vibe'     => 'crimson',
		),
	);

	$layout_choices = array(
		'split'  => __( 'Split Showcase (Text left + Kit photo right)', 'motta-child' ),
		'banner' => __( 'Full-Bleed Photo Banner (Custom wide photo background)', 'motta-child' ),
	);

	$vibe_choices = array(
		'cobalt'  => __( 'Matchday Cobalt (Electric Blue Stadium)', 'motta-child' ),
		'gold'    => __( 'Championship Gold (Warm Amber Floodlights)', 'motta-child' ),
		'cyan'    => __( 'Albiceleste Cyan (Night Pitch Teal)', 'motta-child' ),
		'emerald' => __( 'Classic Pitch Emerald', 'motta-child' ),
		'crimson' => __( 'Derby Night Crimson', 'motta-child' ),
		'light'   => __( 'Clean Minimal Light', 'motta-child' ),
	);

	foreach ( $hero_defaults as $i => $defaults ) {
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_layout", 'cyberried_home_hero', "Slide {$i}: Display Style", $defaults['layout'], 'select', $layout_choices );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_vibe", 'cyberried_home_hero', "Slide {$i}: Stadium Vibe Theme", $defaults['vibe'], 'select', $vibe_choices );
		cyberried_add_customizer_image( $wp_customize, "cr_hero_{$i}_bg_image", 'cyberried_home_hero', "Slide {$i}: Stadium Backdrop Photo (Optional Override)" );
		cyberried_add_customizer_image( $wp_customize, "cr_hero_{$i}_image", 'cyberried_home_hero', "Slide {$i}: Desktop Photo (1440x620 for Banner / 800x600 for Split)" );
		cyberried_add_customizer_image( $wp_customize, "cr_hero_{$i}_mobile_image", 'cyberried_home_hero', "Slide {$i}: Mobile Photo (Optional)" );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_badge", 'cyberried_home_hero', "Slide {$i}: Small Label", $defaults['badge'] );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_title", 'cyberried_home_hero', "Slide {$i}: Headline", $defaults['title'] );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_subtitle", 'cyberried_home_hero', "Slide {$i}: Subtitle", $defaults['subtitle'], 'textarea' );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_cta", 'cyberried_home_hero', "Slide {$i}: Button Label", $defaults['cta'] );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_cat_slug", 'cyberried_home_hero', "Slide {$i}: Category Slug", $defaults['slug'] );
		cyberried_add_customizer_field( $wp_customize, "cr_hero_{$i}_url", 'cyberried_home_hero', "Slide {$i}: Custom Link URL (Optional)", '', 'url' );
	}

	// 1A. Trust Highlights Bar (Directly Below Hero Slider).
	$wp_customize->add_section(
		'cyberried_home_trust',
		array(
			'title'       => __( '1A. Trust Highlights Bar (3 Badges)', 'motta-child' ),
			'description' => __( 'Shown directly below the Hero Slider.', 'motta-child' ),
			'panel'       => 'cyberried_home_panel',
		)
	);
	cyberried_add_customizer_field( $wp_customize, 'cr_trust_enabled', 'cyberried_home_trust', 'Enable Trust Highlights Bar', true, 'checkbox' );
	cyberried_add_customizer_field(
		$wp_customize,
		'cr_trust_style',
		'cyberried_home_trust',
		'Bar Theme Style',
		'ice',
		'select',
		array(
			'ice'      => __( 'Cyberried Light Blue (Default)', 'motta-child' ),
			'cobalt'   => __( 'Cyberried Brand Blue (Bold)', 'motta-child' ),
			'midnight' => __( 'Matchday Midnight Navy (Dark)', 'motta-child' ),
			'custom'   => __( 'Custom Colors (Use pickers below)', 'motta-child' ),
		)
	);
	cyberried_add_customizer_color( $wp_customize, 'cr_trust_bg_color', 'cyberried_home_trust', 'Custom Background Color', '#075bd5' );
	cyberried_add_customizer_color( $wp_customize, 'cr_trust_text_color', 'cyberried_home_trust', 'Custom Text Color', '#ffffff' );
	cyberried_add_customizer_color( $wp_customize, 'cr_trust_icon_color', 'cyberried_home_trust', 'Custom Icon Color', '#7dd3fc' );
	cyberried_add_customizer_field( $wp_customize, 'cr_trust_1_line1', 'cyberried_home_trust', 'Badge 1: Line 1', '7 Days Return' );
	cyberried_add_customizer_field( $wp_customize, 'cr_trust_1_line2', 'cyberried_home_trust', 'Badge 1: Line 2', 'and Exchange' );
	cyberried_add_customizer_field( $wp_customize, 'cr_trust_2_line1', 'cyberried_home_trust', 'Badge 2: Line 1', 'Free and Fast' );
	cyberried_add_customizer_field( $wp_customize, 'cr_trust_2_line2', 'cyberried_home_trust', 'Badge 2: Line 2', 'Shipping' );
	cyberried_add_customizer_field( $wp_customize, 'cr_trust_3_line1', 'cyberried_home_trust', 'Badge 3: Line 1', '24/7 Customer' );
	cyberried_add_customizer_field( $wp_customize, 'cr_trust_3_line2', 'cyberried_home_trust', 'Badge 3: Line 2', 'Care' );

	// 1B. Deal of the Week Section.
	$wp_customize->add_section(
		'cyberried_home_dotw',
		array(
			'title'       => __( '1B. Deal of the Week (Auto-Fetch)', 'motta-child' ),
			'description' => __( 'Automatically pulls in-stock jerseys from the Deal of the Week WooCommerce category.', 'motta-child' ),
			'panel'       => 'cyberried_home_panel',
		)
	);
	cyberried_add_customizer_field( $wp_customize, 'cr_dotw_enabled', 'cyberried_home_dotw', 'Enable Deal of the Week Section', true, 'checkbox' );
	cyberried_add_customizer_field( $wp_customize, 'cr_dotw_title', 'cyberried_home_dotw', 'Animated Heading Text', 'Deal of the Week' );
	cyberried_add_customizer_field( $wp_customize, 'cr_dotw_slug', 'cyberried_home_dotw', 'Category Slug', 'deal-of-the-week' );
	cyberried_add_customizer_field( $wp_customize, 'cr_dotw_show_countdown', 'cyberried_home_dotw', 'Show Weekly Countdown Timer', true, 'checkbox' );

	// 2. Category Icon Grid (3 Rows driven by categories.json + editable overrides).
	$wp_customize->add_section(
		'cyberried_home_explore',
		array(
			'title'       => __( '2. Category Icon Grid (3 Rows)', 'motta-child' ),
			'description' => __( 'Edit headings, View all links, or icon labels. Leave View all URL blank to omit the link.', 'motta-child' ),
			'panel'       => 'cyberried_home_panel',
		)
	);

	$section_defaults = array(
		1 => array(
			'title'    => 'Categories',
			'view_all' => '/shop/',
		),
		2 => array(
			'title'    => 'Shop by Player',
			'view_all' => '/product-category/jersey/',
		),
		3 => array(
			'title'    => 'Shop by Club',
			'view_all' => '/product-category/jersey/',
		),
	);

	foreach ( $section_defaults as $sec_idx => $sec_def ) {
		cyberried_add_customizer_field( $wp_customize, "cr_cat_row_{$sec_idx}_title", 'cyberried_home_explore', "Row {$sec_idx}: Section Title", $sec_def['title'] );
		cyberried_add_customizer_field( $wp_customize, "cr_cat_row_{$sec_idx}_view_all", 'cyberried_home_explore', "Row {$sec_idx}: View All Path/URL (blank = omit)", $sec_def['view_all'] );
	}

	$item_defaults = array(
		1  => array( 'label' => 'Football Jerseys', 'slug' => 'jersey' ),
		2  => array( 'label' => 'Cricket Jerseys', 'slug' => 'cricket-jersey' ),
		3  => array( 'label' => 'T-Shirts', 'slug' => 't-shirt' ),
		4  => array( 'label' => 'Shorts', 'slug' => 'shorts' ),
		5  => array( 'label' => 'CR7 Jerseys', 'slug' => 'cr7-jersey' ),
		6  => array( 'label' => 'Messi Jerseys', 'slug' => 'messi-jersey' ),
		7  => array( 'label' => 'Maldini Jerseys', 'slug' => 'maldini-jersey' ),
		8  => array( 'label' => 'Beckham Jerseys', 'slug' => 'david-beckham' ),
		9  => array( 'label' => 'Barcelona Jerseys', 'slug' => 'barcelona-jersey' ),
		10 => array( 'label' => 'Real Madrid Jerseys', 'slug' => 'real-madrid' ),
		11 => array( 'label' => 'Man United Jerseys', 'slug' => 'manchester-united' ),
		12 => array( 'label' => 'Bayern Jerseys', 'slug' => 'bayern-munich-jersey' ),
	);

	foreach ( $item_defaults as $idx => $def ) {
		cyberried_add_customizer_field( $wp_customize, "cr_cat_item_{$idx}_label", 'cyberried_home_explore', "Icon {$idx}: Editable Label", $def['label'] );
		cyberried_add_customizer_field( $wp_customize, "cr_cat_item_{$idx}_slug", 'cyberried_home_explore', "Icon {$idx}: Category Slug", $def['slug'] );
	}

	// 3. Reviews Section (Google Places API + WooCommerce Store Reviews).
	$wp_customize->add_section(
		'cyberried_home_reviews',
		array(
			'title'       => __( '3. Customer Reviews (Google API)', 'motta-child' ),
			'description' => __( 'Connect Google Places API (New) to show live Google Rating & rotating reviews cached every 24 hours.', 'motta-child' ),
			'panel'       => 'cyberried_home_panel',
		)
	);
	cyberried_add_customizer_field( $wp_customize, 'cr_reviews_title', 'cyberried_home_reviews', 'Section Heading', 'What fans are saying.' );
	cyberried_add_customizer_field( $wp_customize, 'cr_reviews_subtitle', 'cyberried_home_reviews', 'Fallback Subtitle (used before Google API connects)', 'Over 10,000+ orders shipped · 4.8★ average rating' );
	cyberried_add_customizer_field( $wp_customize, 'cr_google_place_id', 'cyberried_home_reviews', 'Google Place ID (e.g. ChIJ...)', '' );
	cyberried_add_customizer_field( $wp_customize, 'cr_google_api_key', 'cyberried_home_reviews', 'Google Places API Key (Server-side only)', '' );
	cyberried_add_customizer_field( $wp_customize, 'cr_google_maps_url', 'cyberried_home_reviews', 'Google Maps Business Link (Read/Write Reviews)', '', 'url' );
	cyberried_add_customizer_field(
		$wp_customize,
		'cr_google_min_rating',
		'cyberried_home_reviews',
		'Minimum Star Rating to Show',
		'4',
		'select',
		array(
			'4' => __( '4 Stars & Above', 'motta-child' ),
			'5' => __( '5 Stars Only', 'motta-child' ),
		)
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		cyberried_add_customizer_field( $wp_customize, "cr_review_{$i}_name", 'cyberried_home_reviews', "Manual Review {$i}: Customer Name (Optional)", '' );
		cyberried_add_customizer_field( $wp_customize, "cr_review_{$i}_text", 'cyberried_home_reviews', "Manual Review {$i}: Quote (Optional)", '', 'textarea' );
		cyberried_add_customizer_field( $wp_customize, "cr_review_{$i}_tag", 'cyberried_home_reviews', "Manual Review {$i}: Product / City Tag", '' );
	}

	// 4. Offers & Social Invites Slider Section (Mockup Banner Cards with Custom Colors & Right 3D Visuals).
	$wp_customize->add_section(
		'cyberried_home_offers',
		array(
			'title'       => __( '4. Offers & Social Slider (WhatsApp / IG / YT)', 'motta-child' ),
			'description' => __( 'Compact rounded banner cards matching the mockup: set background color, text color, button color, right-side PNG/WebP graphic, and WhatsApp Group / Instagram / YouTube / Offer links. Card 6 activates when you enter a Title or Image.', 'motta-child' ),
			'panel'       => 'cyberried_home_panel',
		)
	);
	cyberried_add_customizer_field( $wp_customize, 'cr_offers_title', 'cyberried_home_offers', 'Section Heading', 'Current store offers' );

	$offer_defaults = array(
		1 => array(
			'badge'      => 'SPECIAL OFFER COUPON',
			'title'      => 'SPECIAL',
			'desc'       => 'Extra 10% Off For All Orders',
			'code'       => '',
			'cta'        => 'Buy Now',
			'url'        => '/shop/',
			'bg_color'   => '#d7dbe0',
			'text_color' => '#262862',
			'btn_color'  => '#262862',
		),
		2 => array(
			'badge'      => 'WHATSAPP VIP GROUP',
			'title'      => 'JOIN SQUAD',
			'desc'       => 'Daily jersey drops, restocks & exclusive deals',
			'code'       => '',
			'cta'        => 'Join Group',
			'url'        => 'https://wa.me/919656992237?text=Hi%20Cyberried%20Store%2C%20please%20add%20me%20to%20your%20WhatsApp%20VIP%20Jersey%20Group',
			'bg_color'   => '#dcfce7',
			'text_color' => '#064e3b',
			'btn_color'  => '#15803d',
		),
		3 => array(
			'badge'      => 'FOLLOW ON INSTAGRAM',
			'title'      => '@CYBERRIED',
			'desc'       => 'Matchday reels, restocks & customer tags',
			'code'       => '',
			'cta'        => 'Follow Us',
			'url'        => 'https://www.instagram.com/cyberried_store/',
			'bg_color'   => '#fce7f3',
			'text_color' => '#6b1140',
			'btn_color'  => '#db2777',
		),
		4 => array(
			'badge'      => 'WATCH ON YOUTUBE',
			'title'      => 'CYBERRIED TV',
			'desc'       => 'Kit unboxing, fabric closeups & reviews',
			'code'       => '',
			'cta'        => 'Subscribe',
			'url'        => 'https://www.youtube.com/',
			'bg_color'   => '#fee2e2',
			'text_color' => '#7f1d1d',
			'btn_color'  => '#dc2626',
		),
		5 => array(
			'badge'      => 'CLEARANCE DEAL',
			'title'      => 'COMBO PACKS',
			'desc'       => 'Bundle retro & season kits at reduced prices',
			'code'       => '',
			'cta'        => 'Buy Now',
			'url'        => '/product-category/clearance-sale/',
			'bg_color'   => '#e0f2fe',
			'text_color' => '#0c4a6e',
			'btn_color'  => '#075bd5',
		),
		6 => array(
			'badge'      => 'LIMITED OFFER',
			'title'      => '',
			'desc'       => '',
			'code'       => '',
			'cta'        => 'Buy Now',
			'url'        => '/shop/',
			'bg_color'   => '#f3e8ff',
			'text_color' => '#4c1d95',
			'btn_color'  => '#7c3aed',
		),
	);

	foreach ( $offer_defaults as $i => $defaults ) {
		cyberried_add_customizer_image( $wp_customize, "cr_offer_{$i}_image", 'cyberried_home_offers', "Offer {$i}: Right-Side Image / PNG Icon (Optional Override)" );
		cyberried_add_customizer_color( $wp_customize, "cr_offer_{$i}_bg_color", 'cyberried_home_offers', "Offer {$i}: Card Background Color", $defaults['bg_color'] );
		cyberried_add_customizer_color( $wp_customize, "cr_offer_{$i}_text_color", 'cyberried_home_offers', "Offer {$i}: Text Color", $defaults['text_color'] );
		cyberried_add_customizer_color( $wp_customize, "cr_offer_{$i}_btn_color", 'cyberried_home_offers', "Offer {$i}: Button Color", $defaults['btn_color'] );
		cyberried_add_customizer_field( $wp_customize, "cr_offer_{$i}_badge", 'cyberried_home_offers', "Offer {$i}: Top Small Text", $defaults['badge'] );
		cyberried_add_customizer_field( $wp_customize, "cr_offer_{$i}_title", 'cyberried_home_offers', "Offer {$i}: Bold Main Text", $defaults['title'] );
		cyberried_add_customizer_field( $wp_customize, "cr_offer_{$i}_desc", 'cyberried_home_offers', "Offer {$i}: Description", $defaults['desc'] );
		cyberried_add_customizer_field( $wp_customize, "cr_offer_{$i}_code", 'cyberried_home_offers', "Offer {$i}: Coupon Code (Optional)", $defaults['code'] );
		cyberried_add_customizer_field( $wp_customize, "cr_offer_{$i}_cta", 'cyberried_home_offers', "Offer {$i}: Button Label", $defaults['cta'] );
		cyberried_add_customizer_field( $wp_customize, "cr_offer_{$i}_url", 'cyberried_home_offers', "Offer {$i}: Link URL (WhatsApp Invite / IG / YT / Shop)", $defaults['url'] );
	}

	// 4B. Custom Team Jerseys Studio (Minimum 5 Pieces).
	$wp_customize->add_section(
		'cyberried_home_custom_kit',
		array(
			'title'       => __( '4B. Custom Team Jerseys (Min 5 Pcs)', 'motta-child' ),
			'description' => __( 'Interactive animated custom jersey studio below Offers. Enter your WhatsApp number (with country code, e.g. 919876543210) to pre-fill the visitor previewed Name, Number & Kit Color in WhatsApp enquiries.', 'motta-child' ),
			'panel'       => 'cyberried_home_panel',
		)
	);
	cyberried_add_customizer_field( $wp_customize, 'cr_custom_enabled', 'cyberried_home_custom_kit', 'Show Custom Jersey Studio Section', true, 'checkbox' );
	cyberried_add_customizer_field( $wp_customize, 'cr_custom_kicker', 'cyberried_home_custom_kit', 'Availability Badge', 'Customization Available' );
	cyberried_add_customizer_field( $wp_customize, 'cr_custom_min_badge', 'cyberried_home_custom_kit', 'Minimum Order Highlight', 'Minimum 5 Pieces' );
	cyberried_add_customizer_field( $wp_customize, 'cr_custom_title', 'cyberried_home_custom_kit', 'Section Heading', 'Custom team jerseys built for your squad.' );
	cyberried_add_customizer_field( $wp_customize, 'cr_custom_subtitle', 'cyberried_home_custom_kit', 'Section Subtitle', 'Add custom player names, back numbers, club crests, and sponsor prints on breathable match-grade fabric — ideal for turf tournaments, colleges, and clubs.', 'textarea' );
	cyberried_add_customizer_field( $wp_customize, 'cr_custom_default_name', 'cyberried_home_custom_kit', 'Preview Default Name', 'CYBERRIED' );
	cyberried_add_customizer_field( $wp_customize, 'cr_custom_default_number', 'cyberried_home_custom_kit', 'Preview Default Number', '10' );
	cyberried_add_customizer_field( $wp_customize, 'cr_custom_whatsapp', 'cyberried_home_custom_kit', 'WhatsApp Number (e.g. 919656992237)', '919656992237' );
	cyberried_add_customizer_field( $wp_customize, 'cr_custom_cta_label', 'cyberried_home_custom_kit', 'Primary Button Label', 'Order Custom Kits (5+ Pcs)' );
	cyberried_add_customizer_field( $wp_customize, 'cr_custom_cta_url', 'cyberried_home_custom_kit', 'Fallback Button Path/URL (when WhatsApp empty)', '/shop/' );
	cyberried_add_customizer_field( $wp_customize, 'cr_custom_secondary_label', 'cyberried_home_custom_kit', 'Secondary Button Label', 'Browse team kits' );
	cyberried_add_customizer_field( $wp_customize, 'cr_custom_secondary_url', 'cyberried_home_custom_kit', 'Secondary Button Path/URL', '/product-category/season-jerseys/' );

	// 5. Latest Uploaded Jerseys Section.
	$wp_customize->add_section(
		'cyberried_home_trending',
		array(
			'title' => __( '5. Latest Jerseys / New Arrivals', 'motta-child' ),
			'panel' => 'cyberried_home_panel',
		)
	);
	cyberried_add_customizer_field( $wp_customize, 'cr_trending_title', 'cyberried_home_trending', 'Section Heading', 'Latest jersey drops' );
	cyberried_add_customizer_field( $wp_customize, 'cr_trending_subtitle', 'cyberried_home_trending', 'Section Subtitle', 'Freshly uploaded kits just added to Cyberried Store' );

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

	// 7. Festival & Celebration Effects (Switchable Anytime from Customizer).
	$wp_customize->add_section(
		'cyberried_home_festival',
		array(
			'title'       => __( '7. Festival & Celebration Effects', 'motta-child' ),
			'description' => __( 'Turn on lightweight animated celebration effects (New Year, Christmas, Diwali, Onam, Holi, Eid, Independence Day, Matchday) anytime with 1 click. Select Off for normal mode.', 'motta-child' ),
			'panel'       => 'cyberried_home_panel',
		)
	);
	cyberried_add_customizer_field(
		$wp_customize,
		'cr_festival_theme',
		'cyberried_home_festival',
		'Active Festival Animation',
		'none',
		'select',
		array(
			'none'       => __( 'Off (Normal Mode)', 'motta-child' ),
			'new_year'   => __( 'New Year (Confetti & Sparkles)', 'motta-child' ),
			'christmas'  => __( 'Christmas (Snowfall)', 'motta-child' ),
			'diwali'     => __( 'Diwali (Golden Embers & Lights)', 'motta-child' ),
			'onam'       => __( 'Onam (Golden Flower Petals)', 'motta-child' ),
			'holi'       => __( 'Holi (Colorful Confetti)', 'motta-child' ),
			'eid'        => __( 'Eid Mubarak (Gold & Emerald Stars)', 'motta-child' ),
			'india_flag' => __( 'Republic / Independence Day (Tricolor)', 'motta-child' ),
			'matchday'   => __( 'Matchday / World Cup (Stadium Confetti)', 'motta-child' ),
		)
	);
	cyberried_add_customizer_field(
		$wp_customize,
		'cr_festival_scope',
		'cyberried_home_festival',
		'Show Festival Animation On',
		'home',
		'select',
		array(
			'home' => __( 'Homepage Only', 'motta-child' ),
			'all'  => __( 'All Store Pages', 'motta-child' ),
		)
	);
	cyberried_add_customizer_field(
		$wp_customize,
		'cr_festival_intensity',
		'cyberried_home_festival',
		'Animation Intensity',
		'subtle',
		'select',
		array(
			'subtle' => __( 'Subtle & Fast (Recommended)', 'motta-child' ),
			'medium' => __( 'Festive Medium', 'motta-child' ),
		)
	);
	cyberried_add_customizer_field( $wp_customize, 'cr_festival_greeting', 'cyberried_home_festival', 'Festive Top Greeting Strip (Optional, leave blank to hide)', '' );
}
add_action( 'customize_register', 'cyberried_register_home_customizer' );
