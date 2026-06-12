<?php
/**
 * The template for displaying 404 pages (Not Found)
 *
 * @package BBH-Lite
 */

get_header();
?>

<main id="primary" class="site-main full-width-content not-found-page">
    <header class="page-header">
        <h1 class="page-title">
            <?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'bbh-lite' ); ?>
        </h1>
    </header>

    <div class="page-content">
        <p>
            <?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'bbh-lite' ); ?>
        </p>

        <?php get_search_form(); ?>
    </div>
</main>

<?php get_footer();
