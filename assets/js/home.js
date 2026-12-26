/**
 * Cyberried Custom Homepage — Lightweight Vanilla JS Interactions
 * Zero external dependencies (~2.5 KB).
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
			}, 5500);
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

		startAutoplay();
	}

	function initTrackScrollers() {
		document.querySelectorAll('[data-cr-scroll-prev], [data-cr-scroll-next]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				const isPrev = btn.hasAttribute('data-cr-scroll-prev');
				const targetName = btn.getAttribute(isPrev ? 'data-cr-scroll-prev' : 'data-cr-scroll-next');
				const track = document.querySelector('[data-cr-track="' + targetName + '"]');
				if (!track) return;

				const step = Math.max(280, Math.round(track.clientWidth * 0.75));
				track.scrollBy({
					left: isPrev ? -step : step,
					behavior: 'smooth',
				});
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

	function initScrollReveal() {
		const nodes = document.querySelectorAll('[data-cr-reveal]');
		if (!nodes.length) return;

		if (!('IntersectionObserver' in window)) {
			nodes.forEach(function (n) {
				n.classList.add('is-visible');
			});
			return;
		}

		const observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					observer.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12 });

		nodes.forEach(function (node) {
			observer.observe(node);
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		initHeroSlider();
		initTrackScrollers();
		initCouponCopy();
		initScrollReveal();
	});
})();
