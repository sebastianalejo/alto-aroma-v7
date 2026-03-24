<?php
/**
 * Alto Aroma — Imágenes de Categorías
 *
 * - Agrega campo de imagen en WooCommerce → Productos → Categorías
 * - Función alto_aroma_cat_placeholder() para SVG automático por slug
 * - Columna de previsualización en la lista de categorías del admin
 *
 * @package AltoAroma
 */

defined( 'ABSPATH' ) || exit;

// ================================================================
// HELPER: SVG PLACEHOLDER POR SLUG DE CATEGORÍA
// ================================================================

/**
 * Genera un data URI con SVG elegante único por categoría.
 * Se usa cuando no hay imagen subida por el admin.
 */
function alto_aroma_cat_placeholder( string $slug = '' ): string {
    $map = [
        'oud'       => [ '#8B5E2E', 'M30,70 C30,52 70,52 70,70 L65,75 L50,58 L35,75Z M45,40 C45,35 55,35 55,40 L55,52 L45,52Z' ],
        'musk'      => [ '#2E6B5E', 'M50,25 C38,25 28,37 28,50 C28,63 38,73 50,73 C62,73 72,63 72,50 C72,37 62,25 50,25 M50,37 C44,37 40,43 40,50' ],
        'attar'     => [ '#8B2E5E', 'M50,22 C40,22 35,30 35,38 C35,52 50,65 50,65 C50,65 65,52 65,38 C65,30 60,22 50,22 M50,30 C46,30 43,34 43,38' ],
        'bakhoor'   => [ '#2E4E8B', 'M38,72 Q50,38 62,72 M42,64 Q50,45 58,64 M46,56 Q50,48 54,56' ],
        'amber'     => [ '#C9800A', 'M50,28 L59,47 L80,50 L65,64 L68,85 L50,75 L32,85 L35,64 L20,50 L41,47Z' ],
        'taif-rose' => [ '#8B2E4A', 'M50,65 C50,65 30,52 28,40 C26,28 38,24 50,37 C62,24 74,28 72,40 C70,52 50,65 50,65Z M50,37 L50,68' ],
    ];

    $c      = $map[ $slug ] ?? [ '#C9A84C', 'M50,22 L62,46 L88,49 L68,66 L72,90 L50,78 L28,90 L32,66 L12,49 L38,46Z' ];
    $accent = $c[0];
    $path   = $c[1];
    $gold   = '#C9A84C';

    // ID único por slug para evitar conflictos cuando hay múltiples SVGs en la misma página
    $gid = 'alto-rg-' . sanitize_html_class( $slug ?: 'default' );

    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 140" style="width:100%;height:100%;display:block;">'
         . '<rect width="100" height="140" fill="#0A0A0A"/>'
         . '<defs><radialGradient id="' . $gid . '" cx="50%" cy="40%" r="60%">'
         . '<stop offset="0%" stop-color="' . $accent . '" stop-opacity=".35"/>'
         . '<stop offset="100%" stop-color="#0A0A0A"/>'
         . '</radialGradient></defs>'
         . '<rect width="100" height="140" fill="url(#' . $gid . ')"/>'
         . '<rect x="5" y="5" width="90" height="130" fill="none" stroke="' . $gold . '" stroke-width=".4" stroke-opacity=".4"/>'
         . '<path d="' . $path . '" fill="none" stroke="' . $gold . '" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" stroke-opacity=".85" transform="translate(0,8)"/>'
         . '<line x1="20" y1="105" x2="80" y2="105" stroke="' . $gold . '" stroke-width=".4" stroke-opacity=".5"/>'
         . '<circle cx="50" cy="105" r="1.5" fill="' . $gold . '" fill-opacity=".6"/>'
         . '</svg>';

    return $svg;
}

/**
 * Renderiza la imagen de una categoría como HTML.
 *
 * - Si tiene thumbnail subido por el admin → <img src="url"> normal
 * - Si no tiene imagen → SVG placeholder inline (NO se pasa por esc_url
 *   porque WordPress elimina data: URIs y rompe las imágenes)
 *
 * @param WP_Term $cat  Objeto término de categoría.
 * @param string  $size Tamaño de imagen de WordPress.
 * @return string HTML listo para echo directo.
 */
function alto_aroma_cat_img_html( WP_Term $cat, string $size = 'alto-category-card' ): string {
    $tid = (int) get_term_meta( $cat->term_id, 'thumbnail_id', true );
    $alt = esc_attr( $cat->name );

    if ( $tid ) {
        $url = wp_get_attachment_image_url( $tid, $size );
        if ( $url ) {
            // Imagen real subida por el admin — usar esc_url() normal
            return '<img src="' . esc_url( $url ) . '" alt="' . $alt . '" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;">';
        }
    }

    // Sin imagen: SVG inline con estilos de posicionamiento incluidos
    return alto_aroma_cat_placeholder( $cat->slug );
}



// ================================================================
// ADMIN: CAMPO AL CREAR CATEGORÍA
// ================================================================

function alto_aroma_cat_add_field(): void { ?>
    <div class="form-field">
        <label><?php esc_html_e( 'Imagen de la categoría', 'alto-aroma' ); ?></label>
        <div class="alto-cat-wrap">
            <input type="hidden" name="alto_cat_img_id" class="alto-cat-id" value="">
            <div class="alto-cat-preview" style="margin-bottom:8px;"></div>
            <button type="button" class="button alto-cat-upload"><?php esc_html_e( 'Subir imagen', 'alto-aroma' ); ?></button>
            <button type="button" class="button alto-cat-remove" style="margin-left:6px;display:none;"><?php esc_html_e( 'Quitar', 'alto-aroma' ); ?></button>
            <p class="description"><?php esc_html_e( 'Recomendado: 500×700 px JPG o WEBP.', 'alto-aroma' ); ?></p>
        </div>
    </div>
<?php }
add_action( 'product_cat_add_form_fields', 'alto_aroma_cat_add_field' );

// ================================================================
// ADMIN: CAMPO AL EDITAR CATEGORÍA
// ================================================================

function alto_aroma_cat_edit_field( WP_Term $term ): void {
    $tid = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
    $url = $tid ? wp_get_attachment_image_url( $tid, 'medium' ) : '';
    ?>
    <tr class="form-field">
        <th><label><?php esc_html_e( 'Imagen de la categoría', 'alto-aroma' ); ?></label></th>
        <td>
            <div class="alto-cat-wrap">
                <input type="hidden" name="alto_cat_img_id" class="alto-cat-id" value="<?php echo esc_attr( $tid ); ?>">
                <div class="alto-cat-preview" style="margin-bottom:8px;">
                    <?php if ( $url ) : ?>
                    <img src="<?php echo esc_url( $url ); ?>" style="max-width:150px;height:auto;border:1px solid #ddd;">
                    <?php endif; ?>
                </div>
                <button type="button" class="button alto-cat-upload">
                    <?php echo $url ? esc_html__( 'Cambiar imagen', 'alto-aroma' ) : esc_html__( 'Subir imagen', 'alto-aroma' ); ?>
                </button>
                <button type="button" class="button alto-cat-remove" style="margin-left:6px;<?php echo $tid ? '' : 'display:none;'; ?>">
                    <?php esc_html_e( 'Quitar', 'alto-aroma' ); ?>
                </button>
                <p class="description"><?php esc_html_e( 'Recomendado: 500×700 px JPG o WEBP.', 'alto-aroma' ); ?></p>
            </div>
        </td>
    </tr>
    <?php
}
add_action( 'product_cat_edit_form_fields', 'alto_aroma_cat_edit_field' );

// ================================================================
// GUARDAR
// ================================================================

function alto_aroma_save_cat_image( int $term_id ): void {
    if ( ! isset( $_POST['alto_cat_img_id'] ) ) return;
    $tid = absint( $_POST['alto_cat_img_id'] );
    if ( $tid ) {
        update_term_meta( $term_id, 'thumbnail_id', $tid );
    } else {
        delete_term_meta( $term_id, 'thumbnail_id' );
    }
}
add_action( 'created_product_cat', 'alto_aroma_save_cat_image' );
add_action( 'edited_product_cat',  'alto_aroma_save_cat_image' );

// ================================================================
// SCRIPTS DEL UPLOADER
// ================================================================

function alto_aroma_cat_scripts( string $hook ): void {
    if ( ! in_array( $hook, [ 'edit-tags.php', 'term.php' ], true ) ) return;
    $screen = get_current_screen();
    if ( ! $screen || 'product_cat' !== $screen->taxonomy ) return;

    wp_enqueue_media();
    wp_add_inline_script( 'jquery', "
jQuery(function($){
    $(document).on('click','.alto-cat-upload',function(e){
        e.preventDefault();
        var \$w = $(this).closest('.alto-cat-wrap');
        var frame = wp.media({title:'Imagen de categoría',button:{text:'Usar imagen'},multiple:false,library:{type:'image'}});
        frame.on('select',function(){
            var a = frame.state().get('selection').first().toJSON();
            \$w.find('.alto-cat-id').val(a.id);
            \$w.find('.alto-cat-preview').html('<img src=\"'+a.url+'\" style=\"max-width:150px;height:auto;border:1px solid #ddd;\">');
            \$w.find('.alto-cat-upload').text('Cambiar imagen');
            \$w.find('.alto-cat-remove').show();
        });
        frame.open();
    });
    $(document).on('click','.alto-cat-remove',function(e){
        e.preventDefault();
        var \$w = $(this).closest('.alto-cat-wrap');
        \$w.find('.alto-cat-id').val('');
        \$w.find('.alto-cat-preview').html('');
        \$w.find('.alto-cat-upload').text('Subir imagen');
        $(this).hide();
    });
});
    " );
}
add_action( 'admin_enqueue_scripts', 'alto_aroma_cat_scripts' );

// ================================================================
// COLUMNA EN LISTA DE CATEGORÍAS
// ================================================================

add_filter( 'manage_edit-product_cat_columns', function( array $cols ): array {
    $out = [];
    foreach ( $cols as $k => $v ) {
        $out[ $k ] = $v;
        if ( 'cb' === $k ) $out['alto_img'] = __( 'Imagen', 'alto-aroma' );
    }
    return $out;
} );

add_filter( 'manage_product_cat_custom_column', function( string $content, string $col, int $tid ): string {
    if ( 'alto_img' !== $col ) return $content;
    $img_id = (int) get_term_meta( $tid, 'thumbnail_id', true );
    if ( $img_id ) {
        $url = wp_get_attachment_image_url( $img_id, 'thumbnail' );
        if ( $url ) return '<img src="' . esc_url( $url ) . '" width="48" height="48" style="object-fit:cover;border-radius:3px;">';
    }
    $term = get_term( $tid, 'product_cat' );
    $svg  = ( $term && ! is_wp_error( $term ) ) ? alto_aroma_cat_placeholder( $term->slug ) : '';
    return $svg ? '<img src="' . esc_attr( $svg ) . '" width="48" height="48" style="object-fit:cover;border-radius:3px;">' : '—';
}, 10, 3 );
