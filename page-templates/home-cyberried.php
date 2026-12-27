<?php
/**
 * Template Name: Cyberried Custom Home
 * Description: Editorial sportswear homepage inspired by Cyberried Store mockup while preserving Motta Header & Footer.
 *
 * @package Motta_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();

$hero_slides = cyberried_get_home_hero_slides();
$club_cats   = cyberried_get_club_categories();
$player_cats = cyberried_get_player_categories();
$reviews     = cyberried_get_home_reviews();
$offers      = cyberried_get_home_offers();
$trending    = cyberried_get_home_trending_products( 8 );
$ig_items    = cyberried_get_home_instagram_items();
$shop_url    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$ig_handle   = get_theme_mod( 'cr_ig_handle', '@cyberried_store' );
$ig_profile  = get_theme_mod( 'cr_ig_profile_url', 'https://www.instagram.com/cyberried_store/' );

$avatar_palette = array( '#0ea5e9', '#1a635a', '#4f46e5', '#d97706', '#dc2626', '#0f766e' );
?>

<main id="cr-home" class="cr-home" aria-label="<?php esc_attr_e( 'Storefront Homepage', 'motta-child' ); ?>">

	<!-- 1. HERO SLIDER (With edge-overlapping 48px circular arrows + dash bars) -->
	<section class="cr-hero" aria-label="<?php esc_attr_e( 'Featured Collections', 'motta-child' ); ?>">
		<div class="cr-container">
			<div class="cr-hero__stage" data-cr-hero>
				<div class="cr-hero__viewport">
					<div class="cr-hero__track" data-cr-hero-track>
						<?php foreach ( $hero_slides as $index => $slide ) : ?>
							<?php
							$is_first    = ( 0 === $index );
							$is_banner   = ( 'banner' === $slide['layout'] && ! empty( $slide['image'] ) );
							$heading_tag = $is_first ? 'h1' : 'h2';
							$slide_class = 'cr-hero__slide' . ( $is_first ? ' is-active' : '' ) . ( $is_banner ? ' cr-hero__slide--banner' : ' cr-hero__slide--split' );
							?>
							<article class="<?php echo esc_attr( $slide_class ); ?>" data-cr-hero-slide="<?php echo esc_attr( $index ); ?>">
								<?php if ( $is_banner ) : ?>
									<div class="cr-hero__bg">
										<picture>
											<?php if ( ! empty( $slide['mobile_image'] ) ) : ?>
												<source media="(max-width: 767px)" srcset="<?php echo esc_url( $slide['mobile_image'] ); ?>">
											<?php endif; ?>
											<img
												src="<?php echo esc_url( $slide['image'] ); ?>"
												alt="<?php echo esc_attr( $slide['title'] ); ?>"
												width="1320"
												height="560"
												loading="eager"
												decoding="<?php echo $is_first ? 'sync' : 'async'; ?>"
												<?php echo $is_first ? 'fetchpriority="high"' : ''; ?>
											>
										</picture>
									</div>
									<div class="cr-hero__scrim" aria-hidden="true"></div>
								<?php endif; ?>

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
										<a class="cr-btn cr-btn--hero" href="<?php echo esc_url( $slide['url'] ); ?>">
											<?php echo esc_html( $slide['cta'] ); ?>
										</a>
										<?php if ( ! empty( $slide['count'] ) ) : ?>
											<span class="cr-hero__meta">
												<?php
												printf(
													/* translators: %d: number of products */
													esc_html__( '%d+ jerseys ready', 'motta-child' ),
													(int) $slide['count']
												);
												?>
											</span>
										<?php endif; ?>
									</div>
								</div>

								<?php if ( ! $is_banner ) : ?>
									<div class="cr-hero__media">
										<?php if ( ! empty( $slide['image'] ) ) : ?>
											<div class="cr-hero__frame">
												<picture>
													<?php if ( ! empty( $slide['mobile_image'] ) ) : ?>
														<source media="(max-width: 767px)" srcset="<?php echo esc_url( $slide['mobile_image'] ); ?>">
													<?php endif; ?>
													<img
														src="<?php echo esc_url( $slide['image'] ); ?>"
														alt="<?php echo esc_attr( $slide['title'] ); ?>"
														width="540"
														height="540"
														loading="eager"
														decoding="<?php echo $is_first ? 'sync' : 'async'; ?>"
														<?php echo $is_first ? 'fetchpriority="high"' : ''; ?>
													>
												</picture>
											</div>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</article>
						<?php endforeach; ?>
					</div>

					<?php if ( count( $hero_slides ) > 1 ) : ?>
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
					<?php endif; ?>
				</div>

				<?php if ( count( $hero_slides ) > 1 ) : ?>
					<button type="button" class="cr-hero__edge-arrow cr-hero__edge-arrow--prev" data-cr-hero-prev aria-label="<?php esc_attr_e( 'Previous slide', 'motta-child' ); ?>">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
					</button>
					<button type="button" class="cr-hero__edge-arrow cr-hero__edge-arrow--next" data-cr-hero-next aria-label="<?php esc_attr_e( 'Next slide', 'motta-child' ); ?>">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
					</button>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- 2A. CATEGORIES: SHOP BY CLUB -->
	<?php if ( ! empty( $club_cats ) ) : ?>
		<section class="cr-section cr-clubs">
			<div class="cr-container">
				<div class="cr-section__head">
					<div>
						<span class="cr-section__kicker"><?php echo esc_html( get_theme_mod( 'cr_clubs_eyebrow', 'Shop by club' ) ); ?></span>
						<h2 class="cr-section__title"><?php echo esc_html( get_theme_mod( 'cr_clubs_title', 'Your team. Every kit.' ) ); ?></h2>
					</div>
					<div class="cr-slider-nav">
						<button type="button" class="cr-icon-btn" data-cr-scroll-prev="clubs" aria-label="<?php esc_attr_e( 'Previous clubs', 'motta-child' ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
						</button>
						<button type="button" class="cr-icon-btn" data-cr-scroll-next="clubs" aria-label="<?php esc_attr_e( 'Next clubs', 'motta-child' ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
						</button>
					</div>
				</div>

				<div class="cr-track cr-track--clubs" data-cr-track="clubs">
					<?php foreach ( $club_cats as $club ) : ?>
						<a
							class="cr-club-card<?php echo $club['light'] ? ' cr-club-card--light' : ''; ?>"
							href="<?php echo esc_url( $club['url'] ); ?>"
							style="background: <?php echo esc_attr( $club['bg'] ); ?>;"
						>
							<div class="cr-club-card__top">
								<?php if ( ! empty( $club['thumb'] ) ) : ?>
									<span class="cr-club-card__crest cr-club-card__crest--img">
										<img src="<?php echo esc_url( $club['thumb'] ); ?>" alt="<?php echo esc_attr( $club['name'] ); ?>" width="44" height="44" loading="lazy">
									</span>
								<?php else : ?>
									<span class="cr-club-card__crest"><?php echo esc_html( $club['mono'] ); ?></span>
								<?php endif; ?>
							</div>
							<div class="cr-club-card__bottom">
								<h3 class="cr-club-card__title"><?php echo esc_html( $club['name'] ); ?></h3>
								<span class="cr-club-card__count">
									<?php
									printf(
										/* translators: %d: category product count */
										esc_html__( '%d kits', 'motta-child' ),
										(int) $club['count']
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

	<!-- 2B. CATEGORIES: SHOP BY PLAYER & COLLECTIONS -->
	<?php if ( ! empty( $player_cats ) ) : ?>
		<section class="cr-section cr-section--compact cr-players">
			<div class="cr-container">
				<div class="cr-section__head">
					<div>
						<span class="cr-section__kicker"><?php echo esc_html( get_theme_mod( 'cr_players_eyebrow', 'Shop by player & style' ) ); ?></span>
						<h2 class="cr-section__title"><?php echo esc_html( get_theme_mod( 'cr_players_title', 'The greats. Now on your back.' ) ); ?></h2>
					</div>
					<div class="cr-slider-nav">
						<button type="button" class="cr-icon-btn" data-cr-scroll-prev="players" aria-label="<?php esc_attr_e( 'Previous collections', 'motta-child' ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
						</button>
						<button type="button" class="cr-icon-btn" data-cr-scroll-next="players" aria-label="<?php esc_attr_e( 'Next collections', 'motta-child' ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
						</button>
					</div>
				</div>

				<div class="cr-track cr-track--players" data-cr-track="players">
					<?php foreach ( $player_cats as $player ) : ?>
						<a class="cr-player-card" href="<?php echo esc_url( $player['url'] ); ?>">
							<div class="cr-player-card__top" style="background: <?php echo esc_attr( $player['bg'] ); ?>;">
								<?php if ( ! empty( $player['num'] ) ) : ?>
									<span class="cr-player-card__num"><?php echo esc_html( $player['num'] ); ?></span>
								<?php endif; ?>
								<?php if ( ! empty( $player['image'] ) ) : ?>
									<img
										src="<?php echo esc_url( $player['image'] ); ?>"
										alt="<?php echo esc_attr( $player['name'] ); ?>"
										width="180"
										height="180"
										loading="lazy"
										decoding="async"
									>
								<?php else : ?>
									<span class="cr-player-card__initial"><?php echo esc_html( $player['initial'] ); ?></span>
								<?php endif; ?>
							</div>
							<div class="cr-player-card__bottom">
								<h3 class="cr-player-card__title"><?php echo esc_html( $player['name'] ); ?></h3>
								<span class="cr-player-card__sub">
									<?php
									echo esc_html( $player['sub'] );
									echo ' · ';
									printf( esc_html__( '%d kits', 'motta-child' ), (int) $player['count'] );
									?>
								</span>
							</div>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- 3. CUSTOMER REVIEWS -->
	<?php if ( ! empty( $reviews ) ) : ?>
		<section class="cr-section cr-section--band cr-reviews">
			<div class="cr-container">
				<div class="cr-section__head">
					<div>
						<h2 class="cr-section__title"><?php echo esc_html( get_theme_mod( 'cr_reviews_title', 'What fans are saying.' ) ); ?></h2>
						<p class="cr-section__subtitle"><?php echo esc_html( get_theme_mod( 'cr_reviews_subtitle', 'Over 10,000+ orders shipped · 4.8★ average rating' ) ); ?></p>
					</div>
					<div class="cr-slider-nav">
						<button type="button" class="cr-icon-btn" data-cr-scroll-prev="reviews" aria-label="<?php esc_attr_e( 'Previous reviews', 'motta-child' ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
						</button>
						<button type="button" class="cr-icon-btn" data-cr-scroll-next="reviews" aria-label="<?php esc_attr_e( 'Next reviews', 'motta-child' ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
						</button>
					</div>
				</div>

				<div class="cr-track cr-track--reviews" data-cr-track="reviews">
					<?php foreach ( $reviews as $idx => $review ) : ?>
						<?php
						$parts    = preg_split( '/\s+/', trim( $review['author'] ) );
						$initials = strtoupper( mb_substr( $parts[0], 0, 1 ) . ( isset( $parts[1] ) ? mb_substr( $parts[1], 0, 1 ) : '' ) );
						$bg_color = $avatar_palette[ $idx % count( $avatar_palette ) ];
						?>
						<article class="cr-review-card">
							<div>
								<div class="cr-stars" aria-label="<?php printf( esc_attr__( '%d out of 5 stars', 'motta-child' ), (int) $review['rating'] ); ?>">
									<?php for ( $s = 0; $s < (int) $review['rating']; $s++ ) : ?>
										<svg width="15" height="15" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.446a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.367-2.446a1 1 0 00-1.175 0l-3.367 2.446c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.063 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z"/></svg>
									<?php endfor; ?>
								</div>
								<blockquote class="cr-review-card__quote">&ldquo;<?php echo esc_html( $review['text'] ); ?>&rdquo;</blockquote>
							</div>
							<div class="cr-review-card__foot">
								<span class="cr-avatar" style="background-color: <?php echo esc_attr( $bg_color ); ?>;" aria-hidden="true"><?php echo esc_html( $initials ); ?></span>
								<div class="cr-review-card__author">
									<strong><?php echo esc_html( $review['author'] ); ?></strong>
									<?php if ( ! empty( $review['url'] ) ) : ?>
										<a href="<?php echo esc_url( $review['url'] ); ?>"><?php echo esc_html( $review['context'] ); ?></a>
									<?php else : ?>
										<span><?php echo esc_html( $review['context'] ); ?></span>
									<?php endif; ?>
								</div>
								<span class="cr-verified-pill"><?php esc_html_e( 'VERIFIED', 'motta-child' ); ?></span>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- 4. OFFERS SLIDER -->
	<?php if ( ! empty( $offers ) ) : ?>
		<section class="cr-section cr-offers">
			<div class="cr-container">
				<div class="cr-section__head">
					<div>
						<h2 class="cr-section__title"><?php echo esc_html( get_theme_mod( 'cr_offers_title', 'Current store offers' ) ); ?></h2>
					</div>
					<div class="cr-slider-nav">
						<button type="button" class="cr-icon-btn" data-cr-scroll-prev="offers" aria-label="<?php esc_attr_e( 'Previous offers', 'motta-child' ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
						</button>
						<button type="button" class="cr-icon-btn" data-cr-scroll-next="offers" aria-label="<?php esc_attr_e( 'Next offers', 'motta-child' ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
						</button>
					</div>
				</div>

				<div class="cr-track cr-track--offers" data-cr-track="offers">
					<?php foreach ( $offers as $offer ) : ?>
						<article class="cr-offer-card">
							<div class="cr-offer-card__body">
								<?php if ( ! empty( $offer['badge'] ) ) : ?>
									<span class="cr-offer-card__tag"><?php echo esc_html( $offer['badge'] ); ?></span>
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
								<a class="cr-link-text" href="<?php echo esc_url( $offer['url'] ); ?>">
									<?php echo esc_html( $offer['cta'] ); ?>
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
		<section class="cr-section cr-section--band cr-trending">
			<div class="cr-container">
				<div class="cr-section__head">
					<div>
						<h2 class="cr-section__title"><?php echo esc_html( get_theme_mod( 'cr_trending_title', 'Trending & featured kits' ) ); ?></h2>
						<p class="cr-section__subtitle"><?php echo esc_html( get_theme_mod( 'cr_trending_subtitle', 'Most-picked jerseys right now on Cyberried Store' ) ); ?></p>
					</div>
					<a class="cr-btn cr-btn--pill-outline" href="<?php echo esc_url( $shop_url ); ?>">
						<?php esc_html_e( 'View all', 'motta-child' ); ?>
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
								$discount_label = __( 'SALE', 'motta-child' );
							}
						} elseif ( $product->is_featured() ) {
							$discount_label = __( 'NEW', 'motta-child' );
						}
						?>
						<article class="cr-kit-card">
							<a class="cr-kit-card__media" href="<?php echo esc_url( $prod_url ); ?>">
								<?php if ( $discount_label ) : ?>
									<span class="cr-kit-card__badge<?php echo ( 'NEW' === $discount_label ) ? ' cr-kit-card__badge--new' : ''; ?>">
										<?php echo esc_html( $discount_label ); ?>
									</span>
								<?php endif; ?>
								<img
									src="<?php echo esc_url( $img_url ); ?>"
									alt="<?php echo esc_attr( $prod_title ); ?>"
									width="340"
									height="340"
									loading="lazy"
									decoding="async"
								>
							</a>
							<div class="cr-kit-card__body">
								<h3 class="cr-kit-card__title">
									<a href="<?php echo esc_url( $prod_url ); ?>"><?php echo esc_html( $prod_title ); ?></a>
								</h3>
								<div class="cr-kit-card__price">
									<?php echo wp_kses_post( $product->get_price_html() ); ?>
								</div>
								<div class="cr-kit-card__action">
									<?php if ( $is_simple ) : ?>
										<a
											href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"
											data-quantity="1"
											data-product_id="<?php echo esc_attr( $prod_id ); ?>"
											data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>"
											class="cr-btn cr-btn--outline add_to_cart_button ajax_add_to_cart"
											rel="nofollow"
										>
											<?php esc_html_e( 'Add to cart', 'motta-child' ); ?>
										</a>
									<?php else : ?>
										<a href="<?php echo esc_url( $prod_url ); ?>" class="cr-btn cr-btn--outline">
											<?php esc_html_e( 'Choose size', 'motta-child' ); ?>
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
		<section class="cr-section cr-instagram">
			<div class="cr-container">
				<div class="cr-section__head">
					<div>
						<h2 class="cr-section__title"><?php echo esc_html( get_theme_mod( 'cr_ig_title', 'Spotted on Instagram' ) ); ?></h2>
						<p class="cr-section__subtitle"><?php echo esc_html( $ig_handle ); ?></p>
					</div>
					<a class="cr-btn cr-btn--dark" href="<?php echo esc_url( $ig_profile ); ?>" target="_blank" rel="noopener noreferrer">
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
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg>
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
