/**
 * Alto Aroma — Auto-Filter via AJAX
 * 
 * Actualiza automáticamente el catálogo de productos cuando cambian los filtros
 * sin necesidad del botón "Ver resultados".
 * 
 * @package AltoAroma
 */

(function ($) {
    'use strict';

    // Verificar que altoAromaData esté disponible
    if (typeof altoAromaData === 'undefined') {
        console.error('altoAromaData is not defined');
        return;
    }

    function readSelectedFilters(form) {
        const filterCats = Array.from(
            form.querySelectorAll('input[name="filter_cat[]"]:checked')
        ).map(input => input.value).filter(v => v !== '0');

        const filterTags = Array.from(
            form.querySelectorAll('input[name="filter_tag[]"]:checked')
        ).map(input => input.value);

        const filterRatingInput = form.querySelector('input[name="filter_rating"]:checked');
        const filterRating = filterRatingInput ? filterRatingInput.value : '';

        const filterStockInput = form.querySelector('input[name="filter_stock"]:checked');
        const filterStock = filterStockInput ? filterStockInput.value : '';

        const priceMinInput = form.querySelector('input[name="filter_price_min"]');
        const priceMaxInput = form.querySelector('input[name="filter_price_max"]');
        const filterPriceMin = priceMinInput ? parseInt(priceMinInput.value, 10) || 0 : 0;
        const filterPriceMax = priceMaxInput ? parseInt(priceMaxInput.value, 10) || 0 : 0;
        const orderBySelect = form.querySelector('select[name="orderby"]');
        const orderBy = orderBySelect ? orderBySelect.value : 'menu_order';

        return {
            filterCats,
            filterTags,
            filterRating,
            filterStock,
            filterPriceMin,
            filterPriceMax,
            orderBy,
        };
    }

    function syncPriceRangeUI() {
        const form = document.getElementById('catalog-filter-form');
        if (!form) return;

        const sliderEl = form.querySelector('#price-slider');
        const labelMin = form.querySelector('#price-min-label');
        const labelMax = form.querySelector('#price-max-label');
        const inputMin = form.querySelector('#price-min-input');
        const inputMax = form.querySelector('#price-max-input');

        if (!sliderEl || !$.fn.slider) return;

        const values = $(sliderEl).slider('values');
        const minVal = parseInt(values[0], 10);
        const maxVal = parseInt(values[1], 10);

        if (labelMin) labelMin.textContent = String(minVal);
        if (labelMax) labelMax.textContent = String(maxVal);
        if (inputMin) inputMin.value = String(minVal);
        if (inputMax) inputMax.value = String(maxVal);
    }

    function applyFacetState(form, facets) {
        if (!form || !facets) return;

        // Categorías
        form.querySelectorAll('input[name="filter_cat[]"]').forEach((input) => {
            if (input.value === '0') return;
            const count = parseInt((facets.categories && facets.categories[input.value]) || 0, 10);
            const pill = input.closest('.filter-pill');
            const countEl = pill ? pill.querySelector('.filter-pill__count') : null;
            const disabled = count === 0 && !input.checked;

            input.disabled = disabled;
            if (pill) pill.classList.toggle('filter-pill--disabled', disabled);
            if (countEl) countEl.textContent = String(count);
        });

        // Etiquetas
        form.querySelectorAll('input[name="filter_tag[]"]').forEach((input) => {
            const count = parseInt((facets.tags && facets.tags[input.value]) || 0, 10);
            const pill = input.closest('.filter-pill');
            const countEl = pill ? pill.querySelector('.filter-pill__count') : null;
            const disabled = count === 0 && !input.checked;

            input.disabled = disabled;
            if (pill) pill.classList.toggle('filter-pill--disabled', disabled);
            if (countEl) countEl.textContent = String(count);
        });

        // Rating
        form.querySelectorAll('input[name="filter_rating"]').forEach((input) => {
            const count = parseInt((facets.rating && facets.rating[input.value]) || 0, 10);
            const row = input.closest('.rating-row');
            const disabled = count === 0 && !input.checked;

            input.disabled = disabled;
            if (row) {
                row.classList.toggle('rating-row--disabled', disabled);
                row.setAttribute('data-count', String(count));
            }
        });

        // Stock
        form.querySelectorAll('input[name="filter_stock"]').forEach((input) => {
            const count = parseInt((facets.stock && facets.stock[input.value]) || 0, 10);
            const pill = input.closest('.filter-pill');
            const disabled = count === 0 && !input.checked;

            input.disabled = disabled;
            if (pill) {
                pill.classList.toggle('filter-pill--disabled', disabled);
                let countEl = pill.querySelector('.filter-pill__count');
                if (!countEl) {
                    countEl = document.createElement('span');
                    countEl.className = 'filter-pill__count';
                    pill.appendChild(countEl);
                }
                countEl.textContent = String(count);
            }
        });

        // Nota: no recalculamos el rango del slider con facetas para evitar
        // bucles de filtrado y conservar el rango global estable.
    }

    function initPriceSlider(form, submitCatalogFilters) {
        const sliderEl = form.querySelector('#price-slider');
        if (!sliderEl || !$.fn.slider) return;

        const min = parseInt(sliderEl.dataset.min, 10) || 0;
        const max = parseInt(sliderEl.dataset.max, 10) || min;
        const initialMin = parseInt(sliderEl.dataset.currentMin, 10) || min;
        const initialMax = parseInt(sliderEl.dataset.currentMax, 10) || max;

        $(sliderEl).slider({
            range: true,
            min: min,
            max: max,
            step: 10,
            values: [Math.max(min, initialMin), Math.min(max, initialMax)],
            slide: function(event, ui) {
                const labelMin = form.querySelector('#price-min-label');
                const labelMax = form.querySelector('#price-max-label');
                const inputMin = form.querySelector('#price-min-input');
                const inputMax = form.querySelector('#price-max-input');
                if (labelMin) labelMin.textContent = String(ui.values[0]);
                if (labelMax) labelMax.textContent = String(ui.values[1]);
                if (inputMin) inputMin.value = String(ui.values[0]);
                if (inputMax) inputMax.value = String(ui.values[1]);
            },
            change: function() {
                syncPriceRangeUI();
                clearTimeout(initPriceSlider._timer);
                initPriceSlider._timer = setTimeout(submitCatalogFilters, 350);
            }
        });

        syncPriceRangeUI();
    }

    /**
     * Envía los filtros actuales vía AJAX y actualiza el catálogo
     */
    function submitCatalogFilters() {
        const form = document.getElementById('catalog-filter-form');
        const catalogMain = document.querySelector('.catalog-main');
        
        if (!form || !catalogMain) return;

        // Mostrar estado de carga visual
        const products = catalogMain.querySelector('.products-grid');
        if (products) {
            products.style.opacity = '0.5';
            products.style.pointerEvents = 'none';
        }

        const filters = readSelectedFilters(form);

        console.log('Filtros aplicados:', {
            cats: filters.filterCats,
            tags: filters.filterTags,
            rating: filters.filterRating,
            stock: filters.filterStock,
            priceMin: filters.filterPriceMin,
            priceMax: filters.filterPriceMax,
            orderBy: filters.orderBy
        });

        // Preparar datos para AJAX
        const data = {
            action: 'alto_aroma_filter_products',
            nonce: altoAromaData.nonce,
            filter_cats: filters.filterCats,
            filter_tags: filters.filterTags,
            filter_rating: filters.filterRating,
            filter_stock: filters.filterStock,
            filter_price_min: filters.filterPriceMin,
            filter_price_max: filters.filterPriceMax,
            orderby: filters.orderBy,
            paged: 1,
        };

        // Enviar AJAX
        $.post(altoAromaData.ajaxUrl, data, function(response) {
            if (response.success && response.data.html) {
                // Encontrar punto de inserción (después de active-filters o al inicio)
                const activeFilters = catalogMain.querySelector('.active-filters');
                let insertPoint = activeFilters ? activeFilters.nextElementSibling : catalogMain.firstElementChild;
                
                // Remover todos los elementos después del punto de inserción
                // (toolbar, products-grid, paginación, etc)
                let next;
                while (insertPoint) {
                    next = insertPoint.nextElementSibling;
                    insertPoint.remove();
                    insertPoint = next;
                }
                
                // Insertar nuevo contenido
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = response.data.html;
                
                // Transferir nodos al catalogMain
                while (tempDiv.firstChild) {
                    catalogMain.appendChild(tempDiv.firstChild);
                }

                if (response.data && response.data.facets) {
                    applyFacetState(form, response.data.facets);
                }

                // Scroll suave al catálogo
                setTimeout(() => {
                    catalogMain.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 100);
            }
        }).fail(function(error) {
            console.error('Error al filtrar productos:', error);
            if (products) {
                products.style.opacity = '1';
                products.style.pointerEvents = 'auto';
            }
        });
    }

    /**
     * Inicializa los listeners de cambio automático
     */
    function initAutoFilterListeners() {
        const form = document.getElementById('catalog-filter-form');
        if (!form) return;

        // Detectar cambios en todos los inputs del formulario
        form.addEventListener('change', function(e) {
            const input = e.target;

            if (input.name === 'filter_stock' && input.checked) {
                form.querySelectorAll('input[name="filter_stock"]').forEach(function(other) {
                    if (other !== input) {
                        other.checked = false;
                        const pill = other.closest('.filter-pill');
                        if (pill) pill.classList.remove('filter-pill--active');
                    }
                });
                const currentPill = input.closest('.filter-pill');
                if (currentPill) currentPill.classList.add('filter-pill--active');
            }
            
            // Solo procesar checkboxes, radios
            if (input.matches('input[type="checkbox"], input[type="radio"], select[name="orderby"]')) {
                // Pequeño delay para permitir cambios visuales primero
                setTimeout(submitCatalogFilters, 100);
            }
        });

        initPriceSlider(form, submitCatalogFilters);
    }

    /**
     * Ocultar botón de envío
     */
    function hideSubmitButton() {
        const submitBtn = document.querySelector('.filter-actions button[type="submit"]');
        if (submitBtn) {
            submitBtn.style.display = 'none';
        }
    }

    // Inicializar cuando el documento esté listo
    $(document).ready(function() {
        initAutoFilterListeners();
        hideSubmitButton();
    });

})(jQuery);
