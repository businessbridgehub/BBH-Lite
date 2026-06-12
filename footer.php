<?php
/**
 * The footer template
 *
 * @package BBH-Lite
 */
?>

        <?php bbh_lite_content_after(); ?>

    </div>

    <?php bbh_lite_footer_before(); ?>

    <footer id="colophon" class="site-footer" itemscope itemtype="https://schema.org/WPFooter">

        <?php
        $bbh_lite_show_footer_widgets = get_theme_mod( 'bbh_lite_show_footer_widgets', true );
        if ( $bbh_lite_show_footer_widgets && ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) || is_active_sidebar( 'footer-4' ) ) ) :
        ?>
            <div class="footer-widgets">
                <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
                    <div class="footer-widget-area">
                        <?php dynamic_sidebar( 'footer-1' ); ?>
                    </div>
                <?php endif; ?>

                <?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
                    <div class="footer-widget-area">
                        <?php dynamic_sidebar( 'footer-2' ); ?>
                    </div>
                <?php endif; ?>

                <?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
                    <div class="footer-widget-area">
                        <?php dynamic_sidebar( 'footer-3' ); ?>
                    </div>
                <?php endif; ?>

                <?php if ( is_active_sidebar( 'footer-4' ) ) : ?>
                    <div class="footer-widget-area">
                        <?php dynamic_sidebar( 'footer-4' ); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="site-info">
            <div class="footer-copyright">
                <?php bbh_lite_footer_copyright(); ?>
            </div>

            <?php
            if ( has_nav_menu( 'footer' ) ) {
                wp_nav_menu( array(
                    'theme_location' => 'footer',
                    'menu_class'     => 'footer-menu',
                    'container'      => false,
                    'depth'          => 1,
                    'fallback_cb'    => false,
                ) );
            }
            ?>

            <?php
            $bbh_lite_social_links = bbh_lite_get_social_links();
            if ( ! empty( $bbh_lite_social_links ) ) :
            ?>
                <ul class="social-links" aria-label="<?php esc_attr_e( 'Social media links', 'bbh-lite' ); ?>">
                    <?php foreach ( $bbh_lite_social_links as $platform => $url ) : ?>
                        <li>
                            <a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( ucfirst( $platform ) ); ?>">
                                <?php echo bbh_lite_get_social_icon( $platform ); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

    </footer>

    <button id="scroll-top" class="scroll-top" aria-label="<?php esc_attr_e( 'Scroll to top', 'bbh-lite' ); ?>">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="18 15 12 9 6 15"></polyline>
        </svg>
    </button>

    <?php bbh_lite_footer_after(); ?>

</div>

<?php wp_footer(); ?>
</body>
</html>
