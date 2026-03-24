<?php
/**
 * Template Name: Página de Contacto
 *
 * @package AltoAroma
 */

get_header();
?>

<main id="primary" class="site-main" role="main">
    <div class="container" style="padding-top: var(--space-3xl); padding-bottom: 0;">

        <header style="text-align: center; margin-bottom: var(--space-2xl);">
            <h1 style="font-family: var(--font-display); font-size: clamp(2rem, 4vw, 2.8rem); color: var(--color-white);">
                <?php esc_html_e( 'Ponte en Contacto', 'alto-aroma' ); ?>
            </h1>
            <p style="color: var(--color-grey-light); font-size: 1.1rem; margin-top: var(--space-md);">
                <?php esc_html_e( 'Estamos aquí para ayudarte. Envíanos un mensaje y te responderemos en breve.', 'alto-aroma' ); ?>
            </p>
            <hr class="section__divider" style="margin-top: var(--space-lg);">
        </header>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-3xl); margin-top: var(--space-3xl); align-items: start;">

            <!-- Form -->
            <div>
                <h2 style="font-family: var(--font-display); font-size: 1.3rem; margin-bottom: var(--space-lg); color: var(--color-white);">
                    <?php esc_html_e( 'Formulario de Contacto', 'alto-aroma' ); ?>
                </h2>
                <?php
                if ( function_exists( 'wpcf7_enqueue_scripts' ) ) {
                    // Si tienes formularios de Contact Form 7, puedes usar:
                    // echo do_shortcode( '[contact-form-7 id="123" title="Contacto"]' );
                    echo '<p style="color: var(--color-grey-light);">' . esc_html__( 'Instala Contact Form 7 o agrega tu formulario de contacto preferido.', 'alto-aroma' ) . '</p>';
                } else {
                    echo '<form method="POST" style="display: flex; flex-direction: column; gap: var(--space-lg);">';
                    
                    echo '<div>';
                    echo '<label style="display: block; margin-bottom: var(--space-sm); color: var(--color-gold); font-size: 0.8rem; text-transform: uppercase;">' . esc_html__( 'Nombre', 'alto-aroma' ) . '</label>';
                    echo '<input type="text" name="name" placeholder="' . esc_attr__( 'Tu nombre', 'alto-aroma' ) . '" required style="width: 100%; background: var(--color-black-mid); border: 1px solid var(--color-black-border); color: var(--color-white); padding: 12px 16px; font-family: var(--font-body); outline: none; transition: all var(--transition-fast);" />';
                    echo '</div>';

                    echo '<div>';
                    echo '<label style="display: block; margin-bottom: var(--space-sm); color: var(--color-gold); font-size: 0.8rem; text-transform: uppercase;">' . esc_html__( 'Correo Electrónico', 'alto-aroma' ) . '</label>';
                    echo '<input type="email" name="email" placeholder="' . esc_attr__( 'tu@correo.com', 'alto-aroma' ) . '" required style="width: 100%; background: var(--color-black-mid); border: 1px solid var(--color-black-border); color: var(--color-white); padding: 12px 16px; font-family: var(--font-body); outline: none; transition: all var(--transition-fast);" />';
                    echo '</div>';

                    echo '<div>';
                    echo '<label style="display: block; margin-bottom: var(--space-sm); color: var(--color-gold); font-size: 0.8rem; text-transform: uppercase;">' . esc_html__( 'Asunto', 'alto-aroma' ) . '</label>';
                    echo '<input type="text" name="subject" placeholder="' . esc_attr__( '¿En qué podemos ayudarte?', 'alto-aroma' ) . '" required style="width: 100%; background: var(--color-black-mid); border: 1px solid var(--color-black-border); color: var(--color-white); padding: 12px 16px; font-family: var(--font-body); outline: none;" />';
                    echo '</div>';

                    echo '<div>';
                    echo '<label style="display: block; margin-bottom: var(--space-sm); color: var(--color-gold); font-size: 0.8rem; text-transform: uppercase;">' . esc_html__( 'Mensaje', 'alto-aroma' ) . '</label>';
                    echo '<textarea name="message" placeholder="' . esc_attr__( 'Cuéntanos tu consulta...', 'alto-aroma' ) . '" required rows="5" style="width: 100%; background: var(--color-black-mid); border: 1px solid var(--color-black-border); color: var(--color-white); padding: 12px 16px; font-family: var(--font-body); outline: none; resize: vertical;"></textarea>';
                    echo '</div>';

                    echo '<button type="submit" class="btn btn--primary btn--lg" style="align-self: flex-start;">' . esc_html__( 'Enviar Mensaje', 'alto-aroma' ) . '</button>';
                    echo '</form>';
                }
                ?>
            </div>

            <!-- Info -->
            <div>
                <h2 style="font-family: var(--font-display); font-size: 1.3rem; margin-bottom: var(--space-lg); color: var(--color-white);">
                    <?php esc_html_e( 'Información de Contacto', 'alto-aroma' ); ?>
                </h2>

                <?php
                $contact_info = [
                    [
                        'icon'  => '📍',
                        'label' => __( 'Ubicación', 'alto-aroma' ),
                        'text'  => get_theme_mod( 'alto_contact_address', 'Lima, Perú' ),
                    ],
                    [
                        'icon'  => '📞',
                        'label' => __( 'Teléfono', 'alto-aroma' ),
                        'text'  => get_theme_mod( 'alto_phone', '+51 999 000 000' ),
                    ],
                    [
                        'icon'  => '📧',
                        'label' => __( 'Correo', 'alto-aroma' ),
                        'text'  => get_theme_mod( 'alto_email', 'hola@altoaroma.pe' ),
                    ],
                    [
                        'icon'  => '🕐',
                        'label' => __( 'Horario', 'alto-aroma' ),
                        'text'  => __( 'Lunes a Domingo: 9:00 AM - 9:00 PM', 'alto-aroma' ),
                    ],
                ];
                ?>

                <div style="display: flex; flex-direction: column; gap: var(--space-lg);">
                    <?php foreach ( $contact_info as $info ) : ?>
                    <div style="display: flex; gap: var(--space-lg); align-items: flex-start;">
                        <div style="font-size: 1.8rem;"><?php echo $info['icon']; ?></div>
                        <div>
                            <p style="color: var(--color-gold); font-size: 0.8rem; text-transform: uppercase; margin-bottom: var(--space-sm);">
                                <?php echo esc_html( $info['label'] ); ?>
                            </p>
                            <p style="color: var(--color-grey-light);">
                                <?php echo esc_html( $info['text'] ); ?>
                            </p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Redes sociales -->
                <div style="margin-top: var(--space-2xl); padding-top: var(--space-2xl); border-top: 1px solid var(--color-black-border);">
                    <h3 style="color: var(--color-white); font-size: 1rem; margin-bottom: var(--space-lg);">
                        <?php esc_html_e( 'Síguenos', 'alto-aroma' ); ?>
                    </h3>
                    <div style="display: flex; gap: var(--space-lg);">
                        <?php
                        $socials = [
                            'instagram' => 'Instagram',
                            'facebook'  => 'Facebook',
                            'tiktok'    => 'TikTok',
                        ];

                        foreach ( $socials as $network => $label ) {
                            $url = get_theme_mod( "alto_social_{$network}", '' );
                            if ( $url ) {
                                echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer" style="color: var(--color-gold); transition: color var(--transition-fast);" title="' . esc_attr( $label ) . '">' . esc_html( $label ) . ' →</a>';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>

        </div>

        <!-- Preguntas frecuentes mínimas -->
        <section style="margin-top: var(--space-4xl); padding-top: var(--space-3xl); border-top: 1px solid var(--color-black-border);">
            <h2 style="font-family: var(--font-display); font-size: clamp(1.8rem, 3vw, 2.4rem); color: var(--color-white); text-align: center; margin-bottom: var(--space-2xl);">
                <?php esc_html_e( 'Preguntas Frecuentes', 'alto-aroma' ); ?>
            </h2>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--space-xl);">
                <?php
                $faqs = [
                    [
                        'q' => __( '¿Cuál es el tiempo de envío?', 'alto-aroma' ),
                        'a' => __( 'Realizamos envíos en 24-48 horas hábiles dentro de Lima. Para provincias, 3-7 días hábiles.', 'alto-aroma' ),
                    ],
                    [
                        'q' => __( '¿Aceptan devoluciones?', 'alto-aroma' ),
                        'a' => __( 'Sí, ofrecemos devoluciones hasta 7 días después de la compra si el producto está sin abrir.', 'alto-aroma' ),
                    ],
                    [
                        'q' => __( '¿Las fragancias son 100% auténticas?', 'alto-aroma' ),
                        'a' => __( 'Garantizamos el 100% de autenticidad. Importamos directamente de distribuidores autorizados.', 'alto-aroma' ),
                    ],
                ];

                foreach ( $faqs as $faq ) : ?>
                <div style="background: var(--color-black-card); border: 1px solid var(--color-black-border); padding: var(--space-lg); border-radius: var(--radius-md);">
                    <h3 style="color: var(--color-gold); font-size: 0.95rem; margin-bottom: var(--space-sm);">
                        <?php echo esc_html( $faq['q'] ); ?>
                    </h3>
                    <p style="color: var(--color-grey-light); font-size: 0.9rem; line-height: 1.6;">
                        <?php echo esc_html( $faq['a'] ); ?>
                    </p>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

    </div>
</main>

<?php get_footer();