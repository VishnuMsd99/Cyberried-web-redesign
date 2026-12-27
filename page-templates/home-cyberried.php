<?php
/**
 * Template Name: Cyberried Custom Home
 * Description: Lightweight, SEO-friendly custom homepage preserving Motta Header & Footer.
 *
 * @package Motta_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();

$hero_slides   = cyberried_get_home_hero_slides();
$categories    = cyberried_get_home_explore_categories();
$reviews       = cyberried_get_home_reviews();
$offers        = cyberried_get_home_offers();
$trending      = cyberried_get_home_trending_products( 8 );
$ig_items      = cyberried_get_home_instagram_items();
$shop_url      = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$ig_handle     = get_theme_mod( 'cr_ig_handle', '@cyberried_store' );
$ig_profile    = get_theme_mod( 'cr_ig_profile_url', 'https://www.instagram.com/cyberried_store/' );
?>

<main id="cr-home" class="cr-home" aria-label="<?php esc_attr_e( 'Storefront Homepage', 'motta-child' ); ?>">

	<!-- 1. HERO SLIDER -->
	<section class="cr-hero" aria-label="<?php esc_attr_e( 'Featured Collections', 'motta-child' ); ?>">
		<div class="cr-container">
			<div class="cr-hero__viewport" data-cr-hero>
				<div class="cr-hero__track" data-cr-hero-track>
					<?php foreach ( $hero_slides as $index => $slide ) : ?>
						<?php
						$is_first    = ( 0 === $index );
						$heading_tag = $is_first ? 'h1' : 'h2';
						?>
						<article class="cr-hero__slide<?php echo $is_first ? ' is-active' : ''; ?>" data-cr-hero-slide="<?php echo esc_attr( $index ); ?>">
							<div class="cr-hero__content">
								<?php if ( ! empty( $slide['badge'] ) ) : ?>
									<span class="cr-hero__badge"><?php echo esc_html( $slide['badge'] ); ?></span>
								<?php endif; ?>

								<<?php echo $heading_tag; ?> class="cr-hero__title">
									<?php echo esc_html( $slide['title'] ); ?>
								</<?php echo $heading_tag; ?>>

								<?php if ( ! empty( $slide['subtitle'] ) ) : ?>
									<p class="cr-hero__subtitle"><?php echo esc_html( $slide['subtitle'] ); ?></p>
								<?php endif; ?>

								<div class="cr-hero__actions">
									<a class="cr-btn cr-btn--primary" href="<?php echo esc_url( $slide['url'] ); ?>">
										<?php echo esc_html( $slide['cta'] ); ?>
										<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
									</a>
									<?php if ( ! empty( $slide['count'] ) ) : ?>
										<span class="cr-hero__meta">
											<?php
											printf(
												/* translators: %d: number of products */
												esc_html__( '%d+ Jerseys Ready', 'motta-child' ),
												(int) $slide['count']
											);
											?>
										</span>
									<?php endif; ?>
								</div>
							</div>

							<div class="cr-hero__media">
								<?php if ( ! empty( $slide['image'] ) ) : ?>
									<img
										src="<?php echo esc_url( $slide['image'] ); ?>"
										alt="<?php echo esc_attr( $slide['title'] ); ?>"
										width="720"
										height="540"
										<?php echo $is_first ? 'fetchpriority="high" decoding="sync"' : 'loading="lazy" decoding="async"'; ?>
									>
								<?php endif; ?>
							</div>
						</article>
					<?php endforeach; ?>
				</div>

				<?php if ( count( $hero_slides ) > 1 ) : ?>
					<div class="cr-hero__controls">
						<button type="button" class="cr-icon-btn" data-cr-hero-prev aria-label="<?php esc_attr_e( 'Previous slide', 'motta-child' ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
						</button>
						<div class="cr-hero__dots" role="tablist" aria-label="<?php esc_attr_e( 'Slide pagination', 'motta-child' ); ?>">
							<?php foreach ( $hero_slides as $index => $slide ) : ?>
								<button
									type="button"
									class="cr-hero__dot<?php echo 0 === $index ? ' is-active' : ''; ?>"
									data-cr-hero-dot="<?php echo esc_attr( $index ); ?>"
									aria-label="<?php printf( esc_attr__( 'Go to slide %d', 'motta-child' ), $index + 1 ); ?>"
									aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
								></button>
							<?php endforeach; ?>
						</div>
						<button type="button" class="cr-icon-btn" data-cr-hero-next aria-label="<?php esc_attr_e( 'Next slide', 'motta-child' ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
						</button>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- 2. EXPLORE CATEGORIES -->
	<?php if ( ! empty( $categories ) ) : ?>
		<section class="cr-section cr-explore" data-cr-reveal>
			<div class="cr-container">
				<div class="cr-section__head">
					<div>
						<h2 class="cr-section__title"><?php echo esc_html( get_theme_mod( 'cr_explore_title', 'Explore by Category' ) ); ?></h2>
						<p class="cr-section__subtitle"><?php echo esc_html( get_theme_mod( 'cr_explore_subtitle', 'Jump straight into your favourite club, player, or edition' ) ); ?></p>
					</div>
					<a class="cr-link-arrow" href="<?php echo esc_url( $shop_url ); ?>">
						<?php esc_html_e( 'View All Shop', 'motta-child' ); ?>
						<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
					</a>
				</div>

				<div class="cr-explore__grid">
					<?php foreach ( $categories as $cat ) : ?>
						<a class="cr-cat-card" href="<?php echo esc_url( $cat['url'] ); ?>">
							<div class="cr-cat-card__thumb">
								<img
									src="<?php echo esc_url( $cat['image'] ); ?>"
									alt="<?php echo esc_attr( $cat['name'] ); ?>"
									width="160"
									height="160"
									loading="lazy"
									decoding="async"
								>
							</div>
							<div class="cr-cat-card__body">
								<h3 class="cr-cat-card__title"><?php echo esc_html( $cat['name'] ); ?></h3>
								<span class="cr-cat-card__count">
									<?php
									printf(
										/* translators: %d: category product count */
										esc_html__( '%d items', 'motta-child' ),
										(int) $cat['count']
									);
									?>
								</span>
							</div>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- 3. CUSTOMER REVIEWS SLIDER -->
	<?php if ( ! empty( $reviews ) ) : ?>
		<section class="cr-section cr-section--tinted cr-reviews" data-cr-reveal>
			<div class="cr-container">
				<div class="cr-section__head">
					<div>
						<h2 class="cr-section__title"><?php echo esc_html( get_theme_mod( 'cr_reviews_title', 'Loved by Jersey Collectors' ) ); ?></h2>
						<p class="cr-section__subtitle"><?php echo esc_html( get_theme_mod( 'cr_reviews_subtitle', 'Verified feedback from real football & cricket fans' ) ); ?></p>
					</div>
					<div class="cr-slider-nav">
						<button type="button" class="cr-icon-btn" data-cr-scroll-prev="reviews" aria-label="<?php esc_attr_e( 'Previous reviews', 'motta-child' ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
						</button>
						<button type="button" class="cr-icon-btn" data-cr-scroll-next="reviews" aria-label="<?php esc_attr_e( 'Next reviews', 'motta-child' ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
						</button>
					</div>
				</div>

				<div class="cr-track" data-cr-track="reviews">
					<?php foreach ( $reviews as $review ) : ?>
						<article class="cr-review-card">
							<div class="cr-review-card__top">
								<div class="cr-stars" aria-label="<?php printf( esc_attr__( '%d out of 5 stars', 'motta-child' ), (int) $review['rating'] ); ?>">
									<?php for ( $s = 0; $s < (int) $review['rating']; $s++ ) : ?>
										<svg width="15" height="15" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.446a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.367-2.446a1 1 0 00-1.175 0l-3.367 2.446c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.063 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z"/></svg>
									<?php endfor; ?>
								</div>
								<span class="cr-verified-pill"><?php esc_html_e( 'Verified', 'motta-child' ); ?></span>
							</div>
							<p class="cr-review-card__quote">&ldquo;<?php echo esc_html( $review['text'] ); ?>&rdquo;</p>
							<div class="cr-review-card__foot">
								<strong><?php echo esc_html( $review['author'] ); ?></strong>
								<?php if ( ! empty( $review['url'] ) ) : ?>
									<a href="<?php echo esc_url( $review['url'] ); ?>"><?php echo esc_html( $review['context'] ); ?></a>
								<?php else : ?>
									<span><?php echo esc_html( $review['context'] ); ?></span>
								<?php endif; ?>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- 4. OFFERS SLIDER -->
	<?php if ( ! empty( $offers ) ) : ?>
		<section class="cr-section cr-offers" data-cr-reveal>
			<div class="cr-container">
				<div class="cr-section__head">
					<div>
						<h2 class="cr-section__title"><?php echo esc_html( get_theme_mod( 'cr_offers_title', 'Exclusive Store Offers' ) ); ?></h2>
					</div>
					<div class="cr-slider-nav">
						<button type="button" class="cr-icon-btn" data-cr-scroll-prev="offers" aria-label="<?php esc_attr_e( 'Previous offers', 'motta-child' ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
						</button>
						<button type="button" class="cr-icon-btn" data-cr-scroll-next="offers" aria-label="<?php esc_attr_e( 'Next offers', 'motta-child' ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
						</button>
					</div>
				</div>

				<div class="cr-track cr-track--offers" data-cr-track="offers">
					<?php foreach ( $offers as $offer ) : ?>
						<article class="cr-offer-card">
							<div class="cr-offer-card__body">
								<?php if ( ! empty( $offer['badge'] ) ) : ?>
									<span class="cr-offer-card__badge"><?php echo esc_html( $offer['badge'] ); ?></span>
								<?php endif; ?>
								<h3 class="cr-offer-card__title"><?php echo esc_html( $offer['title'] ); ?></h3>
								<p class="cr-offer-card__desc"><?php echo esc_html( $offer['desc'] ); ?></p>
							</div>
							<div class="cr-offer-card__foot">
								<?php if ( ! empty( $offer['code'] ) ) : ?>
									<button type="button" class="cr-coupon-btn" data-cr-copy="<?php echo esc_attr( $offer['code'] ); ?>">
										<span><?php echo esc_html( $offer['code'] ); ?></span>
										<small data-cr-copy-label><?php esc_html_e( 'Copy', 'motta-child' ); ?></small>
									</button>
								<?php endif; ?>
								<a class="cr-link-arrow" href="<?php echo esc_url( $offer['url'] ); ?>">
									<?php echo esc_html( $offer['cta'] ); ?>
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
								</a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- 5. FEATURED / TRENDING ITEMS -->
	<?php if ( ! empty( $trending ) ) : ?>
		<section class="cr-section cr-section--tinted cr-trending" data-cr-reveal>
			<div class="cr-container">
				<div class="cr-section__head">
					<div>
						<h2 class="cr-section__title"><?php echo esc_html( get_theme_mod( 'cr_trending_title', 'Trending & Featured Kits' ) ); ?></h2>
						<p class="cr-section__subtitle"><?php echo esc_html( get_theme_mod( 'cr_trending_subtitle', 'Most-picked jerseys right now on Cyberried Store' ) ); ?></p>
					</div>
					<a class="cr-link-arrow" href="<?php echo esc_url( $shop_url ); ?>">
						<?php esc_html_e( 'Explore Full Catalog', 'motta-child' ); ?>
						<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
					</a>
				</div>

				<div class="cr-products-grid">
					<?php foreach ( $trending as $product ) : ?>
						<?php
						$prod_id    = $product->get_id();
						$prod_url   = $product->get_permalink();
						$prod_title = $product->get_name();
						$img_id     = $product->get_image_id();
						$img_url    = $img_id ? wp_get_attachment_image_url( $img_id, 'woocommerce_thumbnail' ) : wc_placeholder_img_src( 'woocommerce_thumbnail' );
						$is_simple  = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();

						$discount_label = '';
						if ( $product->is_on_sale() ) {
							$regular = (float) $product->get_regular_price();
							$sale    = (float) $product->get_sale_price();
							if ( $regular > 0 && $sale > 0 && $sale < $regular ) {
								$discount_label = '-' . round( ( ( $regular - $sale ) / $regular ) * 100 ) . '%';
							} else {
								$discount_label = __( 'Sale', 'motta-child' );
							}
						}
						?>
						<article class="cr-product-card">
							<a class="cr-product-card__media" href="<?php echo esc_url( $prod_url ); ?>">
								<?php if ( $discount_label ) : ?>
									<span class="cr-product-card__badge"><?php echo esc_html( $discount_label ); ?></span>
								<?php endif; ?>
								<img
									src="<?php echo esc_url( $img_url ); ?>"
									alt="<?php echo esc_attr( $prod_title ); ?>"
									width="320"
									height="320"
									loading="lazy"
									decoding="async"
								>
							</a>
							<div class="cr-product-card__body">
								<h3 class="cr-product-card__title">
									<a href="<?php echo esc_url( $prod_url ); ?>"><?php echo esc_html( $prod_title ); ?></a>
								</h3>
								<div class="cr-product-card__price">
									<?php echo wp_kses_post( $product->get_price_html() ); ?>
								</div>
								<div class="cr-product-card__action">
									<?php if ( $is_simple ) : ?>
										<a
											href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"
											data-quantity="1"
											data-product_id="<?php echo esc_attr( $prod_id ); ?>"
											data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>"
											class="cr-btn cr-btn--outline add_to_cart_button ajax_add_to_cart"
											rel="nofollow"
										>
											<?php esc_html_e( 'Add to Cart', 'motta-child' ); ?>
										</a>
									<?php else : ?>
										<a href="<?php echo esc_url( $prod_url ); ?>" class="cr-btn cr-btn--outline">
											<?php esc_html_e( 'Select Size', 'motta-child' ); ?>
										</a>
									<?php endif; ?>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- 6. INSTAGRAM COMMUNITY SECTION (BOTTOM) -->
	<?php if ( ! empty( $ig_items ) ) : ?>
		<section class="cr-section cr-instagram" data-cr-reveal>
			<div class="cr-container">
				<div class="cr-section__head">
					<div>
						<h2 class="cr-section__title"><?php echo esc_html( get_theme_mod( 'cr_ig_title', 'Spotted on Instagram' ) ); ?></h2>
						<p class="cr-section__subtitle"><?php echo esc_html( $ig_handle ); ?></p>
					</div>
					<a class="cr-btn cr-btn--subtle" href="<?php echo esc_url( $ig_profile ); ?>" target="_blank" rel="noopener noreferrer">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg>
						<?php esc_html_e( 'Follow on Instagram', 'motta-child' ); ?>
					</a>
				</div>

				<div class="cr-ig-grid">
					<?php foreach ( $ig_items as $tile ) : ?>
						<a class="cr-ig-tile" href="<?php echo esc_url( $tile['url'] ); ?>" target="_blank" rel="noopener noreferrer">
							<img
								src="<?php echo esc_url( $tile['image'] ); ?>"
								alt="<?php echo esc_attr( $tile['alt'] ); ?>"
								width="280"
								height="280"
								loading="lazy"
								decoding="async"
							>
							<span class="cr-ig-tile__overlay" aria-hidden="true">
								<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg>
							</span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

</main>

<?php
get_footer();
