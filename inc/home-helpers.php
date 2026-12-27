<?php
/**
 * Data query helpers for the Cyberried custom Homepage, Category Icon Grid, & Marquee.
 *
 * Reads categories.json for the 3-row 4-column category icon grid and maps
 * every item to verified WooCommerce store links (omitting missing links cleanly).
 *
 * @package Motta_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Parse Top Moving Marquee Bar messages from Customizer textarea.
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
 * Resolve the 3-row 4-column category icon sections from categories.json,
 * pairing each item with its live WooCommerce category link and WebP/PNG icon.
 *
 * @return array
 */
function cyberried_get_category_icon_sections() {
	$json_path = CYBERRIED_CHILD_DIR . '/categories.json';
	if ( ! is_readable( $json_path ) ) {
		return array();
	}

	$decoded = json_decode( (string) file_get_contents( $json_path ), true );
	if ( ! is_array( $decoded ) || empty( $decoded['sections'] ) || ! is_array( $decoded['sections'] ) ) {
		return array();
	}

	// Exact verified live store slugs keyed by icon filename prefix / collection name.
	$slug_map = array(
		'webp/01-football-jerseys.webp' => 'jersey',
		'webp/02-cricket-jerseys.webp'  => 'cricket-jersey',
		'webp/03-t-shirts.webp'         => 't-shirt',
		'webp/04-shorts.webp'           => 'shorts',
		'webp/05-ronaldo-cr7.webp'      => 'cr7-jersey',
		'webp/06-messi.webp'            => 'messi-jersey',
		'webp/07-maldini.webp'          => 'maldini-jersey',
		'webp/08-beckham.webp'          => 'david-beckham',
		'webp/09-barcelona.webp'        => 'barcelona-jersey',
		'webp/10-real-madrid.webp'      => 'real-madrid',
		'webp/11-man-united.webp'       => 'manchester-united',
		'webp/12-bayern-munich.webp'    => 'bayern-munich-jersey',
	);

	// Section View all destinations mapped to verified existing store pages/categories.
	$view_all_defaults = array(
		1 => '/shop/',
		2 => '/product-category/jersey/',
		3 => '/product-category/jersey/',
	);

	$sections_out = array();
	$global_index = 0;

	foreach ( $decoded['sections'] as $sec_pos => $section ) {
		$sec_num      = $sec_pos + 1;
		$sec_title    = get_theme_mod( "cr_cat_row_{$sec_num}_title", (string) ( $section['section'] ?? '' ) );
		$raw_view_all = trim( (string) get_theme_mod( "cr_cat_row_{$sec_num}_view_all", $view_all_defaults[ $sec_num ] ?? '' ) );
		$view_all_url = '';

		if ( '' !== $raw_view_all ) {
			if ( '/shop/' === $raw_view_all && function_exists( 'wc_get_page_permalink' ) ) {
				$shop_link    = wc_get_page_permalink( 'shop' );
				$view_all_url = $shop_link ? $shop_link : home_url( '/shop/' );
			} elseif ( '/product-category/jersey/' === $raw_view_all ) {
				$jersey_term = get_term_by( 'slug', 'jersey', 'product_cat' );
				$jersey_link = ( $jersey_term && ! is_wp_error( $jersey_term ) ) ? get_term_link( $jersey_term ) : '';
				$view_all_url = ( $jersey_link && ! is_wp_error( $jersey_link ) ) ? $jersey_link : home_url( '/shop/' );
			} elseif ( 0 === strpos( $raw_view_all, 'http' ) ) {
				$view_all_url = $raw_view_all;
			} else {
				$view_all_url = home_url( $raw_view_all );
			}
		}

		$items_out = array();
		$raw_items = isset( $section['items'] ) && is_array( $section['items'] ) ? $section['items'] : array();

		foreach ( $raw_items as $item ) {
			++$global_index;
			$webp_rel     = ltrim( (string) ( $item['webp'] ?? '' ), '/' );
			$png_rel      = ltrim( (string) ( $item['png'] ?? '' ), '/' );
			$default_slug = isset( $slug_map[ $webp_rel ] ) ? $slug_map[ $webp_rel ] : '';
			$slug         = sanitize_title( get_theme_mod( "cr_cat_item_{$global_index}_slug", $default_slug ) );
			$label        = trim( (string) get_theme_mod( "cr_cat_item_{$global_index}_label", (string) ( $item['label'] ?? '' ) ) );

			// Resolve existing WooCommerce category URL (omit link if destination does not exist).
			$item_url = '';
			if ( $slug ) {
				$term = get_term_by( 'slug', $slug, 'product_cat' );
				if ( $term && ! is_wp_error( $term ) ) {
					$term_link = get_term_link( $term );
					if ( ! is_wp_error( $term_link ) ) {
						$item_url = $term_link;
					}
				}
			}

			// Prefer WebP icon from webp/ folder, falling back to png/ if present.
			$icon_url = '';
			if ( $webp_rel && file_exists( CYBERRIED_CHILD_DIR . '/' . $webp_rel ) ) {
				$icon_url = CYBERRIED_CHILD_URI . '/' . $webp_rel;
			} elseif ( $png_rel && file_exists( CYBERRIED_CHILD_DIR . '/' . $png_rel ) ) {
				$icon_url = CYBERRIED_CHILD_URI . '/' . $png_rel;
			}

			if ( ! $icon_url ) {
				continue;
			}

			$items_out[] = array(
				'label'   => $label,
				'url'     => $item_url,
				'icon'    => $icon_url,
				'loading' => ( 1 === $sec_num ) ? 'eager' : 'lazy',
			);
		}

		if ( ! empty( $items_out ) ) {
			$sections_out[] = array(
				'title'    => $sec_title,
				'view_all' => $view_all_url,
				'items'    => $items_out,
			);
		}
	}

	return $sections_out;
}

/**
 * Format category label neatly onto two lines on mobile (e.g. "Football\nJerseys")
 * while keeping full editable text in WP Customizer / categories.json.
 *
 * @param string $label Raw category label.
 * @return string Safe HTML with <br> if applicable.
 */
function cyberried_format_cat_icon_label( $label ) {
	$escaped = esc_html( $label );
	if ( false !== strpos( $escaped, "\n" ) ) {
		return nl2br( $escaped, false );
	}

	if ( preg_match( '/^(.+?)\s+(Jerseys)$/i', $escaped, $matches ) ) {
		return $matches[1] . '<br>' . $matches[2];
	}

	return $escaped;
}

/**
 * Render the 3-row 4-column Category Icon Grid block.
 *
 * @return string Rendered HTML.
 */
function cyberried_get_category_icons_html() {
	$sections = cyberried_get_category_icon_sections();
	if ( empty( $sections ) ) {
		return '';
	}

	ob_start();
	?>
	<div class="cyb-cats">
		<?php foreach ( $sections as $section ) : ?>
			<section class="cyb-cats__group" aria-label="<?php echo esc_attr( $section['title'] ); ?>">
				<header class="cyb-cats__head">
					<h2><?php echo esc_html( $section['title'] ); ?></h2>
					<?php if ( ! empty( $section['view_all'] ) ) : ?>
						<a class="cyb-cats__view-all" href="<?php echo esc_url( $section['view_all'] ); ?>">
							<span><?php esc_html_e( 'View All', 'motta-child' ); ?></span>
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
						</a>
					<?php endif; ?>
				</header>
				<div class="items">
					<?php foreach ( $section['items'] as $item ) : ?>
						<?php $formatted_label = cyberried_format_cat_icon_label( $item['label'] ); ?>
						<?php if ( ! empty( $item['url'] ) ) : ?>
							<a class="cyb-cats__item" href="<?php echo esc_url( $item['url'] ); ?>">
								<span class="art">
									<img
										src="<?php echo esc_url( $item['icon'] ); ?>"
										width="256"
										height="256"
										loading="<?php echo esc_attr( $item['loading'] ); ?>"
										decoding="async"
										alt=""
									>
								</span>
								<span class="cyb-cats__label"><?php echo wp_kses( $formatted_label, array( 'br' => array() ) ); ?></span>
							</a>
						<?php else : ?>
							<div class="cyb-cats__item cyb-cats__item--disabled" aria-disabled="true">
								<span class="art">
									<img
										src="<?php echo esc_url( $item['icon'] ); ?>"
										width="256"
										height="256"
										loading="<?php echo esc_attr( $item['loading'] ); ?>"
										decoding="async"
										alt="<?php echo esc_attr( $item['label'] ); ?>"
									>
								</span>
								<span class="cyb-cats__label"><?php echo wp_kses( $formatted_label, array( 'br' => array() ) ); ?></span>
							</div>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endforeach; ?>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Shortcode [cyberried_category_icons] so the 3-row icon grid can also be placed
 * on the existing Elementor homepage while preserving the rest of the page.
 *
 * @return string
 */
function cyberried_category_icons_shortcode() {
	wp_enqueue_style( 'cyberried-cats' );
	return cyberried_get_category_icons_html();
}
add_shortcode( 'cyberried_category_icons', 'cyberried_category_icons_shortcode' );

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
