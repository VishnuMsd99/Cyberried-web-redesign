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
 * Normalize the Cyberried WhatsApp inquiry number for wa.me links (defaults to +91 9656992237).
 *
 * @return string Digits suitable for https://wa.me/{digits}.
 */
function cyberried_get_custom_whatsapp_number() {
	$raw    = (string) get_theme_mod( 'cr_custom_whatsapp', '919656992237' );
	$digits = preg_replace( '/[^0-9]/', '', $raw );
	if ( '' === $digits ) {
		return '919656992237';
	}
	if ( 10 === strlen( $digits ) ) {
		$digits = '91' . $digits;
	}
	return $digits;
}

/**
 * Build a WhatsApp chat URL pre-filled with an inquiry message.
 *
 * @param string $message Optional pre-filled message.
 * @return string
 */
function cyberried_get_custom_whatsapp_url( $message = '' ) {
	$number = cyberried_get_custom_whatsapp_number();
	$url    = 'https://wa.me/' . $number;
	if ( '' !== $message ) {
		$url .= '?text=' . rawurlencode( $message );
	}
	return $url;
}

/**
 * Build Hero Slider data combining Customizer uploads/layout with live category links/images.
 *
 * @return array
 */
function cyberried_get_home_hero_slides() {
	$defaults = array(
		1 => array(
			'badge'    => 'Season 2026/27 · Just landed',
			'title'    => 'Fresh 2026/27 season kits.',
			'subtitle' => 'Match-grade embroidery, breathable fabric, and fresh club drops shipped across India.',
			'cta'      => 'Shop new arrivals',
			'slug'     => 'season-jerseys',
			'layout'   => 'split',
			'vibe'     => 'cobalt',
			'bg_file'  => 'assets/images/hero-stadium-1.jpg',
		),
		2 => array(
			'badge'    => 'CR7 special edition',
			'title'    => 'Ronaldo. Every iconic club kit.',
			'subtitle' => 'Sporting, Manchester, Real Madrid & Portugal editions curated for CR7 fans.',
			'cta'      => 'Shop CR7 edition',
			'slug'     => 'cr7-jersey',
			'layout'   => 'split',
			'vibe'     => 'gold',
			'bg_file'  => 'assets/images/hero-stadium-2.jpg',
		),
		3 => array(
			'badge'    => 'Messi legacy',
			'title'    => 'Lionel Messi iconic jerseys.',
			'subtitle' => 'Barcelona classics, Argentina world champion kits & rare collector editions.',
			'cta'      => 'Shop Messi edition',
			'slug'     => 'messi-jersey',
			'layout'   => 'split',
			'vibe'     => 'cyan',
			'bg_file'  => 'assets/images/hero-stadium-3.jpg',
		),
		4 => array(
			'badge'      => 'Customization Available · Min. 5 Pcs',
			'title'      => 'Custom team jerseys for your squad.',
			'subtitle'   => 'Add custom player names, back numbers, club logos & sponsor prints. Minimum 5 pieces per order.',
			'cta'        => 'Customize Now (5+ Pcs)',
			'slug'       => '',
			'url'        => cyberried_get_custom_whatsapp_url( 'Hi Cyberried Store, I want to enquire about Custom Team Jerseys (Min 5 pieces).' ),
			'meta'       => '5+ pcs minimum · Name & No. print',
			'is_custom'  => true,
			'layout'     => 'split',
			'vibe'       => 'emerald',
			'bg_file'    => 'assets/images/hero-stadium-1.jpg',
		),
		5 => array(
			'badge'    => '',
			'title'    => '',
			'subtitle' => '',
			'cta'      => 'Shop collection',
			'slug'     => '',
			'layout'   => 'banner',
			'vibe'     => 'crimson',
			'bg_file'  => 'assets/images/hero-stadium-2.jpg',
		),
	);

	$slides = array();
	foreach ( $defaults as $i => $def ) {
		$title      = trim( (string) get_theme_mod( "cr_hero_{$i}_title", $def['title'] ) );
		$img_id     = absint( get_theme_mod( "cr_hero_{$i}_image", 0 ) );
		$mob_img_id = absint( get_theme_mod( "cr_hero_{$i}_mobile_image", 0 ) );

		if ( $i >= 5 && '' === $title && 0 === $img_id && 0 === $mob_img_id ) {
			continue;
		}

		$slug       = sanitize_title( get_theme_mod( "cr_hero_{$i}_cat_slug", $def['slug'] ) );
		$term       = $slug ? get_term_by( 'slug', $slug, 'product_cat' ) : false;
		$custom_url = trim( (string) get_theme_mod( "cr_hero_{$i}_url", '' ) );
		$default_url = ! empty( $def['url'] ) ? $def['url'] : home_url( '/shop/' );
		$link       = $custom_url ? $custom_url : ( $term && ! is_wp_error( $term ) ? get_term_link( $term ) : $default_url );
		if ( is_wp_error( $link ) ) {
			$link = $default_url;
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

		$vibe = sanitize_key( get_theme_mod( "cr_hero_{$i}_vibe", $def['vibe'] ) );
		if ( ! in_array( $vibe, array( 'cobalt', 'gold', 'cyan', 'emerald', 'crimson', 'light' ), true ) ) {
			$vibe = $def['vibe'];
		}

		$bg_img_id  = absint( get_theme_mod( "cr_hero_{$i}_bg_image", 0 ) );
		$bg_img_url = $bg_img_id ? wp_get_attachment_image_url( $bg_img_id, 'full' ) : '';
		if ( ! $bg_img_url && ! empty( $def['bg_file'] ) ) {
			$bg_path = trailingslashit( get_stylesheet_directory() ) . $def['bg_file'];
			if ( file_exists( $bg_path ) ) {
				$bg_img_url = trailingslashit( get_stylesheet_directory_uri() ) . $def['bg_file'] . '?v=' . filemtime( $bg_path );
			}
		}

		$slides[] = array(
			'layout'        => $layout,
			'vibe'          => $vibe,
			'bg_image'      => $bg_img_url,
			'badge'         => get_theme_mod( "cr_hero_{$i}_badge", $def['badge'] ),
			'title'         => $title ? $title : __( 'Featured collection', 'motta-child' ),
			'subtitle'      => get_theme_mod( "cr_hero_{$i}_subtitle", $def['subtitle'] ),
			'cta'           => get_theme_mod( "cr_hero_{$i}_cta", $def['cta'] ),
			'url'           => $link,
			'image'         => $img_url,
			'mobile_image'  => $mob_img_url,
			'count'         => ( $term && ! is_wp_error( $term ) ) ? (int) $term->count : 0,
			'meta'          => ! empty( $def['meta'] ) ? $def['meta'] : '',
			'is_custom_kit' => ! empty( $def['is_custom'] ) && '' === $img_url,
		);
	}

	return $slides;
}

/**
 * Fetch active Deal of the Week products from WooCommerce category (default: deal-of-the-week),
 * returning formatted price, savings, gallery image, and countdown target timestamp.
 *
 * @param int $limit Max deals to display in the spotlight switcher.
 * @return array
 */
function cyberried_get_deal_of_the_week_items( $limit = 5 ) {
	if ( ! get_theme_mod( 'cr_dotw_enabled', true ) || ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$slug = sanitize_title( get_theme_mod( 'cr_dotw_slug', 'deal-of-the-week' ) );
	if ( '' === $slug ) {
		$slug = 'deal-of-the-week';
	}

	$products = wc_get_products(
		array(
			'status'       => 'publish',
			'limit'        => $limit,
			'stock_status' => 'instock',
			'category'     => array( $slug ),
			'orderby'      => 'date',
			'order'        => 'DESC',
		)
	);

	// Fallback to currently on-sale products if category is temporarily empty.
	if ( empty( $products ) && function_exists( 'wc_get_product_ids_on_sale' ) ) {
		$sale_ids = array_slice( wc_get_product_ids_on_sale(), 0, $limit );
		if ( ! empty( $sale_ids ) ) {
			$products = wc_get_products(
				array(
					'status'       => 'publish',
					'include'      => $sale_ids,
					'stock_status' => 'instock',
					'limit'        => $limit,
				)
			);
		}
	}

	if ( empty( $products ) ) {
		return array();
	}

	// Default weekly end timestamp (upcoming Sunday 23:59:59 in site timezone).
	$now               = new DateTimeImmutable( 'now', wp_timezone() );
	$days_until_sunday = 7 - (int) $now->format( 'N' );
	$weekly_end_ts     = $now->modify( "+{$days_until_sunday} days" )->setTime( 23, 59, 59 )->getTimestamp();

	$deals = array();
	foreach ( $products as $product ) {
		$img_id      = $product->get_image_id();
		$img_url     = $img_id ? wp_get_attachment_image_url( $img_id, 'large' ) : wc_placeholder_img_src( 'large' );
		$thumb_url   = $img_id ? wp_get_attachment_image_url( $img_id, 'woocommerce_thumbnail' ) : $img_url;
		$gallery_ids = $product->get_gallery_image_ids();
		$hover_url   = ! empty( $gallery_ids ) ? wp_get_attachment_image_url( $gallery_ids[0], 'large' ) : '';

		if ( $product->is_type( 'variable' ) ) {
			$reg = (float) $product->get_variation_regular_price( 'min', true );
			$sal = (float) $product->get_variation_sale_price( 'min', true );
		} else {
			$reg = (float) $product->get_regular_price();
			$sal = (float) $product->get_sale_price();
		}

		$discount_pct = 0;
		$savings_html = '';
		if ( $product->is_on_sale() && $reg > 0 && $sal > 0 && $sal < $reg ) {
			$discount_pct = (int) round( ( ( $reg - $sal ) / $reg ) * 100 );
			$savings_html = wc_price( $reg - $sal );
		}

		$sale_to = $product->get_date_on_sale_to();
		$end_ts  = ( $sale_to && $sale_to->getTimestamp() > time() ) ? $sale_to->getTimestamp() : $weekly_end_ts;

		$raw_desc = $product->get_short_description();
		if ( '' === trim( wp_strip_all_tags( $raw_desc ) ) ) {
			$raw_desc = $product->get_description();
		}
		$excerpt = wp_trim_words( wp_strip_all_tags( (string) $raw_desc ), 14, '...' );

		$deals[] = array(
			'id'           => $product->get_id(),
			'name'         => $product->get_name(),
			'url'          => $product->get_permalink(),
			'sku'          => $product->get_sku(),
			'price_html'   => $product->get_price_html(),
			'discount_pct' => $discount_pct,
			'savings_html' => $savings_html,
			'image'        => $img_url,
			'thumb'        => $thumb_url,
			'hover_image'  => $hover_url ? $hover_url : '',
			'excerpt'      => $excerpt,
			'end_ts'       => $end_ts,
			'is_simple'    => $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock(),
			'atc_url'      => $product->add_to_cart_url(),
		);
	}

	return $deals;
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
 * Style section headings in Cyberried Store's two-tone look:
 * same crisp Poppins font throughout, with the final word of multi-word headings colored blue.
 * Single-word headings (e.g. "Categories") stay clean charcoal Poppins.
 *
 * @param string $heading Raw section heading text.
 * @return string Safe HTML.
 */
function cyberried_format_accent_heading( $heading ) {
	$clean = trim( (string) $heading );
	if ( '' === $clean || ! get_theme_mod( 'cr_accent_font_enabled', true ) ) {
		return esc_html( $clean );
	}

	if ( preg_match( '/^(.*\s+)(\S+?)([.!?]*)$/u', $clean, $m ) ) {
		return esc_html( $m[1] ) . '<span class="cr-heading-accent">' . esc_html( $m[2] ) . '</span>' . esc_html( $m[3] );
	}

	return esc_html( $clean );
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
					<h2><?php echo wp_kses_post( cyberried_format_accent_heading( $section['title'] ) ); ?></h2>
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
									<span class="cyb-cats__hover-badge" aria-hidden="true">
										<span class="cyb-cats__hover-title"><?php echo wp_kses( $formatted_label, array( 'br' => array() ) ); ?></span>
										<span class="cyb-cats__hover-cta"><?php esc_html_e( 'Explore →', 'motta-child' ); ?></span>
									</span>
									<span class="cyb-cats__label"><?php echo esc_html( $item['label'] ); ?></span>
								</span>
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
									<span class="cyb-cats__label"><?php echo esc_html( $item['label'] ); ?></span>
								</span>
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
 * Clear cached Google Reviews when Customizer settings are saved.
 */
function cyberried_clear_google_reviews_cache() {
	delete_transient( 'cyberried_google_reviews_v1' );
	delete_transient( 'cyberried_google_reviews_v2' );
	delete_transient( 'cyberried_google_reviews_v3' );
}
add_action( 'customize_save_after', 'cyberried_clear_google_reviews_cache' );

/**
 * Fetch and cache Google Places API (New) reviews for 24 hours,
 * accumulating unique reviews into a local WP option for timed rotation.
 *
 * @return array{rating: float, total: int, maps_url: string, reviews: array}
 */
function cyberried_get_google_reviews_data() {
	$place_id   = trim( (string) get_theme_mod( 'cr_google_place_id', '' ) );
	$api_key    = trim( (string) get_theme_mod( 'cr_google_api_key', '' ) );
	$maps_url   = trim( (string) get_theme_mod( 'cr_google_maps_url', '' ) );
	$min_rating = max( 4, min( 5, absint( get_theme_mod( 'cr_google_min_rating', 4 ) ) ) );

	$result = array(
		'rating'   => 0.0,
		'total'    => 0,
		'maps_url' => $maps_url,
		'reviews'  => array(),
	);

	if ( '' === $place_id || '' === $api_key ) {
		return $result;
	}

	$cred_hash = md5( $place_id . '|' . $api_key . '|' . $min_rating );
	$cached    = get_transient( 'cyberried_google_reviews_v3' );

	if ( is_array( $cached ) && isset( $cached['hash'] ) && $cached['hash'] === $cred_hash ) {
		$cached_data             = $cached['data'];
		$cached_data['maps_url'] = $maps_url;
		return $cached_data;
	}

	$endpoint = 'https://places.googleapis.com/v1/places/' . rawurlencode( $place_id );
	$response = wp_remote_get(
		$endpoint,
		array(
			'timeout' => 8,
			'headers' => array(
				'Content-Type'     => 'application/json',
				'X-Goog-Api-Key'   => $api_key,
				'X-Goog-FieldMask' => 'rating,userRatingCount,reviews.rating,reviews.text,reviews.relativePublishTimeDescription,reviews.authorAttribution',
			),
		)
	);

	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		$status_msg = is_wp_error( $response )
			? $response->get_error_message()
			: 'HTTP ' . (int) wp_remote_retrieve_response_code( $response ) . ': ' . wp_trim_words( wp_strip_all_tags( (string) wp_remote_retrieve_body( $response ) ), 25 );
		update_option( 'cyberried_google_last_status', $status_msg, false );

		// Cache failure briefly (5 minutes) so page load never stalls repeatedly.
		$existing_pool = get_option( 'cyberried_google_reviews_pool', array() );
		if ( is_array( $existing_pool ) && ! empty( $existing_pool ) ) {
			$result['reviews'] = array_values( $existing_pool );
		}
		set_transient(
			'cyberried_google_reviews_v3',
			array(
				'hash' => $cred_hash,
				'data' => $result,
			),
			5 * MINUTE_IN_SECONDS
		);
		return $result;
	}

	$body = json_decode( (string) wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $body ) ) {
		return $result;
	}

	update_option( 'cyberried_google_last_status', 'HTTP 200 OK', false );

	$result['rating'] = isset( $body['rating'] ) ? (float) $body['rating'] : 0.0;
	$result['total']  = isset( $body['userRatingCount'] ) ? absint( $body['userRatingCount'] ) : 0;

	// Accumulate unique Google reviews over time in a capped local pool (max 50).
	$pool = get_option( 'cyberried_google_reviews_pool', array() );
	if ( ! is_array( $pool ) ) {
		$pool = array();
	}

	if ( ! empty( $body['reviews'] ) && is_array( $body['reviews'] ) ) {
		foreach ( $body['reviews'] as $rev ) {
			$stars = isset( $rev['rating'] ) ? absint( $rev['rating'] ) : 0;
			$text  = isset( $rev['text']['text'] ) ? trim( wp_strip_all_tags( (string) $rev['text']['text'] ) ) : '';
			$name  = isset( $rev['authorAttribution']['displayName'] ) ? trim( (string) $rev['authorAttribution']['displayName'] ) : '';
			$uri   = isset( $rev['authorAttribution']['uri'] ) ? esc_url_raw( (string) $rev['authorAttribution']['uri'] ) : '';
			$photo = isset( $rev['authorAttribution']['photoUri'] ) ? trim( (string) $rev['authorAttribution']['photoUri'] ) : '';
			if ( 0 === strpos( $photo, '//' ) ) {
				$photo = 'https:' . $photo;
			}
			$photo = $photo ? esc_url_raw( $photo ) : '';
			$when  = isset( $rev['relativePublishTimeDescription'] ) ? sanitize_text_field( (string) $rev['relativePublishTimeDescription'] ) : '';

			if ( $stars < $min_rating || '' === $text || '' === $name ) {
				continue;
			}

			$key          = md5( strtolower( $name ) . '|' . mb_substr( $text, 0, 60 ) );
			$pool[ $key ] = array(
				'author'  => $name,
				'avatar'  => $photo,
				'text'    => wp_trim_words( $text, 28, '...' ),
				'rating'  => max( 4, min( 5, $stars ) ),
				'context' => $when ? sprintf( __( 'Google · %s', 'motta-child' ), $when ) : __( 'Google Review', 'motta-child' ),
				'url'     => $uri ? $uri : $maps_url,
				'source'  => 'google',
			);
		}

		if ( count( $pool ) > 50 ) {
			$pool = array_slice( $pool, -50, 50, true );
		}
		update_option( 'cyberried_google_reviews_pool', $pool, false );
	}

	$result['reviews'] = array_values( $pool );

	set_transient(
		'cyberried_google_reviews_v3',
		array(
			'hash' => $cred_hash,
			'data' => $result,
		),
		DAY_IN_SECONDS
	);

	return $result;
}

/**
 * Fetch combined Customer Reviews (Manual + Google Places Pool + Verified WooCommerce Reviews)
 * with hourly deterministic rotation so visitors see fresh combinations over time.
 *
 * @return array{summary: array, items: array}
 */
function cyberried_get_home_reviews_bundle() {
	$manual_reviews = array();
	$min_rating     = max( 4, min( 5, absint( get_theme_mod( 'cr_google_min_rating', 4 ) ) ) );

	for ( $i = 1; $i <= 4; $i++ ) {
		$name = trim( (string) get_theme_mod( "cr_review_{$i}_name", '' ) );
		$text = trim( (string) get_theme_mod( "cr_review_{$i}_text", '' ) );
		$tag  = trim( (string) get_theme_mod( "cr_review_{$i}_tag", '' ) );
		if ( $name && $text ) {
			$manual_reviews[] = array(
				'author'  => $name,
				'text'    => $text,
				'rating'  => 5,
				'context' => $tag ? $tag : __( 'Verified buyer', 'motta-child' ),
				'url'     => '',
				'source'  => 'store',
			);
		}
	}

	$google_data    = cyberried_get_google_reviews_data();
	$google_reviews = ! empty( $google_data['reviews'] ) ? $google_data['reviews'] : array();

	$store_reviews = array();
	$comments      = get_comments(
		array(
			'post_type'  => 'product',
			'status'     => 'approve',
			'type'       => 'review',
			'number'     => 16,
			'orderby'    => 'comment_date_gmt',
			'order'      => 'DESC',
			'meta_query' => array(
				array(
					'key'     => 'rating',
					'value'   => ( 5 === $min_rating ) ? array( 5 ) : array( 4, 5 ),
					'compare' => 'IN',
				),
			),
		)
	);

	foreach ( $comments as $comment ) {
		$body = trim( wp_strip_all_tags( $comment->comment_content ) );
		if ( mb_strlen( $body ) < 12 ) {
			continue;
		}
		$rating        = max( 4, min( 5, absint( get_comment_meta( $comment->comment_ID, 'rating', true ) ) ) );
		$product_title = get_the_title( $comment->comment_post_ID );
		$product_url   = get_permalink( $comment->comment_post_ID );

		$store_reviews[] = array(
			'author'  => $comment->comment_author ? $comment->comment_author : __( 'Verified customer', 'motta-child' ),
			'text'    => wp_trim_words( $body, 26, '...' ),
			'rating'  => $rating,
			'context' => $product_title ? wp_trim_words( $product_title, 6, '...' ) : __( 'Verified purchase', 'motta-child' ),
			'url'     => $product_url ? $product_url : '',
			'source'  => 'store',
		);
	}

	// Exclude empty/whitespace-only or dot-only review quotes so mobile cards have zero dead space.
	$clean_combined = array();
	foreach ( array_merge( $google_reviews, $store_reviews ) as $rev ) {
		$quote = isset( $rev['text'] ) ? trim( (string) preg_replace( '/\s+/', ' ', (string) $rev['text'] ) ) : '';
		$alpha = trim( (string) preg_replace( '/[^\p{L}\p{N}]+/u', '', $quote ) );
		if ( mb_strlen( $alpha ) < 4 ) {
			continue;
		}
		$rev['text']      = wp_trim_words( $quote, 22, '...' );
		$clean_combined[] = $rev;
	}

	// Rotate Google + Store reviews cleanly by hourly window so sets cycle over time.
	$combined_pool = $clean_combined;
	$count_pool    = count( $combined_pool );
	if ( $count_pool > 6 ) {
		$hour_bucket = (int) floor( time() / HOUR_IN_SECONDS );
		$offset      = ( $hour_bucket * 3 ) % $count_pool;
		$combined_pool = array_merge(
			array_slice( $combined_pool, $offset ),
			array_slice( $combined_pool, 0, $offset )
		);
	}

	$items = array_slice( array_merge( $manual_reviews, $combined_pool ), 0, 9 );

	if ( empty( $items ) ) {
		$items = array(
			array(
				'author'  => 'Arjun K.',
				'text'    => 'Crisp crest embroidery and true-to-size fit. Delivery was quick and packaging felt solid.',
				'rating'  => 5,
				'context' => 'CR7 Edition Jersey',
				'url'     => '',
				'source'  => 'store',
			),
			array(
				'author'  => 'Rahul M.',
				'text'    => 'Picked up two retro kits — fabric quality stays comfortable even in humid weather.',
				'rating'  => 5,
				'context' => 'Retro Collection',
				'url'     => '',
				'source'  => 'store',
			),
			array(
				'author'  => 'Faisal N.',
				'text'    => 'Clean back print and accurate badge stitching. Already ordered my third jersey.',
				'rating'  => 5,
				'context' => 'Messi Argentina Kit',
				'url'     => '',
				'source'  => 'store',
			),
		);
	}

	return array(
		'summary' => array(
			'rating'   => $google_data['rating'],
			'total'    => $google_data['total'],
			'maps_url' => $google_data['maps_url'],
		),
		'items'   => $items,
	);
}

/**
 * Build Offers & Social Promo Slider cards with per-card custom colors,
 * uploaded PNG/WebP right-side visuals, or crisp built-in 3D SVG icons.
 *
 * @return array
 */
function cyberried_get_home_offers() {
	$defaults = array(
		1 => array(
			'badge'      => 'SPECIAL OFFER COUPON',
			'title'      => 'SPECIAL',
			'desc'       => 'Extra 10% Off For All Orders',
			'code'       => '',
			'cta'        => 'Buy Now',
			'url'        => '/shop/',
			'slug'       => '',
			'icon_kind'  => 'coupon',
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
			'slug'       => '',
			'icon_kind'  => 'whatsapp',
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
			'slug'       => '',
			'icon_kind'  => 'instagram',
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
			'slug'       => '',
			'icon_kind'  => 'youtube',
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
			'slug'       => 'clearance-sale',
			'icon_kind'  => 'coupon',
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
			'slug'       => 'jersey',
			'icon_kind'  => 'coupon',
			'bg_color'   => '#f3e8ff',
			'text_color' => '#4c1d95',
			'btn_color'  => '#7c3aed',
		),
	);

	$offers = array();
	foreach ( $defaults as $i => $def ) {
		$title  = trim( (string) get_theme_mod( "cr_offer_{$i}_title", $def['title'] ) );
		$img_id = absint( get_theme_mod( "cr_offer_{$i}_image", 0 ) );

		if ( $i >= 6 && '' === $title && 0 === $img_id ) {
			continue;
		}

		$raw_url = trim( (string) get_theme_mod( "cr_offer_{$i}_url", $def['url'] ) );
		if ( ! $raw_url ) {
			$raw_url = '/shop/';
		}

		if ( 4 === $i && '/product-category/special-edition/' === $raw_url ) {
			$raw_url = $def['url'];
		}

		$resolved_url = ( 0 === strpos( $raw_url, 'http' ) ) ? $raw_url : home_url( $raw_url );

		// Prefer Customizer upload (full/medium_large PNG/WebP); pull category photo only for category offers.
		$img_url = $img_id ? wp_get_attachment_image_url( $img_id, 'medium_large' ) : '';
		if ( ! $img_url && '' !== $def['slug'] ) {
			$cat_slug = $def['slug'];
			if ( preg_match( '#/product-category/([^/?\#]+)#', $raw_url, $m ) ) {
				$cat_slug = sanitize_title( $m[1] );
			}
			$term = $cat_slug ? get_term_by( 'slug', $cat_slug, 'product_cat' ) : false;
			if ( $term && ! is_wp_error( $term ) ) {
				$img_url = cyberried_get_category_image_url( $term, 'woocommerce_thumbnail' );
			}
		}

		$bg_color   = sanitize_hex_color( (string) get_theme_mod( "cr_offer_{$i}_bg_color", $def['bg_color'] ) );
		$text_color = sanitize_hex_color( (string) get_theme_mod( "cr_offer_{$i}_text_color", $def['text_color'] ) );
		$btn_color  = sanitize_hex_color( (string) get_theme_mod( "cr_offer_{$i}_btn_color", $def['btn_color'] ) );

		$offers[] = array(
			'badge'      => get_theme_mod( "cr_offer_{$i}_badge", $def['badge'] ),
			'title'      => $title ? $title : __( 'Store Offer', 'motta-child' ),
			'desc'       => get_theme_mod( "cr_offer_{$i}_desc", $def['desc'] ),
			'code'       => trim( (string) get_theme_mod( "cr_offer_{$i}_code", $def['code'] ) ),
			'cta'        => get_theme_mod( "cr_offer_{$i}_cta", $def['cta'] ),
			'url'        => $resolved_url,
			'image'      => $img_url,
			'icon_kind'  => $def['icon_kind'],
			'bg_color'   => $bg_color ? $bg_color : $def['bg_color'],
			'text_color' => $text_color ? $text_color : $def['text_color'],
			'btn_color'  => $btn_color ? $btn_color : $def['btn_color'],
		);
	}

	return $offers;
}

/**
 * Fetch the latest uploaded in-stock products ordered strictly by newest publish date.
 *
 * @param int $limit Total number of products to return.
 * @return WC_Product[]
 */
function cyberried_get_home_trending_products( $limit = 8 ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	return wc_get_products(
		array(
			'status'       => 'publish',
			'limit'        => absint( $limit ),
			'stock_status' => 'instock',
			'orderby'      => 'date',
			'order'        => 'DESC',
		)
	);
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
