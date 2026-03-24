<?php
/**
 * Template Name: Politica de Privacidad
 * Template for Privacy Policy page.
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
                <h1 class="section__title"><?php esc_html_e('Politica de Privacidad', 'alto-aroma'); ?></h1>
                <p class="section-desc" style="max-width: 760px; margin: 0 auto;">
                    <?php esc_html_e('En Alto Aroma protegemos tus datos personales y tratamos tu informacion de forma responsable y transparente.', 'alto-aroma'); ?>
                </p>
            </header>

            <div class="glass-panel" style="padding: var(--space-2xl);">
                <h2 style="margin-bottom: var(--space-sm);"><?php esc_html_e('1. Datos que recopilamos', 'alto-aroma'); ?></h2>
                <p class="section-desc" style="margin-bottom: var(--space-lg);">
                    <?php esc_html_e('Podemos recopilar datos de contacto, datos de compra y datos tecnicos necesarios para operar correctamente el sitio.', 'alto-aroma'); ?>
                </p>

                <h2 style="margin-bottom: var(--space-sm);"><?php esc_html_e('2. Finalidad del tratamiento', 'alto-aroma'); ?></h2>
                <p class="section-desc" style="margin-bottom: var(--space-lg);">
                    <?php esc_html_e('Usamos tus datos para gestionar pedidos, brindar soporte, mejorar la experiencia de usuario y cumplir obligaciones legales.', 'alto-aroma'); ?>
                </p>

                <h2 style="margin-bottom: var(--space-sm);"><?php esc_html_e('3. Conservacion de la informacion', 'alto-aroma'); ?></h2>
                <p class="section-desc" style="margin-bottom: var(--space-lg);">
                    <?php esc_html_e('Conservamos la informacion durante el tiempo necesario para cumplir las finalidades descritas y los plazos legales aplicables.', 'alto-aroma'); ?>
                </p>

                <h2 style="margin-bottom: var(--space-sm);"><?php esc_html_e('4. Comparticion de datos', 'alto-aroma'); ?></h2>
                <p class="section-desc" style="margin-bottom: var(--space-lg);">
                    <?php esc_html_e('Solo compartimos datos con proveedores esenciales para pagos, envios o servicios tecnicos, bajo medidas de seguridad adecuadas.', 'alto-aroma'); ?>
                </p>

                <h2 style="margin-bottom: var(--space-sm);"><?php esc_html_e('5. Derechos del usuario', 'alto-aroma'); ?></h2>
                <p class="section-desc" style="margin-bottom: var(--space-lg);">
                    <?php esc_html_e('Puedes solicitar acceso, rectificacion o eliminacion de tus datos, asi como ejercer otros derechos segun la normativa vigente.', 'alto-aroma'); ?>
                </p>

                <h2 style="margin-bottom: var(--space-sm);"><?php esc_html_e('6. Contacto de privacidad', 'alto-aroma'); ?></h2>
                <p class="section-desc" style="margin-bottom: 0;">
                    <?php esc_html_e('Si tienes dudas sobre esta politica, puedes contactarnos por los canales oficiales de la marca.', 'alto-aroma'); ?>
                </p>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
