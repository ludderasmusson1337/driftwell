<?php
/**
 * Single product page content.
 *
 * Port of our static PDP layout (gallery + buybox + maker + reviews + related)
 * wired to WooCommerce product data.
 *
 * Override of: wc-template/content-single-product.php
 *
 * @package DriftWell
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}
?>

<main class="pdp" id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>

	<nav class="crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'driftwell' ); ?>">
		<?php
		// Lightweight Woo breadcrumbs.
		woocommerce_breadcrumb( array(
			'delimiter' => '<span aria-hidden="true">/</span>',
			'wrap_before' => '',
			'wrap_after'  => '',
			'before'      => '',
			'after'       => '',
		) );
		?>
	</nav>

	<section class="pdp__hero">

		<!-- GALLERY -->
		<div class="gallery">
			<?php
			/**
			 * Our own gallery rendering — bypass the default zoom/flexslider
			 * so we can keep the sticky vertical-thumb pattern.
			 */
			$attachment_ids = $product->get_gallery_image_ids();
			$main_id        = $product->get_image_id();

			// Sticky thumb column.
			echo '<div class="gallery__thumbs" role="tablist" aria-label="' . esc_attr__( 'Product views', 'driftwell' ) . '">';

			$all_ids = array_filter( array_merge( array( $main_id ), (array) $attachment_ids ) );
			foreach ( $all_ids as $i => $att_id ) {
				$full  = wp_get_attachment_image_url( $att_id, 'woocommerce_single' );
				$thumb = wp_get_attachment_image_url( $att_id, 'woocommerce_thumbnail' );
				if ( ! $full || ! $thumb ) {
					continue;
				}
				printf(
					'<button class="gallery__thumb%1$s" data-img="%2$s" aria-label="%3$s" role="tab" type="button"><img src="%4$s" alt="" /></button>',
					$i === 0 ? ' is-active' : '',
					esc_url( $full ),
					esc_attr( sprintf( __( 'View %d', 'driftwell' ), $i + 1 ) ),
					esc_url( $thumb )
				);
			}
			echo '</div>';

			// Main image.
			$main_src = wp_get_attachment_image_url( $main_id, 'woocommerce_single' );
			if ( ! $main_src ) {
				$main_src = wc_placeholder_img_src( 'woocommerce_single' );
			}
			?>
			<figure class="gallery__main">
				<img id="galleryMain" src="<?php echo esc_url( $main_src ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" />
				<?php if ( $product->is_featured() ) : ?>
					<span class="gallery__tag"><?php esc_html_e( 'Just in', 'driftwell' ); ?></span>
				<?php elseif ( $product->is_on_sale() ) : ?>
					<span class="gallery__tag"><?php esc_html_e( 'On offer', 'driftwell' ); ?></span>
				<?php endif; ?>
			</figure>
		</div>

		<!-- BUYBOX -->
		<aside class="buybox">
			<?php
			$cats = wc_get_product_category_list( $product->get_id(), ' · ' );
			if ( $cats ) :
				?>
				<p class="eyebrow"><?php echo wp_kses_post( 'No. ' . str_pad( (string) $product->get_id(), 2, '0', STR_PAD_LEFT ) . ' · ' . wp_strip_all_tags( $cats ) ); ?></p>
			<?php endif; ?>

			<h1><?php the_title(); ?></h1>

			<?php if ( $product->get_short_description() ) : ?>
				<p class="buybox__meta"><?php echo esc_html( wp_strip_all_tags( $product->get_short_description() ) ); ?></p>
			<?php endif; ?>

			<div class="buybox__price">
				<span class="buybox__now"><?php echo $product->get_price_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<?php if ( $product->is_in_stock() ) : ?>
					<span class="buybox__ship"><?php esc_html_e( 'Ships in 3–7 days', 'driftwell' ); ?></span>
				<?php else : ?>
					<span class="buybox__ship"><?php esc_html_e( 'Sold out', 'driftwell' ); ?></span>
				<?php endif; ?>
			</div>

			<?php if ( $product->get_description() ) : ?>
				<div class="buybox__lede"><?php echo wpautop( wp_kses_post( $product->get_description() ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php endif; ?>

			<?php
			/**
			 * Default Woo buy-box region: renders variations, qty + add-to-cart.
			 * Our CSS targets Woo's native `.cart`, `.quantity`, and `.single_add_to_cart_button` classes.
			 */
			do_action( 'woocommerce_single_product_summary_buybox' );
			woocommerce_template_single_add_to_cart();
			?>

			<ul class="promise">
				<li>
					<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 7h13l4 4v6h-2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg>
					<?php esc_html_e( 'Free shipping over $120', 'driftwell' ); ?>
				</li>
				<li>
					<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 11h18"/><path d="M5 11V7a7 7 0 0 1 14 0v4"/><rect x="3" y="11" width="18" height="10" rx="2"/></svg>
					<?php esc_html_e( '30-day quiet returns', 'driftwell' ); ?>
				</li>
				<li>
					<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg>
					<?php esc_html_e( 'Signed by the maker', 'driftwell' ); ?>
				</li>
			</ul>

			<div class="accordion">
				<details open>
					<summary><?php esc_html_e( 'Materials & dimensions', 'driftwell' ); ?></summary>
					<div>
						<?php
						// Use product attributes as spec table.
						$attrs = $product->get_attributes();
						if ( $attrs ) :
							echo '<dl>';
							foreach ( $attrs as $attr ) {
								if ( ! $attr->get_visible() ) {
									continue;
								}
								$label = wc_attribute_label( $attr->get_name() );
								$value = $product->get_attribute( $attr->get_name() );
								printf( '<div><dt>%s</dt><dd>%s</dd></div>', esc_html( $label ), esc_html( $value ) );
							}
							echo '</dl>';
						else :
							echo '<p>' . esc_html__( 'Add product attributes (Products → Edit → Attributes) to populate this spec table.', 'driftwell' ) . '</p>';
						endif;
						?>
					</div>
				</details>

				<?php
				// Shipping & returns — editable via Customizer.
				$shipping_copy = get_theme_mod( 'driftwell_pdp_shipping', __( 'Dispatched from Porto within three working days. Carriage paid over $120; $9 flat otherwise. Thirty-day returns, no questions, unused.', 'driftwell' ) );
				?>
				<details>
					<summary><?php esc_html_e( 'Shipping & returns', 'driftwell' ); ?></summary>
					<div><p><?php echo esc_html( $shipping_copy ); ?></p></div>
				</details>

				<details>
					<summary><?php esc_html_e( 'The maker', 'driftwell' ); ?></summary>
					<div>
						<?php
						$maker = get_post_meta( $product->get_id(), '_driftwell_maker_bio', true );
						echo $maker ? wpautop( wp_kses_post( $maker ) ) : '<p>' . esc_html__( 'Add a custom field "_driftwell_maker_bio" to this product to personalise maker copy.', 'driftwell' ) . '</p>';
						?>
					</div>
				</details>
			</div>
		</aside>
	</section>

	<!-- REVIEWS -->
	<?php if ( comments_open() || get_comments_number() ) : ?>
		<section class="reviews">
			<?php comments_template(); ?>
		</section>
	<?php endif; ?>

	<!-- RELATED -->
	<?php
	$args = array(
		'posts_per_page' => 4,
		'columns'        => 4,
	);
	woocommerce_related_products( $args );
	?>

</main>

<script>
	// Gallery thumb swap (mirrors the static prototype).
	(function () {
		var main = document.getElementById('galleryMain');
		if (!main) return;
		document.querySelectorAll('.gallery__thumb').forEach(function (t) {
			t.addEventListener('click', function () {
				document.querySelectorAll('.gallery__thumb').forEach(function (x) { x.classList.remove('is-active'); });
				t.classList.add('is-active');
				main.style.opacity = '0';
				setTimeout(function () {
					main.src = t.dataset.img;
					main.style.opacity = '1';
				}, 180);
			});
		});
	})();
</script>
