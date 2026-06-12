<?php
/**
 * The sidebar template
 *
 * @package BBH-Lite
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
    return;
}
?>

<aside id="secondary" class="sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar', 'bbh-lite' ); ?>">
    <?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
