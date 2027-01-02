/**
 * Cyberried Store • My Account Mobile Navigation Helper
 * Centers the active WooCommerce account endpoint pill in mobile scroll strip.
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		const activeTab = document.querySelector('.woocommerce-MyAccount-navigation li.is-active');
		if (activeTab && window.innerWidth <= 1024 && typeof activeTab.scrollIntoView === 'function') {
			activeTab.scrollIntoView({ block: 'nearest', inline: 'center', behavior: 'instant' });
		}
	});
})();
