<?php
/**
 * Alto Aroma — Funciones AJAX
 * 
 * @package AltoAroma
 */

defined('ABSPATH') || exit;

/* ========================================================================
   AJAX: Añadir al Carrito
   ======================================================================== */
add_action('wp_ajax_alto_aroma_add_to_cart', 'alto_aroma_add_to_cart_ajax');
add_action('wp_ajax_nopriv_alto_aroma_add_to_cart', 'alto_aroma_add_to_cart_ajax');

function alto_aroma_add_to_cart_ajax() {
    // Validar nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'alto_aroma_nonce')) {
        wp_send_json_error(['message' => esc_html__('Validación de seguridad fallida', 'alto-aroma')]);
    }

    // Obtener parámetros
    $product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
    $quantity = isset($_POST['quantity']) ? absint($_POST['quantity']) : 1;

    if (!$product_id) {
        wp_send_json_error(['message' => esc_html__('Producto no válido', 'alto-aroma')]);
    }

    // Verificar que el producto existe y es válido
    $product = wc_get_product($product_id);
    if (!$product) {
        wp_send_json_error(['message' => esc_html__('Producto no encontrado', 'alto-aroma')]);
    }

    // Verificar stock
    if (!$product->is_in_stock()) {
        wp_send_json_error(['message' => esc_html__('Producto agotado', 'alto-aroma')]);
    }

    // Añadir al carrito usando WooCommerce
    WC()->cart->add_to_cart($product_id, $quantity);

    // Obtener información actualizada del carrito
    $cart_count = WC()->cart->get_cart_contents_count();
    $cart_total = WC()->cart->get_cart_total();

    // Respuesta exitosa
    wp_send_json_success([
        'message'     => esc_html__('Producto añadido al carrito', 'alto-aroma'),
        'cart_count'  => $cart_count,
        'cart_total'  => $cart_total,
        'product_id'  => $product_id,
        'product_name' => $product->get_name(),
    ]);
}

/* ========================================================================
   AJAX: Carrito Flotante (Cart Drawer) - Cargar contenido
   ======================================================================== */
add_action('wp_ajax_alto_aroma_cart_drawer', 'alto_aroma_cart_drawer_ajax');
add_action('wp_ajax_nopriv_alto_aroma_cart_drawer', 'alto_aroma_cart_drawer_ajax');

function alto_aroma_cart_drawer_ajax() {
    // Validar nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'alto_aroma_nonce')) {
        wp_send_json_error(['message' => __('Security check failed', 'alto-aroma')]);
    }

    $cart = WC()->cart;
    $cart_items = $cart->get_cart();
    $cart_count = $cart->get_cart_contents_count();
    $cart_total = $cart->get_cart_total();

    // Si el carrito está vacío
    if (empty($cart_items)) {
        $content = '<div class="cart-drawer__empty">
            <div class="cart-drawer__empty-icon">🛍️</div>
            <p>' . esc_html__('Tu carrito está vacío', 'alto-aroma') . '</p>
        </div>';
        $footer = '<div class="cart-drawer__actions">
            <a href="' . esc_url(get_permalink(wc_get_page_id('shop'))) . '" 
               class="cart-drawer__continue-shopping">
               ' . esc_html__('Continuar comprando', 'alto-aroma') . '
            </a>
        </div>';
        wp_send_json_success(['content' => $content, 'footer' => $footer]);
    }

    // Construir HTML del carrito
    $content = '';
    foreach ($cart_items as $item_key => $item) {
        $product = $item['data'];
        $product_image = wp_get_attachment_image_url($product->get_image_id(), 'thumbnail');
        $product_name = $product->get_name();
        $product_price = wc_price($item['line_total'] / $item['quantity']);
        $quantity = $item['quantity'];

        $content .= '<div class="cart-drawer__item">
            <div class="cart-drawer__item-image">
                ' . ($product_image ? '<img src="' . esc_url($product_image) . '" alt="' . esc_attr($product_name) . '">' : '<div style="background: var(--color-black-mid); display: flex; align-items: center; justify-content: center; height: 100%;">🏺</div>') . '
            </div>
            <div class="cart-drawer__item-details">
                <h3 class="cart-drawer__item-name">' . esc_html($product_name) . '</h3>
                <div class="cart-drawer__item-price">' . $product_price . '</div>
                <div class="cart-drawer__item-qty">
                    <span>' . sprintf(__('Cantidad: %d', 'alto-aroma'), $quantity) . '</span>
                </div>
            </div>
            <button class="cart-drawer__item-remove js-remove-cart-item" data-item_key="' . esc_attr($item_key) . '" aria-label="' . esc_attr__('Eliminar del carrito', 'alto-aroma') . '">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>';
    }

    // Construir footer con total y botones
    $checkout_url = wc_get_checkout_url();
    $cart_url = wc_get_cart_url();

    $footer = '<div class="cart-drawer__total">
        <span class="cart-drawer__total-label">' . esc_html__('Total', 'alto-aroma') . ':</span>
        <span class="cart-drawer__total-amount">' . $cart_total . '</span>
    </div>
    <div class="cart-drawer__actions">
        <a href="' . esc_url($checkout_url) . '" class="cart-drawer__checkout">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            ' . esc_html__('Finalizar Compra', 'alto-aroma') . '
        </a>
        <a href="' . esc_url($cart_url) . '" class="cart-drawer__continue-shopping">
            ' . esc_html__('Ver Carrito', 'alto-aroma') . '
        </a>
    </div>';

    wp_send_json_success([
        'content' => $content,
        'footer' => $footer,
        'cart_count' => $cart_count,
    ]);
}

/* ========================================================================
   AJAX: Eliminar producto del carrito
   ======================================================================== */
add_action('wp_ajax_alto_aroma_remove_cart_item', 'alto_aroma_remove_cart_item_ajax');
add_action('wp_ajax_nopriv_alto_aroma_remove_cart_item', 'alto_aroma_remove_cart_item_ajax');

function alto_aroma_remove_cart_item_ajax() {
    // Validar nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'alto_aroma_nonce')) {
        wp_send_json_error(['message' => __('Security check failed', 'alto-aroma')]);
    }

    $item_key = isset($_POST['item_key']) ? sanitize_text_field($_POST['item_key']) : '';

    if (!$item_key) {
        wp_send_json_error(['message' => esc_html__('Item inválido', 'alto-aroma')]);
    }

    // Eliminar producto del carrito
    WC()->cart->remove_cart_item($item_key);

    // Obtener actualización del carrito
    $cart_count = WC()->cart->get_cart_contents_count();
    $cart_total = WC()->cart->get_cart_total();

    wp_send_json_success([
        'cart_count' => $cart_count,
        'cart_total' => $cart_total,
        'message' => esc_html__('Producto eliminado del carrito', 'alto-aroma'),
    ]);
}

add_action('wp_ajax_alto_aroma_filter_products', 'alto_aroma_filter_products_ajax');
add_action('wp_ajax_nopriv_alto_aroma_filter_products', 'alto_aroma_filter_products_ajax');

function alto_aroma_filter_products_ajax() {
    // Validar el nonce por seguridad
    if ( ! isset($_POST['nonce']) || ! wp_verify_nonce($_POST['nonce'], 'alto_aroma_nonce') ) {
        wp_send_json_error(['message' => 'Seguridad fallida']);
    }

    // Construir los argumentos para la consulta
    $args = [
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 12,
        'paged'          => isset($_POST['paged']) ? absint($_POST['paged']) : 1,
        'tax_query'      => ['relation' => 'AND'],
        'meta_query'     => ['relation' => 'AND'],
    ];

    // --- Filtros por POST ---

    // 1. Categorías
    if (!empty($_POST['filter_cats'])) {
        $cats = array_map('absint', (array) $_POST['filter_cats']);
        if (!in_array(0, $cats)) { // 0 = "Todas"
            $args['tax_query'][] = [
                'taxonomy' => 'product_cat',
                'field'    => 'term_id',
                'terms'    => $cats,
                'operator' => 'IN'
            ];
        }
    }

    // 2. Etiquetas
    if (!empty($_POST['filter_tags'])) {
        $tags = array_map('sanitize_key', (array) $_POST['filter_tags']);
        $args['tax_query'][] = [
            'taxonomy' => 'product_tag',
            'field'    => 'slug',
            'terms'    => $tags,
            'operator' => 'IN'
        ];
    }

    // 3. Rango de pecio
    $pmin = isset($_POST['filter_price_min']) ? absint($_POST['filter_price_min']) : 0;
    $pmax = isset($_POST['filter_price_max']) ? absint($_POST['filter_price_max']) : 0;
    if ($pmin > 0 || $pmax > 0) {
        $global_max = 999999;
        $range = [$pmin > 0 ? $pmin : 0, $pmax > 0 ? $pmax : $global_max];
        $args['meta_query'][] = [
            'key'     => '_price',
            'value'   => $range,
            'type'    => 'NUMERIC',
            'compare' => 'BETWEEN',
        ];
    }

    // 4. Stock
    if (!empty($_POST['filter_stock']) && $_POST['filter_stock'] === 'instock') {
        $args['meta_query'][] = [
            'key'   => '_stock_status',
            'value' => 'instock'
        ];
    }

    // 5. Valoración (Rating)
    if (!empty($_POST['filter_rating'])) {
        $rating = absint($_POST['filter_rating']);
        $args['meta_query'][] = [
            'key'     => '_wc_average_rating',
            'value'   => $rating,
            'type'    => 'DECIMAL',
            'compare' => '>=',
        ];
    }

    // 6. Orden
    $orderby = isset($_POST['orderby']) ? sanitize_key($_POST['orderby']) : 'menu_order';
    switch ($orderby) {
        case 'price':
            $args['meta_key'] = '_price';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'ASC';
            break;
        case 'price-desc':
            $args['meta_key'] = '_price';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'DESC';
            break;
        case 'rating':
            $args['meta_key'] = '_wc_average_rating';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'DESC';
            break;
        case 'popularity':
            $args['meta_key'] = 'total_sales';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'DESC';
            break;
        case 'date':
            $args['orderby'] = 'date';
            $args['order'] = 'DESC';
            break;
        case 'menu_order':
        default:
            $args['orderby'] = [
                'menu_order' => 'ASC',
                'title'      => 'ASC',
            ];
            break;
    }

    // Limpiar queries vacías para evitar errores
    if (count($args['tax_query']) === 1) unset($args['tax_query']);
    if (count($args['meta_query']) === 1) unset($args['meta_query']);

    // Query auxiliar para obtener facetas con TODOS los resultados (no solo la página actual)
    $facet_args = $args;
    $facet_args['posts_per_page'] = -1;
    $facet_args['paged'] = 1;
    $facet_args['fields'] = 'ids';
    $facet_args['no_found_rows'] = true;
    $facet_query = new WP_Query($facet_args);

    $facet_data = [
        'categories' => [],
        'tags'       => [],
        'rating'     => [
            '3' => 0,
            '4' => 0,
            '5' => 0,
        ],
        'stock'      => [
            'instock'     => 0,
            'onbackorder' => 0,
        ],
        'price'      => [
            'min' => null,
            'max' => null,
        ],
    ];

    if ( ! empty($facet_query->posts) ) {
        foreach ($facet_query->posts as $pid) {
            // Categorías
            $cat_ids = wp_get_post_terms($pid, 'product_cat', ['fields' => 'ids']);
            if (!is_wp_error($cat_ids)) {
                foreach ($cat_ids as $cat_id) {
                    if (!isset($facet_data['categories'][(string) $cat_id])) {
                        $facet_data['categories'][(string) $cat_id] = 0;
                    }
                    $facet_data['categories'][(string) $cat_id]++;
                }
            }

            // Etiquetas
            $tag_slugs = wp_get_post_terms($pid, 'product_tag', ['fields' => 'slugs']);
            if (!is_wp_error($tag_slugs)) {
                foreach ($tag_slugs as $slug) {
                    if (!isset($facet_data['tags'][$slug])) {
                        $facet_data['tags'][$slug] = 0;
                    }
                    $facet_data['tags'][$slug]++;
                }
            }

            // Rating
            $avg_rating = (float) get_post_meta($pid, '_wc_average_rating', true);
            foreach ([3, 4, 5] as $star) {
                if ($avg_rating >= $star) {
                    $facet_data['rating'][(string) $star]++;
                }
            }

            // Stock
            $stock_status = (string) get_post_meta($pid, '_stock_status', true);
            if (isset($facet_data['stock'][$stock_status])) {
                $facet_data['stock'][$stock_status]++;
            }

            // Precio
            $price = (float) get_post_meta($pid, '_price', true);
            if ($price > 0) {
                if ($facet_data['price']['min'] === null || $price < $facet_data['price']['min']) {
                    $facet_data['price']['min'] = $price;
                }
                if ($facet_data['price']['max'] === null || $price > $facet_data['price']['max']) {
                    $facet_data['price']['max'] = $price;
                }
            }
        }
    }

    // Reemplazar la global wp_query temporalmente para que funcionen los templates de Woo
    global $wp_query;
    $wp_query = new WP_Query($args);

    ob_start();

    if (have_posts()) :
        ?>
        <div class="catalog-toolbar">
            <p class="catalog-count">
                <?php
                $total = $wp_query->found_posts;
                printf(
                    esc_html(_n('%d fragancia', '%d fragancias', $total, 'alto-aroma')),
                    $total
                );
                ?>
            </p>
            <div class="catalog-sort"><?php woocommerce_catalog_ordering(); ?></div>
        </div>

        <?php woocommerce_product_loop_start(); ?>
        <div class="products-grid">
            <?php while (have_posts()) :
                the_post();
                global $product;
                $product = wc_get_product(get_the_ID());
                if (!$product) continue;
                get_template_part('templates/product-card');
            endwhile; ?>
        </div>
        <?php woocommerce_product_loop_end(); ?>

        <div style="margin-top:var(--space-2xl);"><?php woocommerce_pagination(); ?></div>
        <?php
    else :
        ?>
        <div style="text-align:center; padding:var(--space-3xl) 0;">
            <p style="font-size:3rem;" aria-hidden="true">🔍</p>
            <h2 style="font-family:var(--font-display); font-size:1.8rem; color:var(--color-white); margin-bottom:var(--space-md);">
                <?php esc_html_e('Sin resultados con estos filtros', 'alto-aroma'); ?>
            </h2>
            <a href="<?php echo esc_url(function_exists('wc_get_page_id') ? get_permalink(wc_get_page_id('shop')) : home_url('/tienda')); ?>" class="btn btn--outline">
                <?php esc_html_e('Ver todas las fragancias', 'alto-aroma'); ?>
            </a>
        </div>
        <?php
    endif;

    $html = ob_get_clean();
    $found_total = (int) $wp_query->found_posts;

    // Limpiar global data
    wp_reset_query();
    wp_reset_postdata();

    // Enviar respuesta exitosa con HTML + facetas disponibles
    wp_send_json_success([
        'html'   => $html,
        'total'  => $found_total,
        'facets' => $facet_data,
    ]);
}

/**
 * AJAX Handler: Quick View Product
 */
add_action('wp_ajax_alto_aroma_quick_view', 'alto_aroma_quick_view_ajax');
add_action('wp_ajax_nopriv_alto_aroma_quick_view', 'alto_aroma_quick_view_ajax');

function alto_aroma_quick_view_ajax() {
    $product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
    if (!$product_id) wp_send_json_error('Producto no encontrado');

    $product = wc_get_product($product_id);
    if (!$product) wp_send_json_error('Producto no encontrado');

    ob_start();
    ?>
    <div class="qv-modal__content glass-panel" data-product-id="<?php echo esc_attr($product_id); ?>">
        <button class="qv-modal__close js-qv-close" aria-label="Cerrar">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        
        <div class="qv-modal__grid">
            <div class="qv-modal__image">
                <?php echo $product->get_image('large'); ?>
            </div>
            <div class="qv-modal__info">
                <h2 class="qv-modal__title"><?php echo esc_html($product->get_name()); ?></h2>
                <div class="qv-modal__price"><?php echo $product->get_price_html(); ?></div>
                <div class="qv-modal__desc">
                    <?php echo wp_kses_post($product->get_short_description()); ?>
                </div>
                
                <?php
                $nota_corazon = get_post_meta($product_id, '_nota_corazon', true);
                if ($nota_corazon): ?>
                    <div class="qv-modal__meta">
                        <strong>Notas:</strong> <?php echo esc_html($nota_corazon); ?>
                    </div>
                <?php endif; ?>

                <div class="qv-modal__actions">
                    <a href="<?php echo esc_url($product->get_permalink()); ?>" class="qv-modal__link">
                        <?php esc_html_e('Ver detalles completos', 'alto-aroma'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php
    $html = ob_get_clean();
    wp_send_json_success(['html' => $html]);
}

/**
 * AJAX Handler: Get Quiz Recommendations
 */
add_action('wp_ajax_alto_aroma_quiz_recommendations', 'alto_aroma_quiz_recommendations_ajax');
add_action('wp_ajax_nopriv_alto_aroma_quiz_recommendations', 'alto_aroma_quiz_recommendations_ajax');

function alto_aroma_quiz_recommendations_ajax() {
    $gender    = isset($_POST['gender']) ? sanitize_text_field($_POST['gender']) : '';
    $moment    = isset($_POST['moment']) ? sanitize_text_field($_POST['moment']) : '';
    $family    = isset($_POST['family']) ? sanitize_text_field($_POST['family']) : '';
    $intensity = isset($_POST['intensity']) ? sanitize_text_field($_POST['intensity']) : '';

    // Algoritmo de recomendación simple basado en taxonomías y metadatos
    $args = [
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 3,
        'tax_query'      => ['relation' => 'OR'],
    ];

    // Intentar filtrar por familia olfativa (categoría)
    if ($family) {
        $args['tax_query'][] = [
            'taxonomy' => 'product_cat',
            'field'    => 'slug',
            'terms'    => $family,
        ];
    }

    // Intentar filtrar por género (tag)
    if ($gender) {
        $args['tax_query'][] = [
            'taxonomy' => 'product_tag',
            'field'    => 'slug',
            'terms'    => $gender,
        ];
    }

    $query = new WP_Query($args);

    ob_start();
    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
            get_template_part('templates/product-card');
        endwhile;
    else :
        // Fallback: mostrar productos destacados si no hay coincidencias exactas
        $fallback_args = [
            'post_type'      => 'product',
            'posts_per_page' => 3,
            'meta_key'       => '_featured',
            'meta_value'     => 'yes',
        ];
        $fallback_query = new WP_Query($fallback_args);
        while ($fallback_query->have_posts()) : $fallback_query->the_post();
            get_template_part('templates/product-card');
        endwhile;
        wp_reset_postdata();
    endif;
    wp_reset_postdata();

    $html = ob_get_clean();
    wp_send_json_success(['html' => $html]);
}
