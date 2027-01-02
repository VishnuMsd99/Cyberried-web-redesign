/**
 * Cyberried Store • My Account UX Helper
 * 1. Strips unrendered [nextend_social_login] fallback text on login/register card.
 * 2. Hides Store Credits nav item if injected outside standard filter.
 * 3. Instant My Account sidebar & internal endpoint switching via prefetch + PJAX swap.
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		// Remove broken Motta promo popup node so its backdrop cannot dim My Account or capture clicks.
		document.querySelectorAll('.motta-popup').forEach(function (el) {
			el.remove();
		});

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

		const nav = document.querySelector('.woocommerce-MyAccount-navigation');
		const contentWrap = document.querySelector('.woocommerce-MyAccount-content');
		if (!nav || !contentWrap) {
			return;
		}

		// Defense-in-depth removal if a third-party hook echoes Store Credits outside menu filter.
		nav.querySelectorAll('li').forEach(function (li) {
			const link = li.querySelector('a');
			if (!link) return;
			const text = (link.textContent || '').trim().toLowerCase();
			const href = (link.getAttribute('href') || '').toLowerCase();
			if (text.indexOf('store credit') !== -1 || href.indexOf('store-credit') !== -1 || href.indexOf('store_credit') !== -1) {
				li.remove();
			}
		});

		const activeTab = nav.querySelector('li.is-active');
		if (activeTab && window.innerWidth <= 1024 && typeof activeTab.scrollIntoView === 'function') {
			activeTab.scrollIntoView({ block: 'nearest', inline: 'center', behavior: 'instant' });
		}

		// Determine My Account base pathname from Dashboard link or current path.
		const dashLink = nav.querySelector('li.woocommerce-MyAccount-navigation-link--dashboard a');
		const basePathname = dashLink
			? new URL(dashLink.href, window.location.origin).pathname.replace(/\/+$/, '')
			: '/my-account';

		const pageCache = new Map();
		const loadedScripts = new Set();
		const loadedStyles = new Set();

		document.querySelectorAll('script[src]').forEach(function (s) {
			try {
				loadedScripts.add(new URL(s.src, window.location.origin).pathname);
			} catch (e) {}
		});
		document.querySelectorAll('link[rel="stylesheet"][href]').forEach(function (l) {
			try {
				loadedStyles.add(new URL(l.href, window.location.origin).pathname);
			} catch (e) {}
		});

		function normalizeCacheKey(urlStr) {
			try {
				const u = new URL(urlStr, window.location.origin);
				return u.origin + u.pathname.replace(/\/+$/, '/') + u.search;
			} catch (e) {
				return urlStr;
			}
		}

		function isEligibleLink(anchor, fromContent) {
			if (!anchor || !anchor.href) return false;
			if (anchor.hasAttribute('download')) return false;
			const target = anchor.getAttribute('target');
			if (target && target !== '_self') return false;

			const rawHref = (anchor.getAttribute('href') || '').trim();
			if (!rawHref || rawHref.charAt(0) === '#' || rawHref.indexOf('javascript:') === 0) return false;

			let url;
			try {
				url = new URL(anchor.href, window.location.origin);
			} catch (e) {
				return false;
			}

			if (url.origin !== window.location.origin) return false;

			const li = anchor.closest('li');
			if (li && li.classList.contains('woocommerce-MyAccount-navigation-link--customer-logout')) {
				return false;
			}

			const hrefLower = url.href.toLowerCase();
			if (
				hrefLower.indexOf('logout') !== -1 ||
				hrefLower.indexOf('_wpnonce') !== -1 ||
				hrefLower.indexOf('cancel_order') !== -1 ||
				hrefLower.indexOf('order_again') !== -1 ||
				hrefLower.indexOf('download_file') !== -1
			) {
				return false;
			}

			const normPath = url.pathname.replace(/\/+$/, '');
			if (normPath.indexOf(basePathname) !== 0) return false;

			// Inside content area, skip modal/button toggles that do not navigate.
			if (fromContent && anchor.getAttribute('role') === 'button' && rawHref === '#') {
				return false;
			}

			return true;
		}

		function fetchPage(urlStr) {
			const key = normalizeCacheKey(urlStr);
			if (pageCache.has(key)) {
				return pageCache.get(key);
			}
			const req = fetch(urlStr, { credentials: 'same-origin' })
				.then(function (res) {
					if (!res.ok) throw new Error('HTTP ' + res.status);
					return res.text().then(function (html) {
						return { html: html, finalUrl: res.url || urlStr };
					});
				})
				.catch(function (err) {
					pageCache.delete(key);
					throw err;
				});
			pageCache.set(key, req);
			return req;
		}

		function setActiveNavItem(targetUrl) {
			const targetPath = new URL(targetUrl, window.location.origin).pathname.replace(/\/+$/, '');
			const items = Array.prototype.slice.call(nav.querySelectorAll('li'));
			let matchedLi = null;

			items.forEach(function (li) {
				const a = li.querySelector('a');
				if (!a) return;
				const itemPath = new URL(a.href, window.location.origin).pathname.replace(/\/+$/, '');
				if (itemPath === targetPath) {
					matchedLi = li;
				}
			});

			// Fallback: match sub-routes like /my-account/view-order/123 -> Orders, /my-account/edit-address/billing -> Addresses.
			if (!matchedLi) {
				if (targetPath.indexOf('view-order') !== -1 || targetPath.indexOf('orders') !== -1) {
					matchedLi = nav.querySelector('li.woocommerce-MyAccount-navigation-link--orders');
				} else if (targetPath.indexOf('edit-address') !== -1) {
					matchedLi = nav.querySelector('li.woocommerce-MyAccount-navigation-link--edit-address');
				} else if (targetPath.indexOf('woo-wallet') !== -1) {
					matchedLi = nav.querySelector('li.woocommerce-MyAccount-navigation-link--woo-wallet');
				}
			}

			if (matchedLi) {
				items.forEach(function (li) {
					li.classList.remove('is-active');
				});
				matchedLi.classList.add('is-active');
				if (window.innerWidth <= 1024 && typeof matchedLi.scrollIntoView === 'function') {
					matchedLi.scrollIntoView({ block: 'nearest', inline: 'center', behavior: 'smooth' });
				}
			}
		}

		function syncAssets(doc) {
			doc.querySelectorAll('link[rel="stylesheet"][href]').forEach(function (linkEl) {
				try {
					const u = new URL(linkEl.href, window.location.origin);
					if (!loadedStyles.has(u.pathname)) {
						loadedStyles.add(u.pathname);
						const clone = document.createElement('link');
						clone.rel = 'stylesheet';
						clone.href = linkEl.href;
						if (linkEl.id) clone.id = linkEl.id;
						document.head.appendChild(clone);
					}
				} catch (e) {}
			});

			const newScripts = [];
			doc.querySelectorAll('script[src]').forEach(function (scriptEl) {
				try {
					const u = new URL(scriptEl.src, window.location.origin);
					if (!loadedScripts.has(u.pathname)) {
						loadedScripts.add(u.pathname);
						newScripts.push(scriptEl.src);
					}
				} catch (e) {}
			});

			return newScripts.reduce(function (chain, src) {
				return chain.then(function () {
					return new Promise(function (resolve) {
						const el = document.createElement('script');
						el.src = src;
						el.onload = resolve;
						el.onerror = resolve;
						document.body.appendChild(el);
					});
				});
			}, Promise.resolve());
		}

		function runInlineScripts(container) {
			container.querySelectorAll('script').forEach(function (oldScript) {
				const newScript = document.createElement('script');
				if (oldScript.type) newScript.type = oldScript.type;
				if (oldScript.src) {
					newScript.src = oldScript.src;
				} else {
					newScript.textContent = oldScript.textContent;
				}
				oldScript.parentNode.replaceChild(newScript, oldScript);
			});
		}

		let navSeq = 0;

		function navigateTo(targetUrl, pushState) {
			const seq = ++navSeq;
			const targetKey = normalizeCacheKey(targetUrl);
			const isWarm = pageCache.has(targetKey);
			let loadingTimer = null;

			setActiveNavItem(targetUrl);

			if (!isWarm) {
				loadingTimer = setTimeout(function () {
					if (seq === navSeq) {
						contentWrap.classList.add('is-cr-loading');
					}
				}, 40);
			}

			fetchPage(targetUrl)
				.then(function (result) {
					if (seq !== navSeq) return;
					if (loadingTimer) clearTimeout(loadingTimer);

					const parser = new DOMParser();
					const doc = parser.parseFromString(result.html, 'text/html');
					const nextContent = doc.querySelector('.woocommerce-MyAccount-content');
					const isLoggedIn = doc.body && doc.body.classList.contains('logged-in');

					if (!nextContent || !isLoggedIn) {
						window.location.href = targetUrl;
						return;
					}

					return syncAssets(doc).then(function () {
						if (seq !== navSeq) return;

						contentWrap.innerHTML = nextContent.innerHTML;
						contentWrap.classList.remove('is-cr-loading');

						const currNotices = document.querySelector('.woocommerce > .woocommerce-notices-wrapper');
						const nextNotices = doc.querySelector('.woocommerce > .woocommerce-notices-wrapper');
						if (currNotices && nextNotices) {
							currNotices.innerHTML = nextNotices.innerHTML;
						}

						if (doc.title) {
							document.title = doc.title;
						}

						const finalUrl = result.finalUrl || targetUrl;
						if (pushState && normalizeCacheKey(window.location.href) !== normalizeCacheKey(finalUrl)) {
							window.history.pushState({ crAccUrl: finalUrl }, '', finalUrl);
						}

						try {
							runInlineScripts(contentWrap);
						} catch (e) {}

						if (window.jQuery) {
							try {
								const $body = window.jQuery(document.body);
								$body
									.trigger('country_to_state_changed')
									.trigger('wc_address_i18n_ready')
									.trigger('init_checkout');
								if (window.jQuery.fn && window.jQuery.fn.DataTable) {
									window.jQuery('#wc-wallet-transaction-details:not(.dataTable)').DataTable({
										responsive: true
									});
								}
							} catch (e) {}
						}

						if (window.innerWidth <= 1024) {
							const rect = contentWrap.getBoundingClientRect();
							if (rect.top < 10 || rect.top > window.innerHeight * 0.65) {
								contentWrap.scrollIntoView({ behavior: 'smooth', block: 'start' });
							}
						}
					});
				})
				.catch(function () {
					if (loadingTimer) clearTimeout(loadingTimer);
					contentWrap.classList.remove('is-cr-loading');
					if (seq === navSeq) {
						window.location.href = targetUrl;
					}
				})
				.finally(function () {
					if (loadingTimer) clearTimeout(loadingTimer);
					if (seq === navSeq) {
						contentWrap.classList.remove('is-cr-loading');
					}
				});
		}

		// Warm up clicked target on hover / touchstart.
		function onWarmIntent(e) {
			const anchor = e.target.closest ? e.target.closest('a') : null;
			if (!anchor) return;
			const fromContent = contentWrap.contains(anchor);
			if (!nav.contains(anchor) && !fromContent) return;
			if (isEligibleLink(anchor, fromContent)) {
				fetchPage(anchor.href).catch(function () {});
			}
		}

		nav.addEventListener('pointerenter', onWarmIntent, true);
		nav.addEventListener('touchstart', onWarmIntent, { passive: true, capture: true });
		nav.addEventListener('focusin', onWarmIntent, true);
		contentWrap.addEventListener('pointerenter', onWarmIntent, true);
		contentWrap.addEventListener('touchstart', onWarmIntent, { passive: true, capture: true });

		// Delegate instant clicks from both Sidebar Navigation and Dashboard/Orders links.
		function handleLinkClick(e, fromContent) {
			if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) {
				return;
			}
			const anchor = e.target.closest ? e.target.closest('a') : null;
			if (!anchor || !isEligibleLink(anchor, fromContent)) {
				return;
			}
			e.preventDefault();
			navigateTo(anchor.href, true);
		}

		nav.addEventListener('click', function (e) {
			handleLinkClick(e, false);
		});
		contentWrap.addEventListener('click', function (e) {
			handleLinkClick(e, true);
		});

		// Clear cache on form POST (profile/address/wallet changes) so future views stay fresh.
		contentWrap.addEventListener('submit', function () {
			pageCache.clear();
		});

		// Browser back/forward support.
		window.addEventListener('popstate', function () {
			navigateTo(window.location.href, false);
		});

		// Gently prefetch sibling tabs after initial paint so sidebar clicks switch instantly.
		const queue = [];
		const currentKey = normalizeCacheKey(window.location.href);
		nav.querySelectorAll('li a').forEach(function (a) {
			if (isEligibleLink(a, false) && normalizeCacheKey(a.href) !== currentKey) {
				queue.push(a.href);
			}
		});
		queue.push(window.location.href);

		function drainPrefetchQueue() {
			if (!queue.length) return;
			const nextUrl = queue.shift();
			fetchPage(nextUrl)
				.catch(function () {})
				.finally(function () {
					setTimeout(drainPrefetchQueue, 180);
				});
		}

		setTimeout(function () {
			if ('requestIdleCallback' in window) {
				window.requestIdleCallback(drainPrefetchQueue, { timeout: 1500 });
			} else {
				drainPrefetchQueue();
			}
		}, 400);
	});
})();
