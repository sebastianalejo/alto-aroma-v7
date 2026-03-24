<?php
/**
 * Template Name: Página Completa (Full Width)
 *
 * Template para páginas sin sidebar, ocupando todo el ancho.
 *
 * @package AltoAroma
 */

get_header();
?>

<main id="primary" class="site-main" role="main">
    <div class="container" style="padding-block: var(--space-3xl);">

        <?php
        while ( have_posts() ) :
            the_post();
            ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                <header class="entry-header" style="text-align:center; margin-bottom:var(--space-2xl);">
                    <?php the_title( '<h1 class="entry-title" style="font-family:var(--font-display); font-size:clamp(2.4rem,5vw,4rem); color:var(--color-white);">', '</h1>' ); ?>
                    <hr class="section__divider">
                </header>

                <div class="entry-content" style="max-width:800px; margin:0 auto; font-size:1.1rem; line-height:1.8; color:var(--color-grey-light);">
                    <?php
                    the_content();
                    wp_link_pages( [
                        'before' => '<div class="page-links">' . esc_html__( 'Páginas:', 'alto-aroma' ),
                        'after'  => '</div>',
                    ] );
                    ?>
                </div>

            </article>

            <?php
            // Comentarios si están habilitados
            if ( comments_open() || get_comments_number() ) :
                comments_template();
            endif;

        endwhile;
        ?>

    </div>
</main>

<?php
get_footer();