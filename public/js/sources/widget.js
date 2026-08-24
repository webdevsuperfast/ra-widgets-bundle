import Swiper from 'swiper/bundle';

window.addEventListener('DOMContentLoaded', function () {
	// Image Carousel
	var carousels = document.querySelectorAll('.rawb-image-carousel');
	if (carousels.length > 0) {
		carousels.forEach(function (el) {
			var instance = el.dataset.instance;
			slideshowInstance(instance);
		});
	}

	// Testimonial
	var testimonials = document.querySelectorAll('.rawb-testimonial');
	if (testimonials.length > 0) {
		testimonials.forEach(function (el) {
			var instance = el.dataset.instance;
			testimonialInstance(instance);
		});
	}
});

function slideshowInstance(instance) {
	var obj = window['imagecarousel' + instance];

	var sid = obj.id,
		items = parseInt(obj.items),
		navigation = obj.navigation == 'true',
		pagination = obj.pagination == 'true',
		autoplay = obj.autoplay == 'true',
		duration = parseInt(obj.smartspeed),
		speed = parseInt(obj.autoplayspeed),
		lazyload = obj.lazyload == 'true',
		center = obj.center == 'true',
		slidesmobile = parseInt(obj.slidesmobile),
		slidestablet = parseInt(obj.slidestablet),
		loop = obj.loop == 'true',
		margin = parseInt(obj.margin);

	var config = {
		slidesPerView: items,
		spaceBetween: margin,
		speed: duration,
		loop: loop,
		centeredSlides: center,
		breakpoints: {
			0: { slidesPerView: slidesmobile },
			768: { slidesPerView: slidestablet },
			1024: { slidesPerView: items },
		},
	};

	if (navigation) {
		config.navigation = {
			nextEl: '#' + sid + ' .swiper-button-next',
			prevEl: '#' + sid + ' .swiper-button-prev',
		};
	}

	if (pagination) {
		config.pagination = {
			el: '#' + sid + ' .swiper-pagination',
			clickable: true,
		};
	}

	if (autoplay) {
		config.autoplay = {
			delay: speed,
			disableOnInteraction: false,
		};
	}

	if (lazyload) {
		config.lazy = {
			loadPrevNext: true,
		};
	}

	new Swiper('#' + sid, config);
}

function testimonialInstance(instance) {
	var obj = window['testimonial' + instance];

	var sid = obj.id,
		items = parseInt(obj.items),
		navigation = obj.navigation == 'true',
		pagination = obj.pagination == 'true',
		autoplay = obj.autoplay == 'true',
		duration = parseInt(obj.duration),
		speed = parseInt(obj.autoplayspeed),
		lazyload = obj.lazyload == 'true',
		center = obj.center == 'true',
		slidesmobile = parseInt(obj.slidesMobile),
		slidestablet = parseInt(obj.slidesTablet),
		loop = obj.loop == 'true',
		margin = parseInt(obj.margin);

	var config = {
		slidesPerView: items,
		spaceBetween: margin,
		speed: duration,
		loop: loop,
		centeredSlides: center,
		breakpoints: {
			0: { slidesPerView: slidesmobile },
			768: { slidesPerView: slidestablet },
			1024: { slidesPerView: items },
		},
	};

	if (navigation) {
		config.navigation = {
			nextEl: '#' + sid + ' .swiper-button-next',
			prevEl: '#' + sid + ' .swiper-button-prev',
		};
	}

	if (pagination) {
		config.pagination = {
			el: '#' + sid + ' .swiper-pagination',
			clickable: true,
		};
	}

	if (autoplay) {
		config.autoplay = {
			delay: speed,
			disableOnInteraction: false,
		};
	}

	if (lazyload) {
		config.lazy = {
			loadPrevNext: true,
		};
	}

	new Swiper('#' + sid, config);
}
