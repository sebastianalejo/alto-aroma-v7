<?php
/**
 * Template Name: Preguntas Frecuentes (FAQ)
 *
 * @package AltoAroma
 */

get_header();
?>

<main id="primary" class="site-main" role="main">
    <div class="container" style="padding-block: var(--space-3xl);">

        <header style="text-align: center; margin-bottom: var(--space-3xl);">
            <h1 style="font-family: var(--font-display); font-size: clamp(2rem, 4vw, 2.8rem); color: var(--color-white);">
                <?php esc_html_e( 'Preguntas Frecuentes', 'alto-aroma' ); ?>
            </h1>
            <p style="color: var(--color-grey-light); font-size: 1rem; margin-top: var(--space-md);">
                <?php esc_html_e( 'Encontrarás respuestas a las preguntas más comunes sobre nuestros productos y servicios.', 'alto-aroma' ); ?>
            </p>
            <hr class="section__divider" style="margin-top: var(--space-lg);">
        </header>

        <div style="max-width: 900px; margin: 0 auto;">

            <?php
            $faqs = [
                [
                    'category' => __( 'Sobre Nuestros Productos', 'alto-aroma' ),
                    'items'    => [
                        [
                            'q' => __( '¿De dónde importan las fragancias?', 'alto-aroma' ),
                            'a' => __( 'Importamos directamente desde distribuidores autorizados en Arabia Saudita, Emiratos Árabes Unidos e Irak. Cada fragancia cuenta con certificado de autenticidad.', 'alto-aroma' ),
                        ],
                        [
                            'q' => __( '¿Cuál es la diferencia entre Oud, Musk y otras fragancias?', 'alto-aroma' ),
                            'a' => __( 'El Oud y Musk son familias olfativas diferentes. El Oud tiene notas profundas y cálidas, mientras que el Musk es más dulce y sensual. Consulta nuestra guía de fragancias para más detalles.', 'alto-aroma' ),
                        ],
                        [
                            'q' => __( '¿Cuánto tiempo dura una fragancia?', 'alto-aroma' ),
                            'a' => __( 'Las fragancias árabes de alta concentración duran entre 8-12 horas en la piel. La duración depende del tipo de piel, clima y uso.', 'alto-aroma' ),
                        ],
                        [
                            'q' => __( '¿Puedo probar una fragancia antes de comprar?', 'alto-aroma' ),
                            'a' => __( 'Contáctanos para solicitar muestras. Disponibles en cantidades limitadas. Puedes escribir a nuestro WhatsApp para más información.', 'alto-aroma' ),
                        ],
                    ],
                ],
                [
                    'category' => __( 'Sobre Envíos y Entregas', 'alto-aroma' ),
                    'items'    => [
                        [
                            'q' => __( '¿Cuáles son los tiempos de envío?', 'alto-aroma' ),
                            'a' => __( 'Lima: 24-48 horas hábiles. Provincias: 3-7 días hábiles según la ubicación. Enviamos con empresas de transporte confiables.', 'alto-aroma' ),
                        ],
                        [
                            'q' => __( '¿Hacen envíos internacionales?', 'alto-aroma' ),
                            'a' => __( 'Actualmente, realizamos envíos solo dentro del Perú. Próximamente ofreceremos envíos internacionales.', 'alto-aroma' ),
                        ],
                        [
                            'q' => __( '¿Puedo cambiar mi dirección después de comprar?', 'alto-aroma' ),
                            'a' => __( 'Sí, si lo solicitas dentro de 2 horas después de la compra. Comunicarte inmediatamente con nuestro equipo.', 'alto-aroma' ),
                        ],
                        [
                            'q' => __( '¿Cómo sigo mi pedido?', 'alto-aroma' ),
                            'a' => __( 'Recibirás un número de seguimiento vía WhatsApp y correo electrónico. Podrás rastrear tu paquete en tiempo real.', 'alto-aroma' ),
                        ],
                    ],
                ],
                [
                    'category' => __( 'Devoluciones y Garantía', 'alto-aroma' ),
                    'items'    => [
                        [
                            'q' => __( '¿Aceptan devoluciones?', 'alto-aroma' ),
                            'a' => __( 'Sí, aceptamos devoluciones hasta 7 días después de recibir tu pedido, siempre que el producto esté intacto y sin abrir.', 'alto-aroma' ),
                        ],
                        [
                            'q' => __( '¿Qué garantía tienen los productos?', 'alto-aroma' ),
                            'a' => __( 'Garantizamos que todos nuestros productos son 100% originales. Si recibas un producto defectuoso, lo reemplazaremos sin costo.', 'alto-aroma' ),
                        ],
                        [
                            'q' => __( '¿Cómo iniciar una devolución?', 'alto-aroma' ),
                            'a' => __( 'Contacta a nuestro equipo a través de WhatsApp o correo explicando el motivo. Te guiaremos en el proceso paso a paso.', 'alto-aroma' ),
                        ],
                    ],
                ],
                [
                    'category' => __( 'Pagos', 'alto-aroma' ),
                    'items'    => [
                        [
                            'q' => __( '¿Qué métodos de pago aceptan?', 'alto-aroma' ),
                            'a' => __( 'Aceptamos: Tarjetas de crédito (Visa, Mastercard), transferencias bancarias, Yape, Plin y PayPal.', 'alto-aroma' ),
                        ],
                        [
                            'q' => __( '¿Es seguro pagar en línea?', 'alto-aroma' ),
                            'a' => __( 'Sí, usamos encriptación de grado banco (SSL) para proteger toda la información de tu tarjeta.', 'alto-aroma' ),
                        ],
                        [
                            'q' => __( '¿Ofrecen planes de pago?', 'alto-aroma' ),
                            'a' => __( 'Aceptamos pagos con tarjetas de crédito en cuotas sin interés (dependiendo de tu banco).', 'alto-aroma' ),
                        ],
                    ],
                ],
            ];

            foreach ( $faqs as $section ) : ?>

            <section style="margin-bottom: var(--space-3xl);">
                <h2 style="
                    font-family: var(--font-display);
                    font-size: 1.5rem;
                    color: var(--color-gold);
                    margin-bottom: var(--space-lg);
                    padding-bottom: var(--space-md);
                    border-bottom: 2px solid var(--color-black-border);
                ">
                    <?php echo esc_html( $section['category'] ); ?>
                </h2>

                <div style="display: grid; gap: var(--space-lg);">
                    <?php foreach ( $section['items'] as $faq ) : ?>

                    <details style="
                        background: var(--color-black-card);
                        border: 1px solid var(--color-black-border);
                        padding: var(--space-lg);
                        cursor: default;
                        transition: all var(--transition-fast);
                        border-radius: var(--radius-md);
                    " class="faq-item">
                        <summary style="
                            color: var(--color-white);
                            font-weight: 600;
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            user-select: none;
                        ">
                            <span><?php echo esc_html( $faq['q'] ); ?></span>
                            <span style="font-size: 1.2rem; margin-left: var(--space-md);">▸</span>
                        </summary>
                        <p style="
                            color: var(--color-grey-light);
                            margin-top: var(--space-md);
                            line-height: 1.7;
                        ">
                            <?php echo esc_html( $faq['a'] ); ?>
                        </p>
                    </details>

                    <?php endforeach; ?>
                </div>
            </section>

            <?php endforeach; ?>

            <!-- CTA Final -->
            <div style="
                background: linear-gradient(135deg, rgba(201, 168, 76, 0.1) 0%, rgba(10, 10, 10, 0.5) 100%);
                border: 1px solid var(--color-black-border);
                padding: var(--space-2xl);
                border-radius: var(--radius-md);
                text-align: center;
                margin-top: var(--space-3xl);
            ">
                <h3 style="color: var(--color-white); font-size: 1.2rem; margin-bottom: var(--space-md);">
                    <?php esc_html_e( '¿No encontraste tu respuesta?', 'alto-aroma' ); ?>
                </h3>
                <p style="color: var(--color-grey-light); margin-bottom: var(--space-lg);">
                    <?php esc_html_e( 'Contáctanos directamente a través de WhatsApp o correo electrónico.', 'alto-aroma' ); ?>
                </p>
                <a href="<?php echo esc_url( home_url( '/contacto' ) ); ?>" class="btn btn--primary">
                    <?php esc_html_e( 'Ir a Contacto', 'alto-aroma' ); ?>
                </a>
            </div>

        </div>

    </div>
</main>

<style>
    details.faq-item:hover {
        border-color: var(--color-gold);
        box-shadow: 0 0 12px rgba(201, 168, 76, 0.15);
    }

    details.faq-item[open] > summary {
        color: var(--color-gold);
    }

    details.faq-item[open] > summary span:last-child {
        transform: rotate(90deg);
    }
</style>

<?php get_footer();