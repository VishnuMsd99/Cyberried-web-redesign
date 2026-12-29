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
$dotw_items  = cyberried_get_deal_of_the_week_items( 5 );
$cats_html   = cyberried_get_category_icons_html();
$review_bundle = cyberried_get_home_reviews_bundle();
$reviews       = $review_bundle['items'];
$google_meta   = $review_bundle['summary'];
$offers        = cyberried_get_home_offers();
$trending    = cyberried_get_home_trending_products( 8 );
$ig_items    = cyberried_get_home_instagram_items();
$shop_url    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$ig_handle   = get_theme_mod( 'cr_ig_handle', '@cyberried_store' );
$ig_profile  = get_theme_mod( 'cr_ig_profile_url', 'https://www.instagram.com/cyberried_store/' );

$avatar_palette = array( '#0ea5e9', '#1a635a', '#4f46e5', '#d97706', '#dc2626', '#0f766e' );
?>

<main id="cr-home" class="cr-home" aria-label="<?php esc_attr_e( 'Storefront Homepage', 'motta-child' ); ?>">

	<!-- 1. FULL-SCREEN HERO SLIDER (Edge-to-Edge Stadium Backdrop + Below-Banner Dots) -->
	<section class="cr-hero" aria-label="<?php esc_attr_e( 'Featured Collections', 'motta-child' ); ?>">
		<div class="cr-hero__stage" data-cr-hero>
			<div class="cr-hero__viewport">
				<div class="cr-hero__track" data-cr-hero-track>
					<?php foreach ( $hero_slides as $index => $slide ) : ?>
						<?php
						$is_first    = ( 0 === $index );
						$is_banner   = ( 'banner' === $slide['layout'] && ! empty( $slide['image'] ) );
						$vibe        = ! empty( $slide['vibe'] ) ? sanitize_key( $slide['vibe'] ) : 'cobalt';
						$has_bg      = $is_banner || ( 'light' !== $vibe && ! empty( $slide['bg_image'] ) );
						$heading_tag = $is_first ? 'h1' : 'h2';
						$slide_class = 'cr-hero__slide'
							. ( $is_first ? ' is-active' : '' )
							. ( $is_banner ? ' cr-hero__slide--banner' : ' cr-hero__slide--split' )
							. ' cr-hero__slide--vibe-' . $vibe
							. ( $has_bg ? ' cr-hero__slide--stadium' : '' );
						?>
						<article class="<?php echo esc_attr( $slide_class ); ?>" data-cr-hero-slide="<?php echo esc_attr( $index ); ?>">
							<?php if ( $has_bg ) : ?>
								<div class="cr-hero__bg">
									<picture>
										<?php if ( $is_banner && ! empty( $slide['mobile_image'] ) ) : ?>
											<source media="(max-width: 767px)" srcset="<?php echo esc_url( $slide['mobile_image'] ); ?>">
										<?php endif; ?>
										<img
											src="<?php echo esc_url( $is_banner ? $slide['image'] : $slide['bg_image'] ); ?>"
											alt="<?php echo esc_attr( $is_banner ? $slide['title'] : '' ); ?>"
											width="1280"
											height="720"
											loading="<?php echo $is_first ? 'eager' : 'lazy'; ?>"
											decoding="<?php echo $is_first ? 'sync' : 'async'; ?>"
											<?php echo $is_first ? 'fetchpriority="high"' : ''; ?>
										>
									</picture>
								</div>
								<div class="cr-hero__scrim" aria-hidden="true"></div>
							<?php endif; ?>

							<div class="cr-hero__inner">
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
										<?php $is_external_hero = ( false !== strpos( $slide['url'], 'wa.me/' ) ); ?>
										<a class="cr-btn cr-btn--hero" href="<?php echo esc_url( $slide['url'] ); ?>"<?php echo $is_external_hero ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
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
										<?php elseif ( ! empty( $slide['meta'] ) ) : ?>
											<span class="cr-hero__meta"><?php echo esc_html( $slide['meta'] ); ?></span>
										<?php endif; ?>
									</div>
								</div>

								<?php if ( ! $is_banner ) : ?>
									<div class="cr-hero__media">
										<?php if ( ! empty( $slide['is_custom_kit'] ) ) : ?>
											<div class="cr-hero__frame cr-hero__frame--custom-kit">
												<span class="cr-hero-custom__pill">
													<span class="cr-hero-custom__dot" aria-hidden="true"></span>
													<?php esc_html_e( 'MIN. 5 PIECES', 'motta-child' ); ?>
												</span>
												<div class="cr-hero-custom__jersey">
													<svg class="cr-hero-custom__svg" viewBox="0 0 320 330" role="img" aria-label="<?php esc_attr_e( 'Custom squad jersey animated preview', 'motta-child' ); ?>">
														<defs>
															<linearGradient id="crHeroKitGrad" x1="0%" y1="0%" x2="100%" y2="100%">
																<stop offset="0%" stop-color="#10b981"/>
																<stop offset="100%" stop-color="#047857"/>
															</linearGradient>
														</defs>
														<path d="M118 28 C134 42 186 42 202 28 L252 44 L298 112 L254 146 L234 114 L234 294 C234 304 226 310 216 310 L104 310 C94 310 86 304 86 294 L86 114 L66 146 L22 112 L68 44 Z" fill="url(#crHeroKitGrad)"/>
														<path d="M116 28 C134 47 186 47 204 28" fill="none" stroke="#a7f3d0" stroke-width="9" stroke-linecap="round"/>
														<path d="M24 109 L64 142 M296 109 L256 142" fill="none" stroke="#a7f3d0" stroke-width="8" stroke-linecap="round"/>
														<text x="160" y="114" text-anchor="middle" fill="#ffffff" font-family="Poppins, sans-serif" font-size="24" font-weight="800" letter-spacing="2.5">YOUR SQUAD</text>
														<text x="160" y="232" text-anchor="middle" fill="#ffffff" stroke="#a7f3d0" stroke-width="2" paint-order="stroke" font-family="Poppins, sans-serif" font-size="112" font-weight="900">10</text>
														<text x="160" y="276" text-anchor="middle" fill="#d1fae5" font-family="Poppins, sans-serif" font-size="8.5" font-weight="700" letter-spacing="2.2">NAME + NO. + CLUB LOGO</text>
													</svg>
													<span class="cr-hero-custom__sheen" aria-hidden="true"></span>
												</div>
												<div class="cr-hero-custom__foot">
													<span><?php esc_html_e( 'Name · Number · Crest', 'motta-child' ); ?></span>
													<strong><?php esc_html_e( 'Mix S–3XL', 'motta-child' ); ?></strong>
												</div>
											</div>
										<?php elseif ( ! empty( $slide['image'] ) ) : ?>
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
							</div>
						</article>
					<?php endforeach; ?>
				</div>

				<?php if ( count( $hero_slides ) > 1 ) : ?>
					<button type="button" class="cr-hero__edge-arrow cr-hero__edge-arrow--prev" data-cr-hero-prev aria-label="<?php esc_attr_e( 'Previous slide', 'motta-child' ); ?>">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
					</button>
					<button type="button" class="cr-hero__edge-arrow cr-hero__edge-arrow--next" data-cr-hero-next aria-label="<?php esc_attr_e( 'Next slide', 'motta-child' ); ?>">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
					</button>
				<?php endif; ?>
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
	</section>

	<!-- 1A. TRUST HIGHLIGHTS BAR -->
	<?php if ( get_theme_mod( 'cr_trust_enabled', true ) ) : ?>
		<?php
		$trust_style = sanitize_key( get_theme_mod( 'cr_trust_style', 'ice' ) );
		if ( ! in_array( $trust_style, array( 'cobalt', 'midnight', 'ice', 'custom' ), true ) ) {
			$trust_style = 'ice';
		}
		$trust_inline = '';
		if ( 'custom' === $trust_style ) {
			$bg_hex   = sanitize_hex_color( get_theme_mod( 'cr_trust_bg_color', '#075bd5' ) );
			$ink_hex  = sanitize_hex_color( get_theme_mod( 'cr_trust_text_color', '#ffffff' ) );
			$icon_hex = sanitize_hex_color( get_theme_mod( 'cr_trust_icon_color', '#7dd3fc' ) );
			$bg_hex   = $bg_hex ? $bg_hex : '#075bd5';
			$ink_hex  = $ink_hex ? $ink_hex : '#ffffff';
			$icon_hex = $icon_hex ? $icon_hex : '#7dd3fc';
			$trust_inline = sprintf(
				'--trust-bg: %1$s; --trust-ink: %2$s; --trust-icon: %3$s;',
				$bg_hex,
				$ink_hex,
				$icon_hex
			);
		}
		?>
		<section
			class="cr-trust cr-trust--<?php echo esc_attr( $trust_style ); ?>"
			<?php echo $trust_inline ? 'style="' . esc_attr( $trust_inline ) . '"' : ''; ?>
			aria-label="<?php esc_attr_e( 'Store Guarantees', 'motta-child' ); ?>"
		>
			<div class="cr-container">
				<div class="cr-trust__grid">
					<div class="cr-trust__item">
						<span class="cr-trust__icon" aria-hidden="true">
							<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
								<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
								<path d="M3 3v5h5"/>
								<path d="M12 7.5 16 9.8v4.4L12 16.5l-4-2.3V9.8l4-2.3Z"/>
								<path d="m8 9.8 4 2.3 4-2.3"/>
								<path d="M12 12.1v4.4"/>
							</svg>
						</span>
						<span class="cr-trust__text">
							<?php echo esc_html( get_theme_mod( 'cr_trust_1_line1', '7 Days Return' ) ); ?>
							<br>
							<?php echo esc_html( get_theme_mod( 'cr_trust_1_line2', 'and Exchange' ) ); ?>
						</span>
					</div>

					<div class="cr-trust__item">
						<span class="cr-trust__icon" aria-hidden="true">
							<svg width="36" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
								<path d="M3 7h11v9H3z"/>
								<path d="M14 10h4.2l2.8 3.2V16h-7"/>
								<circle cx="7.5" cy="17.5" r="1.8"/>
								<circle cx="17.5" cy="17.5" r="1.8"/>
								<path d="M1 10h4M2 13h3"/>
							</svg>
						</span>
						<span class="cr-trust__text">
							<?php echo esc_html( get_theme_mod( 'cr_trust_2_line1', 'Free and Fast' ) ); ?>
							<br>
							<?php echo esc_html( get_theme_mod( 'cr_trust_2_line2', 'Shipping' ) ); ?>
						</span>
					</div>

					<div class="cr-trust__item">
						<span class="cr-trust__icon" aria-hidden="true">
							<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
								<path d="M4 13v-2a8 8 0 0 1 16 0v2"/>
								<rect x="2.5" y="12" width="3.5" height="5.5" rx="1.5"/>
								<rect x="18" y="12" width="3.5" height="5.5" rx="1.5"/>
								<path d="M18 17.5a3.5 3.5 0 0 1-3.5 3.5H12"/>
								<circle cx="11.5" cy="21" r="0.8" fill="currentColor" stroke="none"/>
							</svg>
						</span>
						<span class="cr-trust__text">
							<?php echo esc_html( get_theme_mod( 'cr_trust_3_line1', '24/7 Customer' ) ); ?>
							<br>
							<?php echo esc_html( get_theme_mod( 'cr_trust_3_line2', 'Care' ) ); ?>
						</span>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- 1B. DEAL OF THE WEEK (2-Column Auto-Fetch Spotlight) -->
	<?php if ( ! empty( $dotw_items ) ) : ?>
		<?php $show_countdown = (bool) get_theme_mod( 'cr_dotw_show_countdown', true ); ?>
		<section class="cr-section cr-dotw" aria-label="<?php esc_attr_e( 'Deal of the Week', 'motta-child' ); ?>">
			<div class="cr-container">
				<div class="cr-dotw__card" data-cr-dotw>
					<div class="cr-dotw__head">
						<div class="cr-dotw__heading-wrap">
							<h2 class="cr-dotw__title">
								<span class="cr-dotw__title-text"><?php echo esc_html( get_theme_mod( 'cr_dotw_title', 'Deal of the Week' ) ); ?></span>
								<span class="cr-dotw__underline" aria-hidden="true"></span>
							</h2>
							<span class="cr-dotw__live-pill">
								<span class="cr-dotw__live-dot" aria-hidden="true"></span>
								<?php esc_html_e( 'Weekly Drop', 'motta-child' ); ?>
							</span>
						</div>
					</div>

					<div class="cr-dotw__panels">
						<?php foreach ( $dotw_items as $d_idx => $deal ) : ?>
							<article class="cr-dotw__grid<?php echo 0 === $d_idx ? ' is-active' : ''; ?>" data-cr-dotw-panel="<?php echo esc_attr( $d_idx ); ?>">
								<!-- Left Column: Jersey Photo -->
								<div class="cr-dotw__media">
									<a class="cr-dotw__stage<?php echo ! empty( $deal['hover_image'] ) ? ' has-hover' : ''; ?>" href="<?php echo esc_url( $deal['url'] ); ?>">
										<?php if ( $deal['discount_pct'] > 0 ) : ?>
											<span class="cr-dotw__discount">-<?php echo esc_html( $deal['discount_pct'] ); ?>% OFF</span>
										<?php endif; ?>
										<img
											class="cr-dotw__img-primary"
											src="<?php echo esc_url( $deal['image'] ); ?>"
											alt="<?php echo esc_attr( $deal['name'] ); ?>"
											width="520"
											height="520"
											loading="lazy"
											decoding="async"
										>
										<?php if ( ! empty( $deal['hover_image'] ) ) : ?>
											<img
												class="cr-dotw__img-hover"
												src="<?php echo esc_url( $deal['hover_image'] ); ?>"
												alt=""
												width="520"
												height="520"
												loading="lazy"
												decoding="async"
											>
										<?php endif; ?>
									</a>
								</div>

								<!-- Right Column: Product Meta + Countdown/CTA Deal Box -->
								<div class="cr-dotw__info">
									<div class="cr-dotw__meta">
										<h3 class="cr-dotw__product-title">
											<a href="<?php echo esc_url( $deal['url'] ); ?>"><?php echo esc_html( $deal['name'] ); ?></a>
										</h3>

										<?php if ( ! empty( $deal['excerpt'] ) ) : ?>
											<p class="cr-dotw__excerpt"><?php echo esc_html( $deal['excerpt'] ); ?></p>
										<?php endif; ?>

										<div class="cr-dotw__price-row">
											<div class="cr-dotw__price"><?php echo wp_kses_post( $deal['price_html'] ); ?></div>
											<?php if ( ! empty( $deal['savings_html'] ) ) : ?>
												<span class="cr-dotw__savings">
													<?php
													printf(
														/* translators: %s: saved amount HTML */
														esc_html__( 'Save %s', 'motta-child' ),
														wp_kses_post( $deal['savings_html'] )
													);
													?>
												</span>
											<?php endif; ?>
										</div>
									</div>

									<div class="cr-dotw__deal-box">
										<?php if ( $show_countdown && ! empty( $deal['end_ts'] ) ) : ?>
											<div class="cr-dotw__timer-wrap">
												<span class="cr-dotw__timer-label">
													<span class="cr-dotw__timer-dot" aria-hidden="true"></span>
													<?php esc_html_e( 'Offer ends in', 'motta-child' ); ?>
												</span>
												<div class="cr-dotw__timer" data-cr-countdown="<?php echo esc_attr( $deal['end_ts'] ); ?>">
													<div class="cr-dotw__time-box"><strong data-cd="d">00</strong><span><?php esc_html_e( 'Days', 'motta-child' ); ?></span></div>
													<div class="cr-dotw__time-box"><strong data-cd="h">00</strong><span><?php esc_html_e( 'Hrs', 'motta-child' ); ?></span></div>
													<div class="cr-dotw__time-box"><strong data-cd="m">00</strong><span><?php esc_html_e( 'Min', 'motta-child' ); ?></span></div>
													<div class="cr-dotw__time-box cr-dotw__time-box--sec"><strong data-cd="s">00</strong><span><?php esc_html_e( 'Sec', 'motta-child' ); ?></span></div>
												</div>
											</div>
										<?php endif; ?>

										<div class="cr-dotw__actions">
											<?php if ( $deal['is_simple'] ) : ?>
												<a
													href="<?php echo esc_url( $deal['atc_url'] ); ?>"
													data-quantity="1"
													data-product_id="<?php echo esc_attr( $deal['id'] ); ?>"
													data-product_sku="<?php echo esc_attr( $deal['sku'] ); ?>"
													class="cr-btn cr-btn--hero add_to_cart_button ajax_add_to_cart"
													rel="nofollow"
												>
													<?php esc_html_e( 'Grab Deal Now', 'motta-child' ); ?>
												</a>
											<?php else : ?>
												<a href="<?php echo esc_url( $deal['url'] ); ?>" class="cr-btn cr-btn--hero">
													<?php esc_html_e( 'Select Size & Grab Deal', 'motta-child' ); ?>
												</a>
											<?php endif; ?>
											<a class="cr-link-text" href="<?php echo esc_url( $deal['url'] ); ?>">
												<?php esc_html_e( 'View details', 'motta-child' ); ?>
											</a>
										</div>
									</div>
								</div>
							</article>
						<?php endforeach; ?>
					</div>

					<?php if ( count( $dotw_items ) > 1 ) : ?>
						<div class="cr-dotw__switcher" role="tablist" aria-label="<?php esc_attr_e( 'More weekly deals', 'motta-child' ); ?>">
							<?php foreach ( $dotw_items as $d_idx => $deal ) : ?>
								<button
									type="button"
									class="cr-dotw__thumb-btn<?php echo 0 === $d_idx ? ' is-active' : ''; ?>"
									data-cr-dotw-btn="<?php echo esc_attr( $d_idx ); ?>"
									aria-selected="<?php echo 0 === $d_idx ? 'true' : 'false'; ?>"
								>
									<img src="<?php echo esc_url( $deal['thumb'] ); ?>" alt="" width="44" height="44" loading="lazy">
									<span><?php echo esc_html( wp_trim_words( $deal['name'], 3, '...' ) ); ?></span>
								</button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- 2. CATEGORY ICON GRID (3 Rows x 4 Columns from categories.json + webp/) -->
	<?php if ( ! empty( $cats_html ) ) : ?>
		<section class="cr-section cr-cats-section" aria-label="<?php esc_attr_e( 'Store Categories', 'motta-child' ); ?>">
			<div class="cr-container">
				<?php echo $cats_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside cyberried_get_category_icons_html(). ?>
			</div>
		</section>
	<?php endif; ?>

	<!-- 3. CUSTOMER REVIEWS (Google Places API + Store Reviews) -->
	<?php if ( ! empty( $reviews ) ) : ?>
		<section class="cr-section cr-section--band cr-reviews cr-reveal">
			<div class="cr-container">
				<div class="cr-section__head cr-section__head--reviews">
					<div class="cr-section__head-row">
						<h2 class="cr-section__title"><?php echo wp_kses_post( cyberried_format_accent_heading( get_theme_mod( 'cr_reviews_title', 'What fans are saying.' ) ) ); ?></h2>
						<div class="cr-slider-nav">
							<button type="button" class="cr-icon-btn" data-cr-scroll-prev="reviews" aria-label="<?php esc_attr_e( 'Previous reviews', 'motta-child' ); ?>">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
							</button>
							<button type="button" class="cr-icon-btn" data-cr-scroll-next="reviews" aria-label="<?php esc_attr_e( 'Next reviews', 'motta-child' ); ?>">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
							</button>
						</div>
					</div>
					<?php if ( ! empty( $google_meta['rating'] ) && ! empty( $google_meta['total'] ) ) : ?>
						<div class="cr-google-summary">
							<span class="cr-google-summary__badge">
								<svg class="cr-google-g" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/><path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/><path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/></svg>
								<strong><?php echo esc_html( number_format( (float) $google_meta['rating'], 1 ) ); ?> &#9733;</strong>
								<span>
									<?php
									printf(
										/* translators: %s: total Google review count */
										esc_html__( '(%s Google reviews)', 'motta-child' ),
										esc_html( number_format_i18n( (int) $google_meta['total'] ) )
									);
									?>
								</span>
							</span>
							<?php if ( ! empty( $google_meta['maps_url'] ) ) : ?>
								<a class="cr-link-text" href="<?php echo esc_url( $google_meta['maps_url'] ); ?>" target="_blank" rel="noopener noreferrer">
									<?php esc_html_e( 'See all on Google Maps', 'motta-child' ); ?>
								</a>
							<?php endif; ?>
						</div>
					<?php else : ?>
						<p class="cr-section__subtitle"><?php echo esc_html( get_theme_mod( 'cr_reviews_subtitle', 'Over 10,000+ orders shipped · 4.8★ average rating' ) ); ?></p>
					<?php endif; ?>
				</div>

				<div class="cr-track cr-track--reviews" data-cr-track="reviews">
					<?php foreach ( $reviews as $idx => $review ) : ?>
						<?php
						$parts       = preg_split( '/\s+/', trim( $review['author'] ) );
						$initials    = strtoupper( mb_substr( $parts[0], 0, 1 ) . ( isset( $parts[1] ) ? mb_substr( $parts[1], 0, 1 ) : '' ) );
						$bg_color    = $avatar_palette[ $idx % count( $avatar_palette ) ];
						$is_google   = ( isset( $review['source'] ) && 'google' === $review['source'] );
						$quote_text  = isset( $review['text'] ) ? trim( (string) $review['text'] ) : '';
						?>
						<article class="cr-review-card<?php echo '' === $quote_text ? ' cr-review-card--compact' : ''; ?>">
							<div class="cr-review-card__inner">
								<div class="cr-review-card__top">
									<div class="cr-stars" aria-label="<?php printf( esc_attr__( '%d out of 5 stars', 'motta-child' ), (int) $review['rating'] ); ?>">
										<?php for ( $s = 0; $s < (int) $review['rating']; $s++ ) : ?>
											<svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.446a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.367-2.446a1 1 0 00-1.175 0l-3.367 2.446c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.063 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z"/></svg>
										<?php endfor; ?>
									</div>
									<span class="cr-verified-pill<?php echo $is_google ? ' cr-verified-pill--google' : ''; ?>">
										<?php if ( $is_google ) : ?>
											<svg width="12" height="12" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/><path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/><path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/></svg>
											<?php esc_html_e( 'Google', 'motta-child' ); ?>
										<?php else : ?>
											<?php esc_html_e( 'Verified', 'motta-child' ); ?>
										<?php endif; ?>
									</span>
								</div>
								<?php if ( '' !== $quote_text ) : ?>
									<p class="cr-review-card__quote">&ldquo;<?php echo esc_html( $quote_text ); ?>&rdquo;</p>
								<?php endif; ?>
							</div>
							<div class="cr-review-card__foot">
								<span class="cr-avatar" style="background-color: <?php echo esc_attr( $bg_color ); ?>;" aria-hidden="true">
									<?php if ( ! empty( $review['avatar'] ) ) : ?>
										<img
											src="<?php echo esc_url( $review['avatar'] ); ?>"
											alt=""
											width="38"
											height="38"
											loading="lazy"
											decoding="async"
											referrerpolicy="no-referrer"
											onerror="this.style.display='none';this.nextElementSibling.style.display='inline';"
										>
										<span style="display:none;"><?php echo esc_html( $initials ); ?></span>
									<?php else : ?>
										<?php echo esc_html( $initials ); ?>
									<?php endif; ?>
								</span>
								<div class="cr-review-card__author">
									<strong><?php echo esc_html( $review['author'] ); ?></strong>
									<?php if ( ! empty( $review['url'] ) ) : ?>
										<a href="<?php echo esc_url( $review['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $review['context'] ); ?></a>
									<?php else : ?>
										<span><?php echo esc_html( $review['context'] ); ?></span>
									<?php endif; ?>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- 4. OFFERS & SOCIAL PROMO SLIDER (Mockup Banner Style) -->
	<?php if ( ! empty( $offers ) ) : ?>
		<section class="cr-section cr-offers cr-reveal">
			<div class="cr-container">
				<div class="cr-section__head">
					<div>
						<h2 class="cr-section__title"><?php echo wp_kses_post( cyberried_format_accent_heading( get_theme_mod( 'cr_offers_title', 'Current store offers' ) ) ); ?></h2>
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
						<?php
						$offer_style = sprintf(
							'--offer-bg:%1$s; --offer-ink:%2$s; --offer-btn:%3$s;',
							$offer['bg_color'],
							$offer['text_color'],
							$offer['btn_color']
						);
						$is_external_offer = ( 0 !== strpos( $offer['url'], home_url() ) );
						?>
						<article class="cr-offer-banner" style="<?php echo esc_attr( $offer_style ); ?>">
							<div class="cr-offer-banner__content">
								<?php if ( ! empty( $offer['badge'] ) ) : ?>
									<span class="cr-offer-banner__badge"><?php echo esc_html( $offer['badge'] ); ?></span>
								<?php endif; ?>
								<h3 class="cr-offer-banner__title">
									<a href="<?php echo esc_url( $offer['url'] ); ?>"<?php echo $is_external_offer ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
										<?php echo esc_html( $offer['title'] ); ?>
									</a>
								</h3>
								<?php if ( ! empty( $offer['desc'] ) ) : ?>
									<p class="cr-offer-banner__desc"><?php echo esc_html( $offer['desc'] ); ?></p>
								<?php endif; ?>

								<div class="cr-offer-banner__actions">
									<a class="cr-offer-banner__btn" href="<?php echo esc_url( $offer['url'] ); ?>"<?php echo $is_external_offer ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
										<?php echo esc_html( $offer['cta'] ); ?>
									</a>
									<?php if ( ! empty( $offer['code'] ) ) : ?>
										<button type="button" class="cr-coupon-btn" data-cr-copy="<?php echo esc_attr( $offer['code'] ); ?>">
											<span><?php echo esc_html( $offer['code'] ); ?></span>
											<small data-cr-copy-label><?php esc_html_e( 'Copy', 'motta-child' ); ?></small>
										</button>
									<?php endif; ?>
								</div>
							</div>

							<a class="cr-offer-banner__visual" href="<?php echo esc_url( $offer['url'] ); ?>" tabindex="-1" aria-hidden="true"<?php echo $is_external_offer ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
								<?php if ( ! empty( $offer['image'] ) ) : ?>
									<img
										src="<?php echo esc_url( $offer['image'] ); ?>"
										alt="<?php echo esc_attr( $offer['title'] ); ?>"
										width="220"
										height="180"
										loading="lazy"
										decoding="async"
									>
								<?php elseif ( 'whatsapp' === $offer['icon_kind'] ) : ?>
									<svg class="cr-offer-svg" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
										<circle cx="62" cy="60" r="46" fill="#22c55e"/>
										<path d="M35 95l7-18a36 36 0 1 1 15 14l-22 4Z" fill="#16a34a"/>
										<path d="M62 28a32 32 0 0 0-27.7 48l-4 13.5 13.9-3.7A32 32 0 1 0 62 28Z" fill="#4ade80"/>
										<path d="M51 46c-1.1 0-2.6.4-3.9 1.9-1.3 1.4-4.7 4.6-4.7 11.2 0 6.6 4.8 13 5.5 13.9.7.9 9.3 14.8 23 20.1 11.3 4.4 13.6 3.5 16.1 3.3 2.5-.2 7.9-3.2 9-6.3 1.1-3.1 1.1-5.8.8-6.3-.3-.6-1.2-.9-2.5-1.6-1.4-.7-7.9-3.9-9.1-4.3-1.2-.5-2.1-.7-3 .7-.9 1.3-3.5 4.3-4.3 5.2-.8.9-1.6 1-2.9.3-1.3-.7-5.7-2.1-10.8-6.6-4-3.6-6.7-8-7.5-9.3-.8-1.4-.1-2.1.6-2.8.6-.6 1.3-1.5 2-2.3.7-.8.9-1.3 1.3-2.2.4-.9.2-1.7-.1-2.4-.3-.7-2.9-7.1-4.1-9.7-1.1-2.5-2.2-2.1-3-2.2H51Z" fill="#ffffff"/>
									</svg>
								<?php elseif ( 'instagram' === $offer['icon_kind'] ) : ?>
									<svg class="cr-offer-svg" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
										<defs>
											<linearGradient id="crIg3d" x1="16" y1="104" x2="104" y2="16" gradientUnits="userSpaceOnUse">
												<stop offset="0%" stop-color="#f59e0b"/>
												<stop offset="48%" stop-color="#ec4899"/>
												<stop offset="100%" stop-color="#6366f1"/>
											</linearGradient>
										</defs>
										<rect x="18" y="18" width="84" height="84" rx="26" fill="url(#crIg3d)"/>
										<rect x="33" y="33" width="54" height="54" rx="16" stroke="#ffffff" stroke-width="6.5"/>
										<circle cx="60" cy="60" r="13.5" stroke="#ffffff" stroke-width="6.5"/>
										<circle cx="77" cy="43" r="4.5" fill="#ffffff"/>
									</svg>
								<?php elseif ( 'youtube' === $offer['icon_kind'] ) : ?>
									<svg class="cr-offer-svg" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
										<rect x="12" y="28" width="96" height="64" rx="20" fill="#ef4444"/>
										<rect x="14" y="32" width="92" height="56" rx="18" fill="#dc2626"/>
										<path d="M51 45l28 15-28 15V45Z" fill="#ffffff"/>
									</svg>
								<?php else : ?>
									<svg class="cr-offer-svg" viewBox="0 0 140 110" fill="none" xmlns="http://www.w3.org/2000/svg">
										<g transform="rotate(-12 70 55)">
											<rect x="16" y="22" width="104" height="64" rx="14" fill="#2563eb"/>
											<path d="M16 32a10 10 0 0 1 10-10h20v64H26a10 10 0 0 1-10-10V32Z" fill="#f97316"/>
											<line x1="46" y1="26" x2="46" y2="82" stroke="#fed7aa" stroke-width="3" stroke-dasharray="5 5"/>
											<circle cx="68" cy="43" r="8" stroke="#fbbf24" stroke-width="5.5"/>
											<circle cx="98" cy="67" r="8" stroke="#fbbf24" stroke-width="5.5"/>
											<path d="M97 36L69 74" stroke="#fbbf24" stroke-width="6.5" stroke-linecap="round"/>
										</g>
									</svg>
								<?php endif; ?>
							</a>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( get_theme_mod( 'cr_custom_enabled', true ) ) : ?>
		<?php
		$custom_kicker   = trim( (string) get_theme_mod( 'cr_custom_kicker', 'Customization Available' ) );
		$custom_min      = trim( (string) get_theme_mod( 'cr_custom_min_badge', 'Minimum 5 Pieces' ) );
		$custom_title    = trim( (string) get_theme_mod( 'cr_custom_title', 'Custom team jerseys built for your squad.' ) );
		$custom_subtitle = trim( (string) get_theme_mod( 'cr_custom_subtitle', 'Add custom player names, back numbers, club crests, and sponsor prints on breathable match-grade fabric — ideal for turf tournaments, colleges, and clubs.' ) );
		$def_kit_name    = strtoupper( substr( preg_replace( '/[^A-Za-z0-9 ]/', '', (string) get_theme_mod( 'cr_custom_default_name', 'CYBERRIED' ) ), 0, 12 ) );
		$def_kit_num     = preg_replace( '/[^0-9]/', '', (string) get_theme_mod( 'cr_custom_default_number', '10' ) );
		$def_kit_name    = '' !== $def_kit_name ? $def_kit_name : 'CYBERRIED';
		$def_kit_num     = '' !== $def_kit_num ? substr( $def_kit_num, 0, 2 ) : '10';

		$wa_digits     = cyberried_get_custom_whatsapp_number();
		$raw_cta_url   = trim( (string) get_theme_mod( 'cr_custom_cta_url', '/shop/' ) );
		$fallback_url  = ( 0 === strpos( $raw_cta_url, 'http' ) ) ? $raw_cta_url : home_url( $raw_cta_url ? $raw_cta_url : '/shop/' );
		$custom_cta    = trim( (string) get_theme_mod( 'cr_custom_cta_label', 'Order Custom Kits (5+ Pcs)' ) );
		$raw_sec_url   = trim( (string) get_theme_mod( 'cr_custom_secondary_url', '/product-category/season-jerseys/' ) );
		$sec_url       = ( 0 === strpos( $raw_sec_url, 'http' ) ) ? $raw_sec_url : home_url( $raw_sec_url ? $raw_sec_url : '/shop/' );
		$sec_label     = trim( (string) get_theme_mod( 'cr_custom_secondary_label', 'Browse team kits' ) );

		$init_wa_msg   = sprintf(
			'Hi Cyberried Store, I want to enquire about Custom Team Jerseys (Min 5 pieces). Preview: %s #%s (Cobalt Blue)',
			$def_kit_name,
			$def_kit_num
		);
		$primary_href  = cyberried_get_custom_whatsapp_url( $init_wa_msg );
		?>
		<!-- 4B. CUSTOM TEAM JERSEY STUDIO (MIN. 5 PIECES) -->
		<section id="cr-custom-studio" class="cr-section cr-section--band cr-custom-kit cr-reveal" aria-label="<?php esc_attr_e( 'Custom Team Jerseys Minimum 5 Pieces', 'motta-child' ); ?>">
			<div class="cr-container">
				<div class="cr-custom-kit__card" data-cr-custom-kit data-default-name="<?php echo esc_attr( $def_kit_name ); ?>" data-default-number="<?php echo esc_attr( $def_kit_num ); ?>">
					<div class="cr-custom-kit__content">
						<div class="cr-custom-kit__badges">
							<?php if ( $custom_kicker ) : ?>
								<span class="cr-custom-kit__kicker">
									<span class="cr-custom-kit__pulse-dot" aria-hidden="true"></span>
									<?php echo esc_html( $custom_kicker ); ?>
								</span>
							<?php endif; ?>
							<?php if ( $custom_min ) : ?>
								<span class="cr-custom-kit__min-pill">
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
									<?php echo esc_html( $custom_min ); ?>
								</span>
							<?php endif; ?>
						</div>

						<h2 class="cr-custom-kit__title"><?php echo esc_html( $custom_title ); ?></h2>
						<p class="cr-custom-kit__subtitle"><?php echo esc_html( $custom_subtitle ); ?></p>

						<!-- Animated 5-Piece Minimum Meter -->
						<div class="cr-min-meter" aria-label="<?php esc_attr_e( 'Minimum order 5 jerseys visual meter', 'motta-child' ); ?>">
							<div class="cr-min-meter__icons" aria-hidden="true">
								<?php for ( $k = 1; $k <= 5; $k++ ) : ?>
									<span class="cr-min-meter__slot" style="--slot-idx: <?php echo esc_attr( $k ); ?>;">
										<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M16 3l5 3-2 5-2-1v11H7V10l-2 1-2-5 5-3a4 4 0 0 0 8 0z"/></svg>
										<em><?php echo 5 === $k ? '5+' : esc_html( (string) $k ); ?></em>
									</span>
								<?php endfor; ?>
							</div>
							<div class="cr-min-meter__meta">
								<strong><?php esc_html_e( 'Min. 5 Jerseys per squad order', 'motta-child' ); ?></strong>
								<span><?php esc_html_e( 'Mix sizes freely (S, M, L, XL, XXL, 3XL)', 'motta-child' ); ?></span>
							</div>
						</div>

						<div class="cr-custom-kit__features">
							<div class="cr-custom-feat">
								<span class="cr-custom-feat__icon" aria-hidden="true">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7V4h16v3"/><path d="M9 20h6"/><path d="M12 4v16"/></svg>
								</span>
								<div>
									<strong><?php esc_html_e( 'Name & Number Print', 'motta-child' ); ?></strong>
									<span><?php esc_html_e( 'Crisp player name & back kit number', 'motta-child' ); ?></span>
								</div>
							</div>
							<div class="cr-custom-feat">
								<span class="cr-custom-feat__icon" aria-hidden="true">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l7 4v6c0 5-3.5 9.3-7 10-3.5-.7-7-5-7-10V6l7-4z"/></svg>
								</span>
								<div>
									<strong><?php esc_html_e( 'Team Crest & Sponsor', 'motta-child' ); ?></strong>
									<span><?php esc_html_e( 'Your club badge & chest/sleeve print', 'motta-child' ); ?></span>
								</div>
							</div>
							<div class="cr-custom-feat">
								<span class="cr-custom-feat__icon" aria-hidden="true">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
								</span>
								<div>
									<strong><?php esc_html_e( 'Squad Bulk Rates', 'motta-child' ); ?></strong>
									<span><?php esc_html_e( 'Special pricing from 5 pieces upward', 'motta-child' ); ?></span>
								</div>
							</div>
						</div>

						<div class="cr-custom-kit__actions">
							<a
								class="cr-btn cr-btn--primary cr-custom-kit__cta"
								href="<?php echo esc_url( $primary_href ); ?>"
								data-cr-custom-cta
								data-wa-number="<?php echo esc_attr( $wa_digits ); ?>"
								data-fallback-url="<?php echo esc_url( $fallback_url ); ?>"
								<?php echo $wa_digits ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
							>
								<?php echo esc_html( $custom_cta ? $custom_cta : __( 'Order Custom Kits (5+ Pcs)', 'motta-child' ) ); ?>
							</a>
							<?php if ( $sec_label ) : ?>
								<a class="cr-btn cr-btn--pill-outline" href="<?php echo esc_url( $sec_url ); ?>">
									<?php echo esc_html( $sec_label ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>

					<!-- Interactive Animated Jersey Preview Studio -->
					<div class="cr-custom-kit__studio" style="--kit-main: #075bd5; --kit-trim: #7dd3fc; --kit-ink: #ffffff;">
						<div class="cr-custom-kit__stage">
							<div class="cr-kit-float cr-kit-float--tl">
								<span class="cr-kit-float__dot" aria-hidden="true"></span>
								<?php esc_html_e( '5+ PCS MIN', 'motta-child' ); ?>
							</div>
							<div class="cr-kit-float cr-kit-float--tr">
								<?php esc_html_e( 'LIVE PREVIEW', 'motta-child' ); ?>
							</div>

							<div class="cr-kit-svg-wrap" data-cr-kit-wrap>
								<span class="cr-kit-svg__halo" aria-hidden="true"></span>
								<svg class="cr-kit-svg" viewBox="0 0 320 330" role="img" aria-label="<?php esc_attr_e( 'Interactive custom jersey back preview', 'motta-child' ); ?>">
									<defs>
										<linearGradient id="crJerseyShade" x1="0%" y1="0%" x2="100%" y2="100%">
											<stop offset="0%" stop-color="#ffffff" stop-opacity="0.18"/>
											<stop offset="48%" stop-color="#ffffff" stop-opacity="0"/>
											<stop offset="100%" stop-color="#000000" stop-opacity="0.22"/>
										</linearGradient>
										<pattern id="crMeshPattern" width="8" height="8" patternUnits="userSpaceOnUse">
											<circle cx="2" cy="2" r="0.9" fill="#ffffff" fill-opacity="0.09"/>
										</pattern>
									</defs>
									<!-- Jersey Silhouette (Back View) -->
									<path class="cr-kit-svg__body" d="M118 28 C134 42 186 42 202 28 L252 44 L298 112 L254 146 L234 114 L234 294 C234 304 226 310 216 310 L104 310 C94 310 86 304 86 294 L86 114 L66 146 L22 112 L68 44 Z"/>
									<!-- Fabric Gradient + Mesh -->
									<path d="M118 28 C134 42 186 42 202 28 L252 44 L298 112 L254 146 L234 114 L234 294 C234 304 226 310 216 310 L104 310 C94 310 86 304 86 294 L86 114 L66 146 L22 112 L68 44 Z" fill="url(#crJerseyShade)"/>
									<path d="M118 28 C134 42 186 42 202 28 L252 44 L298 112 L254 146 L234 114 L234 294 C234 304 226 310 216 310 L104 310 C94 310 86 304 86 294 L86 114 L66 146 L22 112 L68 44 Z" fill="url(#crMeshPattern)"/>
									<!-- Collar & Shoulder Raglan Accents -->
									<path class="cr-kit-svg__trim-stroke" d="M116 28 C134 47 186 47 204 28" fill="none" stroke-width="9" stroke-linecap="round"/>
									<path class="cr-kit-svg__trim-stroke" d="M24 109 L64 142" fill="none" stroke-width="8" stroke-linecap="round"/>
									<path class="cr-kit-svg__trim-stroke" d="M296 109 L256 142" fill="none" stroke-width="8" stroke-linecap="round"/>
									<line class="cr-kit-svg__trim-stroke" x1="88" y1="298" x2="232" y2="298" stroke-width="4" stroke-opacity="0.75"/>
									<!-- Neck Tag -->
									<rect class="cr-kit-svg__trim-fill" x="134" y="54" width="52" height="14" rx="7" fill-opacity="0.22"/>
									<text class="cr-kit-svg__tag" x="160" y="64" text-anchor="middle">CUSTOM FIT</text>
									<!-- Dynamic Player Name -->
									<text class="cr-kit-svg__name" x="160" y="114" text-anchor="middle" data-cr-kit-name><?php echo esc_html( $def_kit_name ); ?></text>
									<!-- Dynamic Kit Number -->
									<text class="cr-kit-svg__number" x="160" y="232" text-anchor="middle" data-cr-kit-number><?php echo esc_html( $def_kit_num ); ?></text>
									<!-- Lower Club Stripe -->
									<text class="cr-kit-svg__footer" x="160" y="278" text-anchor="middle">CYBERRIED SQUAD</text>
								</svg>
								<span class="cr-kit-svg__sheen" aria-hidden="true"></span>
							</div>
						</div>

						<!-- Interactive Controls: Color Swatches + Live Name / Number -->
						<div class="cr-custom-kit__controls">
							<div class="cr-kit-swatches" role="group" aria-label="<?php esc_attr_e( 'Jersey preview colors', 'motta-child' ); ?>">
								<button type="button" class="cr-kit-swatch is-active" data-cr-swatch data-color-name="Cobalt Blue" data-main="#075bd5" data-trim="#7dd3fc" data-ink="#ffffff" aria-label="Cobalt Blue" aria-pressed="true" style="--sw:#075bd5;"></button>
								<button type="button" class="cr-kit-swatch" data-cr-swatch data-color-name="Crimson Red" data-main="#dc2626" data-trim="#fde047" data-ink="#ffffff" aria-label="Crimson Red" aria-pressed="false" style="--sw:#dc2626;"></button>
								<button type="button" class="cr-kit-swatch" data-cr-swatch data-color-name="Emerald Green" data-main="#059669" data-trim="#a7f3d0" data-ink="#ffffff" aria-label="Emerald Green" aria-pressed="false" style="--sw:#059669;"></button>
								<button type="button" class="cr-kit-swatch" data-cr-swatch data-color-name="Midnight Gold" data-main="#14171c" data-trim="#fbbf24" data-ink="#f8fafc" aria-label="Midnight Gold" aria-pressed="false" style="--sw:#14171c;"></button>
							</div>
							<div class="cr-kit-inputs">
								<label class="cr-kit-input-group">
									<span><?php esc_html_e( 'Name', 'motta-child' ); ?></span>
									<input type="text" maxlength="12" value="<?php echo esc_attr( $def_kit_name ); ?>" placeholder="YOUR NAME" data-cr-name-input aria-label="<?php esc_attr_e( 'Preview player name', 'motta-child' ); ?>">
								</label>
								<label class="cr-kit-input-group cr-kit-input-group--num">
									<span><?php esc_html_e( 'No.', 'motta-child' ); ?></span>
									<input type="text" inputmode="numeric" maxlength="2" value="<?php echo esc_attr( $def_kit_num ); ?>" placeholder="10" data-cr-num-input aria-label="<?php esc_attr_e( 'Preview jersey number', 'motta-child' ); ?>">
								</label>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- 5. LATEST UPLOADED JERSEYS -->
	<?php if ( ! empty( $trending ) ) : ?>
		<section class="cr-section cr-trending cr-reveal">
			<div class="cr-container">
				<div class="cr-section__head">
					<div>
						<h2 class="cr-section__title"><?php echo wp_kses_post( cyberried_format_accent_heading( get_theme_mod( 'cr_trending_title', 'Latest jersey drops' ) ) ); ?></h2>
						<p class="cr-section__subtitle"><?php echo esc_html( get_theme_mod( 'cr_trending_subtitle', 'Freshly uploaded kits just added to Cyberried Store' ) ); ?></p>
					</div>
					<a class="cr-btn cr-btn--pill-outline" href="<?php echo esc_url( $shop_url ); ?>">
						<?php esc_html_e( 'View all', 'motta-child' ); ?>
					</a>
				</div>

				<div class="cr-products-grid">
					<?php foreach ( $trending as $prod_index => $product ) : ?>
						<?php
						$prod_id    = $product->get_id();
						$prod_url   = $product->get_permalink();
						$prod_title = $product->get_name();
						$img_id     = $product->get_image_id();
						$img_url    = $img_id ? wp_get_attachment_image_url( $img_id, 'woocommerce_thumbnail' ) : wc_placeholder_img_src( 'woocommerce_thumbnail' );
						$is_simple  = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
						$created    = $product->get_date_created();
						$is_recent  = $created && ( ( time() - $created->getTimestamp() ) <= 30 * DAY_IN_SECONDS );

						$discount_label = '';
						if ( $product->is_on_sale() ) {
							$regular = (float) $product->get_regular_price();
							$sale    = (float) $product->get_sale_price();
							if ( $regular > 0 && $sale > 0 && $sale < $regular ) {
								$discount_label = '-' . round( ( ( $regular - $sale ) / $regular ) * 100 ) . '%';
							} else {
								$discount_label = __( 'SALE', 'motta-child' );
							}
						} elseif ( $is_recent || $prod_index < 4 ) {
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
											class="cr-btn cr-btn--outline cr-btn--buy add_to_cart_button ajax_add_to_cart"
											rel="nofollow"
										>
											<?php esc_html_e( 'Buy Now', 'motta-child' ); ?>
										</a>
									<?php else : ?>
										<a href="<?php echo esc_url( $prod_url ); ?>" class="cr-btn cr-btn--outline cr-btn--buy">
											<?php esc_html_e( 'Buy Now', 'motta-child' ); ?>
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
		<section class="cr-section cr-section--band cr-instagram cr-reveal">
			<div class="cr-container">
				<div class="cr-section__head">
					<div>
						<h2 class="cr-section__title"><?php echo wp_kses_post( cyberried_format_accent_heading( get_theme_mod( 'cr_ig_title', 'Spotted on Instagram' ) ) ); ?></h2>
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
