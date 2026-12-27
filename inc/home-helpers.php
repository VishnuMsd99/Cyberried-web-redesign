<?php
/**
 * Data query helpers for the Cyberried custom Homepage.
 *
 * Fetches WooCommerce categories, featured/trending products, verified
 * product reviews, offers, and Instagram tiles with reliable image fallbacks.
 *
 * @package Motta_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the representative image URL for a WooCommerce product category.
 * Scans up to 5 popular in-stock products inside the category if no category thumbnail exists.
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

	$slides = array();
	foreach ( $defaults as $i => $def ) {
		$title      = trim( (string) get_theme_mod( "cr_hero_{$i}_title", $def['title'] ) );
		$img_id     = absint( get_theme_mod( "cr_hero_{$i}_image", 0 ) );
		$mob_img_id = absint( get_theme_mod( "cr_hero_{$i}_mobile_image", 0 ) );

		// Skip optional slides 4-5 unless user configured a title or uploaded a photo.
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
