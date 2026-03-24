<?php
/**
 * Página de inicio — Alto Aroma
 *
 * Muestra el hero banner, categorías destacadas,
 * productos estrella y sección "Nuestra Historia".
 *
 * @package AltoAroma
 */

defined('ABSPATH') || exit;

get_header();
?>

<main id="primary" class="site-main site-main--home">

<!-- ============================================================
     HERO SECTION
     ============================================================ -->
<section id="Inicio" class="hero" aria-label="<?php esc_attr_e('Sección principal', 'alto-aroma'); ?>">

    <!-- Imagen de fondo -->
    <div class="hero__bg" aria-hidden="true">
        <?php
$hero_default_webp = get_template_directory_uri() . '/assets/hero-bg.webp';
$hero_default_png = get_template_directory_uri() . '/assets/hero-bg.png';
$hero_img = get_theme_mod('alto_hero_image', $hero_default_webp);
if ($hero_default_png === $hero_img) {
    $hero_img = $hero_default_webp;
}
$hero_width = 1920;
$hero_height = 1080;
$hero_id = attachment_url_to_postid($hero_img);
if ($hero_id) {
    $hero_meta = wp_get_attachment_metadata($hero_id);
    if (!empty($hero_meta['width']) && !empty($hero_meta['height'])) {
        $hero_width = (int) $hero_meta['width'];
        $hero_height = (int) $hero_meta['height'];
    }
}
if ($hero_img):
?>
            <?php if ($hero_id): ?>
                <?php
                $hero_size = wp_is_mobile() ? 'large' : 'alto-banner';
                echo wp_get_attachment_image(
                    $hero_id,
                    $hero_size,
                    false,
                    [
                        'alt' => '',
                        'loading' => 'eager',
                        'decoding' => 'async',
                        'fetchpriority' => 'high',
                        'sizes' => '100vw',
                        'width' => $hero_width,
                        'height' => $hero_height,
                    ]
                );
                ?>
            <?php else: ?>
                <img src="<?php echo esc_url($hero_img); ?>"
                     alt=""
                     loading="eager"
                     decoding="async"
                     fetchpriority="high"
                     width="<?php echo esc_attr($hero_width); ?>"
                     height="<?php echo esc_attr($hero_height); ?>">
            <?php endif; ?>
        <?php
endif; ?>
    </div>

    <div class="hero__overlay" aria-hidden="true"></div>
    <div class="hero__pattern" aria-hidden="true"></div>
    <!-- Contenido centrado -->
    <div class="container hero__content" style="position: relative; z-index: 1">
        <span class="hero__eyebrow">
            <?php esc_html_e('✦ Perfumería Árabe Premium ✦', 'alto-aroma'); ?>
        </span>

        <div class="interactive-logo-wrapper">
            <h1 class="interactive-logo" data-text="ALTO AROMA">
                ALTO AROMA
            </h1>
        </div>

        <p class="hero__subtitle">
            <?php echo esc_html(get_theme_mod(
    'alto_hero_subtitle',
    __('Fragancias árabes de alta distinción, traídas desde el corazón de Oriente Medio hasta el Perú. Cada aroma cuenta una historia milenaria.', 'alto-aroma')
)); ?>
        </p>

        <div class="hero__actions">
            <a href="<?php echo esc_url(get_theme_mod('alto_hero_btn_url', get_permalink(wc_get_page_id('shop')))); ?>"
               class="btn btn--primary btn--lg btn--hero-explore">
                <?php echo esc_html(get_theme_mod('alto_hero_btn_text', __('Explorar Colección', 'alto-aroma'))); ?>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <line x1="5" y1="12" x2="19" y2="12"/>
                    <polyline points="12 5 19 12 12 19"/>
                </svg>
            </a>
        </div>

    </div><!-- .hero__content -->

    <!-- Indicador de scroll -->
    <div class="hero__scroll" aria-hidden="true">
        <span><?php esc_html_e('Descubrir', 'alto-aroma'); ?></span>
    </div>

</section><!-- .hero -->


<!-- ============================================================
     PRODUCTOS DESTACADOS
     ============================================================ -->
<section id="destacados" class="section section--lg defer-render" style="background: var(--color-black-mid);" aria-labelledby="destacados-titulo">
    <div class="container">

        <header class="section__header animate-fade-up">
            <span class="section__eyebrow">
                <?php esc_html_e('Selección del Maestro Perfumista', 'alto-aroma'); ?>
            </span>
            <h2 class="section__title" id="destacados-titulo">
                <?php esc_html_e('Fragancias Destacadas', 'alto-aroma'); ?>
            </h2>
            <hr class="section__divider">
        </header>

        <?php
$featured_args = [
    'post_type' => 'product',
    'posts_per_page' => 6,
    'post_status' => 'publish',
    'orderby' => 'meta_value_num',
    'meta_key' => 'total_sales',
    'order' => 'DESC',
    'tax_query' => [
        [
            'taxonomy' => 'product_visibility',
            'field' => 'name',
            'terms' => 'featured',
        ],
    ],
];

// Si no hay productos destacados, mostramos los más vendidos
$featured_query = new WP_Query($featured_args);
if (!$featured_query->have_posts()) {
    $featured_args['tax_query'] = [];
    $featured_query = new WP_Query($featured_args);
}
?>

        <?php if ($featured_query->have_posts()): ?>
        <div class="products-grid featured-products-carousel">
            <?php while ($featured_query->have_posts()):
        $featured_query->the_post();
        global $product;
        $product = wc_get_product(get_the_ID());
        if (!$product)
            continue;
?>
            <?php get_template_part('templates/product-card'); ?>
            <?php
    endwhile;
    wp_reset_postdata(); ?>
        </div>
        <?php
else: ?>
            <p class="text-center text-grey"><?php esc_html_e('Próximamente nuestras fragancias...', 'alto-aroma'); ?></p>
        <?php
endif; ?>

        <div class="text-center" style="margin-top: var(--space-2xl);">
            <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>"
               class="btn btn--outline btn--lg">
                <?php esc_html_e('Ver Toda la Colección', 'alto-aroma'); ?>
            </a>
        </div>

    </div>
</section>


<!-- ============================================================
     PRODUCTO ESTRELLA (FEATURED SINGLE)
     ============================================================ -->
<?php
$star_id = get_theme_mod('alto_star_product_id', 0);
$star_product = $star_id ? wc_get_product($star_id) : null;

// Fallback: tomar el producto más vendido
if (!$star_product) {
    $star_query = new WP_Query([
        'post_type' => 'product',
        'posts_per_page' => 1,
        'orderby' => 'meta_value_num',
        'meta_key' => 'total_sales',
        'order' => 'DESC',
    ]);
    if ($star_query->have_posts()) {
        $star_query->the_post();
        $star_product = wc_get_product(get_the_ID());
        wp_reset_postdata();
    }
}

if ($star_product):
    $star_img_id = $star_product->get_image_id();
    $star_notes = get_post_meta($star_product->get_id(), '_nota_corazon', true);
    $star_url = $star_product->get_permalink();
?>
<section class="section defer-render" aria-labelledby="estrella-titulo">
    <div class="container">

        <div class="featured-product animate-fade-up">

            <!-- Imagen -->
            <div class="featured-product__image">
                <?php if ($star_img_id): ?>
                    <?php
                    echo wp_get_attachment_image(
                        $star_img_id,
                        'alto-product-hero',
                        false,
                        [
                            'alt' => $star_product->get_name(),
                            'loading' => 'lazy',
                            'decoding' => 'async',
                            'sizes' => '(min-width: 1024px) 40vw, 100vw',
                        ]
                    );
                    ?>
                <?php
    else: ?>
                    <div style="width:100%;height:100%;background:var(--color-black-mid);display:flex;align-items:center;justify-content:center;">
                        <span style="font-size:4rem;" aria-hidden="true">🏺</span>
                    </div>
                <?php
    endif; ?>
            </div>

            <!-- Contenido -->
            <div class="featured-product__content">
                <p class="featured-product__tag">
                    <?php esc_html_e('✦ Fragancia de la Semana', 'alto-aroma'); ?>
                </p>

                <h2 class="featured-product__title" id="estrella-titulo">
                    <?php echo esc_html($star_product->get_name()); ?>
                </h2>

                <?php if ($star_notes): ?>
                <div class="featured-product__notes">
                    <p class="text-gold text-uppercase text-small">
                        <?php esc_html_e('Notas de Corazón', 'alto-aroma'); ?>
                    </p>
                    <ul class="notes-list">
                        <?php foreach (explode(',', $star_notes) as $note): ?>
                        <li><?php echo esc_html(trim($note)); ?></li>
                        <?php
        endforeach; ?>
                    </ul>
                </div>
                <?php
    endif; ?>

                <div class="featured-product__price">
                    <?php echo $star_product->get_price_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                </div>

                <div class="featured-product__actions">
                    <a href="<?php echo esc_url($star_url); ?>" class="btn btn--primary">
                        <?php esc_html_e('Ver Fragancia', 'alto-aroma'); ?>
                    </a>
                </div>
            </div>

        </div><!-- .featured-product -->

    </div>
</section>
<?php
endif; ?>


<!-- ============================================================
     SECCIÓN HISTORIA / CONFIANZA
     ============================================================ -->
<section id="historia" class="section about-section defer-render" aria-labelledby="historia-titulo">
    <div class="container">
        <div class="about-grid">

            <!-- Texto -->
            <div class="animate-fade-up">
                <span class="about-label"><?php esc_html_e('Nuestra Historia', 'alto-aroma'); ?></span>
                <h2 id="historia-titulo" style="font-family:var(--font-display); font-size:clamp(1.8rem,3vw,2.8rem); margin-bottom:var(--space-lg);">
                    <?php esc_html_e('Acerca de nosotros', 'alto-aroma'); ?>
                </h2>
                <p class="about-text">
                    <?php esc_html_e(
    'En Alto Aroma creemos que cada fragancia cuenta una historia. No se trata solo de un perfume, sino de una experiencia que define tu presencia y deja una impresión inolvidable.',
    'alto-aroma'
); ?>
                </p>
                <p class="about-text">
                    <?php esc_html_e(
    'Nos especializamos en ofrecer fragancias originales, cuidadosamente seleccionadas e importadas directamente, garantizando autenticidad, calidad y elegancia en cada producto.',
    'alto-aroma'
); ?>
                </p>
                <p class="about-text">
                    <?php esc_html_e(
    'Nuestro compromiso es brindarte una experiencia de compra confiable, con asesoramiento personalizado para ayudarte a encontrar el aroma perfecto que se adapte a tu estilo, personalidad y ocasión.',
    'alto-aroma'
); ?>
                </p>
                <p class="about-text">
                    <?php esc_html_e(
    'En Alto Aroma, no solo vendemos perfumes... creamos experiencias que permanecen.',
    'alto-aroma'
); ?>
                </p>
                <!-- Estadísticas -->
                <div class="about-stats animate-fade-up animate-delay-2">
                    <div class="stat">
                        <p class="stat__number">50+</p>
                        <p class="stat__label"><?php esc_html_e('Fragancias', 'alto-aroma'); ?></p>
                    </div>
                    <div class="stat">
                        <p class="stat__number">100%</p>
                        <p class="stat__label"><?php esc_html_e('Auténtico', 'alto-aroma'); ?></p>
                    </div>
                    <div class="stat">
                        <p class="stat__number">3+</p>
                        <p class="stat__label"><?php esc_html_e('Países Origen', 'alto-aroma'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Imagen decorativa -->
            <div class="animate-fade-up animate-delay-2"
                 style="position:relative;">
                <?php
$about_img = get_theme_mod('alto_about_image', get_template_directory_uri() . '/assets/logo.jpeg');
if ($about_img):
?>
                    <img src="<?php echo esc_url($about_img); ?>"
                         alt="<?php esc_attr_e('Perfumería árabe tradicional', 'alto-aroma'); ?>"
                         style="width:100%;aspect-ratio:4/3.5;object-fit:cover;border:1px solid var(--color-black-border);"
                         loading="lazy">
                <?php
else: ?>
                    <!-- Placeholder ornamental -->
                    <div style="
                        width:100%; aspect-ratio:4/3.5;
                        background:var(--color-black-card);
                        border:1px solid var(--color-black-border);
                        display:flex; align-items:center; justify-content:center;
                        flex-direction:column; gap:var(--space-md);
                    ">
                        <span style="font-size:5rem;" aria-hidden="true">🕌</span>
                        <p style="font-family:var(--font-display); font-size:1.3rem; color:var(--color-gold); text-align:center; padding:0 var(--space-lg);">
                            <?php esc_html_e('Tradición y Excelencia', 'alto-aroma'); ?>
                        </p>
                    </div>
                <?php
endif; ?>

                <!-- Decoración: rombo dorado -->
                <div style="
                    position:absolute; bottom:-20px; right:-20px;
                    width:100px; height:100px;
                    border:2px solid rgba(201,168,76,0.3);
                    transform:rotate(45deg);
                " aria-hidden="true"></div>
            </div>

        </div>

        <!-- Beneficios dentro de Nosotros -->
        <div id="beneficios" class="benefits-grid glass-panel animate-fade-up" aria-label="<?php esc_attr_e('Nuestros beneficios', 'alto-aroma'); ?>">
            <?php
$benefits = [
    [
        'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
        'title' => __('Envío a Todo el Perú', 'alto-aroma'),
        'desc' => __('Entregamos en Lima y provincias con embalaje seguro.', 'alto-aroma'),
    ],
    [
        'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
        'title' => __('Autenticidad Garantizada', 'alto-aroma'),
        'desc' => __('Fragancias 100% originales importadas directamente.', 'alto-aroma'),
    ],
    [
        'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>',
        'title' => __('Atención Personalizada', 'alto-aroma'),
        'desc' => __('Asesoramiento experto para elegir tu fragancia perfecta.', 'alto-aroma'),
    ],
    [
        'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
        'title' => __('Pago Seguro', 'alto-aroma'),
        'desc' => __('Múltiples métodos de pago. Transacciones protegidas.', 'alto-aroma'),
    ],
];
foreach ($benefits as $benefit):
?>
            <div class="benefits-item">
                <div class="benefits-icon">
                    <?php echo $benefit['icon']; // phpcs:ignore WordPress.Security.EscapeOutput ?>
                </div>
                <h3 class="benefits-title">
                    <?php echo esc_html($benefit['title']); ?>
                </h3>
                <p class="benefits-desc">
                    <?php echo esc_html($benefit['desc']); ?>
                </p>
            </div>
            <?php
endforeach; ?>
        </div>

    </div>
</section>


<!-- ============================================================
     SECCIÓN DE CONTACTO
     ============================================================ -->
<section id="contacto" class="section defer-render" style="position: relative; overflow: hidden; border-top: 1px solid var(--color-black-border); padding-bottom: 96px;">
    <!-- Background Mesh Glow -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: var(--gradient-gold-mesh); opacity: 0.5; pointer-events: none; z-index: -1;"></div>

    <div class="container">
        <div style="text-align: center; margin-bottom: var(--space-2xl);">
            <h2 style="font-family: var(--font-display); font-size: 2.5rem; color: var(--color-white); margin-bottom: var(--space-md);">
                <?php esc_html_e('Ponte en Contacto', 'alto-aroma'); ?>
            </h2>
            <p style="color: var(--color-grey-light); max-width: 600px; margin: 0 auto;">
                <?php esc_html_e('Estamos aquí para ayudarte a encontrar tu fragancia ideal. Escríbenos o visítanos.', 'alto-aroma'); ?>
            </p>
        </div>

        <div class="contact-grid">
            
            <!-- Information Cards -->
            <div class="contact-info animate-fade-up animate-delay-1">
                <div class="contact-card">
                    <div class="contact-card__icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    </div>
                    <h3><?php esc_html_e('Llámanos', 'alto-aroma'); ?></h3>
                    <p><?php esc_html_e('+51 922 934 170', 'alto-aroma'); ?></p>
                    <p class="text-small text-grey"><?php esc_html_e('Lunes a Viernes, 9am - 6pm', 'alto-aroma'); ?></p>
                </div>

                <div class="contact-card">
                    <div class="contact-card__icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <h3><?php esc_html_e('Escríbenos', 'alto-aroma'); ?></h3>
                    <p><?php esc_html_e('alejovaldez2004@gmail.com', 'alto-aroma'); ?></p>
                    <p class="text-small text-grey"><?php esc_html_e('Respondemos en menos de 24h', 'alto-aroma'); ?></p>
                </div>

                <div class="contact-card">
                    <div class="contact-card__icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <h3><?php esc_html_e('Visítanos', 'alto-aroma'); ?></h3>
                    <p><?php esc_html_e('Psj. Marconi 198, Cercado de Lima', 'alto-aroma'); ?></p>
                    <p class="text-small text-grey"><?php esc_html_e('Lima, Perú', 'alto-aroma'); ?></p>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form-container animate-fade-up animate-delay-2">
                <div class="glass-panel">
                    <h2 style="font-family: var(--font-display); font-size: 1.8rem; margin-bottom: var(--space-md); color: var(--color-white);">
                        <?php esc_html_e('Envíanos un Mensaje', 'alto-aroma'); ?>
                    </h2>
                    
                    <!-- Formulario WPForms -->
                    <div class="custom-wpforms-container">
                        <?php
if (function_exists('wpforms')) {
    echo do_shortcode('[wpforms id="79" title="false" description="false"]');
}
else {
    echo '<p style="color:var(--color-gold);">Activa WPForms y configura el ID en front-page.php</p>';
}
?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

</main>

<?php get_footer(); ?>
