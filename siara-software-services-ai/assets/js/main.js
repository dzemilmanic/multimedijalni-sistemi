(function () {
	'use strict';
	document.documentElement.classList.add('js');

	var header = document.getElementById('site-header');
	var toggle = document.getElementById('nav-toggle');
	var nav = document.getElementById('main-nav');

	/* 1. Sticky header: dodaj klasu kad se skrola */
	function onScroll() {
		if (!header) return;
		header.classList.toggle('is-scrolled', window.scrollY > 10);
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	/* 2. Mobilni meni */
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', String(!open));
			nav.classList.toggle('is-open', !open);
		});
		nav.addEventListener('click', function (e) {
			if (e.target.tagName === 'A') {
				toggle.setAttribute('aria-expanded', 'false');
				nav.classList.remove('is-open');
			}
		});
	}

	/* 3. Reveal pri skrolovanju */
	var reveals = document.querySelectorAll('.reveal');
	if ('IntersectionObserver' in window) {
		var ro = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting) {
					en.target.classList.add('is-visible');
					ro.unobserve(en.target);
				}
			});
		}, { threshold: 0.12 });
		reveals.forEach(function (el) { ro.observe(el); });
	} else {
		reveals.forEach(function (el) { el.classList.add('is-visible'); });
	}

	/* 4. Animirani brojači */
	function animateCounter(el) {
		var target = parseInt(el.getAttribute('data-target'), 10) || 0;
		var duration = 1800;
		var start = null;
		function step(ts) {
			if (!start) start = ts;
			var p = Math.min((ts - start) / duration, 1);
			var eased = 1 - Math.pow(1 - p, 3);
			el.textContent = Math.floor(eased * target);
			if (p < 1) requestAnimationFrame(step);
			else el.textContent = target;
		}
		requestAnimationFrame(step);
	}
	var counters = document.querySelectorAll('.counter');
	if ('IntersectionObserver' in window) {
		var co = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting) {
					animateCounter(en.target);
					co.unobserve(en.target);
				}
			});
		}, { threshold: 0.5 });
		counters.forEach(function (c) { co.observe(c); });
	} else {
		counters.forEach(function (c) { c.textContent = c.getAttribute('data-target'); });
	}

	/* 5. Video modal ("Watch Intro") */
	var modal = document.getElementById('video-modal');
	var frame = document.getElementById('video-frame');
	var lastFocus = null;

	function openModal(src) {
		if (!modal || !frame) return;
		lastFocus = document.activeElement;
		frame.innerHTML = '<iframe src="' + src + '" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>';
		modal.hidden = false;
		document.body.style.overflow = 'hidden';
		var close = modal.querySelector('.video-modal__close');
		if (close) close.focus();
	}
	function closeModal() {
		if (!modal || !frame) return;
		modal.hidden = true;
		frame.innerHTML = ''; // zaustavi video
		document.body.style.overflow = '';
		if (lastFocus) lastFocus.focus();
	}
	document.querySelectorAll('[data-video]').forEach(function (btn) {
		btn.addEventListener('click', function () { openModal(btn.getAttribute('data-video')); });
	});
	document.querySelectorAll('[data-close-modal]').forEach(function (el) {
		el.addEventListener('click', closeModal);
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && modal && !modal.hidden) closeModal();
	});
})();
