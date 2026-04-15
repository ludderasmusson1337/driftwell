<?php
/**
 * Product archive (Shop / category / tag pages).
 *
 * Wraps the loop in our `.arrivals__grid` so tiles pick up the asymmetric layout.
 * Individual tile classes (product--tall / product--wide) are injected via the
 * `woocommerce_post_class` filter in functions.php.
 *
 * Override of: wc-template/archive-product.php
 *
 * @package DriftWell
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

/**
 * Hook: woocommerce_before_main_content.
 */
do_action( 'woocommerce_before_main_content' );
?>

<main class="arrivals" id="shop">
	<header class="section-head">
		<p class="eyebrow"><?php esc_html_e( 'The shop', 'driftwell' ); ?></p>
		<h2 class="woocommerce-products-header__title page-title">
			<?php woocommerce_page_title(); ?>
		</h2>

		<?php
		/**
		 * Hook: woocommerce_archive_description.
		 */
		do_action( 'woocommerce_archive_description' );
		?>
	</header>

	<?php if ( woocommerce_product_loop() ) : ?>

		<?php
		/**
		 * Hook: woocommerce_before_shop_loop.
		 *
		 * Preserves result count + sort dropdown.
		 */
		do_action( 'woocommerce_before_shop_loop' );
		?>

		<div class="arrivals__grid">
			<?php
			if ( wc_get_loop_prop( 'total' ) ) {
				while ( have_posts() ) {
					the_post();

					/**
					 * Hook: woocommerce_shop_loop.
					 */
					do_action( 'woocommerce_shop_loop' );

					wc_get_template_part( 'content', 'product' );
				}
			}
			?>
		</div>

		<?php
		/**
		 * Hook: woocommerce_after_shop_loop.
		 *
		 * Preserves pagination.
		 */
		do_action( 'woocommerce_after_shop_loop' );
		?>

	<?php else : ?>

		<?php
		/**
		 * Hook: woocommerce_no_products_found.
		 */
		do_action( 'woocommerce_no_products_found' );
		?>

	<?php endif; ?>

</main>

<?php
/**
 * Hook: woocommerce_after_main_content.
 */
do_action( 'woocommerce_after_main_content' );

/**
 * Hook: woocommerce_sidebar.
 */
do_action( 'woocommerce_sidebar' );

get_footer( 'shop' );
