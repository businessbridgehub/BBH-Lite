<?php
/**
 * The template for displaying search results pages
 *
 * @package BBH-Lite
 */

get_header();
?>

<main id="primary" class="site-main full-width-content search-page-section">
    <section class="search-results-page">

        <header class="search-header">
            <h1 class="search-title">
                <?php esc_html_e( 'Search Results', 'bbh-lite' ); ?>
            </h1>
            <p class="search-query">
                <?php
                printf(
                    /* translators: %s: search query */
                    esc_html__( 'Results for "%s"', 'bbh-lite' ),
                    '<strong>' . esc_html( get_search_query( false ) ) . '</strong>'
                );
                ?>
            </p>
            <p class="search-count">
                <?php
                $bbh_lite_found_posts = $wp_query->found_posts;
                if ( $bbh_lite_found_posts > 0 ) {
                    printf(
                        /* translators: %d: number of results */
                        esc_html( _n( '%d result found', '%d results found', $bbh_lite_found_posts, 'bbh-lite' ) ),
                        $bbh_lite_found_posts
                    );
                }
                ?>
            </p>

            <div class="search-refine">
                <?php get_search_form(); ?>
            </div>
        </header>

        <?php if ( have_posts() ) : ?>
            <div class="search-results-list">
                <?php
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'search-result-item' ); ?>>
                        <header class="result-header">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>" class="result-thumbnail" aria-hidden="true" tabindex="-1">
                                    <?php the_post_thumbnail( 'thumbnail' ); ?>
                                </a>
                            <?php endif; ?>
                            <div class="result-content">
                                <h2 class="result-title">
                                    <a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
                                </h2>
                                <div class="result-meta">
                                    <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                                    <span class="result-separator">&bull;</span>
                                    <span class="result-type"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></span>
                                </div>
                                <div class="result-excerpt">
                                    <?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 20 ) ); ?>
                                </div>
                            </div>
                        </header>
                    </article>
                    <?php
                endwhile;
                ?>
            </div>

            <?php
            the_posts_navigation( array(
                'prev_text' => esc_html__( '&larr; Previous Results', 'bbh-lite' ),
                'next_text' => esc_html__( 'Next Results &rarr;', 'bbh-lite' ),
            ) );
            ?>

        <?php else : ?>
            <div class="search-no-results">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    <line x1="8" y1="8" x2="14" y2="14"></line>
                    <line x1="14" y1="8" x2="8" y2="14"></line>
                </svg>
                <h2 class="no-results-title"><?php esc_html_e( 'No results found', 'bbh-lite' ); ?></h2>
                <p class="no-results-text">
                    <?php esc_html_e( 'Your search did not match any results. Try adjusting your search terms or browse our latest posts.', 'bbh-lite' ); ?>
                </p>
                <div class="no-results-suggestions">
                    <h3><?php esc_html_e( 'Suggestions:', 'bbh-lite' ); ?></h3>
                    <ul>
                        <li><?php esc_html_e( 'Try different keywords', 'bbh-lite' ); ?></li>
                        <li><?php esc_html_e( 'Use fewer or more general terms', 'bbh-lite' ); ?></li>
                        <li><?php esc_html_e( 'Check your spelling', 'bbh-lite' ); ?></li>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

    </section>
</main>

<?php
get_footer();
