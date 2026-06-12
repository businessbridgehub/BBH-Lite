<?php
/**
 * The template for displaying all single posts
 *
 * @package BBH-Lite
 */

get_header();

while ( have_posts() ) :
    the_post();

    if ( has_post_thumbnail() ) :
        $bbh_lite_thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'full' );
        ?>
        <div class="post-hero" style="background-image: url('<?php echo esc_url( $bbh_lite_thumb_url ); ?>');">
            <div class="post-hero-overlay"></div>
            <div class="post-hero-content">
                <header class="entry-header">
                    <?php the_title( '<h1 class="entry-title" itemprop="headline">', '</h1>' ); ?>
                    <div class="entry-meta">
                        <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>" itemprop="datePublished"><?php echo esc_html( get_the_date() ); ?></time>
                        | Category :
                        <?php $bbh_lite_categories = get_the_category();
                        if ( ! empty( $bbh_lite_categories ) ) :
                            echo '<span class="cat-links">';
                            foreach ( $bbh_lite_categories as $category ) {
                                echo '<a href="' . esc_url( get_category_link( $category->term_id ) ) . '" rel="category tag">' . esc_html( $category->name ) . '</a> ';
                            }
                            echo '</span>';
                        endif;
                        ?>
                        <span class="byline" itemprop="author" itemscope itemtype="https://schema.org/Person">
                            <?php esc_html_e( 'by', 'bbh-lite' ); ?> <span itemprop="name"><?php echo esc_html( get_the_author() ); ?></span>
                        </span>
                    </div>
                </header>
            </div>
        </div>
        <?php
    else :
        ?>
        <div class="post-hero-no-image">
            <header class="entry-header">
                <?php the_title( '<h1 class="entry-title" itemprop="headline">', '</h1>' ); ?>
                <div class="entry-meta">
                    <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>" itemprop="datePublished"><?php echo esc_html( get_the_date() ); ?></time>
                    <?php if ( get_the_date() !== get_the_modified_date() ) : ?>
                        <time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>" itemprop="dateModified"><?php echo esc_html( get_the_modified_date() ); ?></time>
                    <?php endif; ?>
                    <span class="byline" itemprop="author" itemscope itemtype="https://schema.org/Person">
                        <?php esc_html_e( 'by', 'bbh-lite' ); ?> <span itemprop="name"><?php echo esc_html( get_the_author() ); ?></span>
                    </span>
                </div>
            </header>
        </div>
        <?php
    endif;
    ?>

    <div class="site-content-wrapper">
        <main id="primary" class="site-main" itemprop="mainContentOfPage">
            <?php get_template_part( 'template-parts/content', 'single' ); ?>

            <?php
            the_post_navigation( array(
                'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'bbh-lite' ) . '</span> <span class="nav-title">%title</span>',
                'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'bbh-lite' ) . '</span> <span class="nav-title">%title</span>',
            ) );

            if ( comments_open() || get_comments_number() ) :
                comments_template();
            endif;
            ?>
        </main>

        <?php get_sidebar(); ?>
    </div>

<?php endwhile; ?>

<?php get_footer();
