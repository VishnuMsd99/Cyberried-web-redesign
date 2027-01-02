<?php
/**
 * My Account Dashboard — Cyberried Store Child Override.
 *
 * Adds clean Quick Stats and Action Cards while preserving all standard
 * WooCommerce dashboard hooks for TeraWallet, Smart Coupons, SMS Alert, etc.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Motta_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current_user = wp_get_current_user();
$user_id      = get_current_user_id();
$first_name   = $current_user->first_name ? $current_user->first_name : $current_user->display_name;
$order_count  = function_exists( 'wc_get_customer_order_count' ) ? (int) wc_get_customer_order_count( $user_id ) : 0;

$latest_order      = null;
$latest_order_url  = wc_get_endpoint_url( 'orders' );
$latest_order_text = __( 'No orders yet', 'motta-child' );
$latest_order_sub  = __( 'Explore 2026/27 drops', 'motta-child' );

if ( function_exists( 'wc_get_orders' ) ) {
	$recent_orders = wc_get_orders(
		array(
			'customer_id' => $user_id,
			'limit'       => 1,
			'orderby'     => 'date',
			'order'       => 'DESC',
		)
	);
	if ( ! empty( $recent_orders ) ) {
		$latest_order      = $recent_orders[0];
		$latest_order_url  = $latest_order->get_view_order_url();
		$latest_order_text = '#' . $latest_order->get_order_number();
		$latest_order_sub  = wc_get_order_status_name( $latest_order->get_status() );
	}
}

$wallet_balance = '';
$wallet_url     = wc_get_endpoint_url( 'woo-wallet' );
if ( function_exists( 'woo_wallet' ) && isset( woo_wallet()->wallet ) ) {
	$wallet_balance = woo_wallet()->wallet->get_wallet_balance( $user_id );
}

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$wa_url   = function_exists( 'cyberried_get_custom_whatsapp_url' )
	? cyberried_get_custom_whatsapp_url( sprintf( 'Hi Cyberried Store, I need help with my account (%s).', $first_name ) )
	: 'https://wa.me/919656992237';
?>

<div class="cr-acc-head">
	<div>
		<h2 class="cr-acc-head__title">
			<?php
			printf(
				/* translators: %s: customer first name */
				esc_html__( 'Welcome back, %s', 'motta-child' ),
				esc_html( $first_name )
			);
			?>
		</h2>
		<p class="cr-acc-head__sub"><?php esc_html_e( 'Track your jersey orders, manage addresses, and update account details.', 'motta-child' ); ?></p>
	</div>
	<span class="cr-acc-head__pill">
		<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
		<?php esc_html_e( 'Verified Account', 'motta-child' ); ?>
	</span>
</div>

<div class="cr-acc-stats">
	<a class="cr-acc-stat" href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>">
		<span class="cr-acc-stat__label"><?php esc_html_e( 'Total Orders', 'motta-child' ); ?></span>
		<span class="cr-acc-stat__value"><?php echo esc_html( number_format_i18n( $order_count ) ); ?></span>
		<span class="cr-acc-stat__hint"><?php esc_html_e( 'View order history →', 'motta-child' ); ?></span>
	</a>

	<a class="cr-acc-stat" href="<?php echo esc_url( $latest_order ? $latest_order_url : $shop_url ); ?>">
		<span class="cr-acc-stat__label"><?php esc_html_e( 'Latest Order', 'motta-child' ); ?></span>
		<span class="cr-acc-stat__value"><?php echo esc_html( $latest_order_text ); ?></span>
		<span class="cr-acc-stat__hint"><?php echo esc_html( $latest_order_sub ); ?> →</span>
	</a>

	<?php if ( '' !== $wallet_balance ) : ?>
		<a class="cr-acc-stat" href="<?php echo esc_url( $wallet_url ); ?>">
			<span class="cr-acc-stat__label"><?php esc_html_e( 'Wallet Balance', 'motta-child' ); ?></span>
			<span class="cr-acc-stat__value"><?php echo wp_kses_post( $wallet_balance ); ?></span>
			<span class="cr-acc-stat__hint"><?php esc_html_e( 'Manage wallet →', 'motta-child' ); ?></span>
		</a>
	<?php else : ?>
		<a class="cr-acc-stat" href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address' ) ); ?>">
			<span class="cr-acc-stat__label"><?php esc_html_e( 'Delivery Info', 'motta-child' ); ?></span>
			<span class="cr-acc-stat__value"><?php esc_html_e( 'Addresses', 'motta-child' ); ?></span>
			<span class="cr-acc-stat__hint"><?php esc_html_e( 'Manage shipping →', 'motta-child' ); ?></span>
		</a>
	<?php endif; ?>
</div>

<div class="cr-acc-grid">
	<a class="cr-acc-tile" href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>">
		<span class="cr-acc-tile__icon" aria-hidden="true">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
		</span>
		<span class="cr-acc-tile__body">
			<strong><?php esc_html_e( 'Orders & Tracking', 'motta-child' ); ?></strong>
			<span><?php esc_html_e( 'Check status, invoices & past jersey kits', 'motta-child' ); ?></span>
		</span>
	</a>

	<a class="cr-acc-tile" href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address' ) ); ?>">
		<span class="cr-acc-tile__icon" aria-hidden="true">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
		</span>
		<span class="cr-acc-tile__body">
			<strong><?php esc_html_e( 'Saved Addresses', 'motta-child' ); ?></strong>
			<span><?php esc_html_e( 'Edit billing and shipping delivery pins', 'motta-child' ); ?></span>
		</span>
	</a>

	<a class="cr-acc-tile" href="<?php echo esc_url( wc_get_endpoint_url( 'edit-account' ) ); ?>">
		<span class="cr-acc-tile__icon" aria-hidden="true">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
		</span>
		<span class="cr-acc-tile__body">
			<strong><?php esc_html_e( 'Account Details', 'motta-child' ); ?></strong>
			<span><?php esc_html_e( 'Update name, email & password', 'motta-child' ); ?></span>
		</span>
	</a>

	<a class="cr-acc-tile" href="<?php echo esc_url( $shop_url ); ?>">
		<span class="cr-acc-tile__icon" aria-hidden="true">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
		</span>
		<span class="cr-acc-tile__body">
			<strong><?php esc_html_e( 'Browse Jerseys', 'motta-child' ); ?></strong>
			<span><?php esc_html_e( 'Shop new season, CR7, Messi & retro kits', 'motta-child' ); ?></span>
		</span>
	</a>

	<a class="cr-acc-tile cr-acc-tile--wa" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer">
		<span class="cr-acc-tile__icon" aria-hidden="true">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
		</span>
		<span class="cr-acc-tile__body">
			<strong><?php esc_html_e( 'WhatsApp Support', 'motta-child' ); ?></strong>
			<span><?php esc_html_e( 'Need sizing or order help? Chat with us', 'motta-child' ); ?></span>
		</span>
	</a>

	<a class="cr-acc-tile cr-acc-tile--logout" href="<?php echo esc_url( wc_logout_url() ); ?>">
		<span class="cr-acc-tile__icon" aria-hidden="true">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
		</span>
		<span class="cr-acc-tile__body">
			<strong><?php esc_html_e( 'Sign Out', 'motta-child' ); ?></strong>
			<span><?php esc_html_e( 'Log out safely from this device', 'motta-child' ); ?></span>
		</span>
	</a>
</div>

<?php
/**
 * My Account dashboard hooks (keep intact for WooCommerce, TeraWallet, Smart Coupons, etc.).
 *
 * @since 2.6.0
 */
do_action( 'woocommerce_account_dashboard' );

/**
 * Deprecated woocommerce_before_my_account action.
 *
 * @deprecated 2.6.0
 */
do_action( 'woocommerce_before_my_account' );

/**
 * Deprecated woocommerce_after_my_account action.
 *
 * @deprecated 2.6.0
 */
do_action( 'woocommerce_after_my_account' );
