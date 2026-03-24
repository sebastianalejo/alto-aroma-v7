<?php
/**
 * Alto Aroma — Configuración de Zonas de Envío (Solo Perú)
 *
 * Registra la zona de envío nacional con métodos para Lima
 * y provincias. Se ejecuta una sola vez al activar el tema.
 *
 * @package AltoAroma
 */

defined( 'ABSPATH' ) || exit;

/**
 * Crea las zonas de envío para Perú si no existen aún.
 * Se llama desde after_switch_theme.
 */
function alto_aroma_setup_shipping_zones(): void {
    if ( ! function_exists( 'WC' ) || ! class_exists( 'WC_Shipping_Zones' ) ) {
        return;
    }

    // Evitar duplicados: revisar si ya existe zona "Lima"
    $existing_zones = WC_Shipping_Zones::get_zones();
    foreach ( $existing_zones as $zone_data ) {
        if ( 'Lima Metropolitana' === $zone_data['zone_name'] ) {
            return; // Ya configurado
        }
    }

    /* ----------------------------------------------------------
       ZONA 1: Lima Metropolitana
       ---------------------------------------------------------- */
    $lima = new WC_Shipping_Zone();
    $lima->set_zone_name( 'Lima Metropolitana' );
    $lima->set_zone_order( 1 );
    $lima->add_location( 'PE', 'country' ); // Perú a nivel país para esta zona

    // Método: Envío estándar Lima
    $lima->add_shipping_method( 'flat_rate' );
    $lima->save();

    // Configurar el método recién creado
    $lima_methods = $lima->get_shipping_methods();
    foreach ( $lima_methods as $method ) {
        if ( 'flat_rate' === $method->id ) {
            update_option( $method->get_instance_option_key(), [
                'title'   => __( 'Envío a Lima', 'alto-aroma' ),
                'cost'    => '10',
                'enabled' => 'yes',
            ] );
        }
    }

    /* ----------------------------------------------------------
       ZONA 2: Resto del Perú (provincias)
       ---------------------------------------------------------- */
    $provincias = new WC_Shipping_Zone();
    $provincias->set_zone_name( 'Provincias — Perú' );
    $provincias->set_zone_order( 2 );
    $provincias->add_location( 'PE', 'country' );
    $provincias->add_shipping_method( 'flat_rate' );
    $provincias->save();

    $prov_methods = $provincias->get_shipping_methods();
    foreach ( $prov_methods as $method ) {
        if ( 'flat_rate' === $method->id ) {
            update_option( $method->get_instance_option_key(), [
                'title'   => __( 'Envío a Provincias', 'alto-aroma' ),
                'cost'    => '20',
                'enabled' => 'yes',
            ] );
        }
    }

    /* ----------------------------------------------------------
       ZONA 3: Resto del mundo — DESHABILITADO
       (Solo mostramos error si alguien intenta desde fuera)
       ---------------------------------------------------------- */
    // La zona "resto del mundo" por defecto sin métodos bloqueará
    // checkouts de fuera de Perú automáticamente en WooCommerce.
}

/**
 * Mensaje personalizado cuando no hay envío disponible.
 * Refuerza que solo enviamos dentro de Perú.
 */
add_filter( 'woocommerce_cart_no_shipping_available_html', function( string $html ): string {
    return '<p class="woocommerce-shipping-no-methods" style="color:var(--color-grey-mid);font-size:0.88rem;">' .
        esc_html__( 'Lo sentimos, solo realizamos envíos dentro del Perú. Si tu dirección está en el país, verifica el departamento ingresado.', 'alto-aroma' ) .
        '</p>';
} );

/**
 * Restringe WooCommerce para mostrar solo Perú en el checkout.
 */
add_filter( 'woocommerce_countries', function( array $countries ): array {
    // Devolvemos solo Perú en los selectores de país
    return isset( $countries['PE'] )
        ? [ 'PE' => $countries['PE'] ]
        : $countries;
} );

/**
 * Establece Perú como país predeterminado.
 */
add_filter( 'default_checkout_country', fn() => 'PE' );
add_filter( 'default_checkout_state',   fn() => 'LIM' ); // Lima por defecto

/**
 * Registra el hook de activación del tema para crear las zonas.
 */
add_action( 'after_switch_theme', 'alto_aroma_setup_shipping_zones' );
