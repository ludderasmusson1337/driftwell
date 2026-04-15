<?php
/**
 * Template Name: DriftWell Home
 *
 * Renders the editorial homepage (announce bar, nav, hero, marquee, arrivals,
 * pull quote, collections, bundles, trust strip, signup, footer) in one shot.
 *
 * Because this markup is tightly designed, we bypass Blocksy's default header
 * and footer and render our own. To assign it:
 *   Dashboard → Pages → Add New → title it "Home" → Page Attributes →
 *   Template → "DriftWell Home" → Publish. Then: Settings → Reading →
 *   "A static page" → set Homepage to this page.
 *
 * @package DriftWell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Suppress Blocksy's header/footer for this template (we render our own).
add_filter( 'blocksy:header:enabled', '__return_false' );
add_filter( 'blocksy:footer:enabled', '__return_false' );

// Minimal <head> via wp_head(); we still want admin bar, plugins, scripts.
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="announce">
	<p><?php echo esc_html( get_theme_mod( 'driftwell_announce', __( 'Complimentary shipping on orders over $120 — ends Sunday.', 'driftwell' ) ) ); ?></p>
</div>

<header class="nav" data-nav>
	<a class="nav__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
	<nav class="nav__links" aria-label="<?php esc_attr_e( 'Primary', 'driftwell' ); ?>">
		<?php
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'items_wrap'     => '%3$s',
			'fallback_cb'    => 'driftwell_fallback_nav',
			'depth'          => 1,
		) );
		?>
	</nav>
	<div class="nav__actions">
		<button class="nav__icon" aria-label="<?php esc_attr_e( 'Search', 'driftwell' ); ?>">
			<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
		</button>
		<a class="nav__icon" href="<?php echo esc_url( function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'dashboard' ) : '#' ); ?>" aria-label="<?php esc_attr_e( 'Account', 'driftwell' ); ?>">
			<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
		</a>
		<a class="nav__cart" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '#' ); ?>" aria-label="<?php esc_attr_e( 'Cart', 'driftwell' ); ?>">
			<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 7h14l-1.5 11a2 2 0 0 1-2 1.8h-7a2 2 0 0 1-2-1.8L5 7Z"/><path d="M9 7a3 3 0 1 1 6 0"/></svg>
			<span class="nav__count"><?php echo function_exists( 'WC' ) && WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0; ?></span>
		</a>
	</div>
</header>

<main>
	<!-- HERO -->
	<section class="hero">
		<div class="hero__text">
			<p class="eyebrow"><?php esc_html_e( 'Spring edit — 2026', 'driftwell' ); ?></p>
			<h1><?php echo wp_kses_post( get_theme_mod( 'driftwell_hero_title', 'Objects for a <em>softer</em><br />life, at the edge<br />of the tide.' ) ); ?></h1>
			<p class="hero__lede"><?php echo esc_html( get_theme_mod( 'driftwell_hero_lede', __( 'DriftWell is a small studio collecting ceramics, linen, and brass for the kind of home that smells faintly of salt. Each piece is chosen once, kept long.', 'driftwell' ) ) ); ?></p>
			<div class="hero__cta">
				<a class="btn btn--solid" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '#' ); ?>"><?php esc_html_e( 'Shop the edit', 'driftwell' ); ?></a>
				<a class="btn btn--ghost" href="#story"><?php esc_html_e( 'Our story', 'driftwell' ); ?></a>
			</div>
			<dl class="hero__meta">
				<div><dt><?php esc_html_e( 'Studio', 'driftwell' ); ?></dt><dd><?php esc_html_e( 'Lisbon + Porto', 'driftwell' ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Makers', 'driftwell' ); ?></dt><dd><?php esc_html_e( '14 partners', 'driftwell' ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Lead time', 'driftwell' ); ?></dt><dd><?php esc_html_e( '3–7 days', 'driftwell' ); ?></dd></div>
			</dl>
		</div>
		<figure class="hero__media">
			<?php
			$hero_img = get_theme_mod( 'driftwell_hero_image', 'https://picsum.photos/seed/driftwell-hero-linen/1200/1500' );
			?>
			<img src="<?php echo esc_url( $hero_img ); ?>" alt="<?php esc_attr_e( 'DriftWell hero image', 'driftwell' ); ?>" loading="eager" />
			<figcaption><?php esc_html_e( 'No. 04 — Sable linen, washed hand-loom', 'driftwell' ); ?></figcaption>
		</figure>
	</section>

	<!-- MARQUEE -->
	<div class="marquee" aria-hidden="true">
		<div class="marquee__track">
			<?php
			$materials = array( 'Ceramics', 'Linen', 'Brass', 'Paper', 'Scent', 'Glass', 'Stone', 'Wood' );
			for ( $pass = 0; $pass < 2; $pass++ ) {
				foreach ( $materials as $m ) {
					echo '<span>' . esc_html( $m ) . '</span><span aria-hidden="true">•</span>';
				}
			}
			?>
		</div>
	</div>

	<!-- ARRIVALS -->
	<section class="arrivals" id="shop">
		<header class="section-head">
			<p class="eyebrow"><?php esc_html_e( 'New this week', 'driftwell' ); ?></p>
			<h2><?php esc_html_e( 'Ten small things, arrived Tuesday.', 'driftwell' ); ?></h2>
			<a class="section-head__link" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '#' ); ?>"><?php esc_html_e( 'View all →', 'driftwell' ); ?></a>
		</header>

		<div class="arrivals__grid">
			<?php
			if ( function_exists( 'wc_get_products' ) ) {
				$products = wc_get_products( array(
					'status'  => 'publish',
					'limit'   => 6,
					'orderby' => 'date',
					'order'   => 'DESC',
				) );
				$mods = array( 'product--tall', '', '', 'product--wide', '', 'product--tall' );
				foreach ( $products as $i => $product ) {
					$mod = isset( $mods[ $i ] ) ? $mods[ $i ] : '';
					?>
					<article class="product <?php echo esc_attr( $mod ); ?>" style="--i: <?php echo (int) ( $i + 1 ); ?>">
						<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">
							<div class="product__media">
								<?php echo $product->get_image( 'woocommerce_single' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<?php if ( $product->is_featured() ) : ?>
									<span class="product__tag"><?php esc_html_e( 'Just in', 'driftwell' ); ?></span>
								<?php endif; ?>
							</div>
							<div class="product__body">
								<h3><?php echo esc_html( $product->get_name() ); ?></h3>
								<p class="product__meta"><?php echo esc_html( $product->get_short_description() ? wp_strip_all_tags( $product->get_short_description() ) : '' ); ?></p>
								<p class="product__price"><?php echo $product->get_price_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
							</div>
						</a>
					</article>
					<?php
				}
			} else {
				echo '<p>' . esc_html__( 'WooCommerce is not active.', 'driftwell' ) . '</p>';
			}
			?>
		</div>
	</section>

	<!-- PULL QUOTE -->
	<section class="pull">
		<p class="pull__mark">&ldquo;</p>
		<blockquote><?php echo esc_html( get_theme_mod( 'driftwell_pull_quote', __( "We keep the catalogue small on purpose. If a piece doesn't earn its place on a winter table, it doesn't come in.", 'driftwell' ) ) ); ?></blockquote>
		<cite><?php echo esc_html( get_theme_mod( 'driftwell_pull_cite', __( '— Inês Mendes, founder', 'driftwell' ) ) ); ?></cite>
	</section>

	<!-- COLLECTIONS -->
	<section class="collections" id="collections">
		<header class="section-head">
			<p class="eyebrow"><?php esc_html_e( 'Built slowly', 'driftwell' ); ?></p>
			<h2><?php esc_html_e( 'Three rooms, three tempers.', 'driftwell' ); ?></h2>
		</header>

		<div class="collections__tiles">
			<?php
			// Pull top 3 product categories (excluding "uncategorized").
			$cats = function_exists( 'get_terms' ) ? get_terms( array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
				'number'     => 3,
				'exclude'    => array( get_option( 'default_product_cat' ) ),
			) ) : array();

			$fallback = array(
				array( 'kicker' => '01 · The table', 'title' => 'Ceramic, linen, a little brass.', 'img' => 'https://picsum.photos/seed/dw-coll-table/900/1100' ),
				array( 'kicker' => '02 · The bath',  'title' => 'Salt, cedar, warm stone.',        'img' => 'https://picsum.photos/seed/dw-coll-bath/900/1100'  ),
				array( 'kicker' => '03 · The bed',   'title' => 'Heavy linen, honest wool.',       'img' => 'https://picsum.photos/seed/dw-coll-bed/900/1100'   ),
			);

			if ( ! is_wp_error( $cats ) && ! empty( $cats ) ) {
				foreach ( $cats as $i => $cat ) {
					$thumb_id = get_term_meta( $cat->term_id, 'thumbnail_id', true );
					$img_url  = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'large' ) : $fallback[ $i ]['img'];
					?>
					<a class="tile" href="<?php echo esc_url( get_term_link( $cat ) ); ?>">
						<img src="<?php echo esc_url( $img_url ); ?>" alt="" />
						<div class="tile__body">
							<p class="eyebrow eyebrow--light"><?php echo esc_html( sprintf( '%02d', $i + 1 ) . ' · ' . $cat->name ); ?></p>
							<h3><?php echo esc_html( $cat->description ? $cat->description : $cat->name ); ?></h3>
							<span class="tile__link"><?php esc_html_e( 'Enter →', 'driftwell' ); ?></span>
						</div>
					</a>
					<?php
				}
			} else {
				foreach ( $fallback as $i => $c ) {
					?>
					<a class="tile" href="#">
						<img src="<?php echo esc_url( $c['img'] ); ?>" alt="" />
						<div class="tile__body">
							<p class="eyebrow eyebrow--light"><?php echo esc_html( $c['kicker'] ); ?></p>
							<h3><?php echo esc_html( $c['title'] ); ?></h3>
							<span class="tile__link"><?php esc_html_e( 'Enter →', 'driftwell' ); ?></span>
						</div>
					</a>
					<?php
				}
			}
			?>
		</div>
	</section>

	<!-- SIGNUP -->
	<section class="signup">
		<div class="signup__copy">
			<p class="eyebrow"><?php esc_html_e( 'The dispatch', 'driftwell' ); ?></p>
			<h2><?php esc_html_e( 'One letter a month. No noise.', 'driftwell' ); ?></h2>
			<p><?php esc_html_e( 'New pieces, small essays, and occasional invitations to our Porto studio. Unsubscribe at the footer of any letter.', 'driftwell' ); ?></p>
		</div>
		<div class="signup__form">
			<?php
			// Placeholder — drop your Mailchimp / Klaviyo / MailPoet shortcode here.
			echo do_shortcode( get_theme_mod( 'driftwell_signup_shortcode', '[newsletter_form]' ) );
			?>
		</div>
	</section>
</main>

<footer class="footer">
	<div class="footer__top">
		<p class="footer__wordmark"><?php bloginfo( 'name' ); ?></p>
		<div class="footer__cols">
			<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
				<div>
					<?php if ( has_nav_menu( 'footer_' . $i ) ) : ?>
						<?php
						wp_nav_menu( array(
							'theme_location' => 'footer_' . $i,
							'container'      => false,
							'items_wrap'     => '<h5>%2$s</h5>%3$s',
						) );
						?>
					<?php endif; ?>
				</div>
			<?php endfor; ?>
		</div>
	</div>
	<div class="footer__bottom">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.</p>
		<p><?php esc_html_e( 'Porto · Lisbon', 'driftwell' ); ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
<?php
/**
 * Fallback primary nav (when no menu is assigned).
 */
function driftwell_fallback_nav() {
	echo '<a href="' . esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '#' ) . '">' . esc_html__( 'Shop', 'driftwell' ) . '</a>';
	echo '<a href="#collections">' . esc_html__( 'Collections', 'driftwell' ) . '</a>';
	echo '<a href="#bundles">' . esc_html__( 'Bundles', 'driftwell' ) . '</a>';
	echo '<a href="#journal">' . esc_html__( 'Journal', 'driftwell' ) . '</a>';
}

// Register menu locations used above.
add_action( 'after_setup_theme', function () {
	register_nav_menus( array(
		'primary'  => __( 'Primary (top nav)', 'driftwell' ),
		'footer_1' => __( 'Footer column 1', 'driftwell' ),
		'footer_2' => __( 'Footer column 2', 'driftwell' ),
		'footer_3' => __( 'Footer column 3', 'driftwell' ),
	) );
} );
