(function($){
    (function fn() {
        fn.now = +new Date;
        $(window).on('load', function() {
            if (+new Date - fn.now < 500) { 
                setTimeout(fn, 500);
            }
            // Image Carousel
            if( $('.rawb-image-carousel').length > 0 ) {
                $('.rawb-image-carousel').each(function(index){
                    var instance = $(this).data('instance');
                    slideshowInstance(instance);
                });

                function slideshowInstance(instance) {
                    var obj = window['imagecarousel' + instance];

                    var sid = obj.id,
                        items = parseInt(obj.items),
                        navigation = (obj.navigation == "true"),
                        pagination = (obj.pagination == "true"),
                        autoplay = (obj.autoplay == "true"),
                        speed = parseInt(obj.smartspeed),
                        lazyload = (obj.lazyload == "true"),
                        center = (obj.center == "true"),
                        slidesmobile = parseInt(obj.slidesmobile),
                        slidestablet = parseInt(obj.slidestablet),
                        loop = (obj.loop == "true"),
                        margin = parseInt(obj.margin);

                    var config = {
                        slidesPerView: items,
                        spaceBetween: margin,
                        speed: speed,
                        loop: loop,
                        centeredSlides: center,
                        breakpoints: {
                            0: {
                                slidesPerView: slidesmobile,
                            },
                            768: {
                                slidesPerView: slidestablet,
                            },
                            1024: {
                                slidesPerView: items,
                            }
                        }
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
            }

            // Testimonial
            if ($('.rawb-testimonial').length > 0) {
                $('.rawb-testimonial').each(function (index) {
                    var instance = $(this).data('instance');
                    testimonialInstance(instance);
                });

                function testimonialInstance(instance) {
                    var obj = window['testimonial' + instance];

                    var sid = obj.id,
                        items = parseInt(obj.items),
                        navigation = (obj.navigation == "true"),
                        pagination = (obj.pagination == "true"),
                        autoplay = (obj.autoplay == "true"),
                        speed = parseInt(obj.duration),
                        lazyload = (obj.lazyload == "true"),
                        center = (obj.center == "true"),
                        slidesmobile = parseInt(obj.slidesMobile),
                        slidestablet = parseInt(obj.slidesTablet),
                        loop = (obj.loop == "true"),
                        margin = parseInt(obj.margin);

                    var config = {
                        slidesPerView: items,
                        spaceBetween: margin,
                        speed: speed,
                        loop: loop,
                        centeredSlides: center,
                        breakpoints: {
                            0: {
                                slidesPerView: slidesmobile,
                            },
                            768: {
                                slidesPerView: slidestablet,
                            },
                            1024: {
                                slidesPerView: items,
                            }
                        }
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
            }         
        });
    })();
})(jQuery);
