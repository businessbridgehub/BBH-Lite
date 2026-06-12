<?php
/**
 * Template part for displaying a single post
 *
 * @package BBH-Lite
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> itemscope itemtype="https://schema.org/BlogPosting">
    <div class="entry-content" itemprop="articleBody">
        <?php
        the_content();

        wp_link_pages( array(
            'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'bbh-lite' ),
            'after'  => '</div>',
        ) );
        ?>
    </div>

    <footer class="entry-footer">
        <?php
        $categories_list = get_the_category_list( esc_html_x( ', ', 'list item separator', 'bbh-lite' ) );
        if ( $categories_list ) {
            printf(
                '<span class="cat-links">' . esc_html__( 'Posted in %s', 'bbh-lite' ) . '</span>',
                $categories_list
            );
        }

        $tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'bbh-lite' ) );
        if ( $tags_list ) {
            printf(
                '<span class="tags-links">' . esc_html__( 'Tagged: %s', 'bbh-lite' ) . '</span>',
                $tags_list
            );
        }
        ?>
    </footer>
</article>
