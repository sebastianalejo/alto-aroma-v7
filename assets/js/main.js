/**
 * Alto Aroma — main.js
 *
 * Comportamiento JavaScript del tema:
 * - Header scroll
 * - Menú móvil
 * - Búsqueda overlay
 * - AJAX carrito
 * - Galería de producto
 * - Animaciones al scroll (IntersectionObserver)
 *
 * @package AltoAroma
 */

(function ($) {
    'use strict';

    /* ============================================================
       ESTADO GLOBAL
       ============================================================ */
    const AltoAroma = {
        header:      document.getElementById('masthead'),
        menuToggle:  document.querySelector('.js-menu-toggle'),
        primaryNav:  document.getElementById('primary-navigation'),
        menuBackdrop: document.querySelector('.js-mobile-menu-backdrop'),
        cartCount:   document.querySelectorAll('.cart-count'),
        searchToggle: document.querySelector('.js-search-toggle'),
        searchOverlay: document.querySelector('.js-search-overlay'),
        searchClose:  document.querySelector('.js-search-close'),
        qvModal:      document.getElementById('qv-modal'),
        qvContainer:  document.querySelector('.js-qv-container'),
        quizModal:    document.getElementById('scent-quiz'),
        quizSteps:    document.querySelectorAll('.quiz-step'),
    };

    function canUseMotionEffects() {
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const finePointer = window.matchMedia('(pointer: fine)').matches;
        return !reduceMotion && finePointer;
    }

    /* ============================================================
       1. HEADER — EFECTO AL SCROLL
       ============================================================ */
    function initHeaderScroll() {
        if (!AltoAroma.header) return;

        const onScroll = () => {
            if (window.scrollY > 60) {
                AltoAroma.header.classList.add('scrolled');
            } else {
                AltoAroma.header.classList.remove('scrolled');
            }
        };

        // Throttle para rendimiento
        let ticking = false;
        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(() => {
                    onScroll();
                    ticking = false;
                });
                ticking = true;
            }
        }, { passive: true });

        onScroll(); // Estado inicial
    }

    /* ============================================================
       2. MENÚ MÓVIL
       ============================================================ */
    function initMobileMenu() {
        if (!AltoAroma.menuToggle || !AltoAroma.primaryNav) return;

        const applyOpenMenuPosition = (isOpen) => {
            if (window.innerWidth > 900) {
                AltoAroma.primaryNav.style.removeProperty('position');
                AltoAroma.primaryNav.style.removeProperty('top');
                AltoAroma.primaryNav.style.removeProperty('left');
                AltoAroma.primaryNav.style.removeProperty('right');
                AltoAroma.primaryNav.style.removeProperty('bottom');
                AltoAroma.primaryNav.style.removeProperty('width');
                AltoAroma.primaryNav.style.removeProperty('max-height');
                AltoAroma.primaryNav.style.removeProperty('transform');
                return;
            }

            if (isOpen) {
                AltoAroma.primaryNav.style.position = 'fixed';
                AltoAroma.primaryNav.style.top = 'calc(var(--header-height) + 14px)';
                AltoAroma.primaryNav.style.left = '12px';
                AltoAroma.primaryNav.style.right = '12px';
                AltoAroma.primaryNav.style.bottom = 'auto';
                AltoAroma.primaryNav.style.width = 'auto';
                AltoAroma.primaryNav.style.maxHeight = 'calc(100vh - var(--header-height) - 34px)';
                AltoAroma.primaryNav.style.transform = 'none';
            } else {
                AltoAroma.primaryNav.style.removeProperty('position');
                AltoAroma.primaryNav.style.removeProperty('top');
                AltoAroma.primaryNav.style.removeProperty('left');
                AltoAroma.primaryNav.style.removeProperty('right');
                AltoAroma.primaryNav.style.removeProperty('bottom');
                AltoAroma.primaryNav.style.removeProperty('width');
                AltoAroma.primaryNav.style.removeProperty('max-height');
                AltoAroma.primaryNav.style.removeProperty('transform');
            }
        };

        const closeAllSubmenus = () => {
            AltoAroma.primaryNav
                .querySelectorAll('.menu-item-has-children.submenu-open')
                .forEach(item => {
                    item.classList.remove('submenu-open');
                    const trigger = item.querySelector(':scope > a');
                    if (trigger) trigger.setAttribute('aria-expanded', 'false');
                });
        };

        const closeMobileMenu = () => {
            AltoAroma.primaryNav.classList.remove('open');
            AltoAroma.menuToggle.classList.remove('active');
            AltoAroma.menuToggle.setAttribute('aria-expanded', 'false');
            AltoAroma.primaryNav.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('mobile-menu-open');
            document.body.style.overflow = '';
            applyOpenMenuPosition(false);
            if (AltoAroma.menuBackdrop) {
                AltoAroma.menuBackdrop.setAttribute('hidden', 'hidden');
            }
            closeAllSubmenus();
        };

        AltoAroma.menuToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = AltoAroma.primaryNav.classList.toggle('open');
            AltoAroma.menuToggle.classList.toggle('active', isOpen);
            AltoAroma.menuToggle.setAttribute('aria-expanded', isOpen.toString());
            AltoAroma.primaryNav.setAttribute('aria-hidden', (!isOpen).toString());
            document.body.classList.toggle('mobile-menu-open', isOpen);
            document.body.style.overflow = isOpen ? 'hidden' : '';
            applyOpenMenuPosition(isOpen);
            if (AltoAroma.menuBackdrop) {
                if (isOpen) {
                    AltoAroma.menuBackdrop.removeAttribute('hidden');
                } else {
                    AltoAroma.menuBackdrop.setAttribute('hidden', 'hidden');
                }
            }

            if (!isOpen) {
                closeAllSubmenus();
            }
        });

        if (AltoAroma.menuBackdrop) {
            AltoAroma.menuBackdrop.addEventListener('click', closeMobileMenu);
        }

        document.addEventListener('click', (e) => {
            if (!AltoAroma.primaryNav.classList.contains('open')) return;
            if (AltoAroma.primaryNav.contains(e.target) || AltoAroma.menuToggle.contains(e.target)) return;
            closeMobileMenu();
        });

        // Cerrar al presionar Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && AltoAroma.primaryNav.classList.contains('open')) {
                closeMobileMenu();
                AltoAroma.menuToggle.focus();
            }
        });

        // Manejar submenús desplegables en mobile para menús nativos de WordPress.
        const dropdownItems = AltoAroma.primaryNav.querySelectorAll('.menu-item-has-children');
        dropdownItems.forEach(item => {
            const link = item.querySelector(':scope > a');
            const submenu = item.querySelector(':scope > .sub-menu');

            if (!link || !submenu) return;

            link.setAttribute('aria-haspopup', 'true');
            link.setAttribute('aria-expanded', 'false');

            link.addEventListener('click', (e) => {
                const isMobile = window.innerWidth <= 900;
                const isMenuOpen = AltoAroma.primaryNav.classList.contains('open');

                if (!isMobile || !isMenuOpen) return;

                const isOpen = item.classList.contains('submenu-open');
                if (!isOpen) {
                    e.preventDefault();

                    dropdownItems.forEach(other => {
                        if (other !== item) {
                            other.classList.remove('submenu-open');
                            const otherLink = other.querySelector(':scope > a');
                            if (otherLink) otherLink.setAttribute('aria-expanded', 'false');
                        }
                    });

                    item.classList.add('submenu-open');
                    link.setAttribute('aria-expanded', 'true');
                }
            });
        });

        // Cerrar al hacer clic en un enlace del menú (excepto dropdowns)
        AltoAroma.primaryNav.querySelectorAll('a').forEach(link => {
            const parent = link.closest('.menu-item-has-children');
            if (!parent) {
                link.addEventListener('click', () => {
                    closeMobileMenu();
                });
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 900) {
                closeAllSubmenus();
                AltoAroma.primaryNav.setAttribute('aria-hidden', 'false');
                AltoAroma.menuToggle.setAttribute('aria-expanded', 'false');
                AltoAroma.menuToggle.classList.remove('active');
                document.body.style.overflow = '';
                document.body.classList.remove('mobile-menu-open');
                if (AltoAroma.menuBackdrop) {
                    AltoAroma.menuBackdrop.setAttribute('hidden', 'hidden');
                }
                AltoAroma.primaryNav.classList.remove('open');
                applyOpenMenuPosition(false);
            }
        });
    }

    /* ============================================================
       3. BÚSQUEDA OVERLAY
       ============================================================ */
    function initSearchOverlay() {
        if (!AltoAroma.searchToggle || !AltoAroma.searchOverlay) return;

        const openSearch = () => {
            AltoAroma.searchOverlay.classList.add('is-open');
            AltoAroma.searchOverlay.setAttribute('aria-hidden', 'false');
            AltoAroma.searchToggle.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
            // Enfocar el input de búsqueda
            const searchInput = AltoAroma.searchOverlay.querySelector('input[type="search"]');
            if (searchInput) setTimeout(() => searchInput.focus(), 100);
        };

        const closeSearch = () => {
            AltoAroma.searchOverlay.classList.remove('is-open');
            AltoAroma.searchOverlay.setAttribute('aria-hidden', 'true');
            AltoAroma.searchToggle.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
            AltoAroma.searchToggle.focus();
        };

        AltoAroma.searchToggle.addEventListener('click', openSearch);

        if (AltoAroma.searchClose) {
            AltoAroma.searchClose.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                closeSearch();
            });
        }

        // Cerrar con Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && AltoAroma.searchOverlay.classList.contains('is-open')) {
                closeSearch();
            }
        });

        // Cerrar al hacer clic fuera
        AltoAroma.searchOverlay.addEventListener('click', (e) => {
            if (e.target === AltoAroma.searchOverlay) closeSearch();
        });
    }

    /* ============================================================
       4. AJAX — AÑADIR AL CARRITO
       ============================================================ */
    function initAjaxCart() {
        if (typeof altoAromaData === 'undefined') return;

        $(document).on('click', '.js-add-to-cart', function (e) {
            e.preventDefault();

            const $btn       = $(this);
            const productId  = $btn.data('product-id');
            const $btnParent = $btn.closest('.product-card, .featured-product, .product-info');

            if (!productId) {
                window.location.href = $btn.attr('href') || altoAromaData.cartUrl;
                return;
            }

            // Estado de carga
            const originalText = $btn.html();
            $btn.addClass('loading').prop('disabled', true);
            $btn.html('<span style="opacity:0.7">' + '...' + '</span>');

            $.ajax({
                url:  altoAromaData.ajaxUrl,
                type: 'POST',
                data: {
                    action:     'alto_aroma_add_to_cart',
                    nonce:      altoAromaData.nonce,
                    product_id: productId,
                    quantity:   1,
                },
                success: function (response) {
                    if (response.success) {
                        // Actualizar contadores
                        updateCartCount(response.data.cart_count);

                        // Feedback visual
                        $btn.html('<span style="color:var(--color-gold)">✓ ' + altoAromaData.i18n.addedToCart + '</span>');

                        setTimeout(() => {
                            $btn.html(originalText).prop('disabled', false).removeClass('loading');
                        }, 2000);

                        // Disparar evento nativo de WooCommerce
                        $(document.body).trigger('wc_fragment_refresh');
                        $(document.body).trigger('added_to_cart', [response.data, 200, $btn]);

                    } else {
                        showCartError($btn, originalText, response.data?.message || altoAromaData.i18n.errorMsg);
                    }
                },
                error: function () {
                    showCartError($btn, originalText, altoAromaData.i18n.errorMsg);
                },
            });
        });

        function updateCartCount(count) {
            AltoAroma.cartCount.forEach(el => {
                el.textContent = count;
                el.setAttribute('data-cart-count', count);
                el.style.display = count > 0 ? 'flex' : 'none';
            });
        }

        function showCartError($btn, originalText, message) {
            console.error('[AltoAroma Cart]', message);
            $btn.html('<span style="color:var(--color-error)">' + message + '</span>');
            setTimeout(() => {
                $btn.html(originalText).prop('disabled', false).removeClass('loading');
            }, 3000);
        }

        // Actualizar carrito cuando WooCommerce lo refresca
        $(document.body).on('wc_fragments_refreshed', function () {
            const count = parseInt($('.cart-count').first().text()) || 0;
            updateCartCount(count);
        });
    }

    /* ============================================================
       5. GALERÍA DE PRODUCTO
       ============================================================ */
    function initProductGallery() {
        const mainImg  = document.getElementById('main-product-img');
        const thumbBtns = document.querySelectorAll('.product-gallery__thumb');

        if (!mainImg || !thumbBtns.length) return;

        thumbBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const newSrc = btn.dataset.full;
                const newAlt = btn.dataset.alt;

                if (!newSrc) return;

                // Fade out → cambiar → fade in
                mainImg.style.opacity = '0';
                mainImg.style.transition = 'opacity 0.25s ease';

                setTimeout(() => {
                    mainImg.src = newSrc;
                    mainImg.alt = newAlt || mainImg.alt;
                    mainImg.style.opacity = '1';
                }, 250);

                // Actualizar estado activo
                thumbBtns.forEach(b => {
                    b.classList.remove('active');
                    b.setAttribute('aria-pressed', 'false');
                });
                btn.classList.add('active');
                btn.setAttribute('aria-pressed', 'true');
            });

            // Soporte de teclado
            btn.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    btn.click();
                }
            });
        });
    }

    /* ============================================================
       6. ANIMACIONES AL SCROLL (IntersectionObserver)
       ============================================================ */
    function initScrollAnimations() {
        if (!('IntersectionObserver' in window)) {
            // Fallback: mostrar todos inmediatamente
            document.querySelectorAll('.animate-fade-up').forEach(el => {
                el.classList.add('in-view');
            });
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    observer.unobserve(entry.target); // Solo animar una vez
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px',
        });

        document.querySelectorAll('.animate-fade-up').forEach(el => {
            observer.observe(el);
        });
    }

    /* ============================================================
       7. QUANTITY — BOTONES +/-
       ============================================================ */
    function initQuantityButtons() {
        $(document).on('click', '.product-quantity button', function () {
            const $btn    = $(this);
            const $input  = $btn.siblings('input[type="number"]');
            const current = parseInt($input.val()) || 1;
            const min     = parseInt($input.attr('min')) || 1;
            const max     = parseInt($input.attr('max')) || 999;
            const isPlus  = $btn.hasClass('plus');

            const newVal = isPlus
                ? Math.min(current + 1, max)
                : Math.max(current - 1, min);

            $input.val(newVal).trigger('change');
        });
    }

    /* ============================================================
       8. WISHLIST (localStorage básico)
       ============================================================ */
    function initWishlist() {
        const getWishlist = () => {
            try {
                return JSON.parse(localStorage.getItem('alto_wishlist') || '[]');
            } catch {
                return [];
            }
        };

        const saveWishlist = (list) => {
            try {
                localStorage.setItem('alto_wishlist', JSON.stringify(list));
            } catch (e) {
                console.warn('[AltoAroma Wishlist] No se pudo guardar:', e);
            }
        };

        // Marcar productos que ya están en wishlist
        const wishlist = getWishlist();
        wishlist.forEach(id => {
            const btn = document.querySelector(`.js-wishlist-toggle[data-product-id="${id}"]`);
            if (btn) {
                btn.setAttribute('aria-pressed', 'true');
                btn.querySelector('svg')?.setAttribute('fill', 'var(--color-gold)');
            }
        });

        // Toggle wishlist
        $(document).on('click', '.js-wishlist-toggle', function () {
            const $btn   = $(this);
            const id     = $btn.data('product-id')?.toString();
            if (!id) return;

            let list = getWishlist();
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

    /* ============================================================
       9. BÚSQUEDA EN VIVO (si hay campo de búsqueda WC)
       ============================================================ */
    function initLiveSearch() {
        const searchInput = document.querySelector('.search-overlay input[type="search"]');
        if (!searchInput) return;

        let debounceTimer;
        searchInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                // Aquí se puede implementar AJAX search
                // Por ahora deja que el form haga submit normal
            }, 400);
        });
    }

    /* ============================================================
       10. TOOLTIP EN BOTONES
       ============================================================ */
    function initTooltips() {
        document.querySelectorAll('[data-tooltip]').forEach(el => {
            el.style.position = 'relative';

            el.addEventListener('mouseenter', () => {
                const tip = document.createElement('div');
                tip.className = 'tooltip';
                tip.textContent = el.dataset.tooltip;
                tip.style.cssText = `
                    position:absolute; bottom:calc(100% + 8px); left:50%;
                    transform:translateX(-50%); background:var(--color-black-card);
                    border:1px solid var(--color-black-border); color:var(--color-grey-light);
                    font-size:0.72rem; padding:4px 10px; white-space:nowrap;
                `;
                el.appendChild(tip);
            });

            el.addEventListener('mouseleave', () => {
                el.querySelector('.tooltip')?.remove();
            });
        });
    }

    /* ============================================================
       11. SCROLL SPY PARA MENÚ (ACTIVE STATE)
       ============================================================ */
    function initScrollSpy() {
        // Ejecutar en páginas que tienen secciones navegables
        const navLinks = document.querySelectorAll('.nav-menu a');
        const sections = [];
        
        // Extraer los IDs a los que apuntan los enlaces del menú
        navLinks.forEach(link => {
            if (!link.hash) return; // ignora enlaces sin hash
            const targetId = link.hash.substring(1);
            if (targetId) {
                const section = document.getElementById(targetId);
                if (section) sections.push(section);
            }
        });

        if (sections.length === 0) return;

        const observerOptions = {
            root: null,
            rootMargin: '-40% 0px -60% 0px', // Se activa cuando el elemento cruza la mitad superior de la pantalla
            threshold: 0
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const id = entry.target.getAttribute('id');
                    
                    // Remover clase active de todos los links
                    navLinks.forEach(link => {
                        link.classList.remove('active');
                        // Opcionalmente removemos la de WP para que no choquen
                        if(link.parentElement) link.parentElement.classList.remove('current-menu-item');
                    });
                    
                    // Añadir clase active al enlace correspondiente
                    const activeLink = document.querySelector(`.nav-menu a[href$="#${id}"]`);
                    if (activeLink) {
                        activeLink.classList.add('active');
                    }
                }
            });
        }, observerOptions);

        sections.forEach(section => observer.observe(section));
    }

    /* ============================================================
       12. INTERACTIVE 3D HERO LOGO
       ============================================================ */
    /* ============================================================
       13. PRODUCT QUICK VIEW (AJAX)
       ============================================================ */
    function initQuickView() {
        if (!AltoAroma.qvModal || !AltoAroma.qvContainer) return;

        const $modal = $(AltoAroma.qvModal);
        const $container = $(AltoAroma.qvContainer);

        const openModal = () => {
            $modal.addClass('is-open').attr('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        };

        const closeModal = () => {
            $modal.removeClass('is-open').attr('aria-hidden', 'true');
            document.body.style.overflow = '';
            // Limpiar contenido después de la transición
            setTimeout(() => $container.html(''), 400);
        };

        $(document).on('click', '.js-quick-view', function (e) {
            e.preventDefault();
            const productId = $(this).data('product-id');
            if (!productId) return;

            // Mostrar loader en el contenedor
            $container.html('<div class="qv-loader"><div class="spinner"></div></div>');
            openModal();

            $.ajax({
                url: altoAromaData.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'alto_aroma_quick_view',
                    nonce: altoAromaData.nonce,
                    product_id: productId
                },
                success: function (response) {
                    if (response.success) {
                        $container.html(response.data.html);
                    } else {
                        $container.html('<div class="qv-error">' + response.data + '</div>');
                    }
                },
                error: function () {
                    $container.html('<div class="qv-error">Error al cargar el producto.</div>');
                }
            });
        });

        $(document).on('click', '.js-qv-close', function (e) {
            e.preventDefault();
            closeModal();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && $modal.hasClass('is-open')) {
                closeModal();
            }
        });
    }

    /* ============================================================
       14. INTERACTIVE SCENT QUIZ
       ============================================================ */
    function initScentQuiz() {
        if (!AltoAroma.quizModal) return;

        const $modal = $(AltoAroma.quizModal);
        const $steps = $modal.find('.quiz-step');
        const $progressBar = $modal.find('.js-quiz-progress');
        const $resultsContainer = $modal.find('.js-quiz-results-container');
        const $prevBtn = $modal.find('.js-quiz-prev');
        
        let currentStep = 1;
        let answers = {};

        const updateUI = () => {
            $steps.removeClass('active').filter(`[data-step="${currentStep}"]`).addClass('active');
            
            // Progress bar
            const progress = ((currentStep - 1) / ($steps.length - 1)) * 100;
            $progressBar.css('width', `${progress}%`);

            // Prev button visibility
            $prevBtn.css('visibility', currentStep > 1 && currentStep < 5 ? 'visible' : 'hidden');
        };

        const goToStep = (step) => {
            currentStep = step;
            updateUI();
            if (currentStep === 5) fetchResults();
        };

        const fetchResults = () => {
            $resultsContainer.html('<div class="qv-loader"><div class="spinner"></div></div>');
            
            $.ajax({
                url: altoAromaData.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'alto_aroma_quiz_recommendations',
                    nonce: altoAromaData.nonce,
                    ...answers
                },
                success: function(response) {
                    if (response.success) {
                        $resultsContainer.html(response.data.html);
                        // Trigger animations or tooltips if needed
                        initTooltips();
                    } else {
                        $resultsContainer.html('<p>Error al obtener recomendaciones.</p>');
                    }
                }
            });
        };

        $(document).on('click', '.js-quiz-open', function() {
            $modal.addClass('is-open').attr('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            goToStep(1);
            answers = {};
            $modal.find('.quiz-option').removeClass('selected');
        });

        $(document).on('click', '.js-quiz-close', function() {
            $modal.removeClass('is-open').attr('aria-hidden', 'true');
            document.body.style.overflow = '';
        });

        $(document).on('click', '.js-quiz-opt', function() {
            const $opt = $(this);
            const $step = $opt.closest('.quiz-step');
            const question = $step.data('question');
            const value = $opt.data('value');

            // Visual feedback
            $step.find('.quiz-option').removeClass('selected');
            $opt.addClass('selected');

            // Save answer
            answers[question] = value;

            // Move to next step with slight delay for feedback
            setTimeout(() => {
                goToStep(currentStep + 1);
            }, 300);
        });

        $prevBtn.on('click', () => {
            if (currentStep > 1) goToStep(currentStep - 1);
        });

        $(document).on('click', '.js-quiz-restart', function() {
            goToStep(1);
            answers = {};
            $modal.find('.quiz-option').removeClass('selected');
        });

    }

    function initInteractiveLogo() {
        const wrapper = document.querySelector('.interactive-logo-wrapper');
        const logo = document.querySelector('.interactive-logo');
        
        if (!wrapper || !logo || !canUseMotionEffects()) return;

        let rafId = null;
        let pendingTransform = null;

        wrapper.addEventListener('mousemove', (e) => {
            const rect = wrapper.getBoundingClientRect();
            const x = e.clientX - rect.left; // Posición X dentro del contenedor
            const y = e.clientY - rect.top;  // Posición Y dentro del contenedor
            
            // Calculamos centro
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            // Ángulo basado en la distancia del cursor al centro
            const rotateX = ((y - centerY) / centerY) * -15; // Hasta -15deg
            const rotateY = ((x - centerX) / centerX) * 15;  // Hasta 15deg
            
            // Variables para el highlight radial
            logo.style.setProperty('--mouse-x', `${x}px`);
            logo.style.setProperty('--mouse-y', `${y}px`);

            pendingTransform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
            if (!rafId) {
                rafId = window.requestAnimationFrame(() => {
                    if (pendingTransform) {
                        logo.style.transform = pendingTransform;
                    }
                    pendingTransform = null;
                    rafId = null;
                });
            }
        });

        wrapper.addEventListener('mouseleave', () => {
            // Restablecer posición
            logo.style.transform = `rotateX(0deg) rotateY(0deg)`;
            // Regresar el highlight al centro (pero se desvanece por opacity)
            logo.style.setProperty('--mouse-x', `50%`);
            logo.style.setProperty('--mouse-y', `50%`);
        });
    }

    /* ============================================================
       CART DRAWER — MINI CARRITO FLOTANTE
       ============================================================ */
    function initCartDrawer() {
        const cartDrawer = document.getElementById('cart-drawer');
        const cartIcon = document.querySelector('.js-cart-icon');
        const cartOverlay = document.querySelector('.js-cart-drawer-overlay');
        const cartClose = document.querySelector('.js-cart-drawer-close');
        const cartPanel = cartDrawer ? cartDrawer.querySelector('.cart-drawer__panel') : null;
        const cartContent = document.querySelector('.js-cart-drawer-content');
        const cartFooter = document.querySelector('.js-cart-drawer-footer');

        if (!cartDrawer || !cartIcon) return;

        // Abrir drawer al hacer clic en icono de carrito
        cartIcon.addEventListener('click', (e) => {
            e.preventDefault();
            openCartDrawer();
        });

        // Cerrar al hacer clic en overlay
        if (cartOverlay) {
            cartOverlay.addEventListener('click', closeCartDrawer);
        }

        // Cerrar al hacer clic en botón X
        if (cartClose) {
            cartClose.addEventListener('click', closeCartDrawer);
        }

        // Cerrar con ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && cartDrawer.classList.contains('open')) {
                closeCartDrawer();
            }
        });

        function openCartDrawer() {
            cartDrawer.classList.add('open');
            cartDrawer.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            if (cartPanel) {
                cartPanel.focus();
            }
            loadCartContent();
        }

        function closeCartDrawer() {
            cartDrawer.classList.remove('open');
            cartDrawer.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            if (cartIcon) {
                cartIcon.focus();
            }
        }

        function loadCartContent() {
            if (!cartContent || !cartFooter) return;

            // Cargar contenido del carrito vía AJAX
            $.ajax({
                url: altoAromaData.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'alto_aroma_cart_drawer',
                    nonce: altoAromaData.nonce,
                },
                success: function (response) {
                    if (response.success) {
                        cartContent.innerHTML = response.data.content;
                        cartFooter.innerHTML = response.data.footer;

                        // Agregar eventos a botones de eliminar
                        document.querySelectorAll('.js-remove-cart-item').forEach(btn => {
                            btn.addEventListener('click', function (e) {
                                e.preventDefault();
                                const itemKey = this.dataset.item_key;
                                if (itemKey) removeCartItem(itemKey);
                            });
                        });
                    }
                },
                error: function () {
                    cartContent.innerHTML = '<div class="cart-drawer__empty"><p>' + altoAromaData.i18n.errorMsg + '</p></div>';
                }
            });
        }

        function removeCartItem(itemKey) {
            $.ajax({
                url: altoAromaData.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'alto_aroma_remove_cart_item',
                    nonce: altoAromaData.nonce,
                    item_key: itemKey
                },
                success: function (response) {
                    if (response.success) {
                        // Actualizar contador del carrito
                        updateCartCount(response.data.cart_count);
                        // Recargar contenido del drawer
                        loadCartContent();
                    }
                },
                error: function () {
                    alert(altoAromaData.i18n.errorMsg);
                }
            });
        }

        function updateCartCount(count) {
            if (typeof AltoAroma !== 'undefined' && AltoAroma.cartCount) {
                AltoAroma.cartCount.forEach(el => {
                    el.textContent = count;
                    el.setAttribute('data-cart-count', count);
                    el.style.display = count > 0 ? 'flex' : 'none';
                });
            }
        }

        // Actualizar drawer cuando se agrega al carrito (escuchar evento de WooCommerce)
        $(document.body).on('wc_fragment_refresh', loadCartContent);
        $(document.body).on('added_to_cart', function () {
            loadCartContent();
        });
    }

    function initSmoothAnchors() {
        const currentUrl = new URL(window.location.href);
        const normalizePath = (path) => (path || '/').replace(/\/+$/, '') || '/';

        function scrollToTargetHash(hash, replaceHash) {
            if (!hash || hash === '#') return;

            const target = document.querySelector(hash);
            if (!target) return;

            const offset = AltoAroma.header ? AltoAroma.header.offsetHeight + 20 : 100;
            const top = target.getBoundingClientRect().top + window.pageYOffset - offset;
            window.scrollTo({ top: top, behavior: 'smooth' });

            if (replaceHash) {
                history.pushState(null, '', hash);
            }
        }

        if (currentUrl.hash) {
            setTimeout(() => scrollToTargetHash(currentUrl.hash, false), 100);
        }

        document.querySelectorAll('a[href*="#"]').forEach((link) => {
            link.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (!href || href === '#') return;

                let parsed;
                try {
                    parsed = new URL(href, window.location.origin);
                } catch {
                    return;
                }

                const isSamePath = normalizePath(parsed.pathname) === normalizePath(currentUrl.pathname);
                if (!isSamePath || !parsed.hash) return;

                const target = document.querySelector(parsed.hash);
                if (!target) return;

                e.preventDefault();
                scrollToTargetHash(parsed.hash, true);
            });
        });
    }

    /* ============================================================
       INICIALIZACIÓN
       ============================================================ */

    /* ============================================================
       RESERVAS — Botón "Reservar por S/10"
       ============================================================ */
    function initReservas() {
        if ( typeof altoAromaData === 'undefined' ) return;

        $(document).on('click', '.js-alto-reservar', function(e) {
            e.preventDefault();
            var $btn         = $(this);
            var productId    = $btn.data('product-id');
            var productName  = $btn.data('product-name');
            var nonce        = $btn.data('nonce');
            var originalHtml = $btn.html();

            $btn.prop('disabled', true).html('<span style="opacity:.7">Procesando…</span>');

            $.ajax({
                url:  altoAromaData.ajaxUrl,
                type: 'POST',
                data: {
                    action:       'alto_aroma_reservar',
                    product_id:   productId,
                    product_name: productName,
                    nonce:        nonce,
                },
                success: function(response) {
                    if ( response.success ) {
                        // Actualizar contador del carrito
                        var count = response.data.cart_count || 0;
                        document.querySelectorAll('.cart-count').forEach(function(el) {
                            el.textContent = count;
                            el.setAttribute('data-cart-count', count);
                            el.style.display = count > 0 ? 'flex' : 'none';
                        });
                        // Mostrar confirmación
                        var checkoutUrl = response.data.checkout_url || altoAromaData.checkoutUrl || '#';
                        $btn.closest('.alto-reserva-card').html(
                            '<div style="text-align:center;padding:var(--space-lg) 0;">' +
                            '<div style="font-size:2.5rem;margin-bottom:var(--space-sm);" aria-hidden="true">✦</div>' +
                            '<p style="font-family:var(--font-display);font-size:1.1rem;color:var(--color-white);margin-bottom:var(--space-sm);">¡Reserva añadida!</p>' +
                            '<p style="font-size:.85rem;color:var(--color-grey-mid);margin-bottom:var(--space-lg);">' + response.data.message + '</p>' +
                            '<a href="' + checkoutUrl + '" class="btn btn--primary btn--full">Finalizar reserva (S/10)</a>' +
                            '</div>'
                        );
                    } else {
                        var msg = (response.data && response.data.message) ? response.data.message : 'Error al procesar la reserva.';
                        $btn.html('<span style="color:var(--color-error)">' + msg + '</span>');
                        setTimeout(function() {
                            $btn.html(originalHtml).prop('disabled', false);
                        }, 3000);
                    }
                },
                error: function() {
                    $btn.html('<span style="color:var(--color-error)">Error de conexión. Intenta de nuevo.</span>');
                    setTimeout(function() { $btn.html(originalHtml).prop('disabled', false); }, 3000);
                },
            });
        });
    }


    /* ============================================================
       SIDEBAR FILTROS — PILLS, PRECIO, ACORDEÓN, MOBILE
       ============================================================ */
    function initCatalogFilters() {
        // ── Acordeones (toggle blocks) ──────────────────────────
        document.querySelectorAll('.js-filter-toggle').forEach(function(head) {
            head.addEventListener('click', function() {
                var block = this.closest('.filter-block');
                if ( block ) block.classList.toggle('is-closed');
            });
        });

        // ── Pill "Todas" en categorías ──────────────────────────
        var pillAll = document.querySelector('.js-pill-all-cats');
        var pillCats = document.querySelectorAll('.js-pill-cat');
        if ( pillAll ) {
            pillAll.addEventListener('change', function() {
                if ( this.checked ) {
                    pillCats.forEach(function(p) {
                        p.checked = false;
                        p.closest('.filter-pill').classList.remove('filter-pill--active');
                    });
                    this.closest('.filter-pill').classList.add('filter-pill--active');
                }
            });
            pillCats.forEach(function(p) {
                p.addEventListener('change', function() {
                    if ( this.checked && pillAll ) {
                        pillAll.checked = false;
                        pillAll.closest('.filter-pill').classList.remove('filter-pill--active');
                    }
                    this.closest('.filter-pill').classList.toggle('filter-pill--active', this.checked);
                });
            });
        }

        // ── Toggle visual de pills (todos los demás) ────────────
        document.querySelectorAll('.filter-pill__input:not(.js-pill-all-cats):not(.js-pill-cat)').forEach(function(input) {
            input.addEventListener('change', function() {
                var pill = this.closest('.filter-pill');
                if ( ! pill ) return;
                if ( this.type === 'radio' ) {
                    // Desactivar otros del mismo grupo
                    var name = this.name;
                    document.querySelectorAll('input[name="' + name + '"]').forEach(function(r) {
                        var p = r.closest('.filter-pill, .rating-row');
                        if ( p ) p.classList.remove('filter-pill--active', 'rating-row--active');
                    });
                }
                var cls = pill.classList.contains('rating-row') ? 'rating-row--active' : 'filter-pill--active';
                pill.classList.toggle(cls, this.checked);
            });
        });

        // ── Rating rows ─────────────────────────────────────────
        document.querySelectorAll('.rating-row input').forEach(function(input) {
            input.addEventListener('change', function() {
                document.querySelectorAll('.rating-row').forEach(function(r) {
                    r.classList.remove('rating-row--active');
                });
                if ( this.checked ) {
                    this.closest('.rating-row').classList.add('rating-row--active');
                }
            });
        });

        // ── Slider de precio ────────────────────────────────────
        var rangeMin    = document.getElementById('price-min-range');
        var rangeMax    = document.getElementById('price-max-range');
        var labelMin    = document.getElementById('price-min-label');
        var labelMax    = document.getElementById('price-max-label');
        var inputMin    = document.getElementById('price-min-input');
        var inputMax    = document.getElementById('price-max-input');
        var fill        = document.getElementById('price-fill');
        var track       = document.getElementById('price-track');
        var priceTimeout = null;

        function updatePriceSlider() {
            if ( ! rangeMin || ! rangeMax ) return;
            var min   = parseInt( rangeMin.value );
            var max   = parseInt( rangeMax.value );
            var total = parseInt( rangeMin.max ) - parseInt( rangeMin.min );
            var low   = parseInt( rangeMin.min );

            // Evitar cruce
            if ( min >= max - 10 ) {
                if ( this === rangeMin ) {
                    rangeMin.value = max - 10;
                    min = max - 10;
                } else {
                    rangeMax.value = min + 10;
                    max = min + 10;
                }
            }

            var leftPct  = ( ( min - low ) / total ) * 100;
            var rightPct = ( ( max - low ) / total ) * 100;

            if ( fill ) {
                fill.style.left  = leftPct + '%';
                fill.style.width = ( rightPct - leftPct ) + '%';
            }

            if ( labelMin ) labelMin.textContent = min;
            if ( labelMax ) labelMax.textContent = max;
            if ( inputMin ) inputMin.value = min;
            if ( inputMax ) inputMax.value = max;
        }

        if ( rangeMin ) {
            rangeMin.addEventListener('input', updatePriceSlider);
            rangeMin.addEventListener('change', updatePriceSlider);
        }
        if ( rangeMax ) {
            rangeMax.addEventListener('input', updatePriceSlider);
            rangeMax.addEventListener('change', updatePriceSlider);
        }
        updatePriceSlider(); // Init

        // ── Sidebar mobile ──────────────────────────────────────
        var toggleBtn  = document.querySelector('.js-sidebar-toggle');
        var closeBtn   = document.querySelector('.sidebar-close-btn');
        var sidebar    = document.querySelector('.js-catalog-sidebar');
        var overlay    = document.querySelector('.sidebar-overlay');

        function openSidebar() {
            if ( sidebar ) sidebar.classList.add('sidebar-open');
            if ( overlay ) overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        function closeSidebar() {
            if ( sidebar ) sidebar.classList.remove('sidebar-open');
            if ( overlay ) overlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        if ( toggleBtn ) toggleBtn.addEventListener('click', openSidebar);
        if ( closeBtn )  closeBtn.addEventListener('click', closeSidebar);
        if ( overlay )   overlay.addEventListener('click', closeSidebar);

        window.addEventListener('resize', function() {
            if ( window.innerWidth > 900 ) {
                closeSidebar();
            }
        });
    }

    /* ============================================================
       CAMPOS OBLIGATORIOS — FORMULARIO DE CONTACTO
       ============================================================ */
    function initRequiredContactFields() {
        var contactForms = document.querySelectorAll('.custom-wpforms-container form');
        if (!contactForms.length) return;

        contactForms.forEach(function(form) {
            form.querySelectorAll('input, select, textarea').forEach(function(field) {
                var type = (field.getAttribute('type') || '').toLowerCase();
                if (
                    type === 'hidden' ||
                    type === 'submit' ||
                    type === 'button' ||
                    type === 'reset' ||
                    field.disabled
                ) {
                    return;
                }

                field.required = true;
                field.setAttribute('aria-required', 'true');

                var fieldWrapper = field.closest('.wpforms-field, div');
                var label = fieldWrapper ? fieldWrapper.querySelector('label') : null;
                if (label) {
                    // Limpiar posibles duplicados de nuestro marcador.
                    var existingCustomMarks = label.querySelectorAll('.required-asterisk');
                    if (existingCustomMarks.length > 1) {
                        existingCustomMarks.forEach(function(mark, index) {
                            if (index > 0) mark.remove();
                        });
                    }


                if (field.tagName && field.tagName.toLowerCase() === 'select' && !field.multiple) {
                    var firstOption = field.options && field.options.length ? field.options[0] : null;
                    if (firstOption) {
                        var firstValue = (firstOption.value || '').trim();
                        var firstText = (firstOption.textContent || '').trim();
                        if (firstValue === '' && firstText === '') {
                            field.removeChild(firstOption);
                        }
                    }
                }
                    // Si WPForms ya imprime su propio asterisco, no agregar otro.
                    var hasNativeRequired = !!label.querySelector('.wpforms-required-label');
                    var hasCustomRequired = !!label.querySelector('.required-asterisk');

                    if (!hasNativeRequired && !hasCustomRequired) {
                        var mark = document.createElement('span');
                        mark.className = 'required-asterisk';
                        mark.textContent = ' *';
                        mark.style.color = 'var(--color-error)';
                        label.appendChild(mark);
                    }
                }

            });
        });
    }

    $(document).ready(function () {
        initSmoothAnchors();
        initHeaderScroll();
        initMobileMenu();
        initCatalogFilters();
        initRequiredContactFields();
        initReservas();
        initSearchOverlay();
        initAjaxCart();
        initProductGallery();
        initScrollAnimations();
        initQuantityButtons();
        initWishlist();
        initLiveSearch();
        initTooltips();
        initScrollSpy();
        initInteractiveLogo();
        initMagneticButtons();
        initQuickView();
        initScentQuiz();
        initCartDrawer();
    });

    function initMagneticButtons() {
        if (!canUseMotionEffects()) return;

        var magneticElements = document.querySelectorAll('.js-magnetic, .btn');
        magneticElements.forEach(function(btn) {
            var rafId = null;
            var pendingTransform = null;

            btn.addEventListener('mousemove', function(e) {
                var rect = btn.getBoundingClientRect();
                var x = e.clientX - rect.left - rect.width / 2;
                var y = e.clientY - rect.top - rect.height / 2;
                
                // Actualizar variables de posición para el resplandor de fondo (Spotlight)
                btn.style.setProperty('--x', e.clientX - rect.left);
                btn.style.setProperty('--y', e.clientY - rect.top);

                // Movimiento magnético suave del contenedor
                // Using transform scale down for performance
                pendingTransform = 'translate(' + x * 0.25 + 'px, ' + y * 0.25 + 'px) scale(1.02)';
                if (!rafId) {
                    rafId = window.requestAnimationFrame(function() {
                        if (pendingTransform) {
                            btn.style.transform = pendingTransform;
                        }
                        pendingTransform = null;
                        rafId = null;
                    });
                }
            });
            btn.addEventListener('mouseleave', function() {
                // Return to original perfectly
                btn.style.transform = 'translate(0px, 0px) scale(1)';
            });
        });
    }

})(jQuery);
