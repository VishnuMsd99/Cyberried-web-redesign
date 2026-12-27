<?php
/**
 * Data query helpers for the Cyberried custom Homepage & Marquee.
 *
 * Fetches Marquee items, Hero slides, Club & Player categories,
 * featured/trending products, verified reviews, offers, and Instagram tiles.
 *
 * @package Motta_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Parse Top Moving Marquee Bar messages from Customizer textarea.
 * Supports | (pipe) or newline separators.
 *
 * @return array
 */
function cyberried_get_marquee_items() {
	$default = "FREE SHIPPING ON ORDERS ₹999+ | EMBROIDERED LOGOS, NOT PRINTED | 7-DAY EASY RETURNS | 2026-27 SEASON LIVE NOW | SHIPS PAN-INDIA";
	$raw     = (string) get_theme_mod( 'cr_marquee_text', $default );
	$parts   = preg_split( '/[\r\n|]+/', $raw );

	$items = array();
	foreach ( (array) $parts as $part ) {
		$clean = trim( wp_strip_all_tags( $part ) );
		if ( '' !== $clean ) {
			$items[] = $clean;
		}
	}

	return $items;
}

/**
 * Get the representative image URL for a WooCommerce product category.
 *
 * @param WP_Term $term Category term object.
 * @param string  $size Image size name.
 * @return string
 */
function cyberried_get_category_image_url( $term, $size = 'woocommerce_thumbnail' ) {
	if ( ! $term || is_wp_error( $term ) ) {
		return function_exists( 'wc_placeholder_img_src' ) ? wc_placeholder_img_src( $size ) : '';
	}

	$thumb_id = absint( get_term_meta( $term->term_id, 'thumbnail_id', true ) );
	if ( $thumb_id ) {
		$src = wp_get_attachment_image_url( $thumb_id, $size );
		if ( $src ) {
			return $src;
		}
	}

	if ( function_exists( 'wc_get_products' ) ) {
		$products = wc_get_products(
			array(
				'status'       => 'publish',
				'limit'        => 5,
				'stock_status' => 'instock',
				'category'     => array( $term->slug ),
				'orderby'      => 'popularity',
			)
		);
		foreach ( $products as $product ) {
			$img_id = $product->get_image_id();
			if ( $img_id ) {
				$src = wp_get_attachment_image_url( $img_id, $size );
				if ( $src ) {
					return $src;
				}
			}
		}
	}

	return function_exists( 'wc_placeholder_img_src' ) ? wc_placeholder_img_src( $size ) : '';
}

/**
 * Build Hero Slider data combining Customizer uploads/layout with live category links/images.
 *
 * @return array
 */
function cyberried_get_home_hero_slides() {
	$defaults = array(
		1 => array(
			'badge'    => 'Season 2026 · Just landed',
			'title'    => 'The 2025/26 season drops now.',
			'subtitle' => 'Match-grade embroidery, breathable fabric, and fresh club drops shipped across India.',
			'cta'      => 'Shop new arrivals',
			'slug'     => 'season-jerseys',
			'layout'   => 'split',
		),
		2 => array(
			'badge'    => 'CR7 special edition',
			'title'    => 'Ronaldo. Every iconic club kit.',
			'subtitle' => 'Classic Sporting, Manchester, Madrid, and Portugal editions curated for CR7 fans.',
			'cta'      => 'Shop CR7 edition',
			'slug'     => 'cr7-jersey',
			'layout'   => 'split',
		),
		3 => array(
			'badge'    => 'Messi legacy',
			'title'    => 'Lionel Messi iconic jerseys.',
			'subtitle' => 'Barcelona classics, Argentina world champion kits, and special player editions.',
			'cta'      => 'Shop Messi edition',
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

	$slides = array();
	foreach ( $defaults as $i => $def ) {
		$title      = trim( (string) get_theme_mod( "cr_hero_{$i}_title", $def['title'] ) );
		$img_id     = absint( get_theme_mod( "cr_hero_{$i}_image", 0 ) );
		$mob_img_id = absint( get_theme_mod( "cr_hero_{$i}_mobile_image", 0 ) );

		if ( $i >= 4 && '' === $title && 0 === $img_id && 0 === $mob_img_id ) {
			continue;
		}

		$slug       = sanitize_title( get_theme_mod( "cr_hero_{$i}_cat_slug", $def['slug'] ) );
		$term       = $slug ? get_term_by( 'slug', $slug, 'product_cat' ) : false;
		$custom_url = trim( (string) get_theme_mod( "cr_hero_{$i}_url", '' ) );
		$link       = $custom_url ? $custom_url : ( $term && ! is_wp_error( $term ) ? get_term_link( $term ) : home_url( '/shop/' ) );
		if ( is_wp_error( $link ) ) {
			$link = home_url( '/shop/' );
		}

		$img_url     = $img_id ? wp_get_attachment_image_url( $img_id, 'full' ) : '';
		$mob_img_url = $mob_img_id ? wp_get_attachment_image_url( $mob_img_id, 'large' ) : '';

		if ( ! $img_url && $term && ! is_wp_error( $term ) ) {
			$img_url = cyberried_get_category_image_url( $term, 'large' );
		}

		$layout = get_theme_mod( "cr_hero_{$i}_layout", $def['layout'] );
		if ( ! in_array( $layout, array( 'split', 'banner' ), true ) ) {
			$layout = 'split';
		}

		$slides[] = array(
			'layout'       => $layout,
			'badge'        => get_theme_mod( "cr_hero_{$i}_badge", $def['badge'] ),
			'title'        => $title ? $title : __( 'Featured collection', 'motta-child' ),
			'subtitle'     => get_theme_mod( "cr_hero_{$i}_subtitle", $def['subtitle'] ),
			'cta'          => get_theme_mod( "cr_hero_{$i}_cta", $def['cta'] ),
			'url'          => $link,
			'image'        => $img_url,
			'mobile_image' => $mob_img_url,
			'count'        => ( $term && ! is_wp_error( $term ) ) ? (int) $term->count : 0,
		);
	}

	return $slides;
}

/**
 * Fetch Club Categories styled like the mockup's Shop by Club cards.
 *
 * @return array
 */
function cyberried_get_club_categories() {
	$default_slugs = 'real-madrid,barcelona-jersey,liverpool-jersey,arsenal,bayern-munich-jersey,manchester-united,manchester-city,ac-milan-jersey,argentina-jersey,portugal-jersey,cricket-jersey,ipl-jersey';
	$raw_slugs     = get_theme_mod( 'cr_club_slugs', $default_slugs );
	$slugs         = array_filter( array_map( 'sanitize_title', explode( ',', $raw_slugs ) ) );

	$club_styles = array(
		'real-madrid'          => array( 'bg' => 'linear-gradient(135deg, #f8e8b0 0%, #e5c976 100%)', 'mono' => 'RM', 'light' => true ),
		'barcelona-jersey'     => array( 'bg' => 'linear-gradient(135deg, #004d98 0%, #a50044 100%)', 'mono' => 'FCB', 'light' => false ),
		'liverpool-jersey'     => array( 'bg' => 'linear-gradient(135deg, #c8102e 0%, #7d091c 100%)', 'mono' => 'LFC', 'light' => false ),
		'arsenal'              => array( 'bg' => 'linear-gradient(135deg, #ef0107 0%, #9c0712 100%)', 'mono' => 'AFC', 'light' => false ),
		'bayern-munich-jersey' => array( 'bg' => 'linear-gradient(135deg, #dc052d 0%, #103263 100%)', 'mono' => 'FCB', 'light' => false ),
		'manchester-united'    => array( 'bg' => 'linear-gradient(135deg, #da291c 0%, #1a1a1a 100%)', 'mono' => 'MUFC', 'light' => false ),
		'manchester-city'      => array( 'bg' => 'linear-gradient(135deg, #6cabdd 0%, #1c2c5b 100%)', 'mono' => 'MCFC', 'light' => false ),
		'ac-milan-jersey'      => array( 'bg' => 'linear-gradient(135deg, #fb090b 0%, #141414 100%)', 'mono' => 'ACM', 'light' => false ),
		'argentina-jersey'     => array( 'bg' => 'linear-gradient(135deg, #75aadb 0%, #1c5a99 100%)', 'mono' => 'ARG', 'light' => false ),
		'portugal-jersey'      => array( 'bg' => 'linear-gradient(135deg, #e42518 0%, #046a38 100%)', 'mono' => 'POR', 'light' => false ),
		'cricket-jersey'       => array( 'bg' => 'linear-gradient(135deg, #0ea5e9 0%, #1d4ed8 100%)', 'mono' => 'IND', 'light' => false ),
		'ipl-jersey'           => array( 'bg' => 'linear-gradient(135deg, #7c3aed 0%, #1e1b4b 100%)', 'mono' => 'IPL', 'light' => false ),
	);

	$fallback_gradients = array(
		'linear-gradient(135deg, #1d2128 0%, #374151 100%)',
		'linear-gradient(135deg, #0f766e 0%, #134e4a 100%)',
		'linear-gradient(135deg, #1d4ed8 0%, #1e3a8a 100%)',
	);

	$items = array();
	$idx   = 0;
	foreach ( $slugs as $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term || is_wp_error( $term ) || 0 === (int) $term->count ) {
			continue;
		}
		$link = get_term_link( $term );
		if ( is_wp_error( $link ) ) {
			continue;
		}

		$style    = isset( $club_styles[ $slug ] ) ? $club_styles[ $slug ] : array(
			'bg'    => $fallback_gradients[ $idx % count( $fallback_gradients ) ],
			'mono'  => strtoupper( mb_substr( preg_replace( '/[^a-zA-Z]/', '', $term->name ), 0, 3 ) ),
			'light' => false,
		);
		$thumb_id = absint( get_term_meta( $term->term_id, 'thumbnail_id', true ) );
		$thumb    = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'thumbnail' ) : '';

		$items[] = array(
			'name'  => $term->name,
			'count' => (int) $term->count,
			'url'   => $link,
			'bg'    => $style['bg'],
			'mono'  => $style['mono'],
			'light' => ! empty( $style['light'] ),
			'thumb' => $thumb,
		);
		++$idx;
	}

	return $items;
}

/**
 * Fetch Player & Collection Categories styled like the mockup's Shop by Player cards.
 *
 * @return array
 */
function cyberried_get_player_categories() {
	$default_slugs = 'cr7-jersey,messi-jersey,neymar-jersey,david-beckham,maldini-jersey,kaka-jersey,retro-jersey,season-jerseys,embroidery-jersey,special-edition,world-cup-jersey,five-sleeve-jersey';
	$raw_slugs     = get_theme_mod( 'cr_player_slugs', $default_slugs );
	$slugs         = array_filter( array_map( 'sanitize_title', explode( ',', $raw_slugs ) ) );

	$meta_map = array(
		'cr7-jersey'         => array( 'bg' => 'linear-gradient(135deg, #b91c1c 0%, #18181b 100%)', 'num' => '7', 'sub' => 'CR7 Collection' ),
		'messi-jersey'       => array( 'bg' => 'linear-gradient(135deg, #0284c7 0%, #1e3a8a 100%)', 'num' => '10', 'sub' => 'GOAT Edition' ),
		'neymar-jersey'      => array( 'bg' => 'linear-gradient(135deg, #eab308 0%, #15803d 100%)', 'num' => '11', 'sub' => 'Selecao & Club' ),
		'david-beckham'      => array( 'bg' => 'linear-gradient(135deg, #dc2626 0%, #7f1d1d 100%)', 'num' => '23', 'sub' => 'Classic Icons' ),
		'maldini-jersey'     => array( 'bg' => 'linear-gradient(135deg, #991b1b 0%, #111827 100%)', 'num' => '3', 'sub' => 'Milan Legend' ),
		'kaka-jersey'        => array( 'bg' => 'linear-gradient(135deg, #1d4ed8 0%, #172554 100%)', 'num' => '22', 'sub' => 'Retro Classics' ),
		'retro-jersey'       => array( 'bg' => 'linear-gradient(135deg, #0f766e 0%, #134e4a 100%)', 'num' => '90s', 'sub' => 'Retro Vault' ),
		'season-jerseys'     => array( 'bg' => 'linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%)', 'num' => '26', 'sub' => 'New Season' ),
		'embroidery-jersey'  => array( 'bg' => 'linear-gradient(135deg, #334155 0%, #0f172a 100%)', 'num' => 'PRO', 'sub' => 'Embroidered' ),
		'special-edition'    => array( 'bg' => 'linear-gradient(135deg, #6d28d9 0%, #312e81 100%)', 'num' => 'SE', 'sub' => 'Limited Drop' ),
		'world-cup-jersey'   => array( 'bg' => 'linear-gradient(135deg, #059669 0%, #064e3b 100%)', 'num' => 'WC', 'sub' => 'International' ),
		'five-sleeve-jersey' => array( 'bg' => 'linear-gradient(135deg, #475569 0%, #1e293b 100%)', 'num' => '5S', 'sub' => 'Oversized Fit' ),
	);

	$items = array();
	foreach ( $slugs as $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term || is_wp_error( $term ) || 0 === (int) $term->count ) {
			continue;
		}
		$link = get_term_link( $term );
		if ( is_wp_error( $link ) ) {
			continue;
		}

		$meta  = isset( $meta_map[ $slug ] ) ? $meta_map[ $slug ] : array(
			'bg'  => 'linear-gradient(135deg, #1d2128 0%, #334155 100%)',
			'num' => '',
			'sub' => __( 'Collection', 'motta-child' ),
		);
		$image = cyberried_get_category_image_url( $term, 'woocommerce_thumbnail' );

		$items[] = array(
			'name'    => $term->name,
			'count'   => (int) $term->count,
			'url'     => $link,
			'bg'      => $meta['bg'],
			'num'     => $meta['num'],
			'sub'     => $meta['sub'],
			'initial' => strtoupper( mb_substr( $term->name, 0, 1 ) ),
			'image'   => $image,
		);
	}

	return $items;
}

/**
 * Fetch verified WooCommerce customer reviews, supplemented by Customizer slots.
 *
 * @return array
 */
function cyberried_get_home_reviews() {
	$reviews = array();

	for ( $i = 1; $i <= 4; $i++ ) {
		$name = trim( (string) get_theme_mod( "cr_review_{$i}_name", '' ) );
		$text = trim( (string) get_theme_mod( "cr_review_{$i}_text", '' ) );
		$tag  = trim( (string) get_theme_mod( "cr_review_{$i}_tag", '' ) );
		if ( $name && $text ) {
			$reviews[] = array(
				'author'  => $name,
				'text'    => $text,
				'rating'  => 5,
				'context' => $tag ? $tag : __( 'Verified buyer', 'motta-child' ),
				'url'     => '',
			);
		}
	}

	$needed = max( 0, 6 - count( $reviews ) );
	if ( $needed > 0 ) {
		$comments = get_comments(
			array(
				'post_type'  => 'product',
				'status'     => 'approve',
				'type'       => 'review',
				'number'     => $needed * 2,
				'orderby'    => 'comment_date_gmt',
				'order'      => 'DESC',
				'meta_query' => array(
					array(
						'key'     => 'rating',
						'value'   => array( 4, 5 ),
						'compare' => 'IN',
					),
				),
			)
		);

		foreach ( $comments as $comment ) {
			if ( count( $reviews ) >= 6 ) {
				break;
			}
			$body = trim( wp_strip_all_tags( $comment->comment_content ) );
			if ( mb_strlen( $body ) < 12 ) {
				continue;
			}
			$rating        = max( 4, min( 5, absint( get_comment_meta( $comment->comment_ID, 'rating', true ) ) ) );
			$product_title = get_the_title( $comment->comment_post_ID );
			$product_url   = get_permalink( $comment->comment_post_ID );

			$reviews[] = array(
				'author'  => $comment->comment_author ? $comment->comment_author : __( 'Verified customer', 'motta-child' ),
				'text'    => wp_trim_words( $body, 26, '...' ),
				'rating'  => $rating,
				'context' => $product_title ? wp_trim_words( $product_title, 6, '...' ) : __( 'Verified purchase', 'motta-child' ),
				'url'     => $product_url ? $product_url : '',
			);
		}
	}

	if ( empty( $reviews ) ) {
		$reviews = array(
			array(
				'author'  => 'Arjun K.',
				'text'    => 'Crisp crest embroidery and true-to-size fit. Delivery was quick and packaging felt solid.',
				'rating'  => 5,
				'context' => 'CR7 Edition Jersey',
				'url'     => '',
			),
			array(
				'author'  => 'Rahul M.',
				'text'    => 'Picked up two retro kits — fabric quality stays comfortable even in humid weather.',
				'rating'  => 5,
				'context' => 'Retro Collection',
				'url'     => '',
			),
			array(
				'author'  => 'Faisal N.',
				'text'    => 'Clean back print and accurate badge stitching. Already ordered my third jersey.',
				'rating'  => 5,
				'context' => 'Messi Argentina Kit',
				'url'     => '',
			),
		);
	}

	return $reviews;
}

/**
 * Build Offers Slider cards from Customizer settings.
 *
 * @return array
 */
function cyberried_get_home_offers() {
	$defaults = array(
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

	$offers = array();
	foreach ( $defaults as $i => $def ) {
		$raw_url = trim( (string) get_theme_mod( "cr_offer_{$i}_url", $def['url'] ) );
		if ( ! $raw_url ) {
			$raw_url = '/shop/';
		}
		$resolved_url = ( 0 === strpos( $raw_url, 'http' ) ) ? $raw_url : home_url( $raw_url );

		$offers[] = array(
			'badge' => get_theme_mod( "cr_offer_{$i}_badge", $def['badge'] ),
			'title' => get_theme_mod( "cr_offer_{$i}_title", $def['title'] ),
			'desc'  => get_theme_mod( "cr_offer_{$i}_desc", $def['desc'] ),
			'code'  => trim( (string) get_theme_mod( "cr_offer_{$i}_code", $def['code'] ) ),
			'cta'   => get_theme_mod( "cr_offer_{$i}_cta", $def['cta'] ),
			'url'   => $resolved_url,
		);
	}

	return $offers;
}

/**
 * Fetch Featured products first, topped up with Trending (popular) in-stock products.
 *
 * @param int $limit Total number of products to return.
 * @return WC_Product[]
 */
function cyberried_get_home_trending_products( $limit = 8 ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$featured = wc_get_products(
		array(
			'status'       => 'publish',
			'limit'        => $limit,
			'featured'     => true,
			'stock_status' => 'instock',
			'orderby'      => 'date',
			'order'        => 'DESC',
		)
	);

	$products = array();
	$seen_ids = array();
	foreach ( $featured as $product ) {
		$products[] = $product;
		$seen_ids[] = $product->get_id();
	}

	$remaining = $limit - count( $products );
	if ( $remaining > 0 ) {
		$popular = wc_get_products(
			array(
				'status'       => 'publish',
				'limit'        => $remaining,
				'stock_status' => 'instock',
				'orderby'      => 'popularity',
				'exclude'      => $seen_ids,
			)
		);
		foreach ( $popular as $product ) {
			$products[] = $product;
		}
	}

	return $products;
}

/**
 * Build Instagram gallery tiles (Customizer uploads with smart fallback to product visuals).
 *
 * @return array
 */
function cyberried_get_home_instagram_items() {
	$profile_url       = get_theme_mod( 'cr_ig_profile_url', 'https://www.instagram.com/cyberried_store/' );
	$fallback_products = cyberried_get_home_trending_products( 6 );
	$items             = array();

	for ( $i = 1; $i <= 6; $i++ ) {
		$img_id  = absint( get_theme_mod( "cr_ig_{$i}_image", 0 ) );
		$img_url = $img_id ? wp_get_attachment_image_url( $img_id, 'medium_large' ) : '';
		$url     = trim( (string) get_theme_mod( "cr_ig_{$i}_url", '' ) );
		$alt     = sprintf( __( 'Cyberried Store community look %d', 'motta-child' ), $i );

		if ( ! $img_url && isset( $fallback_products[ $i - 1 ] ) ) {
			$prod     = $fallback_products[ $i - 1 ];
			$prod_img = $prod->get_image_id();
			if ( $prod_img ) {
				$img_url = wp_get_attachment_image_url( $prod_img, 'woocommerce_thumbnail' );
				$alt     = $prod->get_name();
			}
		}

		if ( $img_url ) {
			$items[] = array(
				'image' => $img_url,
				'url'   => $url ? $url : $profile_url,
				'alt'   => $alt,
			);
		}
	}

	return $items;
}
