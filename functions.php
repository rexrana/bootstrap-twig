<?php
/**
 * Bootstrap Twig functions file
 *
 * @package BootstrapTwig
 * @version 1.0.0
 */
use Timber\Timber;
use RexRana\BootstrapTwig\BootstrapTwigSite;

define('BOOTSTRAP_VERSION', '5.3.2');
define('BSTWIG_THEME_VERSION', '1.0.0');

// Autoloader.
// If the theme's own classes are already autoloadable, a parent Composer project
// (e.g. Bedrock) is managing dependencies, so skip the theme's own vendor dir
// to avoid loading a second copy of Timber. Otherwise (traditional install or
// bundled release zip) fall back to the theme's vendor dir.
if ( ! class_exists( BootstrapTwigSite::class ) && file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
    require_once __DIR__ . '/vendor/autoload.php';
}

// Bail gracefully if Timber isn't available, instead of a fatal error.
if ( ! class_exists( Timber::class ) ) {
    add_action( 'admin_notices', function () {
        echo '<div class="notice notice-error"><p>'
            . esc_html__( 'The Bootstrap Twig theme requires Timber. Run "composer install" in the theme directory, or install the theme via Composer.', 'bootstrap-twig' )
            . '</p></div>';
    } );

    add_filter( 'template_include', function () {
        return __DIR__ . '/static/no-timber.html';
    } );

    return;
}

Timber::$dirname = array('templates/wordpress');

// load includes
require_once (__DIR__ . '/inc/enqueue.php');
require_once (__DIR__ . '/inc/misc.php');
require_once (__DIR__ . '/inc/sidebars.php');
require_once (__DIR__ . '/inc/phone.php');

add_action( 'after_setup_theme', function() {
    new BootstrapTwigSite();
});

// removes the default image from WooCommerce, so we can add our own manually
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail' );
