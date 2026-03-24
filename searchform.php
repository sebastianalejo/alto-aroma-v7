<?php
/**
 * Template for displaying search forms
 *
 * @package AltoAroma
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label>
        <span class="screen-reader-text"><?php _x( 'Buscar:', 'label', 'alto-aroma' ); ?></span>
        <input type="search" class="search-field" placeholder="<?php echo esc_attr_x( 'Buscar productos...', 'placeholder', 'alto-aroma' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
    </label>
    <?php if ( function_exists( 'WC' ) ) : ?>
        <select name="product_cat" class="search-category">
            <option value=""><?php _e( 'Todas las categorías', 'alto-aroma' ); ?></option>
            <?php
            $categories = get_terms( array(
                'taxonomy' => 'product_cat',
                'hide_empty' => true,
            ) );
            foreach ( $categories as $category ) {
                echo '<option value="' . esc_attr( $category->slug ) . '" ' . selected( isset($_GET['product_cat']) ? $_GET['product_cat'] : '', $category->slug, false ) . '>' . esc_html( $category->name ) . '</option>';
            }
            ?>
        </select>
    <?php endif; ?>
    <input type="submit" class="search-submit" value="<?php echo esc_attr_x( 'Buscar', 'submit button', 'alto-aroma' ); ?>" />
</form>