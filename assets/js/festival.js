/**
 * Cyberried Store • Lightweight Festival Particle Engine
 * Renders GPU-only CSS particles based on the Customizer's selected festival.
 */
(function () {
	'use strict';

	function initFestivalLayer() {
		const cfg = window.cyberriedFestival || {};
		const theme = cfg.theme || 'none';
		if (!theme || 'none' === theme) return;
		if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

		const presets = {
			new_year: { shape: 'confetti', dir: 'fall', colors: ['#fbbf24', '#38bdf8', '#f472b6', '#ffffff'], min: 7, max: 11 },
			christmas: { shape: 'snow', dir: 'fall', colors: ['#ffffff', '#e0f2fe'], min: 6, max: 11 },
			diwali: { shape: 'spark', dir: 'rise', colors: ['#fbbf24', '#f97316', '#fde047', '#fb7185'], min: 5, max: 9 },
			onam: { shape: 'petal', dir: 'fall', colors: ['#fbbf24', '#f59e0b', '#f97316', '#fef08a'], min: 8, max: 13 },
			holi: { shape: 'confetti', dir: 'fall', colors: ['#ec4899', '#0ea5e9', '#a855f7', '#22c55e', '#facc15'], min: 7, max: 11 },
			eid: { shape: 'star', dir: 'fall', colors: ['#fbbf24', '#34d399', '#fde68a'], min: 8, max: 13 },
			india_flag: { shape: 'confetti', dir: 'fall', colors: ['#f97316', '#ffffff', '#16a34a'], min: 7, max: 11 },
			matchday: { shape: 'confetti', dir: 'fall', colors: ['#075bd5', '#38bdf8', '#ffffff', '#fbbf24'], min: 7, max: 11 }
		};

		const preset = presets[theme];
		if (!preset) return;

		const isMobile = window.innerWidth <= 820;
		const baseCount = cfg.intensity === 'medium' ? (isMobile ? 22 : 34) : (isMobile ? 14 : 22);

		const layer = document.createElement('div');
		layer.className = 'cr-fest-layer' + (preset.dir === 'rise' ? ' cr-fest-layer--rise' : '');
		layer.setAttribute('aria-hidden', 'true');

		const frag = document.createDocumentFragment();
		for (let i = 0; i < baseCount; i++) {
			const p = document.createElement('span');
			p.className = 'cr-fest-particle cr-fest-particle--' + preset.shape;
			const size = (preset.min + Math.random() * (preset.max - preset.min)).toFixed(1);
			const x = (Math.random() * 98).toFixed(2);
			const dur = (6.5 + Math.random() * 5.5).toFixed(2);
			const delay = (Math.random() * -10).toFixed(2);
			const drift = ((Math.random() - 0.5) * 80).toFixed(0);
			const rot = (140 + Math.random() * 280).toFixed(0);
			const opacity = (0.55 + Math.random() * 0.35).toFixed(2);
			const color = preset.colors[i % preset.colors.length];

			p.style.setProperty('--p-size', size + 'px');
			p.style.setProperty('--p-x', x + '%');
			p.style.setProperty('--p-dur', dur + 's');
			p.style.setProperty('--p-delay', delay + 's');
			p.style.setProperty('--p-drift', drift + 'px');
			p.style.setProperty('--p-rot', rot + 'deg');
			p.style.setProperty('--p-opacity', opacity);
			p.style.setProperty('--p-color', color);
			frag.appendChild(p);
		}

		layer.appendChild(frag);
		document.body.appendChild(layer);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initFestivalLayer);
	} else {
		initFestivalLayer();
	}
})();
