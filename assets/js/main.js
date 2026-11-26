/**
 * Damar Birawa V2 — Frontend interactions
 */
/* global document, window, IntersectionObserver */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {

		/* ---------- Mobile menu ---------- */
		var burger = document.querySelector('.dbv2-burger');
		var mobileMenu = document.getElementById('dbv2-mobile-menu');
		if (burger && mobileMenu) {
			burger.addEventListener('click', function () {
				var open = mobileMenu.classList.toggle('is-open');
				burger.classList.toggle('is-open', open);
				burger.setAttribute('aria-expanded', open ? 'true' : 'false');
			});

			/* Sub-menu toggle di mobile */
			mobileMenu.querySelectorAll('.dbv2-menu li.menu-item-has-children > a').forEach(function (a) {
				a.addEventListener('click', function (e) {
					var sub = a.nextElementSibling;
					if (sub && sub.tagName === 'UL' && window.innerWidth <= 980) {
						e.preventDefault();
						sub.style.display = sub.style.display === 'block' ? 'none' : 'block';
					}
				});
			});
		}

		/* ---------- Header shadow saat scroll ---------- */
		var header = document.querySelector('.dbv2-header');
		if (header) {
			var onScroll = function () {
				header.classList.toggle('is-scrolled', window.scrollY > 10);
			};
			window.addEventListener('scroll', onScroll, { passive: true });
			onScroll();
		}

		/* ---------- Video hero: pause bila user mengurangi animasi ---------- */
		var heroVideo = document.querySelector('.dbv2-hero-bg-video');
		if (heroVideo && window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			heroVideo.pause();
		}

		/* ---------- Rotator kata hero ---------- */
		document.querySelectorAll('.dbv2-rotator').forEach(function (rotator) {
			var items = Array.prototype.slice.call(rotator.children);
			if (items.length < 2) {
				if (items[0]) {
					items[0].classList.add('is-active');
				}
				return;
			}
			var index = 0;
			items[0].classList.add('is-active');
			var interval = parseInt(rotator.dataset.interval, 10) || 2600;
			setInterval(function () {
				items[index].classList.remove('is-active');
				index = (index + 1) % items.length;
				items[index].classList.add('is-active');
			}, interval);
		});

		/* ---------- Tabs layanan ---------- */
		var tabs = document.querySelectorAll('.dbv2-tab');
		tabs.forEach(function (tab) {
			tab.addEventListener('click', function () {
				var target = tab.dataset.tab;
				var wrap = tab.closest('.dbv2-services');
				if (!wrap) {
					return;
				}
				wrap.querySelectorAll('.dbv2-tab').forEach(function (t) {
					t.classList.toggle('is-active', t === tab);
					t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
				});
				wrap.querySelectorAll('.dbv2-tab-panel').forEach(function (panel) {
					var active = panel.id === target;
					panel.classList.toggle('is-active', active);
					panel.hidden = !active;
				});
			});
		});

		/* ---------- Accordion FAQ ---------- */
		document.querySelectorAll('.dbv2-acc-head').forEach(function (head) {
			head.addEventListener('click', function () {
				var item = head.closest('.dbv2-acc-item');
				var isOpen = item.classList.contains('is-open');
				var body = item.querySelector('.dbv2-acc-body');

				/* Tutup item lain dalam accordion yang sama */
				var acc = item.closest('.dbv2-accordion');
				acc.querySelectorAll('.dbv2-acc-item.is-open').forEach(function (other) {
					if (other !== item) {
						other.classList.remove('is-open');
						other.querySelector('.dbv2-acc-body').style.display = 'none';
						other.querySelector('.dbv2-acc-head').setAttribute('aria-expanded', 'false');
					}
				});

				item.classList.toggle('is-open', !isOpen);
				body.style.display = isOpen ? 'none' : 'block';
				head.setAttribute('aria-expanded', String(!isOpen));
			});
		});

		/* Buka item pertama FAQ */
		document.querySelectorAll('.dbv2-accordion .dbv2-acc-item.is-open .dbv2-acc-body').forEach(function (body) {
			body.style.display = 'block';
		});

		/* ---------- Reveal on scroll ---------- */
		var revealTargets = document.querySelectorAll(
			'.dbv2-service-card, .dbv2-step, .dbv2-card-post, .dbv2-location, .dbv2-about-point, .dbv2-acc-item, .dbv2-section-head, .dbv2-quote-info > *, .dbv2-cta-box'
		);
		revealTargets.forEach(function (el) {
			el.classList.add('dbv2-reveal');
		});

		/* stagger: anak grid muncul berurutan (kartu tidak muncul bersamaan) */
		document.querySelectorAll('.dbv2-grid, .dbv2-steps-grid, .dbv2-about-points, .dbv2-quote-info').forEach(function (group) {
			Array.prototype.forEach.call(group.children, function (child, i) {
				var delay = Math.min(i * 90, 450);
				child.style.transitionDelay = delay + 'ms';
			});
		});

		if ('IntersectionObserver' in window) {
			var observer = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						var el = entry.target;
						el.classList.add('is-visible');
						observer.unobserve(el);
						/* hapus delay supaya hover/effect lain tidak ikut tertunda */
						window.setTimeout(function () {
							el.style.transitionDelay = '';
						}, 1200);
					}
				});
			}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
			revealTargets.forEach(function (el) {
				observer.observe(el);
			});
		} else {
			revealTargets.forEach(function (el) {
				el.classList.add('is-visible');
			});
		}

		/* ---------- Parallax antar section saat scroll ----------
		   Elemen bergerak dengan kecepatan berbeda → efek kedalaman.
		   - Atribut manual: data-parallax="0.15" & data-parallax-max="60"
		   - Otomatis untuk elemen kunci homepage (hero, about, dst.)
		   Dimatikan bila user memilih reduce motion. ---------- */
		var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

		var parallaxItems = [];

		var collectParallax = function () {
			parallaxItems = [];

			/* Target otomatis theme */
			var auto = [
				{ sel: '.dbv2-hero-bg-photo', speed: -0.16 },
				{ sel: '.dbv2-hero-media', speed: 0.10, max: 56 },
				{ sel: '.dbv2-hero-chip-1', speed: 0.22, max: 44 },
				{ sel: '.dbv2-hero-chip-2', speed: -0.20, max: 44 },
				{ sel: '.dbv2-about-media', speed: 0.09, max: 56 },
				{ sel: '.dbv2-about-experience', speed: -0.14, max: 40 }
			];
			auto.forEach(function (cfg) {
				document.querySelectorAll(cfg.sel).forEach(function (el) {
					parallaxItems.push({ el: el, speed: cfg.speed, max: cfg.max || 0 });
				});
			});

			/* Target manual via atribut */
			document.querySelectorAll('[data-parallax]').forEach(function (el) {
				parallaxItems.push({
					el: el,
					speed: parseFloat(el.getAttribute('data-parallax')) || 0,
					max: parseFloat(el.getAttribute('data-parallax-max')) || 0
				});
			});

			parallaxItems.forEach(function (it) {
				it.el.classList.add('dbv2-parallax');
			});
		};

		var measureParallax = function () {
			parallaxItems.forEach(function (it) {
				it.el.style.transform = ''; /* reset agar ukur posisi natural */
			});
			parallaxItems.forEach(function (it) {
				var rect = it.el.getBoundingClientRect();
				if (!rect.width && !rect.height && !it.el.getClientRects().length) {
					it.top = undefined; /* elemen display:none (mis. chip di HP) */
					return;
				}
				it.top = rect.top + window.scrollY;
				it.height = rect.height;
			});
		};

		var updateParallax = function () {
			var vh = window.innerHeight;
			var viewportCenter = window.scrollY + vh / 2;
			var mobile = window.innerWidth <= 760;
			parallaxItems.forEach(function (it) {
				if (it.top === undefined) { return; }
				var center = it.top + it.height / 2;
				var offset = (center - viewportCenter) * it.speed * (mobile ? 0.6 : 1);
				if (it.max && Math.abs(offset) > it.max) {
					offset = offset < 0 ? -it.max : it.max;
				}
				it.el.style.transform = 'translate3d(0,' + offset.toFixed(1) + 'px,0)';
			});
		};

		if (!reduceMotion) {
			collectParallax();
			if (parallaxItems.length) {
				document.body.classList.add('dbv2-parallax-on');

			var ticking = false;
			var onScrollParallax = function () {
				if (!ticking) {
					ticking = true;
					window.requestAnimationFrame(function () {
						ticking = false;
						updateParallax();
					});
				}
				};

				var resizeTimer;
				var onResizeParallax = function () {
					window.clearTimeout(resizeTimer);
					resizeTimer = window.setTimeout(function () {
						measureParallax();
						updateParallax();
					}, 180);
				};

				measureParallax();
				updateParallax();
			window.addEventListener('scroll', onScrollParallax, { passive: true });
			window.addEventListener('resize', onResizeParallax, { passive: true });
				window.addEventListener('orientationchange', onResizeParallax);
				/* Ukur ulang setelah font/gambar termuat (layout bisa bergeser) */
				window.addEventListener('load', function () {
					measureParallax();
					updateParallax();
				});
				window.setTimeout(function () {
					measureParallax();
					updateParallax();
				}, 1200);
			}
		}

		/* ---------- Smooth scroll untuk anchor di halaman sama ---------- */
		document.querySelectorAll('a[href*="#"]').forEach(function (link) {
			link.addEventListener('click', function (e) {
				var href = link.getAttribute('href');
				var hashIndex = href.indexOf('#');
				if (hashIndex === -1) {
					return;
				}
				var path = href.slice(0, hashIndex);
				var samePage = path === '' || path === window.location.pathname || href.indexOf(window.location.origin + window.location.pathname) === 0;
				var id = href.slice(hashIndex + 1);
				if (!samePage || !id) {
					return;
				}
				var target = document.getElementById(id);
				if (!target) {
					return;
				}
				e.preventDefault();
				var headerH = header ? header.offsetHeight : 0;
				var top = target.getBoundingClientRect().top + window.scrollY - headerH - 12;
				window.scrollTo({ top: top, behavior: 'smooth' });
				/* Tutup mobile menu bila terbuka */
				if (mobileMenu && mobileMenu.classList.contains('is-open') && burger) {
					mobileMenu.classList.remove('is-open');
					burger.classList.remove('is-open');
					burger.setAttribute('aria-expanded', 'false');
				}
			});
		});
	});
})();
