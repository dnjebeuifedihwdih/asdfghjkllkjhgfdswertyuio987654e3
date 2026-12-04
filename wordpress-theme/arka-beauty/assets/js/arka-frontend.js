/* Arka Beauty Interactive Frontend Script */
(function ($) {
	'use strict';

	const cfg = window.ArkaConfig || {};

	// Slide-Over Cart Drawer
	function openDrawer() {
		$('#arka-cart-drawer').addClass('is-open').attr('aria-hidden', 'false');
		$('#arka-cart-drawer-backdrop').removeAttr('hidden');
	}
	function closeDrawer() {
		$('#arka-cart-drawer').removeClass('is-open').attr('aria-hidden', 'true');
		$('#arka-cart-drawer-backdrop').attr('hidden', true);
	}

	$(document).on('click', '.js-arka-open-cart', openDrawer);
	$(document).on('click', '.js-arka-close-cart, #arka-cart-drawer-backdrop', closeDrawer);
	$(document.body).on('added_to_cart', openDrawer);

	// Interactive Story Modal
	$(document).on('click', '.js-arka-open-story', function () {
		const $el = $(this);
		$('#arka-story-modal-title').text($el.data('story-title') || $el.data('title') || '');
		$('#arka-story-modal-sub').text($el.data('story-subtitle') || $el.data('caption') || '');
		$('#arka-story-modal-img').attr('src', $el.data('story-img') || $el.data('img') || '');
		$('#arka-story-modal').removeAttr('hidden').attr('aria-hidden', 'false');
	});
	$(document).on('click', '.js-arka-close-story', function () {
		$('#arka-story-modal').attr('hidden', true).attr('aria-hidden', 'true');
	});

	// Live Search Modal & AJAX Query
	let searchTimer = null;
	$(document).on('click', '.js-arka-open-search', function () {
		$('#arka-search-modal').removeAttr('hidden').attr('aria-hidden', 'false');
		setTimeout(() => $('#arka-live-search-input').trigger('focus'), 60);
	});
	$(document).on('click', '.js-arka-close-search', function () {
		$('#arka-search-modal').attr('hidden', true).attr('aria-hidden', 'true');
	});
	$(document).on('input', '#arka-live-search-input', function () {
		const q = $(this).val().trim();
		clearTimeout(searchTimer);
		if (q.length < 2) {
			$('#arka-live-search-results').html('<p class="arka-search-hint">حداقل ۲ حرف تایپ کنید...</p>');
			return;
		}
		searchTimer = setTimeout(function () {
			$.get(cfg.ajaxUrl, {
				action: 'arka_live_search',
				nonce: cfg.nonce,
				q: q,
			}).done(function (res) {
				const list = res && res.success && res.data ? res.data.items : [];
				if (!list.length) {
					$('#arka-live-search-results').html('<p class="arka-search-hint">محصولی یافت نشد.</p>');
					return;
				}
				const $results = $('#arka-live-search-results').empty();
				list.forEach(function (item) {
					const $link = $('<a class="arka-search-hit"></a>').attr('href', item.url || '#');
					const $img = $('<img alt="" />').attr('src', item.image || '');
					const $meta = $('<div></div>');
					$meta.append($('<strong></strong>').text(item.name || ''));
					$meta.append($('<small style="display:block;opacity:.7"></small>').text(item.price || ''));
					$link.append($img, $meta);
					$results.append($link);
				});
			});
		}, 240);
	});

	// Wishlist Toggle
	$(document).on('click', '.arka-wishlist-btn', function () {
		const $btn = $(this);
		const pid = $btn.data('product-id');
		if (!pid) return;
		$.post(cfg.ajaxUrl, {
			action: 'arka_toggle_wishlist',
			nonce: cfg.nonce,
			product_id: pid,
		}).done(function (res) {
			if (res && res.success) {
				$btn.toggleClass('is-wished', !!res.data.added);
			}
		});
	});

	// Product Card Swatch Selector
	$(document).on('click', '.js-arka-pick-swatch', function () {
		const $btn = $(this);
		$btn.addClass('scale-110 ring-2 ring-offset-1 ring-[#17120F]')
			.siblings('.js-arka-pick-swatch')
			.removeClass('scale-110 ring-2 ring-offset-1 ring-[#17120F] ring-[#111113] ring-[#0B1218]');
	});

	// Bundle 1-Click Add to Cart
	$(document).on('click', '.js-arka-add-bundle', function () {
		const raw = String($(this).data('product-ids') || '');
		const ids = raw.split(',').map((s) => parseInt(s, 10)).filter((n) => n > 0);
		if (!ids.length) {
			window.location.href = cfg.shopUrl || '/';
			return;
		}
		const $btn = $(this).prop('disabled', true);
		$.post(cfg.ajaxUrl, {
			action: 'arka_add_bundle',
			nonce: cfg.nonce,
			product_ids: ids,
		}).done(function (res) {
			$btn.prop('disabled', false);
			if (res && res.success) {
				$('.arka-cart-count-badge, .arka-cart-count-badge-inline').text(res.data.cartCount);
				$(document.body).trigger('wc_fragment_refresh');
				openDrawer();
			}
		});
	});

	// Contact Us AJAX Form
	$(document).on('submit', '.js-arka-contact-form', function (e) {
		e.preventDefault();
		const $form = $(this);
		const $msg = $form.find('.arka-contact-feedback');
		$msg.text('در حال ارسال...');
		$.post(cfg.ajaxUrl, {
			action: 'arka_submit_contact',
			nonce: cfg.nonce,
			demo: $form.data('demo') || cfg.activeDemo,
			name: $form.find('[name="name"]').val(),
			phone: $form.find('[name="phone"]').val(),
			email: $form.find('[name="email"]').val(),
			message: $form.find('[name="message"]').val(),
		}).done(function (res) {
			$msg.text(res && res.data ? res.data.message : 'ثبت شد.');
			if (res && res.success) {
				$form[0].reset();
			}
		});
	});

	// Newsletter Demo Confirmation
	$(document).on('submit', '.js-arka-newsletter', function (e) {
		e.preventDefault();
		const $btn = $(this).find('button[type="submit"]');
		$btn.text('ثبت شد ✓');
		this.reset();
	});

	// Demo 1 Modern Hero Interactive Shade Switcher (supports nested two-column Hero sections too!)
	$(document).on('click', '.js-arka-mod-mood', function () {
		const $btn = $(this);
		const mood = $btn.data('mood');
		if (!mood) return;
		const $scope = $btn.closest('.js-arka-hero-scope').length
			? $btn.closest('.js-arka-hero-scope')
			: $btn.closest('.e-con-boxed, .e-con-full, section, main');

		$btn.addClass('bg-[#17120F] text-white border-[#17120F] shadow-md')
			.removeClass('bg-white/90 text-[#17120F] border-black/10')
			.siblings('.js-arka-mod-mood')
			.removeClass('bg-[#17120F] text-white border-[#17120F] shadow-md')
			.addClass('bg-white/90 text-[#17120F] border-black/10');

		if (mood.surface) {
			$scope.css('background-color', mood.surface);
		}
		$scope.find('.js-mod-hero-accent').css('color', mood.accent || '#B81D4B');
		$scope.find('.js-mod-hero-latin').text(mood.latin || '');
		$scope.find('.js-mod-hero-title').text(mood.title || '');
		$scope.find('.js-mod-hero-desc').text(mood.desc || '');
		$scope.find('.js-mod-hero-cta').css('background-color', mood.hex || '#D92E5F');
		$scope.find('.js-mod-hero-cta-txt').text(mood.cta || '');
		$scope.find('.js-mod-hero-img1').attr('src', mood.img1 || '');
		$scope.find('.js-mod-hero-img2, .js-mod-hero-spot-img').attr('src', mood.img2 || '');
		$scope.find('.js-mod-hero-spot-mood').text(mood.name || '').css('color', mood.accent || '#B81D4B');
		$scope.find('.js-mod-hero-spot-title').text(mood.prod || '');
		$scope.find('.js-mod-hero-spot-price').text(mood.price || '');
	});

	// Demo 1 Modern Routine Explorer (Morning/Night + Step Preview Updater)
	$(document).on('click', '.js-arka-routine-tab', function () {
		const $btn = $(this);
		const mode = $btn.data('mode');
		const $root = $btn.closest('.js-arka-routine-root');
		$btn.addClass('bg-[#17120F] text-white').removeClass('text-[#17120F]/70')
			.siblings().removeClass('bg-[#17120F] text-white').addClass('text-[#17120F]/70');
		$root.find('.js-routine-heading').text($btn.data('heading') || '');
		$root.find('.arka-routine-panel').attr('hidden', true);
		const $panel = $root.find('.arka-routine-panel[data-panel="' + mode + '"]').removeAttr('hidden');
		$panel.find('.js-arka-routine-step').first().trigger('click');
	});
	$(document).on('click', '.js-arka-routine-step', function () {
		const $st = $(this);
		const $root = $st.closest('.js-arka-routine-root');
		$st.addClass('bg-white border-[#17120F] shadow-md').removeClass('bg-white/60 border-black/[0.06]')
			.siblings('.js-arka-routine-step').removeClass('bg-white border-[#17120F] shadow-md').addClass('bg-white/60 border-black/[0.06]');
		$root.find('.js-routine-preview').css('background-color', $st.data('bg') || '#EEF6F5');
		$root.find('.js-routine-p-img').attr('src', $st.data('img') || '');
		$root.find('.js-routine-p-kicker').text($st.data('kicker') || '');
		$root.find('.js-routine-p-name').text($st.data('name') || '');
		$root.find('.js-routine-p-desc').text($st.data('desc') || '');
		$root.find('.js-routine-p-ing').text('ترکیبات کلیدی: ' + ($st.data('ing') || ''));
		$root.find('.js-routine-p-price').text($st.data('price') || '');
	});

	// Demo 1 Polaroid UGC Author Switcher
	$(document).on('click', '.js-arka-ugc-tab', function () {
		const $btn = $(this);
		const ugc = $btn.data('ugc');
		if (!ugc) return;
		const $sec = $btn.closest('.js-arka-ugc-scope, section, .e-con');
		$btn.addClass('bg-[#17120F] text-white border-[#17120F]').removeClass('bg-white border-black/10')
			.siblings('.js-arka-ugc-tab').removeClass('bg-[#17120F] text-white border-[#17120F]').addClass('bg-white border-black/10');
		$sec.find('.js-ugc-spot-img').attr('src', ugc.img || '');
		$sec.find('.js-ugc-spot-handle').text(ugc.handle || '');
		$sec.find('.js-ugc-spot-full').text(ugc.full || '');
		$sec.find('.js-ugc-spot-caption').text(ugc.caption || '');
		$sec.find('.js-ugc-spot-shade').text('خرید ترکیب: ' + (ugc.shade || ''));
	});

	// Demo 2 Classic Interactive 3-Slide Hero Carousel + Shelf Arrows
	function renderClassicSlide($slider, idx) {
		const slides = $slider.data('slides') || [];
		if (!slides.length) return;
		const safeIdx = ((idx % slides.length) + slides.length) % slides.length;
		const s = slides[safeIdx];
		$slider.data('current-idx', safeIdx).css('background', s.bg || '');
		$slider.find('.js-cls-slide-bg, .js-cls-slide-photo').attr('src', s.img || '');
		$slider.find('.js-cls-slide-copy').css('color', s.color || '#1F1A17');
		$slider.find('.js-cls-slide-en').text(s.en || '');
		$slider.find('.js-cls-slide-suben').text(s.subEn || '');
		$slider.find('.js-cls-slide-title').text(s.title || '');
		$slider.find('.js-cls-slide-desc').text(s.desc || '');
		$slider.find('.js-cls-dot').each(function (i) {
			$(this).toggleClass('w-6 bg-[#111113]', i === safeIdx).toggleClass('w-2 bg-[#111113]/25', i !== safeIdx);
		});
	}
	$(document).on('click', '.js-cls-prev', function () {
		const $slider = $(this).closest('.js-arka-cls-slider');
		renderClassicSlide($slider, ($slider.data('current-idx') || 0) - 1);
	});
	$(document).on('click', '.js-cls-next', function () {
		const $slider = $(this).closest('.js-arka-cls-slider');
		renderClassicSlide($slider, ($slider.data('current-idx') || 0) + 1);
	});
	$(document).on('click', '.js-cls-dot', function () {
		const $slider = $(this).closest('.js-arka-cls-slider');
		renderClassicSlide($slider, parseInt($(this).data('index'), 10) || 0);
	});
	setInterval(function () {
		$('.js-arka-cls-slider').each(function () {
			const $slider = $(this);
			renderClassicSlide($slider, ($slider.data('current-idx') || 0) + 1);
		});
	}, 6000);

	$(document).on('click', '.js-arka-rail-scroll', function () {
		const dir = $(this).data('dir');
		const $track = $(this).closest('section, .e-con').find('.js-arka-rail-track');
		if ($track.length && $track[0].scrollBy) {
			$track[0].scrollBy({ left: dir === 'next' ? -300 : 300, behavior: 'smooth' });
		}
	});

	// Demo 3 Liquid Glass Trendy Story Rail Pointer Prism Sheen (No Preview Pane)
	$(document).on('pointermove', '.js-gls-story-stage', function (e) {
		const rect = this.getBoundingClientRect();
		const x = Math.round(((e.clientX - rect.left) / rect.width) * 100);
		const y = Math.round(((e.clientY - rect.top) / rect.height) * 100);
		$(this).find('.js-gls-story-aura').css('background', `radial-gradient(520px circle at ${x}% ${y}%, rgba(255,255,255,0.9), rgba(140,224,220,0.22) 40%, transparent 72%)`);
	});

	// Demo 3 Liquid Glass Mood Switcher + Refraction Slider + Pointer Spotlight (works inside nested Flexbox containers too)
	$(document).on('click', '.js-arka-gls-mood', function () {
		const $btn = $(this);
		const $stage = $btn.closest('.js-arka-glass-stage');
		const scene = $btn.data('scene') || '';
		$btn.addClass('bg-white text-[#0B1218] border-white').removeClass('bg-white/10 text-white border-white/25')
			.siblings('.js-arka-gls-mood').removeClass('bg-white text-[#0B1218] border-white').addClass('bg-white/10 text-white border-white/25');
		if ($stage.find('.js-gls-hero-bg').length) {
			$stage.find('.js-gls-hero-bg').attr('src', scene);
		} else if (scene && $stage.length) {
			$stage.css({
				'background-image': 'linear-gradient(90deg, rgba(11,18,24,0.45) 0%, rgba(11,18,24,0.84) 100%), url("' + scene + '")',
				'background-size': 'cover',
				'background-position': 'center',
			});
		}
		$stage.find('.js-gls-mood-label').text($btn.data('label') || '').css('color', $btn.data('accent') || '#2D9A95');
	});
	$(document).on('pointermove', '.js-arka-glass-stage', function (e) {
		const rect = this.getBoundingClientRect();
		const x = Math.round(((e.clientX - rect.left) / rect.width) * 100);
		const y = Math.round(((e.clientY - rect.top) / rect.height) * 100);
		$(this).find('.js-gls-spot-glow').css('background', `radial-gradient(280px circle at ${x}% ${y}%, rgba(255,255,255,0.62), transparent 70%)`);
	});
	$(document).on('input', '.js-arka-blur-range', function () {
		const val = parseInt($(this).val(), 10) || 85;
		const px = Math.round((val / 100) * 24);
		$(this).closest('.js-arka-glass-capsule').css('backdrop-filter', `blur(${px}px) saturate(165%)`);
	});

	// Skin-Type Review Filter (Demo 3 Liquid Glass)
	$(document).on('click', '.js-arka-rev-filter', function () {
		const $btn = $(this);
		const target = $btn.data('skin');
		$btn.addClass('is-active bg-[#0B1218] text-white border-[#0B1218]').removeClass('bg-white border-black/10')
			.siblings().removeClass('is-active bg-[#0B1218] text-white border-[#0B1218]').addClass('bg-white border-black/10');
		$btn.closest('section, .e-con').find('.arka-gls-rev-card').each(function () {
			const type = $(this).data('skin-type');
			$(this).toggle(target === 'all' || type === target);
		});
	});

	// Product Shelf Category Group Filter
	$(document).on('click', '.js-arka-shelf-filter', function () {
		const $btn = $(this);
		const targetSel = $btn.data('target');
		const group = $btn.data('group');
		$btn.addClass('is-active bg-[#17120F] text-white border-[#17120F]').removeClass('bg-white border-black/10 text-[#17120F]/80')
			.siblings().removeClass('is-active bg-[#17120F] text-white border-[#17120F]').addClass('bg-white border-black/10');
		const $scope = targetSel ? $(targetSel) : $btn.closest('section, .e-con');
		$scope.find('.arka-shelf-slot').each(function () {
			const g = $(this).data('cat-group');
			$(this).toggle(group === 'all' || g === group);
		});
	});

	// Routine Tabs & Shade Quiz Picker & Single Shade Chips (Common Pages)
	$(document).on('click', '.js-arka-quiz-pick', function () {
		$(this).addClass('is-active').siblings().removeClass('is-active');
		$('#arka-quiz-output').text($(this).data('rec') || '');
	});
	$(document).on('click', '.js-arka-pick-shade', function () {
		$(this).addClass('is-active').siblings().removeClass('is-active');
	});
})(jQuery);
