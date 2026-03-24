(function ($) {
    'use strict';

    const App = {
        header: document.getElementById('masthead'),
        menuToggle: document.querySelector('.js-menu-toggle'),
        primaryNav: document.getElementById('primary-navigation'),
        menuBackdrop: document.querySelector('.js-mobile-menu-backdrop'),
        cartCountEls: document.querySelectorAll('.cart-count')
    };

    function onIdle(fn) {
        if ('requestIdleCallback' in window) {
            window.requestIdleCallback(fn, { timeout: 1200 });
            return;
        }
        window.setTimeout(fn, 250);
    }

    function initHeaderScroll() {
        if (!App.header) return;

        let ticking = false;
        function update() {
            App.header.classList.toggle('scrolled', window.scrollY > 60);
            ticking = false;
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(update);
                ticking = true;
            }
        }, { passive: true });

        update();
    }

    function initMobileMenu() {
        if (!App.menuToggle || !App.primaryNav) return;

        const closeSubmenus = function () {
            App.primaryNav.querySelectorAll('.menu-item-has-children.submenu-open').forEach(function (item) {
                item.classList.remove('submenu-open');
                const link = item.querySelector(':scope > a');
                if (link) link.setAttribute('aria-expanded', 'false');
            });
        };
        
        const applyOpenMenuPosition = function (isOpen) {
            if (window.innerWidth > 900) {
                App.primaryNav.style.removeProperty('position');
                App.primaryNav.style.removeProperty('top');
                App.primaryNav.style.removeProperty('left');
                App.primaryNav.style.removeProperty('right');
                App.primaryNav.style.removeProperty('bottom');
                App.primaryNav.style.removeProperty('width');
                App.primaryNav.style.removeProperty('max-height');
                App.primaryNav.style.removeProperty('transform');
                return;
            }
            
            if (isOpen) {
                App.primaryNav.style.position = 'fixed';
                App.primaryNav.style.top = 'calc(var(--header-height) + 14px)';
                App.primaryNav.style.left = '12px';
                App.primaryNav.style.right = '12px';
                App.primaryNav.style.bottom = 'auto';
                App.primaryNav.style.width = 'auto';
                App.primaryNav.style.maxHeight = 'calc(100vh - var(--header-height) - 34px)';
                App.primaryNav.style.transform = 'none';
            } else {
                App.primaryNav.style.removeProperty('position');
                App.primaryNav.style.removeProperty('top');
                App.primaryNav.style.removeProperty('left');
                App.primaryNav.style.removeProperty('right');
                App.primaryNav.style.removeProperty('bottom');
                App.primaryNav.style.removeProperty('width');
                App.primaryNav.style.removeProperty('max-height');
                App.primaryNav.style.removeProperty('transform');
            }
        };

        const closeMenu = function () {
            App.primaryNav.classList.remove('open');
            App.menuToggle.classList.remove('active');
            App.menuToggle.setAttribute('aria-expanded', 'false');
            App.primaryNav.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('mobile-menu-open');
            document.body.style.overflow = '';
            applyOpenMenuPosition(false);
            if (App.menuBackdrop) {
                App.menuBackdrop.setAttribute('hidden', 'hidden');
            }
            closeSubmenus();
        };

        App.menuToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = App.primaryNav.classList.toggle('open');
            App.menuToggle.classList.toggle('active', isOpen);
            App.menuToggle.setAttribute('aria-expanded', String(isOpen));
            App.primaryNav.setAttribute('aria-hidden', String(!isOpen));
            document.body.classList.toggle('mobile-menu-open', isOpen);
            document.body.style.overflow = isOpen ? 'hidden' : '';
            applyOpenMenuPosition(isOpen);
            if (App.menuBackdrop) {
                if (isOpen) {
                    App.menuBackdrop.removeAttribute('hidden');
                } else {
                    App.menuBackdrop.setAttribute('hidden', 'hidden');
                }
            }

            if (!isOpen) closeSubmenus();
        });

        if (App.menuBackdrop) {
            App.menuBackdrop.addEventListener('click', closeMenu);
        }

        document.addEventListener('click', function (e) {
            if (!App.primaryNav.classList.contains('open')) return;
            if (App.primaryNav.contains(e.target) || App.menuToggle.contains(e.target)) return;
            closeMenu();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && App.primaryNav.classList.contains('open')) {
                closeMenu();
                App.menuToggle.focus();
            }
        });

        App.primaryNav.querySelectorAll('.menu-item-has-children').forEach(function (item) {
            const link = item.querySelector(':scope > a');
            const submenu = item.querySelector(':scope > .sub-menu');
            if (!link || !submenu) return;

            link.setAttribute('aria-haspopup', 'true');
            link.setAttribute('aria-expanded', 'false');

            link.addEventListener('click', function (e) {
                if (window.innerWidth > 900 || !App.primaryNav.classList.contains('open')) return;

                const isOpen = item.classList.contains('submenu-open');
                if (!isOpen) {
                    e.preventDefault();
                    App.primaryNav.querySelectorAll('.menu-item-has-children').forEach(function (other) {
                        if (other === item) return;
                        other.classList.remove('submenu-open');
                        const otherLink = other.querySelector(':scope > a');
                        if (otherLink) otherLink.setAttribute('aria-expanded', 'false');
                    });
                    item.classList.add('submenu-open');
                    link.setAttribute('aria-expanded', 'true');
                }
            });
        });

        App.primaryNav.querySelectorAll('a').forEach(function (link) {
            if (!link.closest('.menu-item-has-children')) {
                link.addEventListener('click', closeMenu);
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 900) {
                closeSubmenus();
                App.primaryNav.setAttribute('aria-hidden', 'false');
                App.menuToggle.setAttribute('aria-expanded', 'false');
                App.menuToggle.classList.remove('active');
                App.primaryNav.classList.remove('open');
                document.body.classList.remove('mobile-menu-open');
                if (App.menuBackdrop) {
                    App.menuBackdrop.setAttribute('hidden', 'hidden');
                }
                document.body.style.overflow = '';
            }
        });
    }

    function initSmoothAnchors() {
        const current = new URL(window.location.href);
        const normalize = function (path) {
            return ((path || '/').replace(/\/+$/, '') || '/');
        };

        function scrollToHash(hash, push) {
            if (!hash || hash === '#') return;
            const target = document.querySelector(hash);
            if (!target) return;

            const offset = App.header ? App.header.offsetHeight + 20 : 100;
            const top = target.getBoundingClientRect().top + window.pageYOffset - offset;
            window.scrollTo({ top: top, behavior: 'smooth' });

            if (push) history.pushState(null, '', hash);
        }

        if (current.hash) {
            window.setTimeout(function () {
                scrollToHash(current.hash, false);
            }, 120);
        }

        document.querySelectorAll('a[href*="#"]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (!href || href === '#') return;

                let targetUrl;
                try {
                    targetUrl = new URL(href, window.location.origin);
                } catch (_error) {
                    return;
                }

                if (!targetUrl.hash || normalize(targetUrl.pathname) !== normalize(current.pathname)) return;
                if (!document.querySelector(targetUrl.hash)) return;

                e.preventDefault();
                scrollToHash(targetUrl.hash, true);
            });
        });
    }

    function initAjaxCart() {
        if (typeof altoAromaData === 'undefined') return;

        function updateCount(count) {
            App.cartCountEls.forEach(function (el) {
                el.textContent = count;
                el.setAttribute('data-cart-count', count);
                el.style.display = count > 0 ? 'flex' : 'none';
            });
        }

        $(document).on('click', '.js-add-to-cart', function (e) {
            e.preventDefault();

            const $btn = $(this);
            const productId = $btn.data('product-id');
            if (!productId) {
                window.location.href = $btn.attr('href') || altoAromaData.cartUrl;
                return;
            }

            const initialHtml = $btn.html();
            $btn.addClass('loading').prop('disabled', true).html('<span style="opacity:.7">...</span>');

            $.ajax({
                url: altoAromaData.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'alto_aroma_add_to_cart',
                    nonce: altoAromaData.nonce,
                    product_id: productId,
                    quantity: 1
                },
                success: function (response) {
                    if (response && response.success) {
                        updateCount(response.data.cart_count);
                        $btn.html('<span style="color:var(--color-gold)">✓ ' + altoAromaData.i18n.addedToCart + '</span>');
                        window.setTimeout(function () {
                            $btn.html(initialHtml).prop('disabled', false).removeClass('loading');
                        }, 1700);
                        $(document.body).trigger('added_to_cart');
                        return;
                    }

                    $btn.html('<span style="color:var(--color-error)">' + altoAromaData.i18n.errorMsg + '</span>');
                    window.setTimeout(function () {
                        $btn.html(initialHtml).prop('disabled', false).removeClass('loading');
                    }, 2200);
                },
                error: function () {
                    $btn.html('<span style="color:var(--color-error)">' + altoAromaData.i18n.errorMsg + '</span>');
                    window.setTimeout(function () {
                        $btn.html(initialHtml).prop('disabled', false).removeClass('loading');
                    }, 2200);
                }
            });
        });
    }

    function initScrollAnimations() {
        if (!('IntersectionObserver' in window)) {
            document.querySelectorAll('.animate-fade-up').forEach(function (el) {
                el.classList.add('in-view');
            });
            return;
        }

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        });

        document.querySelectorAll('.animate-fade-up').forEach(function (el) {
            observer.observe(el);
        });
    }

    function initFeaturedCarouselAutoplay() {
        const carousel = document.querySelector('#destacados .featured-products-carousel');
        if (!carousel) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        const originalCards = Array.from(carousel.querySelectorAll(':scope > .product-card'));
        if (originalCards.length < 2) return;

        carousel.classList.add('is-looping');

        originalCards.forEach(function (card) {
            const clone = card.cloneNode(true);
            clone.setAttribute('aria-hidden', 'true');
            clone.querySelectorAll('a, button, input, select, textarea, [tabindex]').forEach(function (focusable) {
                focusable.setAttribute('tabindex', '-1');
            });
            carousel.appendChild(clone);
        });

        let isPaused = false;
        let rafId = null;
        let lastTs = 0;
        let loopWidth = 0;
        const speedPxPerSec = 72;

        const computeLoopWidth = function () {
            const styles = window.getComputedStyle(carousel);
            const gap = parseFloat(styles.columnGap || styles.gap || '0') || 0;

            loopWidth = originalCards.reduce(function (total, card, index) {
                const width = card.getBoundingClientRect().width;
                const trailingGap = index < originalCards.length - 1 ? gap : 0;
                return total + width + trailingGap;
            }, 0);

            if (loopWidth > 0) {
                carousel.scrollLeft = carousel.scrollLeft % loopWidth;
            }
        };

        const tick = function (ts) {
            if (!lastTs) {
                lastTs = ts;
            }

            const delta = (ts - lastTs) / 1000;
            lastTs = ts;

            if (!isPaused && loopWidth > 0) {
                carousel.scrollLeft += speedPxPerSec * delta;

                if (carousel.scrollLeft >= loopWidth) {
                    carousel.scrollLeft -= loopWidth;
                }
            }

            rafId = window.requestAnimationFrame(tick);
        };

        const pause = function () {
            isPaused = true;
        };

        const resume = function () {
            isPaused = false;
            lastTs = 0;
        };

        ['pointerdown', 'touchstart', 'mouseenter', 'focusin'].forEach(function (eventName) {
            carousel.addEventListener(eventName, pause, { passive: true });
        });

        ['pointerup', 'touchend', 'mouseleave', 'focusout'].forEach(function (eventName) {
            carousel.addEventListener(eventName, resume, { passive: true });
        });

        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                pause();
                return;
            }
            resume();
        });

        window.addEventListener('resize', function () {
            computeLoopWidth();
            resume();
        });

        computeLoopWidth();
        rafId = window.requestAnimationFrame(tick);

        window.addEventListener('beforeunload', function () {
            if (rafId) {
                window.cancelAnimationFrame(rafId);
                rafId = null;
            }
        });
    }

    function initWishlistDeferred() {
        const getWishlist = function () {
            try {
                return JSON.parse(localStorage.getItem('alto_wishlist') || '[]');
            } catch (_error) {
                return [];
            }
        };

        const saveWishlist = function (list) {
            try {
                localStorage.setItem('alto_wishlist', JSON.stringify(list));
            } catch (_error) {
                // Ignore quota/storage errors.
            }
        };

        getWishlist().forEach(function (id) {
            const btn = document.querySelector('.js-wishlist-toggle[data-product-id="' + id + '"]');
            if (!btn) return;
            btn.setAttribute('aria-pressed', 'true');
            const icon = btn.querySelector('svg');
            if (icon) icon.setAttribute('fill', 'var(--color-gold)');
        });

        $(document).on('click', '.js-wishlist-toggle', function () {
            const $btn = $(this);
            const id = String($btn.data('product-id') || '');
            if (!id) return;

            const list = getWishlist();
            const idx = list.indexOf(id);

            if (idx === -1) {
                list.push(id);
                $btn.attr('aria-pressed', 'true');
                $btn.find('svg').attr('fill', 'var(--color-gold)');
            } else {
                list.splice(idx, 1);
                $btn.attr('aria-pressed', 'false');
                $btn.find('svg').attr('fill', 'none');
            }

            saveWishlist(list);
        });
    }

    function initScentQuizDeferred() {
        const modal = document.getElementById('scent-quiz');
        if (!modal || typeof altoAromaData === 'undefined') return;

        const $modal = $(modal);
        const $steps = $modal.find('.quiz-step');
        const $progressBar = $modal.find('.js-quiz-progress');
        const $resultsContainer = $modal.find('.js-quiz-results-container');
        const $prevBtn = $modal.find('.js-quiz-prev');

        if (!$steps.length) return;

        let currentStep = 1;
        let answers = {};

        const updateUI = function () {
            $steps.removeClass('active').filter('[data-step="' + currentStep + '"]').addClass('active');

            const progress = ((currentStep - 1) / ($steps.length - 1)) * 100;
            $progressBar.css('width', progress + '%');

            $prevBtn.css('visibility', currentStep > 1 && currentStep < 5 ? 'visible' : 'hidden');
        };

        const fetchResults = function () {
            $resultsContainer.html('<div class="qv-loader"><div class="spinner"></div></div>');

            $.ajax({
                url: altoAromaData.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'alto_aroma_quiz_recommendations',
                    nonce: altoAromaData.nonce,
                    ...answers
                },
                success: function (response) {
                    if (response && response.success) {
                        $resultsContainer.html(response.data.html);
                        if (typeof window.initTooltips === 'function') {
                            window.initTooltips();
                        }
                        return;
                    }

                    $resultsContainer.html('<p>Error al obtener recomendaciones.</p>');
                },
                error: function () {
                    $resultsContainer.html('<p>Error al obtener recomendaciones.</p>');
                }
            });
        };

        const goToStep = function (step) {
            currentStep = step;
            updateUI();
            if (currentStep === 5) {
                fetchResults();
            }
        };

        $(document).on('click', '.js-quiz-open', function () {
            $modal.addClass('is-open').attr('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            goToStep(1);
            answers = {};
            $modal.find('.quiz-option').removeClass('selected');
        });

        $(document).on('click', '.js-quiz-close', function () {
            $modal.removeClass('is-open').attr('aria-hidden', 'true');
            document.body.style.overflow = '';
        });

        $(document).on('click', '.js-quiz-opt', function () {
            const $opt = $(this);
            const $step = $opt.closest('.quiz-step');
            const question = $step.data('question');
            const value = $opt.data('value');

            $step.find('.quiz-option').removeClass('selected');
            $opt.addClass('selected');

            answers[question] = value;

            window.setTimeout(function () {
                goToStep(currentStep + 1);
            }, 300);
        });

        $prevBtn.on('click', function () {
            if (currentStep > 1) {
                goToStep(currentStep - 1);
            }
        });

        $modal.on('click', function (e) {
            if ($(e.target).is('.quiz-modal__overlay')) {
                $modal.removeClass('is-open').attr('aria-hidden', 'true');
                document.body.style.overflow = '';
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && $modal.hasClass('is-open')) {
                $modal.removeClass('is-open').attr('aria-hidden', 'true');
                document.body.style.overflow = '';
            }
        });
    }

    function initLogoDeferred() {
        const wrapper = document.querySelector('.interactive-logo-wrapper');
        const logo = document.querySelector('.interactive-logo');
        if (!wrapper || !logo) return;

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const finePointer = window.matchMedia('(pointer: fine)').matches;
        if (reduceMotion || !finePointer) return;

        let rafId = null;
        let pending = null;

        wrapper.addEventListener('mousemove', function (e) {
            const rect = wrapper.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const cx = rect.width / 2;
            const cy = rect.height / 2;
            const rx = ((y - cy) / cy) * -12;
            const ry = ((x - cx) / cx) * 12;

            logo.style.setProperty('--mouse-x', x + 'px');
            logo.style.setProperty('--mouse-y', y + 'px');
            pending = 'rotateX(' + rx + 'deg) rotateY(' + ry + 'deg)';

            if (!rafId) {
                rafId = window.requestAnimationFrame(function () {
                    if (pending) logo.style.transform = pending;
                    pending = null;
                    rafId = null;
                });
            }
        });

        wrapper.addEventListener('mouseleave', function () {
            logo.style.transform = 'rotateX(0deg) rotateY(0deg)';
            logo.style.setProperty('--mouse-x', '50%');
            logo.style.setProperty('--mouse-y', '50%');
        });
    }

    function initCartDrawerDeferred() {
        const drawer = document.getElementById('cart-drawer');
        const icon = document.querySelector('.js-cart-icon');
        const overlay = document.querySelector('.js-cart-drawer-overlay');
        const closeBtn = document.querySelector('.js-cart-drawer-close');
        const panel = drawer ? drawer.querySelector('.cart-drawer__panel') : null;
        const content = document.querySelector('.js-cart-drawer-content');
        const footer = document.querySelector('.js-cart-drawer-footer');

        if (!drawer || !icon || typeof altoAromaData === 'undefined') return;

        function setCount(count) {
            App.cartCountEls.forEach(function (el) {
                el.textContent = count;
                el.setAttribute('data-cart-count', count);
                el.style.display = count > 0 ? 'flex' : 'none';
            });
        }

        function loadDrawer() {
            if (!content || !footer) return;

            $.ajax({
                url: altoAromaData.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'alto_aroma_cart_drawer',
                    nonce: altoAromaData.nonce
                },
                success: function (response) {
                    if (!response || !response.success) return;

                    content.innerHTML = response.data.content;
                    footer.innerHTML = response.data.footer;

                    document.querySelectorAll('.js-remove-cart-item').forEach(function (btn) {
                        btn.addEventListener('click', function (e) {
                            e.preventDefault();
                            const itemKey = this.dataset.item_key;
                            if (!itemKey) return;

                            $.ajax({
                                url: altoAromaData.ajaxUrl,
                                type: 'POST',
                                data: {
                                    action: 'alto_aroma_remove_cart_item',
                                    nonce: altoAromaData.nonce,
                                    item_key: itemKey
                                },
                                success: function (removeResponse) {
                                    if (!removeResponse || !removeResponse.success) return;
                                    setCount(removeResponse.data.cart_count);
                                    loadDrawer();
                                }
                            });
                        });
                    });
                }
            });
        }

        function openDrawer(e) {
            if (e) e.preventDefault();
            drawer.classList.add('open');
            drawer.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            if (panel) panel.focus();
            loadDrawer();
        }

        function closeDrawer() {
            drawer.classList.remove('open');
            drawer.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            icon.focus();
        }

        icon.addEventListener('click', openDrawer);
        if (overlay) overlay.addEventListener('click', closeDrawer);
        if (closeBtn) closeBtn.addEventListener('click', closeDrawer);

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && drawer.classList.contains('open')) {
                closeDrawer();
            }
        });

        $(document.body).on('added_to_cart', loadDrawer);
    }

    $(function () {
        initHeaderScroll();
        initMobileMenu();
        initSmoothAnchors();
        initAjaxCart();
        initScrollAnimations();

        onIdle(initFeaturedCarouselAutoplay);
        onIdle(initWishlistDeferred);
        onIdle(initLogoDeferred);
        onIdle(initCartDrawerDeferred);
        onIdle(initScentQuizDeferred);
    });
})(jQuery);
