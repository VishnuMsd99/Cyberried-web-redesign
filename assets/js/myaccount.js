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

		const loginBox = document.getElementById('customer_login');
		if (loginBox) {
			const walker = document.createTreeWalker(loginBox, NodeFilter.SHOW_TEXT, null);
			const toRemove = [];
			let node;
			while ((node = walker.nextNode())) {
				if (node.nodeValue && node.nodeValue.trim() === '[nextend_social_login]') {
					toRemove.push(node);
				}
			}
			toRemove.forEach(function (textNode) {
				if (textNode.parentNode) {
					textNode.parentNode.removeChild(textNode);
				}
			});
		}
	});
})();
