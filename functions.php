<?php
/**
 * Motta Child Theme bootstrap.
 *
 * Loads parent Motta styles, optional Top Moving Marquee Bar,
 * and page-scoped assets so existing Header, Footer, and Shop stay untouched.
 *
 * @package Motta_Child
 */

defined( 'ABSPATH' ) || exit;

define( 'CYBERRIED_CHILD_VERSION', '1.1.0' );
define( 'CYBERRIED_CHILD_DIR', get_stylesheet_directory() );
define( 'CYBERRIED_CHILD_URI', get_stylesheet_directory_uri() );

require_once CYBERRIED_CHILD_DIR . '/inc/home-customizer.php';
require_once CYBERRIED_CHILD_DIR . '/inc/home-helpers.php';

/**
 * Determine whether the Top Moving Marquee Bar should render on the current page.
 *
 * @return bool
 */
function cyberried_should_show_marquee() {
	if ( ! get_theme_mod( 'cr_marquee_enabled', true ) ) {
		return false;
	}

	$scope = get_theme_mod( 'cr_marquee_scope', 'home' );
	if ( 'all' === $scope ) {
		return true;
	}

	return is_front_page() || is_page_template( 'page-templates/home-cyberried.php' );
}

/**
 * Determine active festival effect if enabled for the current page.
 *
 * @return string Festival key or 'none'.
 */
function cyberried_get_active_festival() {
	$theme = sanitize_key( get_theme_mod( 'cr_festival_theme', 'none' ) );
	$valid = array( 'new_year', 'christmas', 'diwali', 'onam', 'holi', 'eid', 'india_flag', 'matchday' );
	if ( ! in_array( $theme, $valid, true ) ) {
		return 'none';
	}

	$scope = get_theme_mod( 'cr_festival_scope', 'home' );
	if ( 'all' === $scope || is_front_page() || is_page_template( 'page-templates/home-cyberried.php' ) ) {
		return $theme;
	}

	return 'none';
}

/**
 * Return file modification timestamp for automatic browser cache busting.
 *
 * @param string $relative_path Path relative to child theme directory.
 * @return string
 */
function cyberried_asset_ver( $relative_path ) {
	$full_path = CYBERRIED_CHILD_DIR . '/' . ltrim( $relative_path, '/' );
	return file_exists( $full_path ) ? (string) filemtime( $full_path ) : CYBERRIED_CHILD_VERSION;
}

/**
 * Enqueue parent Motta styles and page-scoped child assets.
 */
function cyberried_child_enqueue_assets() {
	wp_enqueue_style(
		'cyberried-poppins',
		'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'motta-child-style',
		get_stylesheet_uri(),
		array( 'motta', 'cyberried-poppins' ),
		cyberried_asset_ver( 'style.css' )
	);

	wp_register_style(
		'cyberried-cats',
		CYBERRIED_CHILD_URI . '/assets/css/cyb-cats.css',
		array( 'motta-child-style' ),
		cyberried_asset_ver( 'assets/css/cyb-cats.css' )
	);

	if ( cyberried_should_show_marquee() ) {
		wp_enqueue_style(
			'cyberried-marquee',
			CYBERRIED_CHILD_URI . '/assets/css/marquee.css',
			array( 'motta-child-style' ),
			cyberried_asset_ver( 'assets/css/marquee.css' )
		);
	}

	if ( is_page_template( 'page-templates/home-cyberried.php' ) ) {
		$home_css_deps = wp_style_is( 'motta-woocommerce-style', 'registered' )
			? array( 'motta', 'motta-woocommerce-style', 'motta-child-style' )
			: array( 'motta', 'motta-child-style' );

		wp_enqueue_style( 'cyberried-cats' );
		wp_enqueue_style(
			'cyberried-home',
			CYBERRIED_CHILD_URI . '/assets/css/home.css',
			$home_css_deps,
			cyberried_asset_ver( 'assets/css/home.css' )
		);

		$custom_font_url = trim( (string) get_theme_mod( 'cr_accent_font_url', '' ) );
		if ( '' !== $custom_font_url ) {
			$font_css = sprintf(
				'@font-face { font-family: "CyberriedLogoCustom"; src: url("%s"); font-weight: 400 800; font-display: swap; }',
				esc_url_raw( $custom_font_url )
			);
			wp_add_inline_style( 'cyberried-home', $font_css );
		}

		wp_enqueue_script(
			'cyberried-home',
			CYBERRIED_CHILD_URI . '/assets/js/home.js',
			array(),
			cyberried_asset_ver( 'assets/js/home.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);

		// Remove unused Gutenberg block CSS and Swiper/Select2 on the custom homepage template.
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'wc-blocks-style' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'swiper' );
		wp_dequeue_script( 'swiper' );
		wp_dequeue_style( 'select2' );
		wp_dequeue_script( 'select2' );
	}

	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		$acc_css_deps = wp_style_is( 'motta-woocommerce-style', 'registered' )
			? array( 'motta', 'motta-woocommerce-style', 'motta-child-style' )
			: array( 'motta', 'motta-child-style' );

		wp_enqueue_style(
			'cyberried-myaccount',
			CYBERRIED_CHILD_URI . '/assets/css/myaccount.css',
			$acc_css_deps,
			cyberried_asset_ver( 'assets/css/myaccount.css' )
		);

		wp_enqueue_script(
			'cyberried-myaccount',
			CYBERRIED_CHILD_URI . '/assets/js/myaccount.js',
			array(),
			cyberried_asset_ver( 'assets/js/myaccount.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);

		// Prevent broken Motta Sale v3 promo popup overlay from dimming My Account & blocking first click.
		wp_dequeue_style( 'motta-popup' );
		wp_dequeue_script( 'motta-popup' );
	}

	$active_festival = cyberried_get_active_festival();
	if ( 'none' !== $active_festival ) {
		wp_enqueue_style(
			'cyberried-festival',
			CYBERRIED_CHILD_URI . '/assets/css/festival.css',
			array( 'motta-child-style' ),
			cyberried_asset_ver( 'assets/css/festival.css' )
		);
		wp_enqueue_script(
			'cyberried-festival',
			CYBERRIED_CHILD_URI . '/assets/js/festival.js',
			array(),
			cyberried_asset_ver( 'assets/js/festival.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
		wp_add_inline_script(
			'cyberried-festival',
			'window.cyberriedFestival = ' . wp_json_encode(
				array(
					'theme'     => $active_festival,
					'intensity' => sanitize_key( get_theme_mod( 'cr_festival_intensity', 'subtle' ) ),
				)
			) . ';',
			'before'
		);
	}
}
add_action( 'wp_enqueue_scripts', 'cyberried_child_enqueue_assets', 30 );

/**
 * Ensure Motta promo popup scripts/styles (which render a dim backdrop 2s after load)
 * cannot run on the My Account page even if enqueued late in wp_footer.
 */
function cyberried_account_dequeue_late_popup() {
	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		wp_dequeue_style( 'motta-popup' );
		wp_dequeue_script( 'motta-popup' );
	}
}
add_action( 'wp_footer', 'cyberried_account_dequeue_late_popup', 1 );

/**
 * Preload the Hero LCP image and preconnect Google Fonts on the custom Homepage.
 */
function cyberried_home_head_preloads() {
	if ( ! is_page_template( 'page-templates/home-cyberried.php' ) ) {
		return;
	}

	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";

	$slides = function_exists( 'cyberried_get_home_hero_slides' ) ? cyberried_get_home_hero_slides() : array();
	if ( ! empty( $slides[0] ) ) {
		$first      = $slides[0];
		$is_banner  = ( 'banner' === $first['layout'] && ! empty( $first['image'] ) );
		$lcp_img    = $is_banner ? $first['image'] : ( ! empty( $first['bg_image'] ) ? $first['bg_image'] : '' );
		if ( $lcp_img ) {
			echo '<link rel="preload" as="image" href="' . esc_url( $lcp_img ) . '" fetchpriority="high">' . "\n";
		}
	}
}
add_action( 'wp_head', 'cyberried_home_head_preloads', 2 );

/**
 * Load Google Fonts asynchronously on the custom Homepage to eliminate render-blocking CSS.
 *
 * @param string $html   Stylesheet link HTML.
 * @param string $handle Style handle.
 * @param string $href   Stylesheet URL.
 * @return string
 */
function cyberried_nonblocking_fonts( $html, $handle, $href ) {
	if ( 'cyberried-poppins' === $handle && is_page_template( 'page-templates/home-cyberried.php' ) ) {
		return sprintf(
			'<link rel="stylesheet" id="cyberried-poppins-css" href="%1$s" media="print" onload="this.media=\'all\'">' .
			'<noscript><link rel="stylesheet" href="%1$s"></noscript>' . "\n",
			esc_url( $href )
		);
	}
	return $html;
}
add_filter( 'style_loader_tag', 'cyberried_nonblocking_fonts', 10, 3 );

/**
 * Render the Top Moving Marquee Bar right after <body> opens (above Motta Header).
 */
function cyberried_render_top_marquee() {
	if ( ! cyberried_should_show_marquee() ) {
		return;
	}

	$items = cyberried_get_marquee_items();
	if ( empty( $items ) ) {
		return;
	}

	$link  = trim( (string) get_theme_mod( 'cr_marquee_link', '' ) );
	$speed = max( 14, min( 60, absint( get_theme_mod( 'cr_marquee_speed', 28 ) ) ) );
	?>
	<div class="cr-marquee" role="region" aria-label="<?php esc_attr_e( 'Store announcements', 'motta-child' ); ?>" style="--cr-marquee-duration: <?php echo esc_attr( $speed ); ?>s;">
		<div class="cr-marquee__track">
			<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
				<div class="cr-marquee__group"<?php echo 1 === $loop ? ' aria-hidden="true"' : ''; ?>>
					<?php foreach ( $items as $text ) : ?>
						<?php if ( $link ) : ?>
							<a class="cr-marquee__item" href="<?php echo esc_url( $link ); ?>"<?php echo 1 === $loop ? ' tabindex="-1"' : ''; ?>><?php echo esc_html( $text ); ?></a>
						<?php else : ?>
							<span class="cr-marquee__item"><?php echo esc_html( $text ); ?></span>
						<?php endif; ?>
						<span class="cr-marquee__sep" aria-hidden="true">&#10022;</span>
					<?php endforeach; ?>
				</div>
			<?php endfor; ?>
		</div>
	</div>
	<?php
}
add_action( 'wp_body_open', 'cyberried_render_top_marquee', 5 );

/**
 * Render optional Festival Greeting Strip right below the Top Marquee when active.
 */
function cyberried_render_festival_banner() {
	$theme = cyberried_get_active_festival();
	if ( 'none' === $theme ) {
		return;
	}

	$greeting = trim( (string) get_theme_mod( 'cr_festival_greeting', '' ) );
	if ( '' === $greeting ) {
		return;
	}
	?>
	<div class="cr-fest-banner cr-fest-banner--<?php echo esc_attr( $theme ); ?>" role="note">
		<span><?php echo esc_html( $greeting ); ?></span>
	</div>
	<?php
}
add_action( 'wp_body_open', 'cyberried_render_festival_banner', 7 );

/**
 * Ensure full-width layout without sidebar on the custom Homepage template.
 *
 * @param string $layout Current Motta page layout.
 * @return string
 */
function cyberried_child_home_layout( $layout ) {
	if ( is_page_template( 'page-templates/home-cyberried.php' ) ) {
		return 'no-sidebar';
	}
	return $layout;
}
add_filter( 'motta_get_layout', 'cyberried_child_home_layout', 20 );

/**
 * Add scoped body class for safe styling isolation.
 *
 * @param array $classes Body classes.
 * @return array
 */
function cyberried_child_body_classes( $classes ) {
	if ( is_page_template( 'page-templates/home-cyberried.php' ) ) {
		$classes[] = 'cyberried-custom-home';
	}
	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		$classes[] = 'cyberried-custom-account';
	}
	return $classes;
}
add_filter( 'body_class', 'cyberried_child_body_classes' );

/**
 * Remove unwanted WooCommerce / plugin My Account sidebar endpoints (Downloads & Store Credits).
 *
 * @param array $items Account menu items.
 * @return array
 */
function cyberried_filter_myaccount_menu_items( $items ) {
	if ( ! is_array( $items ) ) {
		return $items;
	}

	$hidden_keys = array( 'downloads', 'store-credits', 'store_credits', 'store-credit', 'acfw-store-credits' );
	foreach ( $items as $key => $label ) {
		$key_lc   = strtolower( (string) $key );
		$label_lc = strtolower( trim( wp_strip_all_tags( (string) $label ) ) );

		if (
			in_array( $key_lc, $hidden_keys, true ) ||
			false !== strpos( $key_lc, 'store-credit' ) ||
			false !== strpos( $key_lc, 'store_credit' ) ||
			false !== strpos( $label_lc, 'store credit' )
		) {
			unset( $items[ $key ] );
		}
	}

	return $items;
}
add_filter( 'woocommerce_account_menu_items', 'cyberried_filter_myaccount_menu_items', 9999 );

/**
 * Render subtle tagline under logo on the My Account login/OTP screen.
 */
function cyberried_account_login_tagline() {
	if ( is_user_logged_in() || ( function_exists( 'is_lost_password_page' ) && is_lost_password_page() ) ) {
		return;
	}
	echo '<p class="cr-auth-tagline">' . esc_html__( 'Sign in with password or instant Mobile OTP to track jerseys and manage orders.', 'motta-child' ) . '</p>';
}
add_action( 'woocommerce_before_customer_login_form', 'cyberried_account_login_tagline', 5 );

/**
 * Render trust/support strip below the My Account login form.
 */
function cyberried_account_login_trust_strip() {
	if ( is_user_logged_in() || ( function_exists( 'is_lost_password_page' ) && is_lost_password_page() ) ) {
		return;
	}
	$wa_url = function_exists( 'cyberried_get_custom_whatsapp_url' )
		? cyberried_get_custom_whatsapp_url( 'Hi Cyberried Store, I need help signing in to my account.' )
		: 'https://wa.me/919656992237';
	?>
	<div class="cr-auth-trust" aria-label="<?php esc_attr_e( 'Account assurance', 'motta-child' ); ?>">
		<span class="cr-auth-trust__item">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
			<?php esc_html_e( 'OTP Verified Login', 'motta-child' ); ?>
		</span>
		<span class="cr-auth-trust__item">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
			<?php esc_html_e( 'Live Order Tracking', 'motta-child' ); ?>
		</span>
		<span class="cr-auth-trust__item">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
			<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Need Login Help?', 'motta-child' ); ?></a>
		</span>
	</div>
	<?php
}
add_action( 'woocommerce_after_customer_login_form', 'cyberried_account_login_trust_strip', 15 );

/**
 * Copy parent Motta Customizer mods (Header, Footer, Logo, Poppins Font, Colors)
 * into motta-child once, preserving any existing child menu/widget keys.
 */
function cyberried_child_inherit_parent_mods() {
	$option_name = 'theme_mods_' . get_stylesheet();
	$child_mods  = get_option( $option_name, array() );
	if ( ! is_array( $child_mods ) ) {
		$child_mods = array();
	}

	if ( ! empty( $child_mods['cyberried_mods_migrated'] ) ) {
		return;
	}

	$parent_mods = get_option( 'theme_mods_' . get_template(), array() );
	if ( ! empty( $parent_mods ) && is_array( $parent_mods ) ) {
		$merged = array_merge( $parent_mods, $child_mods );

		if (
			isset( $parent_mods['custom_css_post_id'] ) &&
			( ! isset( $child_mods['custom_css_post_id'] ) || (int) $child_mods['custom_css_post_id'] <= 0 )
		) {
			$merged['custom_css_post_id'] = $parent_mods['custom_css_post_id'];
		}

		$merged['cyberried_mods_migrated'] = true;
		update_option( $option_name, $merged );
	}
}
add_action( 'after_switch_theme', 'cyberried_child_inherit_parent_mods' );
add_action( 'init', 'cyberried_child_inherit_parent_mods', 1 );
