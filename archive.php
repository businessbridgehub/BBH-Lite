<?php
/**
 * The template for displaying archive pages
 *
 * @package BBH-Lite
 */

get_header();
?>

<div class="site-content-wrapper">
    <main id="primary" class="site-main">
        <header class="page-header">
            <?php
            the_archive_title( '<h1 class="page-title">', '</h1>' );
            the_archive_description( '<div class="archive-description">', '</div>' );
            ?>
        </header>

        <?php
        if ( have_posts() ) :
        ?>
            <div class="posts-container">
                <?php
                while ( have_posts() ) :
                    the_post();
                    get_template_part( 'template-parts/content', get_post_type() );
                endwhile;
                ?>
            </div>

            <?php
            the_posts_navigation( array(
                'prev_text' => esc_html__( '&larr; Previous', 'bbh-lite' ),
                'next_text' => esc_html__( 'Next &rarr;', 'bbh-lite' ),
            ) );

        else :
            get_template_part( 'template-parts/content', 'none' );
        endif;
        ?>
    </main>

    <?php get_sidebar(); ?>
</div>

<?php
get_footer();
