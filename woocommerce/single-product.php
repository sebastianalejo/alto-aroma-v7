<?php
/**
 * WooCommerce: Página de Producto Individual
 *
 * @package AltoAroma
 * @see     https://docs.woocommerce.com/document/template-structure/
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
    the_post();
    global $product;
    $product = wc_get_product( get_the_ID() );
    if ( ! $product ) continue;

    // Meta del producto
    $product_id    = $product->get_id();
    $nota_salida   = get_post_meta( $product_id, '_nota_salida',    true );
    $nota_corazon  = get_post_meta( $product_id, '_nota_corazon',   true );
    $nota_fondo    = get_post_meta( $product_id, '_nota_fondo',     true );
    $origen        = get_post_meta( $product_id, '_origen',         true );
    $concentracion = get_post_meta( $product_id, '_concentracion',  true );
    $volumen       = get_post_meta( $product_id, '_volumen',        true );
    $tag_terms     = get_the_terms( $product_id, 'product_tag' );
    $rating        = $product->get_average_rating();
    $review_count  = $product->get_rating_count();

    // Imágenes
    $main_image_id   = $product->get_image_id();
    $gallery_ids     = $product->get_gallery_image_ids();
    $all_image_ids   = array_merge( [ $main_image_id ], $gallery_ids );
    $main_image_url  = wp_get_attachment_image_url( $main_image_id, 'alto-product-hero' );
?>

<main id="primary" class="site-main" role="main">
<div class="container" style="padding-block: var(--space-2xl) var(--space-3xl);">

    <?php woocommerce_breadcrumb(); ?>

    <div class="single-product-layout">

        <!-- =============================================
             GALERÍA DE IMÁGENES
             ============================================= -->
        <div class="product-gallery" role="region" aria-label="<?php esc_attr_e( 'Galería del producto', 'alto-aroma' ); ?>">

            <!-- Imagen principal -->
            <div class="product-gallery__main" id="gallery-main" aria-live="polite">
                <?php if ( $main_image_url ) : ?>
                    <img src="<?php echo esc_url( $main_image_url ); ?>"
                         alt="<?php echo esc_attr( $product->get_name() ); ?>"
                         id="main-product-img"
                         loading="eager"
                         fetchpriority="high"
                         width="800" height="800">
                <?php else : ?>
                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:var(--color-black-mid);">
                        <span style="font-size:5rem;" aria-label="<?php esc_attr_e( 'Sin imagen', 'alto-aroma' ); ?>">🏺</span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Miniaturas -->
            <?php if ( count( $all_image_ids ) > 1 ) : ?>
            <div class="product-gallery__thumbs" role="list" aria-label="<?php esc_attr_e( 'Miniaturas de la galería', 'alto-aroma' ); ?>">
                <?php foreach ( $all_image_ids as $index => $img_id ) :
                    if ( ! $img_id ) continue;
                    $thumb_url = wp_get_attachment_image_url( $img_id, 'thumbnail' );
                    $full_url  = wp_get_attachment_image_url( $img_id, 'alto-product-hero' );
                    $alt       = get_post_meta( $img_id, '_wp_attachment_image_alt', true ) ?: $product->get_name();
                ?>
                <button class="product-gallery__thumb <?php echo $index === 0 ? 'active' : ''; ?>"
                        data-full="<?php echo esc_url( $full_url ); ?>"
                        data-alt="<?php echo esc_attr( $alt ); ?>"
                        role="listitem"
                        aria-label="<?php echo esc_attr( sprintf( __( 'Ver imagen %d', 'alto-aroma' ), $index + 1 ) ); ?>"
                        aria-pressed="<?php echo $index === 0 ? 'true' : 'false'; ?>">
                    <img src="<?php echo esc_url( $thumb_url ); ?>"
                         alt="<?php echo esc_attr( $alt ); ?>"
                         loading="lazy"
                         width="150" height="150">
                </button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

        </div><!-- .product-gallery -->

        <!-- =============================================
             INFORMACIÓN DEL PRODUCTO
             ============================================= -->
        <div class="product-info" itemscope itemtype="https://schema.org/Product">

            <meta itemprop="name" content="<?php echo esc_attr( $product->get_name() ); ?>">

            <!-- Categoría -->
            <?php
            $terms = get_the_terms( $product_id, 'product_cat' );
            if ( $terms && ! is_wp_error( $terms ) ) :
                $main_term = null;
                foreach ( $terms as $t ) {
                    if ( 'uncategorized' !== $t->slug ) { $main_term = $t; break; }
                }
                if ( $main_term ) :
            ?>
            <p class="product-info__category" itemprop="category">
                <a href="<?php echo esc_url( get_term_link( $main_term ) ); ?>"
                   style="color:var(--color-gold); text-decoration:none;">
                    <?php echo esc_html( $main_term->name ); ?>
                </a>
            </p>
            <?php endif; endif; ?>

            <!-- Nombre -->
            <h1 class="product-info__title"><?php echo esc_html( $product->get_name() ); ?></h1>

            <!-- Rating -->
            <?php if ( $rating > 0 ) : ?>
            <div class="product-info__rating" itemprop="aggregateRating" itemscope itemtype="https://schema.org/AggregateRating">
                <meta itemprop="ratingValue" content="<?php echo esc_attr( $rating ); ?>">
                <meta itemprop="reviewCount" content="<?php echo esc_attr( $review_count ); ?>">
                <?php
                for ( $i = 1; $i <= 5; $i++ ) {
                    $class = $i <= round( $rating ) ? 'star' : 'star empty';
                    echo '<span class="' . esc_attr( $class ) . '" aria-hidden="true">★</span>';
                }
                ?>
                <span>
                    (<?php echo esc_html(
                        /* translators: %d: reviews count */
                        sprintf( _n( '%d reseña', '%d reseñas', $review_count, 'alto-aroma' ), $review_count )
                    ); ?>)
                </span>
            </div>
            <?php endif; ?>

            <!-- Precio -->
            <div class="product-info__price" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
                <meta itemprop="priceCurrency" content="<?php echo esc_attr( get_woocommerce_currency() ); ?>">
                <meta itemprop="price" content="<?php echo esc_attr( $product->get_price() ); ?>">
                <link itemprop="availability" href="<?php echo $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock'; ?>">
                <?php echo $product->get_price_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
            </div>

            <!-- Descripción corta -->
            <?php if ( $product->get_short_description() ) : ?>
            <div class="product-info__description">
                <?php echo wp_kses_post( $product->get_short_description() ); ?>
            </div>
            <?php endif; ?>

            <!-- Pirámide olfativa -->
            <?php if ( $nota_salida || $nota_corazon || $nota_fondo ) : ?>
            <div class="scent-notes">
                <p class="scent-notes__title"><?php esc_html_e( 'Pirámide Olfativa', 'alto-aroma' ); ?></p>
                <div class="scent-pyramid">
                    <?php if ( $nota_salida ) : ?>
                    <div class="scent-level">
                        <span class="scent-level__label"><?php esc_html_e( 'Salida', 'alto-aroma' ); ?></span>
                        <p class="scent-level__notes"><?php echo esc_html( $nota_salida ); ?></p>
                    </div>
                    <?php endif; ?>
                    <?php if ( $nota_corazon ) : ?>
                    <div class="scent-level">
                        <span class="scent-level__label"><?php esc_html_e( 'Corazón', 'alto-aroma' ); ?></span>
                        <p class="scent-level__notes"><?php echo esc_html( $nota_corazon ); ?></p>
                    </div>
                    <?php endif; ?>
                    <?php if ( $nota_fondo ) : ?>
                    <div class="scent-level">
                        <span class="scent-level__label"><?php esc_html_e( 'Fondo', 'alto-aroma' ); ?></span>
                        <p class="scent-level__notes"><?php echo esc_html( $nota_fondo ); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Formulario de añadir al carrito -->
            <?php if ( $product->is_in_stock() ) : ?>
                <?php woocommerce_template_single_add_to_cart(); ?>
            <?php else : ?>
                <div style="background:var(--color-black-card); border:1px solid var(--color-black-border); padding:var(--space-md); text-align:center; margin-bottom:var(--space-lg);">
                    <p style="color:var(--color-grey-mid); font-size:0.88rem;">
                        <?php esc_html_e( 'Este producto está temporalmente agotado.', 'alto-aroma' ); ?>
                    </p>
                </div>
            <?php endif; ?>

            <!-- Especificaciones técnicas -->
            <?php if ( $origen || $concentracion || $volumen || ( $tag_terms && ! is_wp_error( $tag_terms ) ) ) : ?>
            <div style="background:var(--color-black-card); border:1px solid var(--color-black-border); padding:var(--space-lg); margin-top:var(--space-lg);">
                <p style="font-size:0.68rem; text-transform:uppercase; letter-spacing:0.2em; color:var(--color-gold); margin-bottom:var(--space-md);">
                    <?php esc_html_e( 'Especificaciones', 'alto-aroma' ); ?>
                </p>
                <table style="width:100%; border-collapse:collapse;">
                    <?php if ( $origen ) : ?>
                    <tr>
                        <td style="font-size:0.8rem; color:var(--color-grey-mid); padding:6px 0; border-bottom:1px solid var(--color-black-border); width:40%;">
                            <?php esc_html_e( 'Origen', 'alto-aroma' ); ?>
                        </td>
                        <td style="font-size:0.85rem; color:var(--color-grey-light); padding:6px 0; border-bottom:1px solid var(--color-black-border);">
                            <?php echo esc_html( $origen ); ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php if ( $concentracion ) : ?>
                    <tr>
                        <td style="font-size:0.8rem; color:var(--color-grey-mid); padding:6px 0; border-bottom:1px solid var(--color-black-border);">
                            <?php esc_html_e( 'Concentración', 'alto-aroma' ); ?>
                        </td>
                        <td style="font-size:0.85rem; color:var(--color-grey-light); padding:6px 0; border-bottom:1px solid var(--color-black-border);">
                            <?php echo esc_html( $concentracion ); ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php if ( $volumen ) : ?>
                    <tr>
                        <td style="font-size:0.8rem; color:var(--color-grey-mid); padding:6px 0;">
                            <?php esc_html_e( 'Volumen', 'alto-aroma' ); ?>
                        </td>
                        <td style="font-size:0.85rem; color:var(--color-grey-light); padding:6px 0;">
                            <?php echo esc_html( $volumen . ' ml' ); ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php if ( $tag_terms && ! is_wp_error( $tag_terms ) ) : ?>
                    <tr>
                        <td style="font-size:0.8rem; color:var(--color-grey-mid); padding:6px 0; <?php echo $volumen ? '' : 'border-top:1px solid var(--color-black-border);'; ?>">
                            <?php esc_html_e( 'Caracteristicas', 'alto-aroma' ); ?>
                        </td>
                        <td style="font-size:0.85rem; color:var(--color-grey-light); padding:6px 0; <?php echo $volumen ? '' : 'border-top:1px solid var(--color-black-border);'; ?>">
                            <?php
                            echo esc_html( implode( ', ', wp_list_pluck( $tag_terms, 'name' ) ) );
                            ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
            <?php endif; ?>

            <!-- WhatsApp CTA -->
            <?php $phone = get_theme_mod( 'alto_phone', '' ); ?>
            <?php if ( $phone ) : ?>
            <div style="margin-top:var(--space-lg);">
                <a href="https://wa.me/<?php echo esc_attr( preg_replace( '/\D/', '', $phone ) ); ?>?text=<?php echo rawurlencode( sprintf( __( 'Hola, me interesa el perfume: %s', 'alto-aroma' ), $product->get_name() ) ); ?>"
                   class="btn btn--ghost btn--full"
                   target="_blank"
                   rel="noopener noreferrer">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    <?php esc_html_e( 'Consultar por WhatsApp', 'alto-aroma' ); ?>
                </a>
            </div>
            <?php endif; ?>

        </div><!-- .product-info -->

    </div><!-- .single-product-layout -->

    <!-- =============================================
         TABS: DESCRIPCIÓN / RESEÑAS
         ============================================= -->
    <div style="margin-top:var(--space-3xl);">
        <?php woocommerce_output_product_data_tabs(); ?>
    </div>

    <!-- =============================================
         PRODUCTOS RELACIONADOS
         ============================================= -->
    <?php
    $related_ids = wc_get_related_products( $product_id, 4 );
    if ( $related_ids ) :
        $related_products = array_map( 'wc_get_product', $related_ids );
        $related_products = array_filter( $related_products );
    ?>
    <section style="margin-top:var(--space-3xl);" aria-labelledby="relacionados-titulo">
        <div style="text-align:center; margin-bottom:var(--space-2xl);">
            <span class="section__eyebrow"><?php esc_html_e( 'También te puede interesar', 'alto-aroma' ); ?></span>
            <h2 id="relacionados-titulo" class="section__title"><?php esc_html_e( 'Fragancias Relacionadas', 'alto-aroma' ); ?></h2>
            <hr class="section__divider">
        </div>
        <div class="products-grid">
            <?php foreach ( $related_products as $product ) : ?>
                <?php get_template_part( 'templates/product-card' ); ?>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

</div>
</main>

<?php
endwhile;

get_footer();
?>
