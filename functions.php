<?php
/**
 * BBH Lite Theme Functions
 *
 * @package BBH-Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'BBH_LITE_VERSION', '1.0.2' );
define( 'BBH_LITE_DIR', get_template_directory() );
define( 'BBH_LITE_URI', get_template_directory_uri() );

$bbh_lite_includes = array(
    'inc/theme-setup.php',
    'inc/widget-areas.php',
    'inc/customizer.php',
    'inc/post-meta.php',
    'inc/scripts-and-styles.php',
    'inc/accessibility.php',
    'inc/plugin-compatibility.php',
    'inc/hooks-filters.php',
    'inc/nav-walker.php',
);

foreach ( $bbh_lite_includes as $file ) {
    $filepath = BBH_LITE_DIR . '/' . $file;
    if ( file_exists( $filepath ) ) {
        require_once $filepath;
    }
}

do_action( 'bbh_lite_loaded' );
