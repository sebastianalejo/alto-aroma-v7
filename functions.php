<?php
/**
 * Alto Aroma — functions.php
 *
 * Archivo principal del tema WordPress.
 * Define constantes, carga módulos y configura funcionalidades.
 *
 * @package AltoAroma
 * @version 1.0.0
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

// =============================================================================
// 1. CONSTANTES DEL TEMA
// =============================================================================
if ( ! defined( 'ALTO_AROMA_VERSION' ) ) {
    define( 'ALTO_AROMA_VERSION',   '1.0.3' );
    define( 'ALTO_AROMA_DIR',       get_template_directory() );
    define( 'ALTO_AROMA_URI',       get_template_directory_uri() );
    define( 'ALTO_AROMA_ASSETS',    ALTO_AROMA_URI . '/assets' );
    define( 'ALTO_AROMA_INC',       ALTO_AROMA_DIR . '/inc' );
}



// =============================================================================
// 2. CARGAR MÓDULOS INTERNOS
// =============================================================================
/**
 * Módulos del tema que se cargan en orden:
 * - Setup de categorías de productos
 * - Configuración de envíos (Perú)
 */
if ( file_exists( ALTO_AROMA_INC . '/setup-categories.php' ) ) {
    require_once ALTO_AROMA_INC . '/setup-categories.php';
}
if ( file_exists( ALTO_AROMA_INC . '/woocommerce-shipping-peru.php' ) ) {
    require_once ALTO_AROMA_INC . '/woocommerce-shipping-peru.php';
}
if ( file_exists( ALTO_AROMA_INC . '/category-images.php' ) ) {
    require_once ALTO_AROMA_INC . '/category-images.php';
}
if ( file_exists( ALTO_AROMA_INC . '/reservas.php' ) ) {
    require_once ALTO_AROMA_INC . '/reservas.php';
}

if ( file_exists( ALTO_AROMA_INC . '/ajax.php' ) ) {
    require_once ALTO_AROMA_INC . '/ajax.php';
}
if ( file_exists( ALTO_AROMA_INC . '/shortcodes.php' ) ) {
    require_once ALTO_AROMA_INC . '/shortcodes.php';
}

// =============================================================================
// 3. SETUP DEL TEMA
// =============================================================================
/**
 * Configura las características soportadas por el tema.
 * Se ejecuta en el hook 'after_setup_theme' con prioridad 10.
 */
if ( ! function_exists( 'alto_aroma_setup' ) ) {
    function alto_aroma_setup() {
        // Soporte para traducciones
        load_theme_textdomain( 'alto-aroma', ALTO_AROMA_DIR . '/languages' );

        // RSS automático
        add_theme_support( 'automatic-feed-links' );

        // Título gestionado por WordPress
        add_theme_support( 'title-tag' );

        // Imagen destacada / featured image
        add_theme_support( 'post-thumbnails' );
        set_post_thumbnail_size( 800, 800, true );

        // Tamaños de imagen personalizados
        add_image_size( 'alto-product-card',    600, 600, true  );
        add_image_size( 'alto-product-hero',   1200, 900, true  );
        add_image_size( 'alto-category-card',   500, 700, true  );
        add_image_size( 'alto-banner',         1920, 900, true  );

        // Soporte HTML5
        add_theme_support( 'html5', [
            'search-form', 'comment-form', 'comment-list',
            'gallery', 'caption', 'style', 'script',
        ] );

        // Fondo personalizado
        add_theme_support( 'custom-background', [
            'default-color' => '0A0A0A',
        ] );

        // Logo personalizable (Customizer)
        add_theme_support( 'custom-logo', [
            'height'      => 80,
            'width'       => 220,
            'flex-height' => true,
            'flex-width'  => true,
        ] );

        // Soporte WooCommerce
        if ( class_exists( 'WooCommerce' ) ) {
            add_theme_support( 'woocommerce', [
                'thumbnail_image_width' => 600,
                'gallery_thumbnail_image_width' => 150,
                'product_grid' => [
                    'default_rows'    => 4,
                    'min_rows'        => 1,
                    'max_rows'        => 10,
                    'default_columns' => 3,
                    'min_columns'     => 2,
                    'max_columns'     => 4,
                ],
            ] );
            add_theme_support( 'wc-product-gallery-zoom' );
            add_theme_support( 'wc-product-gallery-lightbox' );
            add_theme_support( 'wc-product-gallery-slider' );
        }

        // Menús de navegación
        register_nav_menus( [
            'primary'   => __( 'Menú Principal', 'alto-aroma' ),
            'footer'    => __( 'Menú Footer', 'alto-aroma' ),
            'mobile'    => __( 'Menú Móvil', 'alto-aroma' ),
            'top-bar'   => __( 'Barra Superior', 'alto-aroma' ),
        ] );
    }
}
add_action( 'after_setup_theme', 'alto_aroma_setup' );

/**
 * Establece el ancho de contenido global.
 */
if ( ! function_exists( 'alto_aroma_content_width' ) ) {
    function alto_aroma_content_width() {
        $GLOBALS['content_width'] = apply_filters( 'alto_aroma_content_width', 1320 );
    }
}
add_action( 'after_setup_theme', 'alto_aroma_content_width', 0 );

// =============================================================================
// 4. SCRIPTS Y ESTILOS
// =============================================================================
/**
 * Registra y encola los scripts y estilos del tema.
 */
if ( ! function_exists( 'alto_aroma_scripts' ) ) {
    function alto_aroma_scripts() {
        $style_file = get_stylesheet_directory() . '/style.min.css';
        $style_uri  = file_exists( $style_file )
            ? get_template_directory_uri() . '/style.min.css'
            : get_stylesheet_uri();

        $extra_file = ALTO_AROMA_DIR . '/assets/css/extra.min.css';
        $extra_uri  = file_exists( $extra_file )
            ? ALTO_AROMA_ASSETS . '/css/extra.min.css'
            : ALTO_AROMA_ASSETS . '/css/extra.css';

        // Google Fonts optimizadas: menos variantes para reducir bloqueo de render.
        $fonts_url = 'https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&family=Cormorant+Garamond:wght@600;700&family=Jost:wght@400;500;600&display=swap';
        wp_enqueue_style( 'alto-aroma-fonts', $fonts_url, [], ALTO_AROMA_VERSION );

        // Hoja de estilos principal
        wp_enqueue_style(
            'alto-aroma-style',
            $style_uri,
            [ 'alto-aroma-fonts' ],
            ALTO_AROMA_VERSION
        );

        $mobile_fixes_deps = [ 'alto-aroma-style' ];

        if ( is_front_page() ) {
            // CSS liviano para portada para reducir bytes no usados.
            wp_enqueue_style(
                'alto-aroma-home-critical',
                ALTO_AROMA_ASSETS . '/css/home-critical.min.css',
                [ 'alto-aroma-style' ],
                ALTO_AROMA_VERSION
            );

            $mobile_fixes_deps = [ 'alto-aroma-home-critical' ];
        } else {
            // Estilos adicionales (WooCommerce overrides, animaciones, etc.).
            wp_enqueue_style(
                'alto-aroma-extra',
                $extra_uri,
                [ 'alto-aroma-style' ],
                ALTO_AROMA_VERSION
            );

            $mobile_fixes_deps = [ 'alto-aroma-extra' ];
        }

        // Correcciones mobile al final para mantener el mismo diseño en Home e internas.
        wp_enqueue_style(
            'alto-aroma-mobile-fixes',
            ALTO_AROMA_ASSETS . '/css/mobile-fixes.css',
            $mobile_fixes_deps,
            ALTO_AROMA_VERSION
        );

        // Script principal: en portada cargamos una versión reducida.
        $main_script_handle = 'alto-aroma-main';
        if ( is_front_page() ) {
            $main_script_handle = 'alto-aroma-home-lite';
            wp_enqueue_script(
                $main_script_handle,
                ALTO_AROMA_ASSETS . '/js/home-lite.js',
                [ 'jquery' ],
                ALTO_AROMA_VERSION,
                [
                    'in_footer' => true,
                    'strategy'  => 'defer',
                ]
            );
        } else {
            wp_enqueue_script(
                $main_script_handle,
                ALTO_AROMA_ASSETS . '/js/main.js',
                [ 'jquery' ],
                ALTO_AROMA_VERSION,
                [
                    'in_footer' => true,
                    'strategy'  => 'defer',
                ]
            );
        }

        // Localización para AJAX y datos de tema
        wp_localize_script( $main_script_handle, 'altoAromaData', [
            'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
            'nonce'     => wp_create_nonce( 'alto_aroma_nonce' ),
            'cartUrl'     => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
            'checkoutUrl' => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '',
            'siteUrl'   => get_site_url(),
            'currency'  => function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : '',
            'i18n'      => [
                'addedToCart'  => __( 'Añadido al carrito', 'alto-aroma' ),
                'viewCart'     => __( 'Ver carrito', 'alto-aroma' ),
                'errorMsg'     => __( 'Ha ocurrido un error. Intente nuevamente.', 'alto-aroma' ),
            ],
        ] );

        // Script de comentarios (solo si se usan)
        if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
            wp_enqueue_script( 'comment-reply' );
        }

        // Script de filtros automáticos (catálogo)
        if ( is_shop() || is_product_category() || is_product_tag() ) {
            wp_enqueue_script( 'jquery-ui-slider' );

            wp_enqueue_script(
                'alto-aroma-auto-filter',
                ALTO_AROMA_ASSETS . '/js/auto-filter.js',
                [ 'jquery', 'jquery-ui-slider' ],
                ALTO_AROMA_VERSION,
                [
                    'in_footer' => true,
                    'strategy'  => 'defer',
                ]
            );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'alto_aroma_scripts' );

/**
 * Descarga assets globales de WooCommerce no necesarios en portada.
 */
if ( ! function_exists( 'alto_aroma_frontpage_dequeue_wc_assets' ) ) {
    function alto_aroma_frontpage_dequeue_wc_assets() {
        if ( ! is_front_page() || is_admin() ) {
            return;
        }

        $style_handles = [
            'woocommerce-layout',
            'woocommerce-smallscreen',
            'woocommerce-general',
            'wc-blocks-style',
            'wc-blocks-vendors-style',
            'wc-blocks-packages-style',
            'select2',
            'selectWoo',
        ];

        foreach ( $style_handles as $handle ) {
            wp_dequeue_style( $handle );
            wp_deregister_style( $handle );
        }

        $script_handles = [
            'wc-add-to-cart',
            'wc-cart-fragments',
            'woocommerce',
            'js-cookie',
            'selectWoo',
            'sourcebuster-js',
            'wc-order-attribution',
            'wc-orders-attribution',
        ];

        foreach ( $script_handles as $handle ) {
            wp_dequeue_script( $handle );

            // Mantener el registro del handle 'woocommerce' para no romper dependencias de terceros.
            if ( 'woocommerce' !== $handle ) {
                wp_deregister_script( $handle );
            }
        }
    }
}
add_action( 'wp_enqueue_scripts', 'alto_aroma_frontpage_dequeue_wc_assets', 100 );

/**
 * Mejora compatibilidad con bfcache evitando directivas demasiado estrictas.
 */
if ( ! function_exists( 'alto_aroma_bfcache_headers' ) ) {
    function alto_aroma_bfcache_headers() {
        if ( is_admin() ) {
            return;
        }

        header_remove( 'Pragma' );
        header( 'Cache-Control: no-cache, max-age=0, must-revalidate', true );
    }
}
add_action( 'send_headers', 'alto_aroma_bfcache_headers', 20 );

/**
 * Preload de imagen hero para mejorar LCP en portada.
 */
if ( ! function_exists( 'alto_aroma_preload_hero_image' ) ) {
    function alto_aroma_preload_hero_image() {
        if ( is_admin() || ! is_front_page() ) {
            return;
        }

        $hero_default_webp = get_template_directory_uri() . '/assets/hero-bg.webp';
        $hero_default_png  = get_template_directory_uri() . '/assets/hero-bg.png';
        $hero_img          = get_theme_mod( 'alto_hero_image', $hero_default_webp );

        // Compatibilidad: si quedó guardado el default antiguo en PNG, usa WebP.
        if ( $hero_default_png === $hero_img ) {
            $hero_img = $hero_default_webp;
        }
        if ( empty( $hero_img ) ) {
            return;
        }

        $hero_id = attachment_url_to_postid( $hero_img );
        if ( $hero_id ) {
            $hero_size = wp_is_mobile() ? 'large' : 'alto-banner';
            $hero_src = wp_get_attachment_image_src( $hero_id, $hero_size );
            $hero_srcset = wp_get_attachment_image_srcset( $hero_id, $hero_size );

            if ( ! empty( $hero_src[0] ) ) {
                echo '<link rel="preload" as="image" fetchpriority="high" href="' . esc_url( $hero_src[0] ) . '"';
                if ( ! empty( $hero_srcset ) ) {
                    echo ' imagesrcset="' . esc_attr( $hero_srcset ) . '" imagesizes="100vw"';
                }
                echo '>';
                return;
            }
        }

        echo '<link rel="preload" as="image" fetchpriority="high" href="' . esc_url( $hero_img ) . '">';
    }
}
add_action( 'wp_head', 'alto_aroma_preload_hero_image', 5 );

/**
 * Oculta el item "Colecciones" del menú principal.
 */
function alto_aroma_remove_colecciones_menu_item( $items, $args ) {
    if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
        return $items;
    }

    $filtered_items = [];
    foreach ( $items as $item ) {
        $title = wp_strip_all_tags( $item->title );
        if ( 0 === strcasecmp( trim( $title ), 'Colecciones' ) ) {
            continue;
        }
        $filtered_items[] = $item;
    }

    return $filtered_items;
}
add_filter( 'wp_nav_menu_objects', 'alto_aroma_remove_colecciones_menu_item', 10, 2 );

// =============================================================================
// 5. WIDGETS Y SIDEBARS
// =============================================================================
/**
 * Registra los sidebars y áreas de widgets del tema.
 */
if ( ! function_exists( 'alto_aroma_widgets_init' ) ) {
    function alto_aroma_widgets_init() {
        // Sidebar para el catálogo (archivos de WooCommerce)
        register_sidebar( [
            'name'          => __( 'Catálogo — Sidebar', 'alto-aroma' ),
            'id'            => 'shop-sidebar',
            'description'   => __( 'Widgets para la barra lateral del catálogo.', 'alto-aroma' ),
            'before_widget' => '<div id="%1$s" class="sidebar-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="sidebar-widget__title">',
            'after_title'   => '</h3>',
        ] );

        // Columnas del footer (2, 3, 4)
        for ( $i = 2; $i <= 4; $i++ ) {
            register_sidebar( [
                /* translators: %d: número de columna */
                'name'          => sprintf( __( 'Footer — Columna %d', 'alto-aroma' ), $i ),
                'id'            => "footer-col-{$i}",
                'description'   => sprintf( __( 'Widgets para columna %d del footer.', 'alto-aroma' ), $i ),
                'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
                'after_widget'  => '</div>',
                'before_title'  => '<h4 class="footer__col-title">',
                'after_title'   => '</h4>',
            ] );
        }
    }
}
add_action( 'widgets_init', 'alto_aroma_widgets_init' );

// =============================================================================
// 6. MENÚS - FUNCIONALIDADES
// =============================================================================
/**
 * Oculta las páginas WooCommerce del menú principal.
 * (Carrito, Checkout, Mi Cuenta)
 */
if ( ! function_exists( 'alto_aroma_hide_wc_menu_items' ) ) {
    function alto_aroma_hide_wc_menu_items( $classes, $item, $args, $depth ) {
        if ( $args->theme_location === 'primary' && function_exists( 'WC' ) ) {
            $cart_page_id     = wc_get_page_id( 'cart' );
            $checkout_page_id = wc_get_page_id( 'checkout' );
            $account_page_id  = get_option( 'woocommerce_myaccount_page_id' );

            if ( $item->object_id === $cart_page_id ||
                 $item->object_id === $checkout_page_id ||
                 $item->object_id === $account_page_id ) {
                $classes[] = 'menu-hidden-item';
            }
        }
        return $classes;
    }
}
add_filter( 'nav_menu_css_class', 'alto_aroma_hide_wc_menu_items', 10, 4 );

/**
 * Inyecta CSS para ocultar items del menú.
 */
if ( ! function_exists( 'alto_aroma_hide_menu_css' ) ) {
    function alto_aroma_hide_menu_css() {
        echo '<style>
            .menu-hidden-item { display: none !important; }
            .menu-hidden-item a { display: none !important; }
        </style>';
    }
}
add_action( 'wp_head', 'alto_aroma_hide_menu_css' );

// =============================================================================
// 7. GOOGLE ANALYTICS
// =============================================================================
/**
 * Inyecta el código de Google Analytics si está configurado.
 */
if ( ! function_exists( 'alto_aroma_google_analytics' ) ) {
    function alto_aroma_google_analytics() {
        if ( is_admin() ) {
            return;
        }

        $ga_id = get_theme_mod( 'alto_google_analytics_id', '' );
        if ( empty( $ga_id ) ) {
            return;
        }

        ?>
        <!-- Global site tag (gtag.js) - Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga_id ); ?>"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '<?php echo esc_attr( $ga_id ); ?>');
        </script>
        <?php
    }
}
add_action( 'wp_head', 'alto_aroma_google_analytics' );

// =============================================================================
// 8. WOOCOMMERCE - PERSONALIZACIÓN
// =============================================================================
if ( class_exists( 'WooCommerce' ) ) {
    /**
     * Elimina el sidebar predeterminado de WooCommerce.
     */
    remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

    /**
     * Reemplaza el wrapper de contenido de WooCommerce por el nuestro.
     */
    remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper',     10 );
    remove_action( 'woocommerce_after_main_content',  'woocommerce_output_content_wrapper_end', 10 );

    add_action( 'woocommerce_before_main_content', 'alto_aroma_woo_wrapper_start', 10 );
    add_action( 'woocommerce_after_main_content',  'alto_aroma_woo_wrapper_end',   10 );

    if ( ! function_exists( 'alto_aroma_woo_wrapper_start' ) ) {
        function alto_aroma_woo_wrapper_start() {
            echo '<main id="primary" class="site-main"><div class="container">';
        }
    }

    if ( ! function_exists( 'alto_aroma_woo_wrapper_end' ) ) {
        function alto_aroma_woo_wrapper_end() {
            echo '</div></main>';
        }
    }

    /**
     * Filtros y configuración de WooCommerce.
     */
    add_filter( 'loop_shop_per_page', function() {
        return 12;
    }, 20 );

    add_filter( 'loop_shop_columns', function() {
        return 3;
    } );

    remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );

    /**
     * Breadcrumbs personalizados.
     */
    add_filter( 'woocommerce_breadcrumb_defaults', function( $defaults ) {
        $defaults['delimiter']   = '<span class="breadcrumb__sep">›</span>';
        $defaults['wrap_before'] = '<nav class="breadcrumb" aria-label="' . __( 'Breadcrumb', 'alto-aroma' ) . '">';
        $defaults['wrap_after']  = '</nav>';
        return $defaults;
    } );

    // Permite que el formulario de registro se muestre en la página "Mi cuenta".
    // WooCommerce muestra este formulario solo cuando está habilitado en Ajustes > Cuentas.
    // Con este filtro forzamos el valor a "yes" para garantizar el registro desde la página.
    if ( ! function_exists( 'alto_aroma_force_myaccount_registration' ) ) {
        function alto_aroma_force_myaccount_registration() {
            return 'yes';
        }
    }
    add_filter( 'pre_option_woocommerce_enable_myaccount_registration', 'alto_aroma_force_myaccount_registration' );

    /**
     * Envía email de bienvenida cuando se registra un usuario.
     */
    if ( ! function_exists( 'alto_aroma_send_welcome_email' ) ) {
        function alto_aroma_send_welcome_email( $user_id ) {
            $user = get_user_by( 'id', $user_id );
            if ( ! $user ) {
                return;
            }

            $to      = $user->user_email;
            $site    = get_bloginfo( 'name' );
            $subject = sprintf( __( '¡Bienvenido a %s!', 'alto-aroma' ), $site );

            $headers = [ 'Content-Type: text/html; charset=UTF-8' ];

            $body = sprintf(
                '
                <html style="font-family: Arial, sans-serif; background: #0a0a0a; color: #fff; padding: 20px;">
                <body style="max-width: 600px; margin: 0 auto; background: #1a1a1a; padding: 30px; border: 1px solid #c9a84c;">
                    <div style="text-align: center; margin-bottom: 30px;">
                        <h1 style="color: #c9a84c; font-size: 28px; margin: 0;">%s</h1>
                        <p style="color: #999; font-size: 14px; margin: 5px 0;">Perfumería Árabe Premium</p>
                    </div>

                    <h2 style="color: #c9a84c; font-size: 20px; margin-bottom: 15px;">¡%s, bienvenido a nuestra comunidad!</h2>

                    <p style="color: #ddd; line-height: 1.6; margin-bottom: 15px;">
                        Tu cuenta ha sido creada exitosamente. Ahora puedes acceder a:
                    </p>

                    <ul style="color: #ddd; margin: 20px 0; padding-left: 20px; line-height: 1.8;">
                        <li><strong>Tu historial de compras</strong> - Accede a todos tus pedidos y rastreo</li>
                        <li><strong>Direcciones guardadas</strong> - Gestiona tus direcciones de envío</li>
                        <li><strong>Preferencias de account</strong> - Actualiza tu información personal</li>
                        <li><strong>Quiz de aromas</strong> - Encuentra tu fragancia perfecta</li>
                        <li><strong>Ofertas exclusivas</strong> - Acceso a descuentos solo para miembros</li>
                    </ul>

                    <p style="color: #ddd; line-height: 1.6; margin-bottom: 20px;">
                        <strong>Próximo paso:</strong> Se enviará un enlace a tu dirección de correo electrónico para establecer una nueva contraseña.
                    </p>

                    <div style="text-align: center; margin-top: 30px;">
                        <a href="%s/mi-cuenta" style="display: inline-block; background: #c9a84c; color: #000; padding: 12px 30px; text-decoration: none; font-weight: bold; border-radius: 4px; margin-bottom: 15px;">
                            Acceder a mi cuenta
                        </a>
                        <br>
                        <a href="%s" style="display: inline-block; background: rgba(201, 168, 76, 0.3); color: #c9a84c; padding: 10px 25px; text-decoration: none; font-size: 13px; border: 1px solid #c9a84c; border-radius: 4px; margin-top: 10px;">
                            Establecer contraseña
                        </a>
                    </div>

                    <hr style="border: none; border-top: 1px solid #444; margin: 30px 0;">

                    <p style="color: #999; font-size: 12px; text-align: center;">
                        © %d %s. Todos los derechos reservados.<br>
                        Perfumería Árabe Premium | Lima, Perú
                    </p>
                </body>
                </html>
                ',
                esc_html( $site ),
                esc_html( $user->first_name ? $user->first_name : $user->user_login ),
                esc_url( home_url() ),
                esc_url( wp_lostpassword_url() ),
                gmdate( 'Y' ),
                esc_html( $site )
            );

            wp_mail( $to, $subject, $body, $headers );
        }
    }
    add_action( 'user_register', 'alto_aroma_send_welcome_email' );
}

// =============================================================================
// 9. CAMPOS PERSONALIZADOS DE PRODUCTO
// =============================================================================
/**
 * Agrega campos personalizados para notas aromáticas en productos.
 */
if ( ! function_exists( 'alto_aroma_add_product_fields' ) ) {
    function alto_aroma_add_product_fields() {
        woocommerce_wp_text_input( [
            'id'          => '_nota_salida',
            'label'       => __( 'Nota de Salida', 'alto-aroma' ),
            'placeholder' => __( 'Ej: Bergamota, Rosa, Limón', 'alto-aroma' ),
            'desc_tip'    => true,
            'description' => __( 'Notas aromáticas de apertura (primeros 15 minutos).', 'alto-aroma' ),
        ] );
        woocommerce_wp_text_input( [
            'id'          => '_nota_corazon',
            'label'       => __( 'Nota de Corazón', 'alto-aroma' ),
            'placeholder' => __( 'Ej: Oud, Jazmín, Sándalo', 'alto-aroma' ),
            'desc_tip'    => true,
            'description' => __( 'Notas aromáticas del cuerpo de la fragancia.', 'alto-aroma' ),
        ] );
        woocommerce_wp_text_input( [
            'id'          => '_nota_fondo',
            'label'       => __( 'Nota de Fondo', 'alto-aroma' ),
            'placeholder' => __( 'Ej: Almizcle, Ámbar, Vainilla', 'alto-aroma' ),
            'desc_tip'    => true,
            'description' => __( 'Notas aromáticas finales (permanencia).', 'alto-aroma' ),
        ] );
        woocommerce_wp_text_input( [
            'id'          => '_origen',
            'label'       => __( 'País de Origen', 'alto-aroma' ),
            'placeholder' => __( 'Ej: Arabia Saudita, Emiratos', 'alto-aroma' ),
        ] );
        woocommerce_wp_text_input( [
            'id'          => '_concentracion',
            'label'       => __( 'Concentración', 'alto-aroma' ),
            'placeholder' => __( 'Ej: Extrait de Parfum, EDP, EDT', 'alto-aroma' ),
        ] );
        woocommerce_wp_text_input( [
            'id'          => '_volumen',
            'label'       => __( 'Volumen (ml)', 'alto-aroma' ),
            'placeholder' => __( 'Ej: 50, 100', 'alto-aroma' ),
            'type'        => 'number',
        ] );
    }
}
add_action( 'woocommerce_product_options_general_product_data', 'alto_aroma_add_product_fields' );

/**
 * Guarda los campos personalizados del producto.
 */
if ( ! function_exists( 'alto_aroma_save_product_fields' ) ) {
    function alto_aroma_save_product_fields( int $post_id ) {
        $fields = [ '_nota_salida', '_nota_corazon', '_nota_fondo', '_origen', '_concentracion', '_volumen' ];
        foreach ( $fields as $field ) {
            $value = isset( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : '';
            update_post_meta( $post_id, $field, $value );
        }
    }
}
add_action( 'woocommerce_process_product_meta', 'alto_aroma_save_product_fields' );

// =============================================================================
// 12. FUNCIONES HELPER
// =============================================================================
/**
 * Retorna el conteo del carrito para el header.
 */
if ( ! function_exists( 'alto_aroma_cart_count' ) ) {
    function alto_aroma_cart_count(): string {
        if ( ! function_exists( 'WC' ) ) {
            return '';
        }
        $count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
        return sprintf(
            '<span class="cart-count" data-cart-count="%1$d"%2$s>%1$d</span>',
            $count,
            $count === 0 ? ' style="display:none"' : ''
        );
    }
}

/**
 * Formatea un precio según la moneda de WooCommerce.
 */
if ( ! function_exists( 'alto_aroma_format_price' ) ) {
    function alto_aroma_format_price( float $price ): string {
        return function_exists( 'wc_price' ) ? wc_price( $price ) : "$" . number_format( $price, 2 );
    }
}

/**
 * Verifica si estamos en una página de WooCommerce.
 */
if ( ! function_exists( 'alto_aroma_is_woo_page' ) ) {
    function alto_aroma_is_woo_page(): bool {
        return function_exists( 'is_woocommerce' ) && (
            is_woocommerce() || is_cart() || is_checkout() || is_account_page()
        );
    }
}

/**
 * Genera estrellas de rating como HTML.
 */
if ( ! function_exists( 'alto_aroma_get_stars_html' ) ) {
    function alto_aroma_get_stars_html( float $rating ): string {
        $html = '<div class="product-card__rating" aria-label="' . esc_attr( sprintf( __( 'Calificación: %.1f de 5', 'alto-aroma' ), $rating ) ) . '">';
        for ( $i = 1; $i <= 5; $i++ ) {
            $class = $i <= $rating ? 'star' : 'star empty';
            $html .= '<span class="' . $class . '" aria-hidden="true">★</span>';
        }
        $html .= '</div>';
        return $html;
    }
}

// =============================================================================
// 13. CUSTOMIZER - OPCIONES DEL TEMA
// =============================================================================
/**
 * Registra opciones en el Customizer de WordPress.
 */
if ( ! function_exists( 'alto_aroma_customize_register' ) ) {
    function alto_aroma_customize_register( WP_Customize_Manager $wp_customize ) {
        // Crear sección
        $wp_customize->add_section( 'alto_aroma_options', [
            'title'    => __( 'Alto Aroma — Opciones', 'alto-aroma' ),
            'priority' => 30,
        ] );

        // Hero — Subtítulo
        $wp_customize->add_setting( 'alto_hero_subtitle', [
            'default'           => __( 'Fragancias árabes de alta distinción, traídas desde el corazón de Oriente Medio hasta el Perú.', 'alto-aroma' ),
            'sanitize_callback' => 'sanitize_textarea_field',
        ] );
        $wp_customize->add_control( 'alto_hero_subtitle', [
            'label'   => __( 'Hero — Subtítulo', 'alto-aroma' ),
            'section' => 'alto_aroma_options',
            'type'    => 'textarea',
        ] );

        // Hero — Texto botón principal
        $wp_customize->add_setting( 'alto_hero_btn_text', [
            'default'           => __( 'Explorar Colección', 'alto-aroma' ),
            'sanitize_callback' => 'sanitize_text_field',
        ] );
        $wp_customize->add_control( 'alto_hero_btn_text', [
            'label'   => __( 'Hero — Texto botón', 'alto-aroma' ),
            'section' => 'alto_aroma_options',
            'type'    => 'text',
        ] );

        // Hero — URL botón principal
        $wp_customize->add_setting( 'alto_hero_btn_url', [
            'default'           => '/tienda',
            'sanitize_callback' => 'esc_url_raw',
        ] );
        $wp_customize->add_control( 'alto_hero_btn_url', [
            'label'   => __( 'Hero — URL botón', 'alto-aroma' ),
            'section' => 'alto_aroma_options',
            'type'    => 'url',
        ] );

        // Nosotros — Imagen (Tradicion y Excelencia)
        $wp_customize->add_setting( 'alto_about_image', [
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ] );
        $wp_customize->add_control(
            new WP_Customize_Image_Control(
                $wp_customize,
                'alto_about_image',
                [
                    'label'       => __( 'Nosotros — Imagen', 'alto-aroma' ),
                    'description' => __( 'Imagen de la seccion Acerca de nosotros (reemplaza el placeholder Tradicion y Excelencia).', 'alto-aroma' ),
                    'section'     => 'alto_aroma_options',
                    'settings'    => 'alto_about_image',
                ]
            )
        );

        // Google Analytics ID
        $wp_customize->add_setting( 'alto_google_analytics_id', [
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        ] );
        $wp_customize->add_control( 'alto_google_analytics_id', [
            'label'   => __( 'Google Analytics ID (GA4)', 'alto-aroma' ),
            'section' => 'alto_aroma_options',
            'type'    => 'text',
        ] );

        // Información de contacto
        $wp_customize->add_setting( 'alto_phone', [
            'default'           => '+51 999 000 000',
            'sanitize_callback' => 'sanitize_text_field',
        ] );
        $wp_customize->add_control( 'alto_phone', [
            'label'   => __( 'Teléfono / WhatsApp', 'alto-aroma' ),
            'section' => 'alto_aroma_options',
            'type'    => 'text',
        ] );

        $wp_customize->add_setting( 'alto_email', [
            'default'           => 'hola@altoaroma.pe',
            'sanitize_callback' => 'sanitize_email',
        ] );
        $wp_customize->add_control( 'alto_email', [
            'label'   => __( 'Email de contacto', 'alto-aroma' ),
            'section' => 'alto_aroma_options',
            'type'    => 'email',
        ] );

        // Fragancia de la Semana (Producto Estrella)
        $products = [];
        if ( function_exists( 'wc_get_products' ) ) {
            $wc_products = wc_get_products( [ 'limit' => 500, 'return' => 'objects' ] );
            foreach ( $wc_products as $product ) {
                $products[ $product->get_id() ] = $product->get_name();
            }
        }
        asort( $products );
        $products = [ '' => __( '— Seleccionar una fragancia —', 'alto-aroma' ) ] + $products;

        $wp_customize->add_setting( 'alto_star_product_id', [
            'default'           => '',
            'sanitize_callback' => 'absint',
        ] );
        $wp_customize->add_control( 'alto_star_product_id', [
            'label'       => __( 'Fragancia de la Semana', 'alto-aroma' ),
            'description' => __( 'Selecciona qué producto se mostrará como estrella/destacado en la portada.', 'alto-aroma' ),
            'section'     => 'alto_aroma_options',
            'type'        => 'select',
            'choices'     => $products,
        ] );

        // Instrucción para productos destacados
        $wp_customize->add_setting( 'alto_featured_info', [
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        ] );
        $wp_customize->add_control( 'alto_featured_info', [
            'label'       => __( 'Fragancias Destacadas', 'alto-aroma' ),
            'description' => sprintf(
                __( 'Para seleccionar productos destacados, ve a <strong>Productos</strong> → marca los que desees → scroll derecha → Visibilidad: <strong>Mostrado</strong> con checkmark <strong>Destacado ✓</strong>. Guarda cambios. Solo se muestran productos marcados como destacados.', 'alto-aroma' )
            ),
            'section'     => 'alto_aroma_options',
            'type'        => 'hidden',
        ] );

        // Redes sociales
        $social_networks = [ 'instagram', 'facebook', 'tiktok', 'whatsapp' ];
        foreach ( $social_networks as $network ) {
            $wp_customize->add_setting( "alto_social_{$network}", [
                'default'           => '',
                'sanitize_callback' => 'esc_url_raw',
            ] );
            $wp_customize->add_control( "alto_social_{$network}", [
                /* translators: %s: nombre de red social */
                'label'   => sprintf( __( 'URL %s', 'alto-aroma' ), ucfirst( $network ) ),
                'section' => 'alto_aroma_options',
                'type'    => 'url',
            ] );
        }
    }
}
add_action( 'customize_register', 'alto_aroma_customize_register' );

// =============================================================================
// 14. SEGURIDAD Y SEO
// =============================================================================
// Eliminar la versión de WordPress del HTML
remove_action( 'wp_head', 'wp_generator' );

// Eliminar RSD link
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );

// Deshabilitar XML-RPC
add_filter( 'xmlrpc_enabled', '__return_false' );

// Limitar tamaño de imagen en editor
add_filter( 'editor_max_image_size', function() {
    return [ 1200, 1200 ];
} );

// =============================================================================
// 15. FUNCIONES DE UTILIDAD
// =============================================================================
/**
 * Retorna el HTML del contador del carrito.
 * Muestra el número de productos en el carrito de WooCommerce.
 */
if ( ! function_exists( 'alto_aroma_cart_count' ) ) {
    function alto_aroma_cart_count(): string {
        if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
            return '';
        }

        $count = WC()->cart->get_cart_contents_count();
        if ( $count <= 0 ) {
            return '';
        }

        return '<span class="cart-count" data-cart-count="' . esc_attr( $count ) . '" 
                aria-label="' . esc_attr( sprintf( _n( '%d producto en carrito', '%d productos en carrito', $count, 'alto-aroma' ), $count ) ) . '">
                ' . esc_html( $count ) . '
                </span>';
    }
}

// =============================================================================
// 16. FILTROS PERSONALIZADOS (CATÁLOGO)
// =============================================================================
/**
 * Aplica los filtros de la sidebar a la consulta principal de productos.
 * Se usa 'filter_' como prefijo para evitar conflictos con WP.
 */
add_action( 'pre_get_posts', function( $q ) {
    if ( ! $q->is_main_query() || is_admin() ) {
        return;
    }
    // Solo aplicar en archivos de producto o taxonomías de producto
    if ( ! ( $q->is_post_type_archive( 'product' ) || $q->is_tax( 'product_cat' ) || $q->is_tax( 'product_tag' ) ) ) {
        return;
    }

    $tax_query  = (array) $q->get( 'tax_query' );
    $meta_query = (array) $q->get( 'meta_query' );

    // 1. Categorías (filter_cat)
    if ( ! empty( $_GET['filter_cat'] ) ) {
        $cats = array_map( 'absint', (array) $_GET['filter_cat'] );
        if ( ! in_array( 0, $cats ) ) { // 0 = "Todas"
            $tax_query[] = [
                'taxonomy' => 'product_cat',
                'field'    => 'term_id',
                'terms'    => $cats,
                'operator' => 'IN',
            ];
        }
    }

    // 2. Etiquetas (filter_tag)
    if ( ! empty( $_GET['filter_tag'] ) ) {
        $tags = array_map( 'sanitize_key', (array) $_GET['filter_tag'] );
        $tax_query[] = [
            'taxonomy' => 'product_tag',
            'field'    => 'slug',
            'terms'    => $tags,
            'operator' => 'IN',
        ];
    }

    // 3. Precio (filter_price_min / max)
    $pmin = isset( $_GET['filter_price_min'] ) ? absint( $_GET['filter_price_min'] ) : 0;
    $pmax = isset( $_GET['filter_price_max'] ) ? absint( $_GET['filter_price_max'] ) : 0;
    
    if ( $pmin > 0 || $pmax > 0 ) {
        // Obtener el precio máximo global si no se define uno
        $global_max = 999999; 
        $range = [ $pmin > 0 ? $pmin : 0, $pmax > 0 ? $pmax : $global_max ];
        
        $meta_query[] = [
            'key'     => '_price',
            'value'   => $range,
            'type'    => 'NUMERIC',
            'compare' => 'BETWEEN',
        ];
    }

    // 4. Stock (filter_stock)
    if ( ! empty( $_GET['filter_stock'] ) && 'instock' === $_GET['filter_stock'] ) {
        $meta_query[] = [ 'key' => '_stock_status', 'value' => 'instock' ];
    }

    // 5. Valoración (filter_rating)
    if ( ! empty( $_GET['filter_rating'] ) ) {
        $rating = absint( $_GET['filter_rating'] );
        $meta_query[] = [
            'key'     => '_wc_average_rating',
            'value'   => $rating,
            'type'    => 'DECIMAL',
            'compare' => '>=',
        ];
    }

    $q->set( 'tax_query', $tax_query );
    $q->set( 'meta_query', $meta_query );
}, 20 );

/**
 * Helper para URLs de filtros (reemplaza al que estaba en archive-product.php)
 */
if ( ! function_exists( 'alto_filter_url' ) ) {
    function alto_filter_url( array $overrides = [], array $remove = [] ): string {
        $params = $_GET;
        unset( $params['paged'] ); // Reset paginación
        foreach ( $remove   as $k ) unset( $params[ $k ] );
        foreach ( $overrides as $k => $v ) $params[ $k ] = $v;
        
        // Siempre enviamos al Shop base para evitar conflictos de doble filtrado en categorías
        $base = function_exists( 'wc_get_page_id' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/tienda' );
        $qs   = http_build_query( $params );
        return $qs ? $base . '?' . $qs : $base;
    }
}

// Fin del archivo
