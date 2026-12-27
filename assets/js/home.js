/**
 * Cyberried Custom Homepage — Lightweight Vanilla JS Interactions
 * Zero external dependencies (~2.2 KB).
 */
(function () {
	'use strict';

	function initHeroSlider() {
		const viewport = document.querySelector('[data-cr-hero]');
		if (!viewport) return;

		const track = viewport.querySelector('[data-cr-hero-track]');
		const slides = Array.from(viewport.querySelectorAll('[data-cr-hero-slide]'));
		const dots = Array.from(viewport.querySelectorAll('[data-cr-hero-dot]'));
		const prevBtn = viewport.querySelector('[data-cr-hero-prev]');
		const nextBtn = viewport.querySelector('[data-cr-hero-next]');

		if (!track || slides.length < 2) return;

		let current = 0;
		let timer = null;
		let touchStartX = 0;

		function goTo(index) {
			current = (index + slides.length) % slides.length;
			track.style.transform = 'translateX(-' + current * 100 + '%)';

			slides.forEach(function (slide, idx) {
				slide.classList.toggle('is-active', idx === current);
			});

			dots.forEach(function (dot, idx) {
				const active = idx === current;
				dot.classList.toggle('is-active', active);
				dot.setAttribute('aria-selected', active ? 'true' : 'false');
			});
		}

		function startAutoplay() {
			if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
			stopAutoplay();
			timer = window.setInterval(function () {
				goTo(current + 1);
			}, 4800);
		}

		function stopAutoplay() {
			if (timer) {
				window.clearInterval(timer);
				timer = null;
			}
		}

		if (prevBtn) {
			prevBtn.addEventListener('click', function () {
				goTo(current - 1);
				startAutoplay();
			});
		}

		if (nextBtn) {
			nextBtn.addEventListener('click', function () {
				goTo(current + 1);
				startAutoplay();
			});
		}

		dots.forEach(function (dot, idx) {
			dot.addEventListener('click', function () {
				goTo(idx);
				startAutoplay();
			});
		});

		viewport.setAttribute('tabindex', '0');
		viewport.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowLeft') {
				goTo(current - 1);
				startAutoplay();
			} else if (e.key === 'ArrowRight') {
				goTo(current + 1);
				startAutoplay();
			}
		});

		viewport.addEventListener('mouseenter', stopAutoplay);
		viewport.addEventListener('mouseleave', startAutoplay);

		viewport.addEventListener('touchstart', function (e) {
			touchStartX = e.changedTouches[0].clientX;
			stopAutoplay();
		}, { passive: true });

		viewport.addEventListener('touchend', function (e) {
			const diff = e.changedTouches[0].clientX - touchStartX;
			if (Math.abs(diff) > 45) {
				goTo(diff > 0 ? current - 1 : current + 1);
			}
			startAutoplay();
		}, { passive: true });

		viewport.addEventListener('touchcancel', startAutoplay, { passive: true });

		startAutoplay();
	}

	function initTrackScrollers() {
		const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		const controllers = {};

		function scrollTrackStep(track, direction, isAuto) {
			const firstItem = track.firstElementChild;
			const cardStep = firstItem ? Math.round(firstItem.getBoundingClientRect().width + 16) : 320;
			const step = isAuto ? cardStep : Math.max(cardStep, Math.round(track.clientWidth * 0.75));
			const maxScroll = track.scrollWidth - track.clientWidth;

			if (maxScroll <= 4) return;

			if (direction > 0 && track.scrollLeft >= maxScroll - 8) {
				track.scrollTo({ left: 0, behavior: 'smooth' });
			} else if (direction < 0 && track.scrollLeft <= 8) {
				track.scrollTo({ left: maxScroll, behavior: 'smooth' });
			} else {
				track.scrollBy({
					left: direction * step,
					behavior: 'smooth',
				});
			}
		}

		document.querySelectorAll('[data-cr-track]').forEach(function (track) {
			const name = track.getAttribute('data-cr-track');
			const intervalMs = 'reviews' === name ? 4200 : 4800;
			let timer = null;

			function stop() {
				if (timer) {
					window.clearInterval(timer);
					timer = null;
				}
			}

			function start() {
				if (reduceMotion) return;
				stop();
				timer = window.setInterval(function () {
					scrollTrackStep(track, 1, true);
				}, intervalMs);
			}

			track.addEventListener('mouseenter', stop);
			track.addEventListener('mouseleave', start);
			track.addEventListener('focusin', stop);
			track.addEventListener('focusout', start);
			track.addEventListener('touchstart', stop, { passive: true });
			track.addEventListener('touchend', start, { passive: true });
			track.addEventListener('touchcancel', start, { passive: true });

			controllers[name] = { start: start, stop: stop };
			start();
		});

		document.querySelectorAll('[data-cr-scroll-prev], [data-cr-scroll-next]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				const isPrev = btn.hasAttribute('data-cr-scroll-prev');
				const targetName = btn.getAttribute(isPrev ? 'data-cr-scroll-prev' : 'data-cr-scroll-next');
				const track = document.querySelector('[data-cr-track="' + targetName + '"]');
				if (!track) return;

				scrollTrackStep(track, isPrev ? -1 : 1, false);
				if (controllers[targetName]) {
					controllers[targetName].start();
				}
			});
		});
	}

	function initCouponCopy() {
		document.querySelectorAll('[data-cr-copy]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				const code = btn.getAttribute('data-cr-copy');
				const label = btn.querySelector('[data-cr-copy-label]');
				if (!code || !navigator.clipboard) return;

				navigator.clipboard.writeText(code).then(function () {
					if (!label) return;
					const original = label.textContent;
					label.textContent = 'Copied!';
					window.setTimeout(function () {
						label.textContent = original;
					}, 1600);
				}).catch(function () {});
			});
		});
	}

	function initDealOfTheWeek() {
		const root = document.querySelector('[data-cr-dotw]');
		if (!root) return;

		const panels = Array.from(root.querySelectorAll('[data-cr-dotw-panel]'));
		const buttons = Array.from(root.querySelectorAll('[data-cr-dotw-btn]'));
		let activeIdx = 0;
		let dotwTimer = null;

		function activateDeal(targetIdx) {
			activeIdx = (targetIdx + buttons.length) % buttons.length;
			const target = buttons[activeIdx].getAttribute('data-cr-dotw-btn');
			panels.forEach(function (p) {
				p.classList.toggle('is-active', p.getAttribute('data-cr-dotw-panel') === target);
			});
			buttons.forEach(function (b) {
				const active = b.getAttribute('data-cr-dotw-btn') === target;
				b.classList.toggle('is-active', active);
				b.setAttribute('aria-selected', active ? 'true' : 'false');
			});
		}

		function stopDealCycle() {
			if (dotwTimer) {
				window.clearInterval(dotwTimer);
				dotwTimer = null;
			}
		}

		function startDealCycle() {
			if (buttons.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
			stopDealCycle();
			dotwTimer = window.setInterval(function () {
				activateDeal(activeIdx + 1);
			}, 6500);
		}

		buttons.forEach(function (btn, idx) {
			btn.addEventListener('click', function () {
				activateDeal(idx);
				startDealCycle();
			});
		});

		root.addEventListener('mouseenter', stopDealCycle);
		root.addEventListener('mouseleave', startDealCycle);
		root.addEventListener('focusin', stopDealCycle);
		root.addEventListener('focusout', startDealCycle);
		root.addEventListener('touchstart', stopDealCycle, { passive: true });
		root.addEventListener('touchend', startDealCycle, { passive: true });

		startDealCycle();

		const timers = Array.from(root.querySelectorAll('[data-cr-countdown]'));
		if (!timers.length) return;

		function pad(n) {
			return n < 10 ? '0' + n : String(n);
		}

		function updateTimers() {
			const nowSec = Math.floor(Date.now() / 1000);
			timers.forEach(function (el) {
				const endSec = parseInt(el.getAttribute('data-cr-countdown'), 10);
				if (!endSec) return;
				const diff = Math.max(0, endSec - nowSec);

				const d = Math.floor(diff / 86400);
				const h = Math.floor((diff % 86400) / 3600);
				const m = Math.floor((diff % 3600) / 60);
				const s = diff % 60;

				const dEl = el.querySelector('[data-cd="d"]');
				const hEl = el.querySelector('[data-cd="h"]');
				const mEl = el.querySelector('[data-cd="m"]');
				const sEl = el.querySelector('[data-cd="s"]');
				if (dEl) dEl.textContent = pad(d);
				if (hEl) hEl.textContent = pad(h);
				if (mEl) mEl.textContent = pad(m);
				if (sEl) sEl.textContent = pad(s);
			});
		}

		updateTimers();
		window.setInterval(updateTimers, 1000);
	}

	document.addEventListener('DOMContentLoaded', function () {
		initHeroSlider();
		initDealOfTheWeek();
		initTrackScrollers();
		initCouponCopy();
	});
})();
