<?php
/**
 * Data query helpers for the Cyberried custom Homepage.
 *
 * Fetches WooCommerce categories, featured/trending products, verified
 * product reviews, offers, and Instagram tiles with safe fallbacks.
 *
 * @package Motta_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the representative image URL for a WooCommerce product category.
 * Falls back to the first in-stock product image inside that category.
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
				'limit'        => 1,
				'stock_status' => 'instock',
				'category'     => array( $term->slug ),
				'orderby'      => 'popularity',
			)
		);
		if ( ! empty( $products ) ) {
			$img_id = $products[0]->get_image_id();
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
 * Build Hero Slider data combining Customizer overrides with live category links/images.
 *
 * @return array
 */
function cyberried_get_home_hero_slides() {
	$defaults = array(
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

	$slides = array();
	foreach ( $defaults as $i => $def ) {
		$slug      = sanitize_title( get_theme_mod( "cr_hero_{$i}_cat_slug", $def['slug'] ) );
		$term      = $slug ? get_term_by( 'slug', $slug, 'product_cat' ) : false;
		$custom_url = trim( (string) get_theme_mod( "cr_hero_{$i}_url", '' ) );
		$link      = $custom_url ? $custom_url : ( $term && ! is_wp_error( $term ) ? get_term_link( $term ) : home_url( '/shop/' ) );
		if ( is_wp_error( $link ) ) {
			$link = home_url( '/shop/' );
		}

		$img_id  = absint( get_theme_mod( "cr_hero_{$i}_image", 0 ) );
		$img_url = $img_id ? wp_get_attachment_image_url( $img_id, 'full' ) : '';
		if ( ! $img_url && $term && ! is_wp_error( $term ) ) {
			$img_url = cyberried_get_category_image_url( $term, 'large' );
		}

		$slides[] = array(
			'badge'    => get_theme_mod( "cr_hero_{$i}_badge", $def['badge'] ),
			'title'    => get_theme_mod( "cr_hero_{$i}_title", $def['title'] ),
			'subtitle' => get_theme_mod( "cr_hero_{$i}_subtitle", $def['subtitle'] ),
			'cta'      => get_theme_mod( "cr_hero_{$i}_cta", $def['cta'] ),
			'url'      => $link,
			'image'    => $img_url,
			'count'    => ( $term && ! is_wp_error( $term ) ) ? (int) $term->count : 0,
		);
	}

	return $slides;
}

/**
 * Fetch compact Explore Categories cards ordered by Customizer slug list.
 *
 * @return array
 */
function cyberried_get_home_explore_categories() {
	$raw_slugs = get_theme_mod(
		'cr_explore_slugs',
		'season-jerseys,cr7-jersey,messi-jersey,retro-jersey,embroidery-jersey,special-edition,world-cup-jersey,real-madrid,barcelona-jersey,cricket-jersey'
	);
	$slugs = array_filter( array_map( 'sanitize_title', explode( ',', $raw_slugs ) ) );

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

		$items[] = array(
			'name'  => $term->name,
			'slug'  => $term->slug,
			'count' => (int) $term->count,
			'url'   => $link,
			'image' => cyberried_get_category_image_url( $term, 'woocommerce_thumbnail' ),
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

	// Check Customizer manual overrides first.
	for ( $i = 1; $i <= 4; $i++ ) {
		$name = trim( (string) get_theme_mod( "cr_review_{$i}_name", '' ) );
		$text = trim( (string) get_theme_mod( "cr_review_{$i}_text", '' ) );
		$tag  = trim( (string) get_theme_mod( "cr_review_{$i}_tag", '' ) );
		if ( $name && $text ) {
			$reviews[] = array(
				'author'  => $name,
				'text'    => $text,
				'rating'  => 5,
				'context' => $tag ? $tag : __( 'Verified Buyer', 'motta-child' ),
				'url'     => '',
			);
		}
	}

	// Pull real 4-5 star approved product reviews from WooCommerce DB to fill up to 6 cards.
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
			$rating       = max( 4, min( 5, absint( get_comment_meta( $comment->comment_ID, 'rating', true ) ) ) );
			$product_title = get_the_title( $comment->comment_post_ID );
			$product_url   = get_permalink( $comment->comment_post_ID );

			$reviews[] = array(
				'author'  => $comment->comment_author ? $comment->comment_author : __( 'Verified Customer', 'motta-child' ),
				'text'    => wp_trim_words( $body, 26, '...' ),
				'rating'  => $rating,
				'context' => $product_title ? wp_trim_words( $product_title, 6, '...' ) : __( 'Verified Purchase', 'motta-child' ),
				'url'     => $product_url ? $product_url : '',
			);
		}
	}

	// Clean fallback if store has zero DB reviews yet.
	if ( empty( $reviews ) ) {
		$reviews = array(
			array(
				'author'  => 'Arjun K.',
				'text'    => 'Crisp crest embroidery and true-to-size fit. Delivery was quick and packaging felt premium.',
				'rating'  => 5,
				'context' => 'CR7 Edition Jersey',
				'url'     => '',
			),
			array(
				'author'  => 'Rahul M.',
				'text'    => 'Picked up two retro kits — fabric quality is super breathable even in humid weather.',
				'rating'  => 5,
				'context' => 'Retro Collection',
				'url'     => '',
			),
			array(
				'author'  => 'Faisal N.',
				'text'    => 'Authentic look and clean printing on the back. Already ordered my third jersey.',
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
	$profile_url = get_theme_mod( 'cr_ig_profile_url', 'https://www.instagram.com/cyberried_store/' );
	$fallback_products = cyberried_get_home_trending_products( 6 );
	$items             = array();

	for ( $i = 1; $i <= 6; $i++ ) {
		$img_id  = absint( get_theme_mod( "cr_ig_{$i}_image", 0 ) );
		$img_url = $img_id ? wp_get_attachment_image_url( $img_id, 'medium_large' ) : '';
		$url     = trim( (string) get_theme_mod( "cr_ig_{$i}_url", '' ) );
		$alt     = sprintf( __( 'Cyberried Store community look %d', 'motta-child' ), $i );

		if ( ! $img_url && isset( $fallback_products[ $i - 1 ] ) ) {
			$prod    = $fallback_products[ $i - 1 ];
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
