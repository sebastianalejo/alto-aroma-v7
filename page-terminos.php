<?php
/**
 * Template Name: Terminos y Condiciones
 * Template for Terms and Conditions page.
 *
 * @package AltoAroma
 */

defined('ABSPATH') || exit;

get_header();
?>

<main id="primary" class="site-main" role="main">
    <section class="section" style="padding-top: calc(var(--header-height) + var(--space-2xl));">
        <div class="container" style="max-width: 900px;">
            <header style="margin-bottom: var(--space-2xl); text-align: center;">
                <h1 class="section__title"><?php esc_html_e('Terminos y Condiciones', 'alto-aroma'); ?></h1>
                <p class="section-desc" style="max-width: 760px; margin: 0 auto;">
                    <?php esc_html_e('Este documento regula el uso del sitio web y la compra de productos en Alto Aroma.', 'alto-aroma'); ?>
                </p>
            </header>

            <div class="glass-panel" style="padding: var(--space-2xl);">
                <h2 style="margin-bottom: var(--space-sm);"><?php esc_html_e('1. Aceptacion de los terminos', 'alto-aroma'); ?></h2>
                <p class="section-desc" style="margin-bottom: var(--space-lg);">
                    <?php esc_html_e('Al navegar en este sitio o realizar una compra, aceptas estos terminos y condiciones.', 'alto-aroma'); ?>
                </p>

                <h2 style="margin-bottom: var(--space-sm);"><?php esc_html_e('2. Productos y disponibilidad', 'alto-aroma'); ?></h2>
                <p class="section-desc" style="margin-bottom: var(--space-lg);">
                    <?php esc_html_e('Los productos estan sujetos a disponibilidad de stock. Nos reservamos el derecho de modificar o retirar productos sin previo aviso.', 'alto-aroma'); ?>
                </p>

                <h2 style="margin-bottom: var(--space-sm);"><?php esc_html_e('3. Precios y pagos', 'alto-aroma'); ?></h2>
                <p class="section-desc" style="margin-bottom: var(--space-lg);">
                    <?php esc_html_e('Todos los precios se muestran en la moneda indicada en la tienda e incluyen los impuestos aplicables segun normativa vigente.', 'alto-aroma'); ?>
                </p>

                <h2 style="margin-bottom: var(--space-sm);"><?php esc_html_e('4. Envio y entregas', 'alto-aroma'); ?></h2>
                <p class="section-desc" style="margin-bottom: var(--space-lg);">
                    <?php esc_html_e('Los plazos de entrega son estimados y pueden variar por zona geografica, transportista o eventos de fuerza mayor.', 'alto-aroma'); ?>
                </p>

                <h2 style="margin-bottom: var(--space-sm);"><?php esc_html_e('5. Cambios y devoluciones', 'alto-aroma'); ?></h2>
                <p class="section-desc" style="margin-bottom: var(--space-lg);">
                    <?php esc_html_e('Las solicitudes de cambio o devolucion se evaluan segun el estado del producto, el plazo de reclamo y la politica comercial vigente.', 'alto-aroma'); ?>
                </p>

                <h2 style="margin-bottom: var(--space-sm);"><?php esc_html_e('6. Contacto', 'alto-aroma'); ?></h2>
                <p class="section-desc" style="margin-bottom: 0;">
                    <?php esc_html_e('Para consultas legales o comerciales, puedes escribirnos desde la pagina de contacto.', 'alto-aroma'); ?>
                </p>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
