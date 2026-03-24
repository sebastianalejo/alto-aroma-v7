<?php
/**
 * Alto Aroma — index.php
 *
 * Template de respaldo. WordPress lo usa cuando no encuentra
 * un template más específico. Renderiza el blog/loop general.
 *
 * @package AltoAroma
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main" role="main">
<div class="container" style="padding-block: var(--space-3xl);">

    <?php if ( have_posts() ) : ?>

        <div style="max-width: 780px; margin: 0 auto;">
            <?php while ( have_posts() ) : the_post(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-entry' ); ?>
                     style="margin-bottom: var(--space-2xl); padding-bottom: var(--space-2xl); border-bottom: 1px solid var(--color-black-border);">

                <?php if ( has_post_thumbnail() ) : ?>
                <div style="margin-bottom: var(--space-lg); overflow: hidden;">
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail( 'alto-banner', [
                            'style' => 'width:100%; aspect-ratio:16/7; object-fit:cover; transition: transform 0.5s ease;',
                        ] ); ?>
                    </a>
                </div>
                <?php endif; ?>

                <header>
                    <p style="font-size:0.68rem; text-transform:uppercase; letter-spacing:0.2em; color:var(--color-gold); margin-bottom:var(--space-sm);">
                        <?php the_date( 'd M Y' ); ?>
                        <?php the_category( ', ' ); ?>
                    </p>
                    <h2 style="font-family:var(--font-display); font-size:1.8rem; margin-bottom:var(--space-md);">
                        <a href="<?php the_permalink(); ?>" style="color:var(--color-white); text-decoration:none;">
                            <?php the_title(); ?>
                        </a>
                    </h2>
                </header>

                <div style="color:var(--color-grey-light); font-size:0.92rem; line-height:1.8;">
                    <?php the_excerpt(); ?>
                </div>

                <a href="<?php the_permalink(); ?>" class="btn btn--outline" style="margin-top:var(--space-lg);">
                    <?php esc_html_e( 'Leer más', 'alto-aroma' ); ?>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>

            </article>

            <?php endwhile; ?>
        </div>

        <div class="text-center" style="margin-top: var(--space-2xl);">
            <?php the_posts_pagination( [
                'mid_size'  => 2,
                'prev_text' => '←',
                'next_text' => '→',
            ] ); ?>
        </div>

    <?php else : ?>

        <div style="text-align:center; padding:var(--space-4xl) 0;">
            <p style="font-size:4rem;" aria-hidden="true">✦</p>
            <h1 style="font-family:var(--font-display); font-size:2rem; color:var(--color-white); margin-bottom:var(--space-md);">
                <?php esc_html_e( 'Nada por aquí aún', 'alto-aroma' ); ?>
            </h1>
            <p style="color:var(--color-grey-mid); margin-bottom:var(--space-xl);">
                <?php esc_html_e( 'Pronto tendremos contenido para ti.', 'alto-aroma' ); ?>
            </p>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--outline">
                <?php esc_html_e( 'Volver al inicio', 'alto-aroma' ); ?>
            </a>
        </div>

    <?php endif; ?>

</div>
</main>

<?php get_footer(); ?>
