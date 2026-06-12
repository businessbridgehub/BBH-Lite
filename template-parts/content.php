<?php
/**
 * Template part for displaying posts
 *
 * @package BBH-Lite
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('cmnartloop'); ?> itemscope itemtype="https://schema.org/BlogPosting">
    <?php if ( has_post_thumbnail() ) : ?>
        <a href="<?php the_permalink(); ?>" class="post-thumbnail-link" aria-hidden="true" tabindex="-1">
            <div class="post-thumbnail" itemprop="image" itemscope itemtype="https://schema.org/ImageObject">
                <?php the_post_thumbnail( 'medium', array( 'itemprop' => 'url' ) ); ?>
            </div>
        </a>
    <?php endif; ?>

    <header class="entry-header cmnartloop-header">
        <?php
        if ( is_singular() ) :
            the_title( '<h1 class="entry-title" itemprop="headline">', '</h1>' );
        else :
            the_title( '<h2 class="entry-title" itemprop="headline"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
        endif;

        if ( 'post' === get_post_type() ) :
            ?>
            <div class="entry-meta">
                <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>" itemprop="datePublished"><?php echo esc_html( get_the_date() ); ?></time>
                <span class="byline" itemprop="author" itemscope itemtype="https://schema.org/Person">
                    <?php esc_html_e( 'by', 'bbh-lite' ); ?> <span itemprop="name"><?php echo esc_html( get_the_author() ); ?></span>
                </span>
            </div>
            <?php
        endif;
        ?>
    </header>

    <div class="entry-content cmnartloop-content" itemprop="articleBody">
        <?php
        if ( is_singular() ) {
            the_content();

            wp_link_pages( array(
                'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'bbh-lite' ),
                'after'  => '</div>',
            ) );
        } else {
            the_excerpt();
        }
        ?>
    </div>
</article>
