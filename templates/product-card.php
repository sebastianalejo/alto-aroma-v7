<?php
/**
 * Template Part: Tarjeta de Producto
 *
 * Requiere que $product (WC_Product) esté disponible en el scope.
 * Usar dentro de un loop de WP_Query con wc_get_product().
 *
 * @package AltoAroma
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product instanceof WC_Product ) {
    return;
}

$product_id   = $product->get_id();
$product_name = $product->get_name();
$product_url  = $product->get_permalink();
$price_html   = $product->get_price_html();
$rating       = $product->get_average_rating();
$review_count = $product->get_rating_count();
$is_on_sale   = $product->is_on_sale();
$is_new       = ( time() - strtotime( $product->get_date_created() ) ) < ( 30 * DAY_IN_SECONDS );

// Imagen
$image_id  = $product->get_image_id();

// Meta custom
$nota_corazon = get_post_meta( $product_id, '_nota_corazon', true );
$concentracion = get_post_meta( $product_id, '_concentracion', true );
$tag_terms = get_the_terms( $product_id, 'product_tag' );

// Categoría principal
$terms = get_the_terms( $product_id, 'product_cat' );
$category_name = '';
if ( $terms && ! is_wp_error( $terms ) ) {
    // Excluir "Sin categoría" / "Uncategorized"
    foreach ( $terms as $term ) {
        if ( 'uncategorized' !== $term->slug ) {
            $category_name = $term->name;
            break;
        }
    }
}
?>

<article class="product-card"
         aria-label="<?php echo esc_attr( $product_name ); ?>"
         itemscope
         itemtype="https://schema.org/Product">

    <!-- Badge de oferta o novedad -->
    <?php if ( $is_on_sale ) : ?>
        <span class="product-card__badge" aria-label="<?php esc_attr_e( 'En oferta', 'alto-aroma' ); ?>">
            <?php esc_html_e( 'Oferta', 'alto-aroma' ); ?>
        </span>
    <?php elseif ( $is_new ) : ?>
        <span class="product-card__badge" style="background:var(--color-black-mid); color:var(--color-gold); border:1px solid var(--color-gold);"
              aria-label="<?php esc_attr_e( 'Nuevo', 'alto-aroma' ); ?>">
            <?php esc_html_e( 'Nuevo', 'alto-aroma' ); ?>
        </span>
    <?php endif; ?>

    <!-- Botón wishlist -->
    <button class="product-card__wishlist js-wishlist-toggle"
            data-product-id="<?php echo esc_attr( $product_id ); ?>"
            aria-label="<?php echo esc_attr( sprintf( __( 'Añadir %s a favoritos', 'alto-aroma' ), $product_name ) ); ?>">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
        </svg>
    </button>

    <!-- Imagen del producto -->
    <div class="product-card__image-wrap">
        <a href="<?php echo esc_url( $product_url ); ?>"
           tabindex="-1"
           aria-hidden="true">
            <?php if ( $image_id ) : ?>
                <?php
                echo wp_get_attachment_image(
                    $image_id,
                    'alto-product-card',
                    false,
                    [
                        'alt'       => $product_name,
                        'loading'   => 'lazy',
                        'decoding'  => 'async',
                        'itemprop'  => 'image',
                        'sizes'     => '(min-width: 1200px) 20vw, (min-width: 768px) 30vw, 46vw',
                        'width'     => 600,
                        'height'    => 600,
                    ]
                );
                ?>
            <?php else : ?>
                <img src="<?php echo esc_url( wc_placeholder_img_src( 'alto-product-card' ) ); ?>"
                     alt="<?php echo esc_attr( $product_name ); ?>"
                     loading="lazy"
                     decoding="async"
                     itemprop="image"
                     width="600"
                     height="600">
            <?php endif; ?>
        </a>
    </div><!-- .product-card__image-wrap -->

    <!-- Info del producto -->
    <div class="product-card__body">

        <?php if ( $category_name ) : ?>
        <p class="product-card__category" itemprop="category">
            <?php echo esc_html( $category_name ); ?>
        </p>
        <?php endif; ?>

        <h3 class="product-card__title" itemprop="name">
            <a href="<?php echo esc_url( $product_url ); ?>">
                <?php echo esc_html( $product_name ); ?>
            </a>
        </h3>

        <?php if ( $nota_corazon ) : ?>
        <p class="product-card__notes">
            <?php echo esc_html(
                /* translators: %s: heart notes */
                sprintf( __( 'Notas: %s', 'alto-aroma' ), $nota_corazon )
            ); ?>
        </p>
        <?php elseif ( $concentracion ) : ?>
        <p class="product-card__notes">
            <?php echo esc_html( $concentracion ); ?>
        </p>
        <?php else : ?>
            <?php
            $excerpt = $product->get_short_description();
            if ( $excerpt ) :
            ?>
            <p class="product-card__notes">
                <?php echo esc_html( wp_trim_words( wp_strip_all_tags( $excerpt ), 10, '...' ) ); ?>
            </p>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ( $tag_terms && ! is_wp_error( $tag_terms ) ) : ?>
        <div class="product-card__tags" aria-label="<?php esc_attr_e( 'Caracteristicas', 'alto-aroma' ); ?>">
            <?php
            $tag_count = 0;
            foreach ( $tag_terms as $tag ) :
                if ( $tag_count >= 3 ) {
                    break;
                }
                $tag_count++;
            ?>
                <span class="product-card__tag"><?php echo esc_html( $tag->name ); ?></span>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Footer: precio y rating -->
        <div class="product-card__footer">

            <div class="product-card__price" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
                <meta itemprop="priceCurrency" content="<?php echo esc_attr( get_woocommerce_currency() ); ?>">
                <?php echo $price_html; // phpcs:ignore WordPress.Security.EscapeOutput ?>
            </div>

            <?php if ( $rating > 0 ) : ?>
            <div class="product-card__rating"
                 aria-label="<?php echo esc_attr( sprintf(
                     /* translators: 1: rating, 2: count */
                     __( 'Calificación: %1$.1f de 5 (%2$d reseñas)', 'alto-aroma' ),
                     $rating,
                     $review_count
                 ) ); ?>">
                <?php
                for ( $i = 1; $i <= 5; $i++ ) {
                    $class = $i <= round( $rating ) ? 'star' : 'star empty';
                    echo '<span class="' . esc_attr( $class ) . '" aria-hidden="true">★</span>';
                }
                ?>
            </div>
            <?php endif; ?>

        </div><!-- .product-card__footer -->

    </div><!-- .product-card__body -->

</article><!-- .product-card -->
