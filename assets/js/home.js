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
			const styles = window.getComputedStyle(track);
			const gap = parseFloat(styles.columnGap || styles.gap) || 0;
			const cardStep = firstItem ? Math.round(firstItem.getBoundingClientRect().width + gap) : 320;
			const step = (isAuto || track.clientWidth <= 760) ? cardStep : Math.max(cardStep, Math.round(track.clientWidth * 0.75));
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

	function initCustomKitStudio() {
		const root = document.querySelector('[data-cr-custom-kit]');
		if (!root) return;

		const studio = root.querySelector('.cr-custom-kit__studio');
		const wrap = root.querySelector('[data-cr-kit-wrap]');
		const nameEl = root.querySelector('[data-cr-kit-name]');
		const numEl = root.querySelector('[data-cr-kit-number]');
		const nameInput = root.querySelector('[data-cr-name-input]');
		const numInput = root.querySelector('[data-cr-num-input]');
		const swatches = Array.from(root.querySelectorAll('[data-cr-swatch]'));
		const cta = root.querySelector('[data-cr-custom-cta]');
		if (!studio || !nameEl || !numEl) return;

		const defName = root.getAttribute('data-default-name') || 'CYBERRIED';
		const defNum = root.getAttribute('data-default-number') || '10';
		let activeColorName = swatches[0] ? (swatches[0].getAttribute('data-color-name') || 'Cobalt Blue') : 'Cobalt Blue';
		let userInteracted = false;
		let cycleTimer = null;
		let presetIndex = 0;

		const presets = [
			{ name: defName, num: defNum, swatchIdx: 0 },
			{ name: 'CAPTAIN', num: '07', swatchIdx: 1 },
			{ name: 'STRIKER', num: '09', swatchIdx: 2 },
			{ name: 'SQUAD', num: '23', swatchIdx: 3 }
		];

		function triggerPressAnimation() {
			if (!wrap) return;
			wrap.classList.remove('is-pressing');
			void wrap.offsetWidth;
			wrap.classList.add('is-pressing');
			window.setTimeout(function () {
				wrap.classList.remove('is-pressing');
			}, 700);
		}

		function updateCtaLink() {
			if (!cta) return;
			const waNumber = cta.getAttribute('data-wa-number');
			if (!waNumber) return;
			const currentName = nameEl.textContent || defName;
			const currentNum = numEl.textContent || defNum;
			const msg = 'Hi Cyberried Store, I want to enquire about Custom Team Jerseys (Min 5 pieces). Preview: ' + currentName + ' #' + currentNum + ' (' + activeColorName + ')';
			cta.href = 'https://wa.me/' + waNumber + '?text=' + encodeURIComponent(msg);
		}

		function applySwatch(btn) {
			if (!btn) return;
			studio.style.setProperty('--kit-main', btn.getAttribute('data-main') || '#075bd5');
			studio.style.setProperty('--kit-trim', btn.getAttribute('data-trim') || '#7dd3fc');
			studio.style.setProperty('--kit-ink', btn.getAttribute('data-ink') || '#ffffff');
			activeColorName = btn.getAttribute('data-color-name') || 'Custom';
			swatches.forEach(function (s) {
				const active = s === btn;
				s.classList.toggle('is-active', active);
				s.setAttribute('aria-pressed', active ? 'true' : 'false');
			});
			updateCtaLink();
		}

		function stopCycle() {
			if (cycleTimer) {
				window.clearInterval(cycleTimer);
				cycleTimer = null;
			}
		}

		swatches.forEach(function (btn) {
			btn.addEventListener('click', function () {
				userInteracted = true;
				stopCycle();
				applySwatch(btn);
				triggerPressAnimation();
			});
		});

		if (nameInput) {
			nameInput.addEventListener('focus', function () {
				userInteracted = true;
				stopCycle();
			});
			nameInput.addEventListener('input', function () {
				userInteracted = true;
				stopCycle();
				const cleaned = nameInput.value.toUpperCase().replace(/[^A-Z0-9 ]/g, '').slice(0, 12);
				nameEl.textContent = cleaned || defName;
				if (cleaned.length > 9) {
					nameEl.style.fontSize = '18px';
				} else {
					nameEl.style.fontSize = '23px';
				}
				updateCtaLink();
			});
		}

		if (numInput) {
			numInput.addEventListener('focus', function () {
				userInteracted = true;
				stopCycle();
			});
			numInput.addEventListener('input', function () {
				userInteracted = true;
				stopCycle();
				const cleaned = numInput.value.replace(/[^0-9]/g, '').slice(0, 2);
				numInput.value = cleaned;
				numEl.textContent = cleaned || defNum;
				updateCtaLink();
			});
		}

		if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			cycleTimer = window.setInterval(function () {
				if (userInteracted) {
					stopCycle();
					return;
				}
				presetIndex = (presetIndex + 1) % presets.length;
				const preset = presets[presetIndex];
				nameEl.textContent = preset.name;
				numEl.textContent = preset.num;
				if (nameInput) nameInput.value = preset.name;
				if (numInput) numInput.value = preset.num;
				if (swatches[preset.swatchIdx]) {
					applySwatch(swatches[preset.swatchIdx]);
				}
				triggerPressAnimation();
			}, 3400);
		}
	}

	function initScrollProgress(homeRoot) {
		if (!homeRoot || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

		const bar = document.createElement('div');
		bar.className = 'cr-scroll-progress';
		bar.setAttribute('aria-hidden', 'true');
		homeRoot.appendChild(bar);

		let ticking = false;
		function updateBar() {
			ticking = false;
			const doc = document.documentElement;
			const scrollTop = window.scrollY || doc.scrollTop || 0;
			const maxScroll = Math.max(1, doc.scrollHeight - window.innerHeight);
			const ratio = Math.min(1, Math.max(0, scrollTop / maxScroll));
			bar.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
		}

		window.addEventListener(
			'scroll',
			function () {
				if (!ticking) {
					ticking = true;
					window.requestAnimationFrame(updateBar);
				}
			},
			{ passive: true }
		);
		updateBar();
	}

	function initScrollReveals() {
		const homeRoot = document.getElementById('cr-home');
		if (!homeRoot) return;

		initScrollProgress(homeRoot);

		const sections = Array.from(document.querySelectorAll('.cr-reveal'));
		if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
			sections.forEach(function (el) {
				el.classList.add('is-visible');
			});
			return;
		}

		const targets = [];

		function registerGroup(nodes, animType, stepMs, maxModulo) {
			nodes.forEach(function (el, idx) {
				if (el.hasAttribute('data-cr-anim')) return;
				const slot = maxModulo ? idx % maxModulo : idx;
				el.setAttribute('data-cr-anim', animType);
				if (stepMs > 0) {
					el.style.setProperty('--cr-delay', slot * stepMs + 'ms');
				}
				targets.push(el);
			});
		}

		// Text & heading reveals across every section.
		registerGroup(
			Array.from(homeRoot.querySelectorAll('.cr-section__title, .cr-dotw__title, .cyb-cats h2, .cr-custom-kit__title')),
			'text-up',
			0,
			0
		);
		registerGroup(
			Array.from(homeRoot.querySelectorAll('.cr-section__subtitle, .cr-custom-kit__subtitle, .cr-google-summary')),
			'text-up',
			0,
			0
		);
		homeRoot.querySelectorAll('.cr-section__subtitle, .cr-custom-kit__subtitle, .cr-google-summary').forEach(function (el) {
			el.style.setProperty('--cr-delay', '90ms');
		});

		// Individual card / tile cascades.
		registerGroup(Array.from(homeRoot.querySelectorAll('.cr-trust__item')), 'card-pop', 85, 3);
		registerGroup(Array.from(homeRoot.querySelectorAll('.cr-dotw__stage')), 'stage-in', 0, 0);
		registerGroup(Array.from(homeRoot.querySelectorAll('.cr-dotw__meta')), 'text-up', 0, 0);
		registerGroup(Array.from(homeRoot.querySelectorAll('.cr-dotw__deal-box')), 'card-pop', 0, 0);
		homeRoot.querySelectorAll('.cr-dotw__meta').forEach(function (el) {
			el.style.setProperty('--cr-delay', '80ms');
		});
		homeRoot.querySelectorAll('.cr-dotw__deal-box').forEach(function (el) {
			el.style.setProperty('--cr-delay', '150ms');
		});

		homeRoot.querySelectorAll('.cyb-cats__group').forEach(function (group) {
			registerGroup(Array.from(group.querySelectorAll('.cyb-cats__item')), 'card-pop', 60, 4);
		});

		registerGroup(Array.from(homeRoot.querySelectorAll('.cr-min-meter')), 'text-up', 0, 0);
		registerGroup(Array.from(homeRoot.querySelectorAll('.cr-custom-feat')), 'card-pop', 75, 3);
		registerGroup(Array.from(homeRoot.querySelectorAll('.cr-custom-kit__studio')), 'stage-in', 0, 0);
		registerGroup(Array.from(homeRoot.querySelectorAll('.cr-kit-card')), 'card-pop', 65, 4);
		registerGroup(Array.from(homeRoot.querySelectorAll('.cr-ig-tile')), 'card-pop', 55, 6);

		// Horizontal tracks: tag cards and trigger the whole track once it enters vertically
		// so off-screen horizontal cards never get stuck hidden when swiping.
		const tracks = Array.from(homeRoot.querySelectorAll('[data-cr-track]'));
		tracks.forEach(function (track) {
			const cards = Array.from(track.children);
			cards.forEach(function (card, idx) {
				card.setAttribute('data-cr-anim', 'card-pop');
				card.style.setProperty('--cr-delay', idx < 4 ? idx * 80 + 'ms' : '0ms');
			});
		});

		homeRoot.classList.add('has-reveal-js');

		const pending = new Set();

		function revealItem(el) {
			if (el.hasAttribute('data-cr-track')) {
				Array.from(el.children).forEach(function (card) {
					card.classList.add('is-visible');
					card.addEventListener('transitionend', function () {
						card.style.removeProperty('--cr-delay');
					}, { once: true });
				});
			}
			el.classList.add('is-visible');
			el.addEventListener('transitionend', function () {
				el.style.removeProperty('--cr-delay');
			}, { once: true });
			pending.delete(el);
		}

		const observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting || entry.boundingClientRect.top < window.innerHeight * 0.96) {
						revealItem(entry.target);
						observer.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.04, rootMargin: '0px 0px -16px 0px' }
		);

		const allObserved = sections.concat(targets, tracks);
		allObserved.forEach(function (el) {
			const rect = el.getBoundingClientRect();
			if (rect.top < window.innerHeight * 0.96) {
				revealItem(el);
			} else {
				pending.add(el);
				observer.observe(el);
			}
		});

		let sweepTicking = false;
		function sweepPending() {
			sweepTicking = false;
			if (!pending.size) return;
			const cutoff = window.innerHeight * 0.96;
			pending.forEach(function (el) {
				if (el.getBoundingClientRect().top <= cutoff) {
					revealItem(el);
					observer.unobserve(el);
				}
			});
		}

		window.addEventListener(
			'scroll',
			function () {
				if (pending.size && !sweepTicking) {
					sweepTicking = true;
					window.requestAnimationFrame(sweepPending);
				}
			},
			{ passive: true }
		);
	}

	document.addEventListener('DOMContentLoaded', function () {
		initHeroSlider();
		initDealOfTheWeek();
		initCustomKitStudio();
		initTrackScrollers();
		initCouponCopy();
		initScrollReveals();
	});
})();
