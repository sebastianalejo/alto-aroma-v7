<?php
/**
 * Alto Aroma — Sistema de Reservas (S/10)
 *
 * El cliente reserva un perfume específico pagando S/10.
 * El precio se fuerza en el carrito sin crear producto separado.
 *
 * @package AltoAroma
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'ALTO_RESERVA_PRICE' ) ) {
    define( 'ALTO_RESERVA_PRICE', 10.00 );
}

// ================================================================
// 1. BOTÓN EN LA PÁGINA DEL PRODUCTO
// ================================================================

function alto_aroma_reserva_button(): void {
    global $product;
    if ( ! $product instanceof WC_Product ) return;
    if ( get_post_meta( $product->get_id(), '_alto_is_reserva', true ) ) return;

    $nonce = wp_create_nonce( 'alto_reservar_' . $product->get_id() );
    ?>
    <div class="alto-reserva-wrap">
        <div class="alto-reserva-divider">
            <span></span>
            <span><?php esc_html_e( 'o aparta este perfume', 'alto-aroma' ); ?></span>
            <span></span>
        </div>
        <div class="alto-reserva-card">
            <div class="alto-reserva-card__header">
                <span class="alto-reserva-card__badge" aria-hidden="true">✦</span>
                <div>
                    <p class="alto-reserva-card__title">
                        <?php esc_html_e( 'Reserva este perfume', 'alto-aroma' ); ?>
                    </p>
                    <p class="alto-reserva-card__subtitle">
                        <?php esc_html_e( 'Paga solo S/10 ahora y apártalo. Te contactamos en 24h.', 'alto-aroma' ); ?>
                    </p>
                </div>
                <span class="alto-reserva-card__price">S/10</span>
            </div>
            <ul class="alto-reserva-card__benefits">
                <li>
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    <?php esc_html_e( 'Tu perfume queda apartado solo para ti', 'alto-aroma' ); ?>
                </li>
                <li>
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    <?php esc_html_e( 'Te contactamos por WhatsApp o email', 'alto-aroma' ); ?>
                </li>
                <li>
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    <?php esc_html_e( 'Coordinas la entrega a tu medida', 'alto-aroma' ); ?>
                </li>
            </ul>
            <button type="button"
                    class="btn btn--outline btn--full js-alto-reservar"
                    data-product-id="<?php echo esc_attr( $product->get_id() ); ?>"
                    data-product-name="<?php echo esc_attr( $product->get_name() ); ?>"
                    data-nonce="<?php echo esc_attr( $nonce ); ?>">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                <?php esc_html_e( 'Reservar por S/10', 'alto-aroma' ); ?>
            </button>
            <p class="alto-reserva-card__note">
                <?php esc_html_e( 'Los S/10 apartan el perfume. Coordinamos contigo el pago del resto y la entrega.', 'alto-aroma' ); ?>
            </p>
        </div>
    </div>
    <?php
}
add_action( 'woocommerce_after_add_to_cart_button', 'alto_aroma_reserva_button', 20 );

// ================================================================
// 2. AJAX — AÑADIR AL CARRITO
// ================================================================

function alto_aroma_ajax_reservar(): void {
    $product_id   = absint( $_POST['product_id']   ?? 0 );
    $product_name = sanitize_text_field( wp_unslash( $_POST['product_name'] ?? '' ) );
    $nonce        = sanitize_text_field( wp_unslash( $_POST['nonce'] ?? '' ) );

    if ( ! wp_verify_nonce( $nonce, 'alto_reservar_' . $product_id ) ) {
        wp_send_json_error( [ 'message' => __( 'Solicitud no válida.', 'alto-aroma' ) ] );
    }
    if ( ! $product_id || ! $product_name ) {
        wp_send_json_error( [ 'message' => __( 'Datos incompletos.', 'alto-aroma' ) ] );
    }
    if ( ! wc_get_product( $product_id ) ) {
        wp_send_json_error( [ 'message' => __( 'Producto no encontrado.', 'alto-aroma' ) ] );
    }

    // Evitar duplicado en el carrito
    foreach ( WC()->cart->get_cart() as $item ) {
        $meta = $item['alto_reserva_data'] ?? [];
        if ( isset( $meta['product_id'] ) && (int) $meta['product_id'] === $product_id ) {
            wp_send_json_error( [
                'message'  => __( 'Ya tienes este perfume reservado en el carrito.', 'alto-aroma' ),
                'cart_url' => wc_get_cart_url(),
            ] );
        }
    }

    $key = WC()->cart->add_to_cart( $product_id, 1, 0, [], [
        'alto_reserva_data' => [
            'product_id'   => $product_id,
            'product_name' => $product_name,
            'reserved_at'  => current_time( 'mysql' ),
        ],
    ] );

    if ( $key ) {
        wp_send_json_success( [
            'message'      => sprintf(
                /* translators: %s: nombre del perfume */
                __( '¡"%s" reservado! Completa el pago de S/10 para confirmar.', 'alto-aroma' ),
                $product_name
            ),
            'cart_url'     => wc_get_cart_url(),
            'checkout_url' => wc_get_checkout_url(),
            'cart_count'   => WC()->cart->get_cart_contents_count(),
        ] );
    } else {
        wp_send_json_error( [ 'message' => __( 'No se pudo añadir la reserva.', 'alto-aroma' ) ] );
    }
}
add_action( 'wp_ajax_alto_aroma_reservar',        'alto_aroma_ajax_reservar' );
add_action( 'wp_ajax_nopriv_alto_aroma_reservar', 'alto_aroma_ajax_reservar' );

// ================================================================
// 3. FORZAR PRECIO S/10 — FIRMAS CORRECTAS
// ================================================================

/**
 * woocommerce_add_cart_item pasa: ( array $cart_item, string $cart_item_key )
 */
function alto_aroma_reserva_price_add( array $cart_item, string $cart_item_key ): array {
    if ( empty( $cart_item['alto_reserva_data'] ) ) {
        return $cart_item;
    }
    $p = clone $cart_item['data'];
    $p->set_price( ALTO_RESERVA_PRICE );
    $p->set_regular_price( ALTO_RESERVA_PRICE );
    $cart_item['data'] = $p;
    return $cart_item;
}
add_filter( 'woocommerce_add_cart_item', 'alto_aroma_reserva_price_add', 10, 2 );

/**
 * woocommerce_get_cart_item_from_session pasa:
 * ( array $cart_item, array $values, string $cart_item_key )
 * — ¡TRES parámetros! Firma diferente al filtro de arriba.
 */
function alto_aroma_reserva_price_session( array $cart_item, array $values, string $cart_item_key ): array {
    if ( empty( $cart_item['alto_reserva_data'] ) ) {
        return $cart_item;
    }
    $p = clone $cart_item['data'];
    $p->set_price( ALTO_RESERVA_PRICE );
    $p->set_regular_price( ALTO_RESERVA_PRICE );
    $cart_item['data'] = $p;
    return $cart_item;
}
add_filter( 'woocommerce_get_cart_item_from_session', 'alto_aroma_reserva_price_session', 10, 3 );

// ================================================================
// 4. ETIQUETA "RESERVA" EN CARRITO Y CHECKOUT
// ================================================================

function alto_aroma_reserva_item_name( string $name, array $cart_item ): string {
    if ( empty( $cart_item['alto_reserva_data'] ) ) {
        return $name;
    }
    return '<span style="background:rgba(201,168,76,.15);color:#C9A84C;font-size:.65rem;font-weight:600;'
         . 'text-transform:uppercase;letter-spacing:.1em;padding:1px 6px;margin-right:4px;">'
         . esc_html__( 'Reserva', 'alto-aroma' )
         . '</span>'
         . esc_html( $cart_item['alto_reserva_data']['product_name'] );
}
add_filter( 'woocommerce_cart_item_name', 'alto_aroma_reserva_item_name', 10, 2 );

function alto_aroma_reserva_item_data( array $item_data, array $cart_item ): array {
    if ( empty( $cart_item['alto_reserva_data'] ) ) {
        return $item_data;
    }
    $item_data[] = [
        'key'   => __( 'Perfume reservado', 'alto-aroma' ),
        'value' => esc_html( $cart_item['alto_reserva_data']['product_name'] ),
    ];
    return $item_data;
}
add_filter( 'woocommerce_get_item_data', 'alto_aroma_reserva_item_data', 10, 2 );

// ================================================================
// 5. GUARDAR META EN EL PEDIDO
// ================================================================

function alto_aroma_reserva_order_meta(
    WC_Order_Item_Product $item,
    string $cart_key,
    array $cart_item
): void {
    if ( empty( $cart_item['alto_reserva_data'] ) ) return;
    $d = $cart_item['alto_reserva_data'];
    $item->add_meta_data( __( 'Perfume reservado', 'alto-aroma' ), $d['product_name'], true );
    $item->add_meta_data( '_alto_reserva_product_id',   (string) $d['product_id'],  true );
    $item->add_meta_data( '_alto_reserva_product_name', $d['product_name'],          true );
    $item->add_meta_data( '_alto_reserva_at',           $d['reserved_at'],           true );
}
add_action( 'woocommerce_checkout_create_order_line_item', 'alto_aroma_reserva_order_meta', 10, 3 );

function alto_aroma_order_has_reserva( WC_Order $order ): bool {
    if ( '1' === (string) $order->get_meta( '_alto_tiene_reserva', true ) ) {
        return true;
    }

    foreach ( $order->get_items() as $item ) {
        if ( $item->get_meta( '_alto_reserva_product_id', true ) ) {
            // Sincroniza la bandera para consultas futuras del panel.
            $order->update_meta_data( '_alto_tiene_reserva', '1' );
            $order->save();
            return true;
        }
    }

    return false;
}

function alto_aroma_mark_reserva_order( WC_Order $order ): void {
    alto_aroma_order_has_reserva( $order );
}
add_action( 'woocommerce_checkout_order_created', 'alto_aroma_mark_reserva_order' );

function alto_aroma_mark_reserva_order_by_id( int $order_id ): void {
    $order = wc_get_order( $order_id );
    if ( $order instanceof WC_Order ) {
        alto_aroma_order_has_reserva( $order );
    }
}
add_action( 'woocommerce_checkout_order_processed', 'alto_aroma_mark_reserva_order_by_id', 20, 1 );
add_action( 'woocommerce_new_order', 'alto_aroma_mark_reserva_order_by_id', 20, 1 );

// ================================================================
// 6. NOTIFICACIONES AL PAGAR
// ================================================================

function alto_aroma_notify_reserva( int $order_id ): void {
    if ( get_post_meta( $order_id, '_alto_reserva_notified', true ) ) return;
    if ( ! get_post_meta( $order_id, '_alto_tiene_reserva', true ) ) return;

    $order = wc_get_order( $order_id );
    if ( ! $order ) return;

    $perfumes = [];
    foreach ( $order->get_items() as $item ) {
        $n = $item->get_meta( '_alto_reserva_product_name' );
        if ( $n ) $perfumes[] = $n;
    }
    if ( empty( $perfumes ) ) return;

    $site   = get_bloginfo( 'name' );
    $nombre = $order->get_formatted_billing_full_name();
    $tel    = $order->get_billing_phone();
    $email  = $order->get_billing_email();
    $wa_tel = preg_replace( '/\D/', '', $tel );
    $lista  = implode( ', ', $perfumes );
    $wa_msg = rawurlencode( "Hola {$nombre}, te contactamos de {$site} sobre tu reserva de: {$lista}. ¿Cuándo coordinamos la entrega?" );

    // Email al admin
    $subject = "[{$site}] Nueva Reserva #{$order_id} — Contactar cliente";
    $body    = "Nueva reserva recibida.\n\n"
             . "Pedido:   #{$order_id}\n"
             . "Cliente:  {$nombre}\n"
             . "Teléfono: {$tel}\n"
             . "Email:    {$email}\n\n"
             . "Perfumes:\n";
    foreach ( $perfumes as $p ) $body .= "  - {$p} (S/10 pagado)\n";
    $body .= "\nVer pedido: " . $order->get_edit_order_url() . "\n";
    if ( $wa_tel ) $body .= "WhatsApp: https://wa.me/{$wa_tel}?text={$wa_msg}\n";

    foreach ( array_unique( array_filter( [ get_option( 'admin_email' ), get_theme_mod( 'alto_email', '' ) ] ) ) as $r ) {
        wp_mail( $r, $subject, $body );
    }

    // Email al cliente
    $cbody = "Hola {$nombre},\n\n¡Tu reserva ha sido confirmada! 🌹\n\nPerfume(s) apartado(s):\n";
    foreach ( $perfumes as $p ) $cbody .= "  - {$p}\n";
    $cbody .= "\nNos pondremos en contacto pronto para coordinar la entrega.\n";
    $phone  = get_theme_mod( 'alto_phone', '' );
    if ( $phone ) $cbody .= "WhatsApp: {$phone}\n";
    $cbody .= "\nGracias por elegir {$site}.";
    wp_mail( $email, "¡Tu reserva en {$site} está confirmada!", $cbody );

    update_post_meta( $order_id, '_alto_reserva_notified', '1' );
}
add_action( 'woocommerce_payment_complete',        'alto_aroma_notify_reserva' );
add_action( 'woocommerce_order_status_processing', 'alto_aroma_notify_reserva' );

// ================================================================
// 7. PANEL ADMIN: WooCommerce → ✦ Reservas
// ================================================================

add_action( 'admin_menu', function() {
    add_submenu_page(
        'woocommerce',
        'Reservas de Fragancias',
        '✦ Reservas',
        'manage_woocommerce',
        'alto-reservas',
        'alto_aroma_reservas_page'
    );
} );

function alto_aroma_reservas_page(): void {
    $estado = sanitize_text_field( $_GET['estado'] ?? 'any' );
    $buscar = sanitize_text_field( $_GET['buscar'] ?? '' );

    $args = [
        'limit'      => 50,
        'orderby'    => 'date',
        'order'      => 'DESC',
        'meta_query' => [ [ 'key' => '_alto_tiene_reserva', 'value' => '1' ] ],
    ];
    if ( 'any' !== $estado ) $args['status'] = $estado;

    $orders = wc_get_orders( $args );

    // Fallback: algunos flujos de checkout guardan la reserva solo en ítems,
    // así que reconstruimos el listado desde pedidos recientes.
    if ( empty( $orders ) ) {
        $fallback_args = [
            'limit'   => 200,
            'orderby' => 'date',
            'order'   => 'DESC',
        ];
        if ( 'any' !== $estado ) {
            $fallback_args['status'] = $estado;
        }

        $recent_orders = wc_get_orders( $fallback_args );
        $orders = array_values( array_filter( $recent_orders, function( $order ) {
            return $order instanceof WC_Order && alto_aroma_order_has_reserva( $order );
        } ) );
    }

    if ( $buscar ) {
        $s = strtolower( $buscar );
        $orders = array_filter( $orders, fn( $o ) =>
            str_contains( strtolower( $o->get_formatted_billing_full_name() ), $s ) ||
            str_contains( strtolower( $o->get_billing_email() ), $s ) ||
            str_contains( $o->get_billing_phone(), $s )
        );
    }

    $badges = [
        'pending'    => [ 'Pendiente',  '#e67e22' ],
        'processing' => [ 'Procesando', '#27ae60' ],
        'completed'  => [ 'Completado', '#2980b9' ],
        'on-hold'    => [ 'En espera',  '#8e44ad' ],
        'cancelled'  => [ 'Cancelado',  '#e74c3c' ],
    ];
    ?>
    <div class="wrap">
        <h1 style="display:flex;align-items:center;gap:10px;">
            <span style="color:#C9A84C;">✦</span>
            Reservas de Fragancias
            <span style="background:#C9A84C;color:#000;font-size:11px;padding:2px 10px;border-radius:20px;font-weight:700;">S/10 c/u</span>
        </h1>
        <p style="color:#777;margin-bottom:20px;">
            Contacta a cada cliente para coordinar la entrega y cobrar el monto restante.
        </p>

        <form method="get" style="margin-bottom:16px;display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <input type="hidden" name="page" value="alto-reservas">
            <input type="search" name="buscar" value="<?php echo esc_attr( $buscar ); ?>"
                   placeholder="Nombre, email o teléfono…" style="padding:6px 12px;min-width:240px;">
            <select name="estado" style="padding:6px 10px;">
                <?php foreach ( [
                    'any'          => 'Todos los estados',
                    'wc-pending'    => 'Pendiente',
                    'wc-processing' => 'Procesando',
                    'wc-completed'  => 'Completado',
                    'wc-on-hold'    => 'En espera',
                ] as $v => $l ) : ?>
                <option value="<?php echo esc_attr( $v ); ?>" <?php selected( $estado, $v ); ?>>
                    <?php echo esc_html( $l ); ?>
                </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="button button-primary">Filtrar</button>
            <?php if ( $buscar || 'any' !== $estado ) : ?>
            <a href="?page=alto-reservas" class="button">Limpiar</a>
            <?php endif; ?>
        </form>

        <?php if ( empty( $orders ) ) : ?>
        <div style="background:#fff;border:1px solid #ddd;padding:40px;text-align:center;">
            <p style="font-size:2rem;margin:0 0 8px;">📭</p>
            <p style="color:#999;">No hay reservas que coincidan.</p>
        </div>
        <?php else : ?>

        <table class="wp-list-table widefat fixed striped">
            <thead style="background:#C9A84C;">
                <tr>
                    <?php foreach ( [ 'Pedido', 'Cliente', 'Teléfono', 'Perfume(s)', 'Pagado', 'Estado', 'Fecha', 'Acciones' ] as $col ) : ?>
                    <th style="color:#000;font-weight:700;"><?php echo esc_html( $col ); ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach ( $orders as $order ) :
                $perfumes = [];
                foreach ( $order->get_items() as $item ) {
                    $n = $item->get_meta( '_alto_reserva_product_name' );
                    if ( $n ) $perfumes[] = $n;
                }
                if ( empty( $perfumes ) ) continue;

                $tel    = $order->get_billing_phone();
                $wa_tel = preg_replace( '/\D/', '', $tel );
                $nombre = $order->get_formatted_billing_full_name();
                $wa_msg = rawurlencode( "Hola {$nombre}, te contactamos de " . get_bloginfo( 'name' ) . " sobre tu reserva de: " . implode( ', ', $perfumes ) . ". ¿Cuándo coordinamos la entrega?" );
                $wa     = $wa_tel ? "https://wa.me/{$wa_tel}?text={$wa_msg}" : '#';
                $b      = $badges[ $order->get_status() ] ?? [ ucfirst( $order->get_status() ), '#999' ];
            ?>
            <tr>
                <td>
                    <a href="<?php echo esc_url( $order->get_edit_order_url() ); ?>" style="font-weight:700;">
                        #<?php echo esc_html( $order->get_id() ); ?>
                    </a>
                </td>
                <td>
                    <?php echo esc_html( $nombre ); ?><br>
                    <span style="font-size:11px;color:#888;"><?php echo esc_html( $order->get_billing_email() ); ?></span>
                </td>
                <td>
                    <?php if ( $wa_tel ) : ?>
                    <a href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"
                       style="color:#25D366;font-weight:600;"><?php echo esc_html( $tel ); ?></a>
                    <?php else : ?>—<?php endif; ?>
                </td>
                <td>
                    <?php foreach ( $perfumes as $p ) : ?>
                    <span style="display:inline-block;background:#fdf6e3;color:#7a5c1e;font-size:11px;padding:2px 8px;border-radius:3px;margin:2px;">
                        ✦ <?php echo esc_html( $p ); ?>
                    </span>
                    <?php endforeach; ?>
                </td>
                <td style="font-weight:700;color:#C9A84C;">
                    S/<?php echo number_format( count( $perfumes ) * ALTO_RESERVA_PRICE, 2 ); ?>
                </td>
                <td>
                    <span style="background:<?php echo esc_attr( $b[1] ); ?>;color:#fff;font-size:11px;padding:3px 8px;border-radius:3px;font-weight:600;">
                        <?php echo esc_html( $b[0] ); ?>
                    </span>
                </td>
                <td style="font-size:11px;color:#888;">
                    <?php echo esc_html( $order->get_date_created()->date_i18n( 'd M Y H:i' ) ); ?>
                </td>
                <td>
                    <?php if ( $wa_tel ) : ?>
                    <a href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"
                       class="button button-small"
                       style="background:#25D366;color:#fff;border-color:#25D366;display:block;text-align:center;margin-bottom:4px;">
                        💬 WhatsApp
                    </a>
                    <?php endif; ?>
                    <a href="mailto:<?php echo esc_attr( $order->get_billing_email() ); ?>"
                       class="button button-small" style="display:block;text-align:center;margin-bottom:4px;">
                        ✉️ Email
                    </a>
                    <a href="<?php echo esc_url( $order->get_edit_order_url() ); ?>"
                       class="button button-small" style="display:block;text-align:center;">
                        Ver pedido
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <p style="color:#999;font-size:12px;margin-top:10px;">
            Mostrando <?php echo count( $orders ); ?> reserva(s).
        </p>
        <?php endif; ?>
    </div>
    <?php
}
