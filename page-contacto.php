<?php
/**
 * Template Name: Contacto Moderno
 *
 * Página de contacto con diseño premium y moderno ecommerce.
 *
 * @package AltoAroma
 */

defined('ABSPATH') || exit;

get_header();
?>

<div class="contact-page-wrapper">


    <!-- Content Split Layout -->
    <section class="section" style="position: relative; overflow: hidden; padding-bottom: 0;">
        <!-- Background Mesh Glow -->
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: var(--gradient-gold-mesh); opacity: 0.5; pointer-events: none; z-index: -1;"></div>

        <div class="container">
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
// IMPORTANTE: Reemplaza "79" por el ID real de tu formulario de WPForms.
// Puedes ver el ID en tu menú de WordPress: WPForms > Todos los formularios.
if (function_exists('wpforms')) {
    echo do_shortcode('[wpforms id="79" title="false" description="false"]');
}
else {
    echo '<p style="color:var(--color-gold);">Por favor, instala y activa WPForms. Luego, cambia el ID "79" en este archivo (page-contacto.php).</p>';
}
?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

<?php get_footer(); ?>
