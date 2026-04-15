<?php
/**
 * DriftWell child theme — functions.php
 *
 * - Enqueues parent (Blocksy) + child styles
 * - Enqueues Cormorant Garamond + Montserrat with preconnect
 * - Declares WooCommerce support, including product gallery zoom/lightbox
 * - Adds a `driftwell-home` page template
 * - Small WooCommerce markup hooks that align Woo output with our CSS classes
 *
 * @package DriftWell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DRIFTWELL_VERSION', '0.1.0' );
define( 'DRIFTWELL_DIR', get_stylesheet_directory() );
define( 'DRIFTWELL_URI', get_stylesheet_directory_uri() );

/* --------------------------------------------------------------------------
 * 1. Styles & fonts
 * -------------------------------------------------------------------------- */

add_action( 'wp_enqueue_scripts', 'driftwell_enqueue_assets', 20 );
function driftwell_enqueue_assets() {
	// Parent (Blocksy) stylesheet.
	wp_enqueue_style( 'blocksy-parent', get_template_directory_uri() . '/style.css', array(), wp_get_theme( get_template() )->get( 'Version' ) );

	// Child manifest (mostly empty — real CSS lives in assets/css/).
	wp_enqueue_style(
		'driftwell-child',
		get_stylesheet_uri(),
		array( 'blocksy-parent' ),
		DRIFTWELL_VERSION
	);

	// Homepage CSS — loaded on the front page AND anywhere our page template is used.
	$load_home_css = is_front_page()
		|| is_page_template( 'page-driftwell-home.php' );

	if ( $load_home_css ) {
		wp_enqueue_style(
			'driftwell-homepage',
			DRIFTWELL_URI . '/assets/css/homepage.css',
			array( 'driftwell-child' ),
			DRIFTWELL_VERSION
		);
	}

	// Product CSS — loaded on WooCommerce singles + the shop archive (grid shares tokens).
	if ( function_exists( 'is_woocommerce' ) && ( is_product() || is_shop() || is_product_category() || is_product_tag() ) ) {
		// Ensure homepage CSS (the design tokens live there) is also present on Woo pages.
		wp_enqueue_style(
			'driftwell-homepage',
			DRIFTWELL_URI . '/assets/css/homepage.css',
			array( 'driftwell-child' ),
			DRIFTWELL_VERSION
		);
		wp_enqueue_style(
			'driftwell-product',
			DRIFTWELL_URI . '/assets/css/product.css',
			array( 'driftwell-homepage' ),
			DRIFTWELL_VERSION
		);
	}
}

/**
 * Preconnect to Google Fonts and load Cormorant Garamond + Montserrat.
 *
 * NOTE: For GDPR / speed, consider self-hosting via a plugin like
 * "OMGF" (Host Google Fonts Locally) or bundling the .woff2 files in
 * assets/fonts/ and rewriting this to a local @font-face declaration.
 */
add_action( 'wp_head', 'driftwell_font_preconnect', 1 );
function driftwell_font_preconnect() {
	echo "\n<link rel=\"preconnect\" href=\"https://fonts.googleapis.com\">\n";
	echo "<link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin>\n";
}

add_action( 'wp_enqueue_scripts', 'driftwell_enqueue_fonts', 15 );
function driftwell_enqueue_fonts() {
	wp_enqueue_style(
		'driftwell-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Montserrat:wght@300;400;500;600&display=swap',
		array(),
		null
	);
}

/* --------------------------------------------------------------------------
 * 2. Theme supports
 * -------------------------------------------------------------------------- */

add_action( 'after_setup_theme', 'driftwell_setup' );
function driftwell_setup() {
	// WooCommerce: declare support + enable gallery features.
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 400,
		'single_image_width'    => 900,
		'product_grid'          => array(
			'default_columns' => 4,
			'min_columns'     => 1,
			'max_columns'     => 6,
		),
	) );
	add_theme_support( 'wc-product-gallery-slider' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	// NOTE: Zoom intentionally omitted — it clashes with our sticky gallery.

	// Clean classic-editor styles inside the Gutenberg block editor for consistency.
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/homepage.css' );
}

/* --------------------------------------------------------------------------
 * 3. Body classes
 * -------------------------------------------------------------------------- */

add_filter( 'body_class', 'driftwell_body_classes' );
function driftwell_body_classes( $classes ) {
	$classes[] = 'driftwell';

	if ( is_front_page() || is_page_template( 'page-driftwell-home.php' ) ) {
		$classes[] = 'driftwell--home';
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		$classes[] = 'driftwell--pdp';
	}
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		$classes[] = 'driftwell--shop';
	}
	return $classes;
}

/* --------------------------------------------------------------------------
 * 4. WooCommerce loop tweaks
 * --------------------------------------------------------------------------
 *
 * Blocksy / WooCommerce default markup doesn't match our `.arrivals__grid .product`
 * pattern out of the box. We wrap the loop in our grid and inject asymmetric
 * modifier classes (--tall / --wide) so the first, fourth and sixth tiles break
 * the rhythm exactly like our static prototype.
 */

add_filter( 'woocommerce_post_class', 'driftwell_product_loop_class', 10, 2 );
function driftwell_product_loop_class( $classes, $product ) {
	if ( ! is_shop() && ! is_product_category() && ! is_product_tag() ) {
		return $classes;
	}

	// Remove default `.product` spacing classes and replace with ours.
	$classes[] = 'product';

	// Track loop position with a static counter per request.
	static $i = 0;
	$i++;

	// Asymmetric rhythm: 1st tall, 4th wide, 6th tall — matches arrivals__grid in homepage.css.
	if ( $i === 1 || $i === 6 ) {
		$classes[] = 'product--tall';
	}
	if ( $i === 4 ) {
		$classes[] = 'product--wide';
	}

	// Stagger animation delay variable.
	$classes[] = 'is-dw-item';
	return $classes;
}

add_action( 'woocommerce_before_shop_loop_item', 'driftwell_loop_item_open', 5 );
function driftwell_loop_item_open() {
	static $i = 0;
	$i++;
	echo '<div class="product__inner" style="--i:' . (int) $i . '">';
}
add_action( 'woocommerce_after_shop_loop_item', 'driftwell_loop_item_close', 99 );
function driftwell_loop_item_close() {
	echo '</div>';
}

/* --------------------------------------------------------------------------
 * 5. Register our custom page template
 * --------------------------------------------------------------------------
 *
 * So "DriftWell Home" shows up in the Page Attributes → Template dropdown.
 */

add_filter( 'theme_page_templates', 'driftwell_register_page_templates' );
function driftwell_register_page_templates( $templates ) {
	$templates['page-driftwell-home.php'] = __( 'DriftWell Home', 'driftwell' );
	return $templates;
}

/* --------------------------------------------------------------------------
 * 6. Cart count for our .nav__count badge
 * --------------------------------------------------------------------------
 *
 * Exposes the live cart count so our nav badge can be updated via AJAX
 * (WooCommerce's default AJAX fragments).
 */

add_filter( 'woocommerce_add_to_cart_fragments', 'driftwell_cart_count_fragment' );
function driftwell_cart_count_fragment( $fragments ) {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return $fragments;
	}
	$count = WC()->cart->get_cart_contents_count();
	$fragments['span.nav__count'] = '<span class="nav__count">' . esc_html( $count ) . '</span>';
	return $fragments;
}
