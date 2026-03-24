<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0A0A0A">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary">
    <?php esc_html_e('Saltar al contenido', 'alto-aroma'); ?>
</a>

<header id="masthead" class="site-header" role="banner">
    <div class="container header__inner">

        <!-- LOGO -->
        <a href="<?php echo esc_url(home_url('/')); ?>"
           class="site-branding js-magnetic"
           aria-label="<?php echo esc_attr(get_bloginfo('name') . ' — ' . __('Ir a inicio', 'alto-aroma')); ?>">
            <?php if (has_custom_logo()): ?>
                <?php the_custom_logo(); ?>
            <?php
else: ?>
                <span class="site-title">
                    <span class="site-title__main"><?php esc_html_e('Alto Aroma', 'alto-aroma'); ?></span>
                </span>
            <?php
endif; ?>
        </a>

        <!-- NAVEGACIÓN
             Si el admin asigna un menú en "primary" → lo usa.
             Si no → menú automático con anclas a secciones de la home.
        -->
        <nav class="primary-navigation" id="primary-navigation" role="navigation"
             aria-label="<?php esc_attr_e('Menú principal', 'alto-aroma'); ?>">

            <?php if (has_nav_menu('primary')): ?>

                <?php wp_nav_menu([
        'theme_location' => 'primary',
        'menu_class' => 'nav-menu',
        'container' => false,
        'depth' => 2,
        'fallback_cb' => false,
    ]); ?>

            <?php
else: ?>
                <?php
    $home = home_url('/');
    $shop_url = function_exists('wc_get_page_id') ? get_permalink(wc_get_page_id('shop')) : home_url('/tienda');
    $is_home = is_front_page();

    // Categorías para el desplegable
    $uncategorized = get_term_by('slug', 'uncategorized', 'product_cat');
    $exc = ($uncategorized && !is_wp_error($uncategorized)) ? [$uncategorized->term_id] : [];
    $cats = get_terms(['taxonomy' => 'product_cat', 'hide_empty' => false, 'exclude' => $exc, 'orderby' => 'menu_order', 'number' => 10]);
?>
                <ul class="nav-menu">

                    <li class="nav-item <?php echo $is_home ? 'current-menu-item' : ''; ?>">
                        <a href="<?php echo esc_url($home . '#Inicio'); ?>" class="nav-link">
                            <?php esc_html_e('Inicio', 'alto-aroma'); ?>
                        </a>
                    </li>

                    <li class="nav-item <?php echo is_page('guia-de-fragancias') ? 'current-menu-item' : ''; ?>">
                        <a href="<?php echo esc_url( home_url( '/index.php/guia-de-fragancias' ) ); ?>" class="nav-link">
                            <?php esc_html_e('Guía', 'alto-aroma'); ?>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo esc_url( home_url( '/index.php/contacto' ) ); ?>" class="nav-link">
                            <?php esc_html_e('Contacto', 'alto-aroma'); ?>
                        </a>
                    </li>

                    <li class="nav-item menu-item-has-children <?php echo(function_exists('is_shop') && (is_shop() || is_product_category())) ? 'current-menu-item' : ''; ?>">
                        <a href="<?php echo esc_url($shop_url); ?>" class="nav-link">
                            <?php esc_html_e('Tienda', 'alto-aroma'); ?>
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                        </a>
                        <?php if (!is_wp_error($cats) && $cats): ?>
                        <ul class="sub-menu">
                            <?php foreach ($cats as $cat): ?>
                            <li>
                                <a href="<?php echo esc_url(get_term_link($cat)); ?>">
                                    <?php echo esc_html($cat->name); ?>
                                </a>
                            </li>
                            <?php
        endforeach; ?>
                        </ul>
                        <?php
    endif; ?>
                    </li>

                </ul>
            <?php
endif; ?>

        </nav><!-- .primary-navigation -->

        <!-- ACCIONES -->
        <div class="header__actions">

            <?php if (function_exists('WC')): ?>
            <div class="header__cart-menu">

                <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>"
                   class="header__icon-btn"
                   aria-label="<?php esc_attr_e('Mi cuenta', 'alto-aroma'); ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    <span class="header__text-label"><?php esc_html_e('Cuenta', 'alto-aroma'); ?></span>
                </a>

                <a href="<?php echo esc_url(wc_get_cart_url()); ?>"
                   class="header__icon-btn js-cart-icon"
                   aria-label="<?php echo esc_attr(sprintf(__('Carrito — %d productos', 'alto-aroma'), WC()->cart ? WC()->cart->get_cart_contents_count() : 0)); ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                    <?php echo alto_aroma_cart_count(); // phpcs:ignore ?>
                    <span class="header__text-label"><?php esc_html_e('Carrito', 'alto-aroma'); ?></span>
                </a>

                <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_checkout_page_id'))); ?>"
                   class="header__btn-checkout btn btn--outline btn--sm js-magnetic"
                   aria-label="<?php esc_attr_e('Finalizar compra', 'alto-aroma'); ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <?php esc_html_e('Comprar', 'alto-aroma'); ?>
                </a>

            </div>
            <?php
endif; ?>

            <!-- Hamburguesa mobile -->
            <button class="menu-toggle js-menu-toggle"
                    id="menu-toggle"
                    aria-controls="primary-navigation"
                    aria-expanded="false"
                    aria-label="<?php esc_attr_e('Abrir menú', 'alto-aroma'); ?>">
                <span></span>
                <span></span>
                <span></span>
            </button>

        </div><!-- .header__actions -->

    </div><!-- .header__inner -->
</header><!-- #masthead -->

<div class="mobile-menu-backdrop js-mobile-menu-backdrop" hidden></div>

<!-- ============================================================
     CARRITO FLOTANTE (MINI CARRITO MODAL)
     ============================================================ -->
<div class="cart-drawer" id="cart-drawer" aria-hidden="true">
    <!-- Overlay de fondo -->
    <div class="cart-drawer__overlay js-cart-drawer-overlay" tabindex="-1"></div>
    
    <!-- Panel lateral del carrito -->
    <div class="cart-drawer__panel" role="dialog" aria-modal="true" aria-labelledby="cart-drawer-title" tabindex="-1">
        <!-- Header del drawer -->
        <div class="cart-drawer__header">
            <h2 class="cart-drawer__title" id="cart-drawer-title">
                <?php esc_html_e('Tu Carrito', 'alto-aroma'); ?>
            </h2>
            <button class="cart-drawer__close js-cart-drawer-close" aria-label="<?php esc_attr_e('Cerrar carrito', 'alto-aroma'); ?>">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <!-- Contenido del carrito -->
        <div class="cart-drawer__content js-cart-drawer-content">
            <!-- Los productos se cargan dinámicamente aquí -->
            <div style="text-align: center; padding: var(--space-lg);">
                <p class="text-grey"><?php esc_html_e('Cargando carrito...', 'alto-aroma'); ?></p>
            </div>
        </div>

        <!-- Footer con total y botón checkout -->
        <div class="cart-drawer__footer js-cart-drawer-footer">
            <!-- Se actualizará dinámicamente -->
        </div>
    </div>
</div>

