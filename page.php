<?php
/**
 * The template for displaying pages
 *
 * @package BBH-Lite
 */

get_header();

while ( have_posts() ) :
    the_post();

    $bbh_lite_hide_title = bbh_lite_should_hide_title();

    if ( has_post_thumbnail() && ! $bbh_lite_hide_title ) :
        $bbh_lite_thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'full' );
        ?>
        <div class="post-hero" style="background-image: url('<?php echo esc_url( $bbh_lite_thumb_url ); ?>');">
            <div class="post-hero-overlay"></div>
            <div class="post-hero-content">
                <header class="entry-header">
                    <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
                </header>
            </div>
        </div>
        <?php
    elseif ( ! $bbh_lite_hide_title ) :
        ?>
        <div class="post-hero-no-image">
            <header class="entry-header">
                <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
            </header>
        </div>
        <?php
    endif;
    ?>

    <div class="site-content-wrapper">
        <main id="primary" class="site-main" itemprop="mainContentOfPage">
            <?php get_template_part( 'template-parts/content', 'page' ); ?>

            <?php
            if ( comments_open() || get_comments_number() ) :
                comments_template();
            endif;
            ?>
        </main>

        <?php get_sidebar(); ?>
    </div>

<?php endwhile; ?>

<?php get_footer();
