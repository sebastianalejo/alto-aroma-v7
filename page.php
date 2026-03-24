<?php
/**
 * Alto Aroma — page.php
 *
 * Plantilla para páginas individuales.
 * Si es una página de WooCommerce, delega a woocommerce.php
 *
 * @package AltoAroma
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main" role="main">
<div class="container" style="padding-block: var(--space-3xl);">

    <?php while ( have_posts() ) : the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

            <?php if ( has_post_thumbnail() ) : ?>
            <div style="margin-bottom: var(--space-lg); overflow: hidden;">
                <?php the_post_thumbnail( 'alto-banner', [
                    'style' => 'width:100%; aspect-ratio:16/9; object-fit:cover;',
                ] ); ?>
            </div>
            <?php endif; ?>

            <header style="margin-bottom: var(--space-xl);">
                <h1 style="font-family:var(--font-display); font-size:2.2rem; margin-bottom:var(--space-md);
                           color:var(--color-white);">
                    <?php the_title(); ?>
                </h1>
            </header>

            <div style="color:var(--color-grey-light); font-size:1rem; line-height:1.8; max-width:100%;">
                <?php
                the_content();

                wp_link_pages( [
                    'before'      => '<div class="page-links">',
                    'after'       => '</div>',
                    'link_before' => '<span>',
                    'link_after'  => '</span>',
                ] );
                ?>
            </div>

        </article><!-- #post-<?php the_ID(); ?> -->

        <?php
        // Comentarios (si está habilitado)
        if ( comments_open() || get_comments_number() ) {
            comments_template();
        }
        ?>

    <?php endwhile; // end of the loop. ?>

</div>
</main>

<?php get_footer();
