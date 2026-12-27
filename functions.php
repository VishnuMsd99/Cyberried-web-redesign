<?php
/**
 * Motta Child Theme bootstrap.
 *
 * Loads parent Motta styles and conditionally enqueues page-scoped assets
 * so existing Header, Footer, Shop, and Product pages remain unaffected.
 *
 * @package Motta_Child
 */

defined( 'ABSPATH' ) || exit;

define( 'CYBERRIED_CHILD_VERSION', '1.0.0' );
define( 'CYBERRIED_CHILD_DIR', get_stylesheet_directory() );
define( 'CYBERRIED_CHILD_URI', get_stylesheet_directory_uri() );

require_once CYBERRIED_CHILD_DIR . '/inc/home-customizer.php';
require_once CYBERRIED_CHILD_DIR . '/inc/home-helpers.php';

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
		CYBERRIED_CHILD_VERSION
	);

	if ( is_page_template( 'page-templates/home-cyberried.php' ) ) {
		$home_css_deps = wp_style_is( 'motta-woocommerce-style', 'registered' )
			? array( 'motta', 'motta-woocommerce-style', 'motta-child-style' )
			: array( 'motta', 'motta-child-style' );

		wp_enqueue_style(
			'cyberried-home',
			CYBERRIED_CHILD_URI . '/assets/css/home.css',
			$home_css_deps,
			CYBERRIED_CHILD_VERSION
		);

		wp_enqueue_script(
			'cyberried-home',
			CYBERRIED_CHILD_URI . '/assets/js/home.js',
			array(),
			CYBERRIED_CHILD_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'cyberried_child_enqueue_assets', 30 );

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
	return $classes;
}
add_filter( 'body_class', 'cyberried_child_body_classes' );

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
