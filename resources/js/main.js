import Swiper from 'swiper';
import {Navigation, Pagination, Controller, EffectFade, Autoplay} from 'swiper/modules';

Swiper.use([Navigation, Pagination, Controller, EffectFade, Autoplay]);

import 'jquery-ui';
import "jquery-ui/ui/widgets/mouse";
import "jquery-ui/ui/widgets/slider";
import 'jquery-ui-touch-punch';

import "jquery-ui/themes/base/all.css";

import '@fancyapps/fancybox';
import '@fancyapps/fancybox/dist/jquery.fancybox.css';


//открытие мобильного меню
document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector('.header');
    if (!header) return;

    const burgerButton = header.querySelector('.header__burger');
    const mobileMenu = header.querySelector('.header__mobile');

    if (!burgerButton || !mobileMenu) return;

    const menuLinks = mobileMenu.querySelectorAll('a');

    const disableScroll = () => {
        document.body.style.overflow = 'hidden';
    };

    const enableScroll = () => {
        document.body.style.overflow = '';
    };

    const toggleMenu = () => {
        mobileMenu.classList.toggle('active');
        burgerButton.classList.toggle('active');

        if (mobileMenu.classList.contains('active')) {
            disableScroll();
        } else {
            enableScroll();
        }
    };

    const closeMenu = () => {
        mobileMenu.classList.remove('active');
        burgerButton.classList.remove('active');
        enableScroll();
    };

    burgerButton.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleMenu();
    });

    menuLinks.forEach(link => {
        link.addEventListener('click', () => {
            closeMenu();
        });
    });

    document.addEventListener('click', (e) => {
        const clickedInsideMenu = mobileMenu.contains(e.target);
        const clickedOnBurger = burgerButton.contains(e.target);

        if (!clickedInsideMenu && !clickedOnBurger) {
            closeMenu();
        }
    });
});


//Слайдер баннер
document.addEventListener('DOMContentLoaded', () => {
    const bannerSliderEl = document.querySelector('.banner__slider');
    const bannerSlides = bannerSliderEl?.querySelectorAll('.swiper-slide') || [];

    if (bannerSliderEl && bannerSlides.length) {
        const loopBanner = bannerSlides.length >= 4;

        new Swiper('.banner__slider', {
            slidesPerView: 1,
            loop: loopBanner,
            watchOverflow: true,
            spaceBetween: 2,

            navigation: {
                nextEl: '.banner__slider-control .next',
                prevEl: '.banner__slider-control .prev',
            },


        });
    }
});

//Слайдер мастеров
document.addEventListener('DOMContentLoaded', () => {
    const specialistsSliderEl = document.querySelector('.specialists__slider');
    const specialistsSlides = specialistsSliderEl?.querySelectorAll('.swiper-slide') || [];

    if (specialistsSliderEl && specialistsSlides.length) {
        const loopSpecialists = specialistsSlides.length >= 4;

        new Swiper('.specialists__slider', {
            slidesPerView: 1,
            loop: loopSpecialists,
            watchOverflow: true,
            spaceBetween: 20,
            navigation: {
                nextEl: '.slider__next',
                prevEl: '.slider__prev',
            },
            breakpoints: {
                1400: {
                    slidesPerView: 2
                }
            }

        });
    }
});

//Слайдер внутри карточки мастера
document.addEventListener('DOMContentLoaded', () => {
    const portfolioSliderEl = document.querySelector('.info__slider .slider');
    const portfolioSlides = portfolioSliderEl?.querySelectorAll('.swiper-slide') || [];

    if (portfolioSliderEl && portfolioSlides.length) {
        const loopPortfolio = portfolioSlides.length >= 4;

        new Swiper('.info__slider .slider', {
            slidesPerView: 3.2,
            loop: loopPortfolio,
            watchOverflow: true,
            spaceBetween: 8,
            nested: true,
            touchStartPreventDefault: false,

        });
    }
});

//Табуляция
document.addEventListener('DOMContentLoaded', () => {
    const services = document.querySelector('.services');
    if (!services) return;

    const mainTabs = [...services.querySelectorAll('.tab__main')];
    const subGroups = [...services.querySelectorAll('.tabs__sub')];
    const contentTabs = [...services.querySelectorAll('.content__tab')];
    const singleContents = [...services.querySelectorAll('.content-single')];

    const hideAllSingleContents = () => {
        singleContents.forEach(c => {
            c.style.display = "none";
            c.classList.remove('active');
        });
    };

    const showSingleContent = (categoryId) => {
        const block = services.querySelector(`.content-single[data-category="${categoryId}"]`);
        if (block) {
            block.style.display = "flex";
            block.classList.add('active');

            const table = block.querySelector('.table');
            if (table) table.style.height = 'auto';
        }
    };

    const hideAllSubGroups = () => {
        subGroups.forEach(g => {
            g.style.display = "none";
            g.classList.remove('active');
        });
    };

    const showSubGroup = (categoryId) => {
        const group = services.querySelector(`.tabs__sub[data-category="${categoryId}"]`);
        if (!group) return null;
        const hasSubs = !!group.querySelector('.tab__sub');
        if (!hasSubs) return null;
        group.style.display = "flex";
        group.classList.add('active');
        return group;
    };

    const hideAllContent = () => {
        contentTabs.forEach(c => {
            c.style.display = "none";
            c.classList.remove('active');
        });
    };

    const showContent = (categoryId, childId) => {
        const content = services.querySelector(
            `.content__tab[data-category="${categoryId}"][data-child="${childId}"]`
        );
        if (content) {
            content.style.display = "flex";
            content.classList.add('active');
        }
    };

    const activateFirstSub = (group, categoryId) => {
        const firstSub = group?.querySelector('.tab__sub');
        if (!firstSub) return;
        [...group.querySelectorAll('.tab__sub')].forEach(s => s.classList.remove('active'));
        firstSub.classList.add('active');
        showContent(categoryId, firstSub.dataset.child);
    };

    const clearActive = (elements) => {
        elements.forEach(el => el.classList.remove('active'));
    };


    mainTabs.forEach(main => {
        main.addEventListener('click', () => {
            const categoryId = main.dataset.category;

            clearActive(mainTabs);
            main.classList.add('active');

            hideAllSubGroups();
            hideAllContent();
            hideAllSingleContents();

            const group = showSubGroup(categoryId);

            if (group) {
                clearActive([...services.querySelectorAll('.tab__sub')]);
                activateFirstSub(group, categoryId);
            } else {
                showSingleContent(categoryId);
            }
        });
    });

    services.querySelectorAll('.tab__sub').forEach(sub => {
        sub.addEventListener('click', () => {
            const { category: categoryId, child: childId } = sub.dataset;

            const groupEl = sub.closest('.tabs__sub');
            if (groupEl) {
                clearActive([...groupEl.querySelectorAll('.tab__sub')]);
            }
            sub.classList.add('active');

            hideAllContent();
            hideAllSingleContents();
            showContent(categoryId, childId);
        });
    });

    if (mainTabs.length) {
        const first = mainTabs[0];
        first.classList.add('active');

        const categoryId = first.dataset.category;

        const group = showSubGroup(categoryId);

        if (group) {
            activateFirstSub(group, categoryId);
        } else {
            showSingleContent(categoryId);
        }
    }
});

//Аккордеон
document.addEventListener('DOMContentLoaded', () => {
    const items = document.querySelectorAll('.content__tab-wrapper');

    items.forEach(item => {
        const btn = item.querySelector('.table__heading .title');
        const description = item.querySelector('.table__heading p');
        const table = item.querySelector('.table');

        const openItem = () => {
            item.classList.add('open');
            if (description) expand(description);
            if (table) table.style.height = table.scrollHeight + 'px';
        };

        const closeItem = () => {
            item.classList.remove('open');
            if (description) collapse(description);
            if (table) collapse(table);
        };

        if (!btn) {
            if (table) table.style.height = 'auto';
            item.classList.add('open');
            return;
        }

        btn.addEventListener('click', () => {
            item.classList.contains('open') ? closeItem() : openItem();
        });
    });

    document.querySelectorAll('.content__tab-wrapper.active').forEach(item => {
        const description = item.querySelector('.table__heading p');
        const table = item.querySelector('.table');

        item.classList.add('open');
        if (description) openInstant(description);
        if (table) table.style.height = 'auto';
    });

    function expand(el) {
        if (!el) return;
        el.style.height = 'auto';
        const height = el.scrollHeight + 'px';
        el.style.height = '0px';
        requestAnimationFrame(() => el.style.height = height);
    }

    function collapse(el) {
        if (!el) return;
        el.style.height = el.scrollHeight + 'px';
        requestAnimationFrame(() => el.style.height = '0px');
    }

    function openInstant(el) {
        if (!el) return;
        el.style.height = "auto";
    }

    window.addEventListener('resize', () => {
        document.querySelectorAll('.content__tab-wrapper.open').forEach(item => {
            const description = item.querySelector('.table__heading p');
            const table = item.querySelector('.table');
            if (description) resetHeight(description);
            if (table) resetHeight(table);
        });
    });

    function resetHeight(el) {
        if (!el) return;
        el.style.height = 'auto';
    }
});
// Открытие fancybox работ мастера
document.addEventListener('DOMContentLoaded', () => {

    document.addEventListener("click", function (e) {
        const btn = e.target.closest(".info__link");
        if (!btn) return;

        const gallery = btn.dataset.gallery;

        const items = [...document.querySelectorAll(`[data-fancybox="${gallery}"]`)].map(el => ({
            src: el.getAttribute("href"),
            type: "image"
        }));

        $.fancybox.open(items);
    });

});

//Cookie
document.addEventListener('DOMContentLoaded', function() {
    const container = document.querySelector("#cookieee");
    if (!container) return;
    if (!document.cookie.includes("cookieee")) {
        container.classList.add("cookieee-show");
    }
    const applyButton = container.querySelector("#cookieee__apply");
    if (applyButton) {
        applyButton.addEventListener("click", function() {
            container.classList.remove("cookieee-show");
            document.cookie = "cookieee=true; max-age=2592000; path=/";
        });
    }
});

//Якорные ссылки
document.addEventListener('DOMContentLoaded', () => {
    if (!window.location.pathname.includes('/sale')) return;

    document.querySelectorAll('a').forEach(link => {
        const text = link.textContent.trim();

        let anchor = null;

        if (text === 'Услуги и цены') {
            anchor = 'priceAndServices';
        }

        if (text === 'О нас') {
            anchor = 'about';
        }

        if (!anchor) return;

        link.addEventListener('click', (e) => {
            e.preventDefault();
            window.location.href = `/#${anchor}`;
        });
    });
});


$(function () {
    $(document).on('click', '.time-more, .header_top-time__text, .header_top-time__ico', function () {
        $('.header_top-time__content').toggleClass('active')
    })

    $(document).on('click', '.phone-more', function () {
        $('.header_top-phone__additional').toggleClass('active')
    })

    $(document).on('click', '.footer-phone__more', function () {
        $('.footer-phone__content').toggleClass('active')
    })

    const mainSlider = new Swiper('.main-slider__content', {
        speed: 400,
        loop: true,
        navigation: {
            nextEl: '.main-slider__next',
            prevEl: '.main-slider__perv',
        },
        pagination: {
            el: '.main-slider__pagination',
            type: 'fraction',
        },
    });

    const promotionSlider = new Swiper('.promotion-list', {
        slidesPerView: 2,
        spaceBetween: 40,
        speed: 400,
        loop: true,
        autoplay: {
            delay: 3000,
        },
        breakpoints: {
            // when window width is >= 320px
            320: {
                slidesPerView: 1,
            },
            // when window width is >= 480px
            1200: {
                slidesPerView: 1,
            },
            // when window width is >= 640px
            1400: {
                slidesPerView: 2,
            }
        }
    });

    const brandsSlider = new Swiper('.brands-list', {
        slidesPerView: 7,
        spaceBetween: 22,
        grid: {
            rows: 2,
        },
        breakpoints: {
            // when window width is >= 320px
            320: {
                slidesPerView: 2,
            },
            576: {
                slidesPerView: 4,
            },
            // when window width is >= 480px
            1200: {
                slidesPerView: 6,
            },
            // when window width is >= 640px
            1400: {
                slidesPerView: 7,
            }
        },
    });

    $('.header_middle-login__link').click(function () {
        $('.login-popup').fadeToggle();
    })
})

$(document).ready(function () {
    let page = 1; // текущая страница
    let perPage = 5; // количество блоков на странице
    let totalPages = Math.ceil($('.hit-item').length / perPage); // общее количество страниц
    let totalItems = $('.hit-item').length; // общее количество блоков
    let shownItems = perPage; // количество показанных блоков

    // показать только первые 10 блоков
    $('.hit-item').slice(0, perPage).show();

    // добавить обработчик события click на кнопку "Показать еще"
    $('.hit-list__more').click(function () {
        // проверить, не достигнут ли конец списка блоков
        if (page < totalPages) {
            // скрыть все блоки на текущей странице
            $('.hit-item').slice(page * perPage, (page + 1) * perPage).hide();
            // увеличить номер текущей страницы
            page++;
            // показать следующую страницу блоков
            $('.hit-item').slice(page * perPage - perPage, page * perPage).show();
            // обновить количество показанных блоков
            shownItems += perPage;
            // проверить, не нужно ли спрятать кнопку "Показать еще"
            if (shownItems >= totalItems) {
                $('.hit-list__more').hide();
            }
        }
    });
});


$(document).ready(function () {
    $('.mobile-menu__item').click(function (event) {
        if ($(this).hasClass('fake-current')) {
            $(".mobile-menu__item").removeClass('hide-current');
            $(".mobile-menu__item").removeClass('fake-current');
        } else {
            $(".mobile-menu__item").removeClass('fake-current');
            $(".mobile-menu__item").addClass('hide-current');
            $(this).addClass('fake-current');
            $(this).removeClass('hide-current');
        }
    });

    $('.catalog-menu__close, .modal-menu__close').click(function (event) {
        $(".mobile-menu__item").removeClass('hide-current');
        $(".mobile-menu__item").removeClass('fake-current');
    });
});

$(document).ready(function () {
    $('.menu-catalog, .catalog-menu__close').click(function (event) {
        $('.catalog-menu').toggleClass('show');
        $('.modal-menu').removeClass('show');
        if ($('.catalog-menu').hasClass('show')) {
            $('html').addClass('lock')
        } else {
            $('html').removeClass('lock')
        }
    });
    $('.menu-list, .modal-menu__close').click(function (event) {
        $('.modal-menu').toggleClass('show');
        $('.catalog-menu').removeClass('show');
        if ($('.modal-menu').hasClass('show')) {
            $('html').addClass('lock')
        } else {
            $('html').removeClass('lock')
        }
    });
});

$(function () {
    $('.header-burger, .burger-menu__close').click(function (event) {
        $('.header-burger, .burger-menu').toggleClass('active');
        $('html').toggleClass('lock')
    });
    $('.burger-menu__shadow').click(function (event) {
        $('.burger-menu').removeClass('active');
        $('html').removeClass('lock');
        $('.header-burger').removeClass('active');
    });
})

$(function () {
    $('.sub-menu__arrow').click(function () {
        $(this).toggleClass('active')
        $(this).siblings('.sub-menu').slideToggle();
    })
})

$(function () {
    $('.header-search__item').click(function () {
        $('.header-search__popup').fadeToggle();
    })
})

$(function () {
    const productSliderMain = new Swiper('.product-slider_main', {
        speed: 400,
        spaceBetween: 15,
        loop: true,
        loopedSlides: 4,
        // navigation: {
        //     nextEl: '.main-slider__next',
        //     prevEl: '.main-slider__perv',
        // },
    });

    const productSliderNav = new Swiper('.product-slider_navigate', {
        slidesPerView: 4,
        spaceBetween: 24,
        speed: 400,
        touchRatio: 0.2,
        slideToClickedSlide: true,
        loop: true,
        loopedSlides: 4,
        navigation: {
            nextEl: '.product-next',
            prevEl: '.product-prev',
        },
        breakpoints: {
            // when window width is >= 320px
            320: {
                slidesPerView: 3,
            },
            576: {
                slidesPerView: 4,
            }
        }
    });

    productSliderMain.controller.control = productSliderNav;
    productSliderNav.controller.control = productSliderMain;
})

$(function () {
    const similarSlider = new Swiper('.product-similar__slider', {
        slidesPerView: 5,
        spaceBetween: 14,
        speed: 400,
        loop: true,
        breakpoints: {
            // when window width is >= 320px
            320: {
                slidesPerView: 1,
            },
            576: {
                slidesPerView: 2,
            },
            768: {
                slidesPerView: 3,
            },
            // when window width is >= 480px
            1200: {
                slidesPerView: 4,
            },
            // when window width is >= 640px
            1400: {
                slidesPerView: 5,
            }
        }
    });

    const watchedSlider = new Swiper('.product-watched__slider', {
        slidesPerView: 5,
        spaceBetween: 14,
        speed: 400,
        loop: true,
        breakpoints: {
            // when window width is >= 320px
            320: {
                slidesPerView: 1,
            },
            576: {
                slidesPerView: 2,
            },
            768: {
                slidesPerView: 3,
            },
            // when window width is >= 480px
            1200: {
                slidesPerView: 4,
            },
            // when window width is >= 640px
            1400: {
                slidesPerView: 5,
            }
        }
    });
})

$(function () {
    $('.product-tabs__item:first-child').addClass('active')
    $('.product-description').addClass('active')
    $('.product-tabs__item').click(function () {
        $('.product-tabs__item').removeClass('active');
        $('.product-tabs__content').removeClass('active');
        $(this).addClass('active');
        $(`.product-tabs__content[data-tab="${this.dataset.tab}"]`).addClass('active');
    });
})




