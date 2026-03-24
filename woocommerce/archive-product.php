<?php
/**
 * Alto Aroma — Catálogo con sidebar Idea 3 (pills compactas)
 *
 * Filtros: categoría, etiquetas, precio, valoración, disponibilidad.
 * Todo funciona mediante recarga con parámetros GET — sin plugins.
 *
 * @package AltoAroma
 */
defined( 'ABSPATH' ) || exit;

get_header();

/* ─────────────────────────────────────────────
   DATOS BASE
───────────────────────────────────────────── */
$current_cat = is_product_category() ? get_queried_object() : null;
$shop_url    = get_permalink( wc_get_page_id( 'shop' ) );

// Parámetros GET activos
$filter_cats   = array_map( 'absint',       (array) ( $_GET['filter_cat']   ?? [] ) );
$filter_tags   = array_map( 'sanitize_key', (array) ( $_GET['filter_tag']   ?? [] ) );
$filter_rating = absint( $_GET['filter_rating']    ?? 0 );
$filter_stock  = sanitize_key( $_GET['filter_stock'] ?? '' );
$filter_price_min = absint( $_GET['filter_price_min'] ?? 0 );
$filter_price_max = absint( $_GET['filter_price_max'] ?? 0 );
$current_orderby = sanitize_key( $_GET['orderby'] ?? 'menu_order' );

// Si estamos en una página de categoría WooCommerce, pre-seleccionarla
if ( $current_cat && empty( $filter_cats ) ) {
    $filter_cats = [ $current_cat->term_id ];
}

// Todas las categorías (excluye "sin categoría")
$uncategorized = get_term_by( 'slug', 'uncategorized', 'product_cat' );
$exc_ids       = ( $uncategorized && ! is_wp_error( $uncategorized ) ) ? [ $uncategorized->term_id ] : [];
$all_cats      = get_terms( [
    'taxonomy'   => 'product_cat',
    'hide_empty' => false,
    'exclude'    => $exc_ids,
    'orderby'    => 'menu_order',
] );
if ( is_wp_error( $all_cats ) ) $all_cats = [];

// Todas las etiquetas de producto
$all_tags = get_terms( [
    'taxonomy'   => 'product_tag',
    'hide_empty' => true,
    'orderby'    => 'count',
    'order'      => 'DESC',
    'number'     => 20,
] );
if ( is_wp_error( $all_tags ) ) $all_tags = [];

// Rango de precio global (para mostrar en slider)
$price_min_global = (int) get_option( 'woocommerce_price_filter_min', 0 );
$price_max_global = (int) get_option( 'woocommerce_price_filter_max', 1000 );
// Calcular rango real de productos
$prices = $GLOBALS['wpdb']->get_row(
    "SELECT MIN(meta_value+0) as min_price, MAX(meta_value+0) as max_price
     FROM {$GLOBALS['wpdb']->postmeta}
     WHERE meta_key = '_price' AND meta_value != ''"
);
$price_min_global = $prices ? max( 0, (int) $prices->min_price )        : 0;
$price_max_global = $prices ? max( 100, (int) $prices->max_price + 50 ) : 1000;
$active_min = $filter_price_min ?: $price_min_global;
$active_max = $filter_price_max ?: $price_max_global;

// Contar filtros activos
$active_count = 0;
if ( $filter_cats   ) $active_count += count( $filter_cats );
if ( $filter_tags   ) $active_count += count( $filter_tags );
if ( $filter_rating ) $active_count++;
if ( $filter_stock  ) $active_count++;
if ( $filter_price_min || $filter_price_max ) $active_count++;
?>

<main id="primary" class="site-main" role="main">
<div class="container" style="padding-block: var(--space-xl) var(--space-3xl);">
    <br>

    <?php woocommerce_breadcrumb(); ?>

    <div style="text-align:center; margin-bottom:var(--space-xl);">
        <span class="section__eyebrow"><?php esc_html_e( 'Nuestra Colección', 'alto-aroma' ); ?></span>
        <h1 style="font-family:var(--font-display); font-size:clamp(1.8rem,4vw,2.8rem); color:var(--color-white); margin-bottom:0;">
            <?php echo $current_cat ? esc_html( $current_cat->name ) : esc_html__( 'Todas las Fragancias', 'alto-aroma' ); ?>
        </h1>
        <hr class="section__divider" style="margin-top:var(--space-md);">
    </div>

    <!-- Botón toggle sidebar (solo mobile) -->
    <button class="sidebar-toggle-btn js-sidebar-toggle" aria-expanded="false"
            aria-controls="catalog-filter-form">
        <span style="display:flex;align-items:center;gap:8px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <line x1="4" y1="6" x2="20" y2="6"/>
                <line x1="8" y1="12" x2="20" y2="12"/>
                <line x1="12" y1="18" x2="20" y2="18"/>
            </svg>
            <?php esc_html_e( 'Filtrar', 'alto-aroma' ); ?>
            <?php if ( $active_count ) : ?>
            <span class="filter-active-badge"><?php echo esc_html( $active_count ); ?></span>
            <?php endif; ?>
        </span>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <polyline points="6 9 12 15 18 9"/>
        </svg>
    </button>
    <!-- Overlay para cerrar sidebar en mobile -->
    <div class="sidebar-overlay" aria-hidden="true"></div>

    <div class="catalog-layout">

        <!-- ══════════════════════════════════════
             SIDEBAR — PILLS (IDEA 3)
        ══════════════════════════════════════ -->
        <aside class="catalog-sidebar js-catalog-sidebar" role="complementary"
               aria-label="<?php esc_attr_e( 'Filtros del catálogo', 'alto-aroma' ); ?>">

            <form method="get" action="<?php echo esc_url( $shop_url ); ?>"
                  id="catalog-filter-form" class="catalog-filter-form">

                <!-- ── COLECCIONES ── -->
                <div class="filter-block">
                    <div class="filter-block__head js-filter-toggle">
                        <span class="filter-block__title">
                            <?php esc_html_e( 'Colección', 'alto-aroma' ); ?>
                        </span>
                        <svg class="filter-block__chevron" width="14" height="14" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </div>
                    <div class="filter-block__body">
                        <div class="filter-pills">
                            <!-- "Todas" -->
                            <label class="filter-pill <?php echo empty( $filter_cats ) ? 'filter-pill--active' : ''; ?>">
                                <input type="checkbox" name="filter_cat[]" value="0"
                                       class="filter-pill__input js-pill-all-cats"
                                       <?php echo empty( $filter_cats ) ? 'checked' : ''; ?>>
                                <?php esc_html_e( 'Todas', 'alto-aroma' ); ?>
                            </label>
                            <?php foreach ( $all_cats as $cat ) :
                                $active = in_array( $cat->term_id, $filter_cats, true );
                            ?>
                            <label class="filter-pill <?php echo $active ? 'filter-pill--active' : ''; ?>">
                                <input type="checkbox" name="filter_cat[]"
                                       value="<?php echo esc_attr( $cat->term_id ); ?>"
                                       class="filter-pill__input js-pill-cat"
                                       <?php checked( $active ); ?>>
                                <?php echo esc_html( $cat->name ); ?>
                                <span class="filter-pill__count"><?php echo esc_html( $cat->count ); ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- ── ETIQUETAS ── -->
                <?php if ( $all_tags ) : ?>
                <div class="filter-block">
                    <div class="filter-block__head js-filter-toggle">
                        <span class="filter-block__title">
                            <?php esc_html_e( 'Etiquetas', 'alto-aroma' ); ?>
                        </span>
                        <svg class="filter-block__chevron" width="14" height="14" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </div>
                    <div class="filter-block__body">
                        <div class="filter-pills">
                            <?php foreach ( $all_tags as $tag ) :
                                $active = in_array( $tag->slug, $filter_tags, true );
                            ?>
                            <label class="filter-pill <?php echo $active ? 'filter-pill--active' : ''; ?>">
                                <input type="checkbox" name="filter_tag[]"
                                       value="<?php echo esc_attr( $tag->slug ); ?>"
                                       class="filter-pill__input"
                                       <?php checked( $active ); ?>>
                                <?php echo esc_html( $tag->name ); ?>
                                <span class="filter-pill__count"><?php echo esc_html( $tag->count ); ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- ── PRECIO ── -->
                <div class="filter-block">
                    <div class="filter-block__head js-filter-toggle">
                        <span class="filter-block__title">
                            <?php esc_html_e( 'Precio', 'alto-aroma' ); ?>
                        </span>
                        <svg class="filter-block__chevron" width="14" height="14" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </div>
                    <div class="filter-block__body">
                        <div class="price-filter">
                            <div class="price-filter__labels">
                                <span>S/ <span id="price-min-label"><?php echo esc_html( $active_min ); ?></span></span>
                                <span>S/ <span id="price-max-label"><?php echo esc_html( $active_max ); ?></span></span>
                            </div>
                            <div class="price-filter__slider"
                                 id="price-slider"
                                 data-min="<?php echo esc_attr( $price_min_global ); ?>"
                                 data-max="<?php echo esc_attr( $price_max_global ); ?>"
                                 data-current-min="<?php echo esc_attr( $active_min ); ?>"
                                 data-current-max="<?php echo esc_attr( $active_max ); ?>"></div>
                            <input type="hidden" name="filter_price_min" id="price-min-input" value="<?php echo esc_attr( $active_min ); ?>">
                            <input type="hidden" name="filter_price_max" id="price-max-input" value="<?php echo esc_attr( $active_max ); ?>">
                        </div>
                    </div>
                </div>

                <!-- ── VALORACIÓN ── -->
                <div class="filter-block">
                    <div class="filter-block__head js-filter-toggle">
                        <span class="filter-block__title">
                            <?php esc_html_e( 'Valoración', 'alto-aroma' ); ?>
                        </span>
                        <svg class="filter-block__chevron" width="14" height="14" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </div>
                    <div class="filter-block__body">
                        <div class="rating-filters">
                            <?php foreach ( [ 5, 4, 3 ] as $stars ) : ?>
                            <label class="rating-row <?php echo $filter_rating === $stars ? 'rating-row--active' : ''; ?>">
                                <input type="radio" name="filter_rating" value="<?php echo esc_attr( $stars ); ?>"
                                       class="filter-pill__input"
                                       <?php checked( $filter_rating, $stars ); ?>>
                                <span class="rating-stars">
                                    <?php
                                    for ( $i = 1; $i <= 5; $i++ ) {
                                        echo $i <= $stars ? '★' : '☆';
                                    }
                                    ?>
                                </span>
                                <span class="rating-label">
                                    <?php echo $stars < 5 ? esc_html( $stars . '+ ' . __( 'estrellas', 'alto-aroma' ) ) : esc_html__( '5 estrellas', 'alto-aroma' ); ?>
                                </span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- ── DISPONIBILIDAD ── -->
                <div class="filter-block">
                    <div class="filter-block__head js-filter-toggle">
                        <span class="filter-block__title">
                            <?php esc_html_e( 'Disponibilidad', 'alto-aroma' ); ?>
                        </span>
                        <svg class="filter-block__chevron" width="14" height="14" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </div>
                    <div class="filter-block__body">
                        <div class="filter-pills">
                            <label class="filter-pill <?php echo $filter_stock === 'instock' ? 'filter-pill--active' : ''; ?>">
                                <input type="checkbox" name="filter_stock" value="instock"
                                       class="filter-pill__input"
                                       <?php checked( $filter_stock, 'instock' ); ?>>
                                <?php esc_html_e( 'En stock', 'alto-aroma' ); ?>
                            </label>
                            <label class="filter-pill <?php echo $filter_stock === '' && ! $filter_rating && empty( $filter_cats ) && empty( $filter_tags ) ? '' : ''; ?>">
                                <input type="checkbox" name="filter_stock" value="onbackorder"
                                       class="filter-pill__input"
                                       <?php checked( $filter_stock, 'onbackorder' ); ?>>
                                <?php esc_html_e( 'Bajo pedido', 'alto-aroma' ); ?>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- ── BOTONES ── -->
                <div class="filter-actions">
                    <select id="catalog-orderby" name="orderby" class="catalog-orderby-select" style="width:100%; margin-bottom: var(--space-md);">
                        <option value="menu_order" <?php selected( $current_orderby, 'menu_order' ); ?>><?php esc_html_e( 'Por defecto', 'alto-aroma' ); ?></option>
                        <option value="popularity" <?php selected( $current_orderby, 'popularity' ); ?>><?php esc_html_e( 'Popularidad', 'alto-aroma' ); ?></option>
                        <option value="rating" <?php selected( $current_orderby, 'rating' ); ?>><?php esc_html_e( 'Mejor valorados', 'alto-aroma' ); ?></option>
                        <option value="date" <?php selected( $current_orderby, 'date' ); ?>><?php esc_html_e( 'Más recientes', 'alto-aroma' ); ?></option>
                        <option value="price" <?php selected( $current_orderby, 'price' ); ?>><?php esc_html_e( 'Precio: menor a mayor', 'alto-aroma' ); ?></option>
                        <option value="price-desc" <?php selected( $current_orderby, 'price-desc' ); ?>><?php esc_html_e( 'Precio: mayor a menor', 'alto-aroma' ); ?></option>
                    </select>

                    <button type="submit" class="btn btn--primary btn--full btn--sm">
                        <?php
                        printf(
                            '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg> %s',
                            esc_html__( 'Ver resultados', 'alto-aroma' )
                        );
                        if ( $active_count ) {
                            echo ' <span class="filter-active-badge">' . esc_html( $active_count ) . '</span>';
                        }
                        ?>
                    </button>
                    <a href="<?php echo esc_url( $shop_url ); ?>"
                       class="filter-clear-btn">
                        <?php esc_html_e( 'Limpiar filtros', 'alto-aroma' ); ?>
                    </a>
                </div>

            </form><!-- #catalog-filter-form -->

        </aside><!-- .catalog-sidebar -->


        <!-- ══════════════════════════════════════
             ÁREA DE PRODUCTOS
        ══════════════════════════════════════ -->
        <div class="catalog-main">

            <?php if ( $active_count ) : ?>
            <!-- Chips de filtros activos -->
            <div class="active-filters">
                <span class="active-filters__label">
                    <?php esc_html_e( 'Filtros activos:', 'alto-aroma' ); ?>
                </span>
                <?php foreach ( $filter_cats as $cid ) :
                    $term = get_term( $cid, 'product_cat' );
                    if ( ! $term || is_wp_error( $term ) ) continue;
                    $new_cats = array_diff( $filter_cats, [ $cid ] );
                    $remove_url = alto_filter_url( $new_cats ? [ 'filter_cat' => $new_cats ] : [], $new_cats ? [] : [ 'filter_cat' ] );
                ?>
                <a href="<?php echo esc_url( $remove_url ); ?>" class="active-filter-chip">
                    <?php echo esc_html( $term->name ); ?> ×
                </a>
                <?php endforeach; ?>
                <?php foreach ( $filter_tags as $slug ) :
                    $term = get_term_by( 'slug', $slug, 'product_tag' );
                    if ( ! $term ) continue;
                    $new_tags = array_diff( $filter_tags, [ $slug ] );
                    $remove_url = alto_filter_url( $new_tags ? [ 'filter_tag' => $new_tags ] : [], $new_tags ? [] : [ 'filter_tag' ] );
                ?>
                <a href="<?php echo esc_url( $remove_url ); ?>" class="active-filter-chip">
                    <?php echo esc_html( $term->name ); ?> ×
                </a>
                <?php endforeach; ?>
                <?php if ( $filter_rating ) : ?>
                <a href="<?php echo esc_url( alto_filter_url( [], [ 'filter_rating' ] ) ); ?>" class="active-filter-chip">
                    <?php echo esc_html( $filter_rating ); ?>★+ ×
                </a>
                <?php endif; ?>
                <?php if ( $filter_stock ) : ?>
                <a href="<?php echo esc_url( alto_filter_url( [], [ 'filter_stock' ] ) ); ?>" class="active-filter-chip">
                    <?php echo esc_html( $filter_stock === 'instock' ? __( 'En stock', 'alto-aroma' ) : __( 'Bajo pedido', 'alto-aroma' ) ); ?> ×
                </a>
                <?php endif; ?>
                <?php if ( $filter_price_min || $filter_price_max ) : ?>
                <a href="<?php echo esc_url( alto_filter_url( [], [ 'filter_price_min', 'filter_price_max' ] ) ); ?>" class="active-filter-chip">
                    S/<?php echo esc_html( $active_min ); ?> – S/<?php echo esc_html( $active_max ); ?> ×
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if ( woocommerce_product_loop() ) : ?>

                <div class="catalog-toolbar">
                    <p class="catalog-count">
                        <?php
                        $total = (int) wc_get_loop_prop( 'total' );
                        printf(
                            esc_html( _n( '%d fragancia', '%d fragancias', $total, 'alto-aroma' ) ),
                            $total
                        );
                        ?>
                    </p>
                    <div class="catalog-sort"><?php woocommerce_catalog_ordering(); ?></div>
                </div>

                <?php woocommerce_product_loop_start(); ?>
                <div class="products-grid">
                    <?php while ( have_posts() ) :
                        the_post();
                        global $product;
                        $product = wc_get_product( get_the_ID() );
                        if ( ! $product ) continue;
                        get_template_part( 'templates/product-card' );
                    endwhile; ?>
                </div>
                <?php woocommerce_product_loop_end(); ?>

                <div style="margin-top:var(--space-2xl);"><?php woocommerce_pagination(); ?></div>

            <?php else : ?>
                <div style="text-align:center; padding:var(--space-3xl) 0;">
                    <p style="font-size:3rem;" aria-hidden="true">🔍</p>
                    <h2 style="font-family:var(--font-display); font-size:1.8rem; color:var(--color-white); margin-bottom:var(--space-md);">
                        <?php esc_html_e( 'Sin resultados con estos filtros', 'alto-aroma' ); ?>
                    </h2>
                    <a href="<?php echo esc_url( $shop_url ); ?>" class="btn btn--outline">
                        <?php esc_html_e( 'Ver todas las fragancias', 'alto-aroma' ); ?>
                    </a>
                </div>
            <?php endif; ?>

        </div><!-- .catalog-main -->

    </div><!-- .catalog-layout -->

</div><!-- .container -->
</main>

<?php get_footer(); ?>
