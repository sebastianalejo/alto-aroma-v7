<?php
/**
 * Footer — Alto Aroma
 * @package AltoAroma
 */
?>

<footer id="colophon" class="site-footer" role="contentinfo">

    <div class="footer__top">
        <div class="container">
            <div class="footer__grid">

                <!-- Columna 1: Marca -->
                <div class="footer__brand">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer__logo">
                        <span class="footer__logo-name">Alto Aroma</span>
                        <span class="footer__logo-tagline"><?php esc_html_e( 'Perfumería Árabe Premium', 'alto-aroma' ); ?></span>
                    </a>

                    <p class="footer__tagline">
                        <?php esc_html_e( 'Descubre el arte milenario del perfume oriental. Colecciones exclusivas que definen tu esencia.', 'alto-aroma' ); ?>
                    </p>

                    <!-- Redes sociales -->
                    <div class="footer__social">
                        <?php
                        $socials = [
                            'instagram' => ['label' => 'Instagram', 'icon' => '<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.8A3.95 3.95 0 0 0 3.8 7.75v8.5a3.95 3.95 0 0 0 3.95 3.95h8.5a3.95 3.95 0 0 0 3.95-3.95v-8.5a3.95 3.95 0 0 0-3.95-3.95h-8.5Zm9.07 1.35a1.18 1.18 0 1 1 0 2.36 1.18 1.18 0 0 1 0-2.36ZM12 7.35A4.65 4.65 0 1 1 7.35 12 4.66 4.66 0 0 1 12 7.35Zm0 1.8A2.85 2.85 0 1 0 14.85 12 2.85 2.85 0 0 0 12 9.15Z"/></svg>'],
                            'facebook'  => ['label' => 'Facebook', 'icon' => '<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M24 12a12 12 0 1 0-13.88 11.86v-8.39H7.08V12h3.04V9.36c0-3 1.79-4.67 4.53-4.67 1.31 0 2.68.23 2.68.23v2.95h-1.51c-1.49 0-1.95.92-1.95 1.87V12h3.32l-.53 3.47h-2.79v8.39A12 12 0 0 0 24 12Z"/></svg>'],
                            'tiktok'    => ['label' => 'TikTok', 'icon' => '<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M19.59 6.69A4.83 4.83 0 0 1 15.81 4v11.87a5.64 5.64 0 1 1-4.88-5.59v2.84a2.81 2.81 0 1 0 2.05 2.69V0h2.84a4.86 4.86 0 0 0 3.77 4.77v1.92Z"/></svg>'],
                        ];
                        foreach ( $socials as $net => $data ) :
                            $url = get_theme_mod( "alto_social_{$net}", '#' );
                        ?>
                        <a href="<?php echo esc_url( $url ); ?>" class="footer__social-link js-magnetic" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $data['label'] ); ?>">
                            <?php echo $data['icon']; ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Columna 2: Navegación -->
                <div class="footer__col">
                    <h4 class="footer__col-title"><?php esc_html_e( 'Colecciones', 'alto-aroma' ); ?></h4>
                    <ul class="footer__links">
                        <li><a href="<?php echo esc_url( home_url( '/#Inicio' ) ); ?>"><?php esc_html_e( 'Inicio', 'alto-aroma' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#beneficios' ) ); ?>"><?php esc_html_e( 'Beneficios', 'alto-aroma' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/index.php/contacto' ) ); ?>">Contacto</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/index.php/guia-de-fragancias' ) ); ?>">Guía de Fragancias</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/shop' ) ); ?>"><?php esc_html_e( 'Tienda', 'alto-aroma' ); ?></a></li>
                    </ul>
                </div>

                <!-- Columna 3: Información -->
                <div class="footer__col">
                    <h4 class="footer__col-title"><?php esc_html_e( 'Información', 'alto-aroma' ); ?></h4>
                    <ul class="footer__links">
                        <li><a href="<?php echo esc_url( home_url( '/#historia' ) ); ?>"><?php esc_html_e( 'Nosotros', 'alto-aroma' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/index.php/terminos' ) ); ?>"><?php esc_html_e( 'Términos y Condiciones', 'alto-aroma' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/index.php/politica-privacidad' ) ); ?>"><?php esc_html_e( 'Política de Privacidad', 'alto-aroma' ); ?></a></li>
                    </ul>
                </div>

                <!-- Columna 4: Newsletter -->
                <div class="footer__col footer__col--newsletter">
                    <h4 class="footer__col-title"><?php esc_html_e( 'Aromas Exclusivos', 'alto-aroma' ); ?></h4>
                    <p class="footer__newsletter-desc">
                        <?php esc_html_e( 'Suscríbete para recibir lanzamientos de edición limitada y ofertas privadas.', 'alto-aroma' ); ?>
                    </p>
                    <form class="footer__newsletter js-newsletter-form">
                        <div class="footer__newsletter-field">
                            <input type="email" placeholder="<?php esc_attr_e( 'Tu email', 'alto-aroma' ); ?>" required>
                            <button type="submit" aria-label="<?php esc_attr_e( 'Enviar', 'alto-aroma' ); ?>">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                            </button>
                        </div>
                    </form>
                </div>

            </div><!-- .footer__grid -->
        </div><!-- .container -->
    </div><!-- .footer__top -->

    <div class="footer__bottom-wrap">
        <div class="container footer__bottom">
            <p class="footer__copyright">
                &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <span class="text-gold">Alto Aroma</span>. 
                <?php esc_html_e( 'Excelencia en Perfumería Árabe.', 'alto-aroma' ); ?>
            </p>
            <div class="footer__payments">
                <!-- Iconos de pago simplificados en CSS/SVG -->
                <span>Lima, Perú</span>
            </div>
        </div>
    </div>

    <!-- Quick View Modal Placeholder -->
    <div id="qv-modal" class="qv-modal" aria-hidden="true">
        <div class="qv-modal__overlay js-qv-close"></div>
        <div class="qv-modal__container js-qv-container">
            <!-- Content loaded via AJAX -->
        </div>
    </div>

    <!-- Scent Quiz Modal -->
    <?php get_template_part('templates/scent-quiz'); ?>

    <!-- Floating Scent Quiz CTA -->
    <button class="quiz-trigger js-quiz-open" aria-label="Encuentra tu aroma">
        <div class="quiz-trigger__icon">✦</div>
        <span class="quiz-trigger__text">Encuentra tu aroma</span>
    </button>

</footer><!-- #colophon -->

<!-- Botón Flotante WhatsApp -->
<a href="https://wa.me/51922934170?text=Hola,%20me%20gustaría%20más%20información" 
   class="whatsapp-float" 
   target="_blank" 
   rel="noopener noreferrer" 
   aria-label="Contactar por WhatsApp">
    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.76 11.76 0 0 0 12.12 0C5.52 0 .12 5.4.12 12c0 2.1.54 4.08 1.56 5.82L0 24l6.36-1.68A11.9 11.9 0 0 0 12.12 24c6.6 0 12-5.4 12-12a11.76 11.76 0 0 0-3.6-8.52ZM12.12 21.84c-1.8 0-3.54-.48-5.1-1.44l-.36-.24-3.78.96 1.02-3.66-.24-.36A9.75 9.75 0 0 1 2.4 12c0-5.34 4.38-9.72 9.72-9.72 2.58 0 5.04 1.02 6.9 2.88A9.7 9.7 0 0 1 21.84 12c0 5.34-4.38 9.84-9.72 9.84Zm5.34-7.38c-.3-.12-1.74-.84-2.04-.96-.24-.12-.42-.12-.6.18s-.72.9-.9 1.14c-.18.18-.3.24-.6.12-1.68-.84-2.82-1.5-3.9-3.42-.3-.48.3-.48.84-1.62.12-.24.06-.42 0-.6-.06-.12-.6-1.5-.84-2.04-.24-.6-.48-.54-.66-.54h-.54c-.18 0-.48.06-.72.36-.24.24-.96.96-.96 2.34s1.02 2.7 1.14 2.88c.18.18 2.04 3.18 5.04 4.44 1.86.78 2.58.84 3.48.72.54-.06 1.74-.72 2.04-1.44.24-.72.24-1.32.18-1.44-.06-.12-.24-.18-.54-.3Z"/></svg>
</a>

<?php wp_footer(); ?>
</body>
</html>
