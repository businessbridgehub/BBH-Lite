<?php
/**
 * The header template
 *
 * @package BBH-Lite
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">

    <?php bbh_lite_header_before(); ?>

    <header id="masthead" class="site-header" itemscope itemtype="https://schema.org/WPHeader">
        <div class="content-area">

            <div class="site-branding">
                <?php if ( has_custom_logo() ) : ?>
                    <div class="site-branding site-logo">
                        <?php the_custom_logo(); ?>
                    </div>
                <?php else : ?>
                    <div class="site-branding site-text">
                        <?php if ( is_front_page() && is_home() ) : ?>
                            <h1 class="site-title">
                                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
                            </h1>
                        <?php else : ?>
                            <p class="site-title">
                                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
                            </p>
                        <?php endif; ?>

                        <?php
                        $bbh_lite_description = get_bloginfo( 'description', 'display' );
                        if ( $bbh_lite_description || is_customize_preview() ) :
                        ?>
                            <p class="site-description"><?php echo esc_html( $bbh_lite_description ); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'bbh-lite' ); ?>">
                <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle menu', 'bbh-lite' ); ?>">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>

                <div id="mobile-nav-overlay" class="mobile-nav-overlay" aria-hidden="true">
                    <button class="mobile-nav-close" aria-label="<?php esc_attr_e( 'Close menu', 'bbh-lite' ); ?>">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <span class="site-title instoggle"><?php bloginfo( 'name' ); ?></span>
                    <?php
                    if ( has_nav_menu( 'primary' ) ) {
                        wp_nav_menu( array(
                            'theme_location' => 'primary',
                            'menu_id'        => 'primary-menu',
                            'menu_class'     => 'nav-menu',
                            'container'      => false,
                            'depth'          => 0,
                            'walker'         => class_exists( 'BBH_Lite_Walker_Nav_Menu' ) ? new BBH_Lite_Walker_Nav_Menu() : null,
                        ) );
                    } else {
                        wp_page_menu( array(
                            'menu_class' => 'nav-menu',
                            'container'  => false,
                            'link_before' => '<span>',
                            'link_after'  => '</span>',
                        ) );
                    }
                    ?>
                </div>
            </nav>

            <button id="search-toggle" class="search-toggle" aria-label="<?php esc_attr_e( 'Toggle search', 'bbh-lite' ); ?>" aria-expanded="false">
                <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <svg class="search-close" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>

        </div>
    </header>

    <div id="search-overlay" class="search-overlay" aria-hidden="true">
        <div class="search-overlay-inner">
            <?php get_search_form(); ?>
        </div>
    </div>

    <?php bbh_lite_header_after(); ?>

    <div id="content" class="site-content">

        <?php bbh_lite_content_before(); ?>
