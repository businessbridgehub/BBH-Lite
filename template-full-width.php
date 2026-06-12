<?php
/**
 * Template Name: Full Width
 * Template Post Type: page
 *
 * A full-width, no-sidebar page template for Gutenberg.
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

    <main id="primary" class="site-main full-width-content">
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'bbh-full-width' ); ?>>
            <div class="entry-content bbh-full-width-content">
                <?php
                the_content();

                wp_link_pages( array(
                    'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'bbh-lite' ),
                    'after'  => '</div>',
                ) );
                ?>
            </div>
        </article>
        <?php
        if ( comments_open() || get_comments_number() ) :
            comments_template();
        endif;
    endwhile;
    ?>
</main>

<?php
get_footer();
