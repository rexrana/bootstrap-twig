<?php
namespace RexRana\BootstrapTwig;

use Timber\Timber;
use Twig\TwigFilter;
use Timber\Site;
use Timber\Menu;

class BootstrapTwigSite extends Site {

	function __construct() {

		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'menus' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'html5', array( 'comment-list', 'comment-form', 'search-form', 'gallery', 'caption' ) );
		add_theme_support( 'woocommerce' );
		add_theme_support( 'align-wide' );
		
		add_filter( 'timber/context', array( $this, 'add_to_context' ) );
		add_filter( 'timber/twig', array( $this, 'add_to_twig' ) );

		register_nav_menus( array(
			'primary' => __( 'Primary Menu', 'bootstrap-twig' ),
		) );

		add_filter( 'timber/loader/loader', array( $this, 'register_twig_namespaces' ) );

		parent::__construct();
	}

	/**
	 * Register Twig namespaces for the atomic design component library,
	 * e.g. {% include '@atoms/alert.twig' %}.
	 *
	 * Each namespace looks in the child theme first (when one is active and has
	 * the folder), then in this theme, so a child theme can override a single
	 * component by adding a file with the same name in the same folder.
	 *
	 * @param \Twig\Loader\FilesystemLoader $loader
	 * @return \Twig\Loader\FilesystemLoader
	 */
	function register_twig_namespaces( $loader ) {
		$namespaces = array(
			'macros'    => 'templates/macros',
			'protons'   => 'templates/components/00-protons',
			'atoms'     => 'templates/components/01-atoms',
			'molecules' => 'templates/components/02-molecules',
			'organisms' => 'templates/components/03-organisms',
			'templates' => 'templates/components/04-templates',
		);

		// Child theme first, then parent; the same directory when no child theme is active.
		$roots = array_unique( array( get_stylesheet_directory(), get_template_directory() ) );

		foreach ( $namespaces as $namespace => $dir ) {
			foreach ( $roots as $root ) {
				$path = $root . '/' . $dir;
				if ( is_dir( $path ) ) {
					$loader->addPath( $path, $namespace );
				}
			}
		}

		return $loader;
	}

	function add_to_context( $context ) {
		$context['menu'] = Timber::get_menu('primary');
		
		$context['body_classes'] = get_body_class();

		$context['search_form'] = get_search_form( false );

		// get sidebars
		$context['sidebars'] = array(
			'blog'=> Timber::get_widgets( 'blog-widgets' ),
			'footer'=> Timber::get_widgets( 'footer-widgets' ),
		);

		$context['site'] = $this;
		return $context;
	}

	/* this is where you can add your own functions to twig */
	function add_to_twig( $twig ) {
		
		// add filter functions to Twig.
		$twig->addFilter(new TwigFilter('unique', 'array_unique'));
		$twig->addFilter(new TwigFilter('clean_phone', 'bootstrap_twig_clean_phone'));
		$twig->addFilter(new TwigFilter('format_phone', 'bootstrap_twig_format_phone'));
		$twig->addFilter(new TwigFilter('url_domain', 'bootstrap_twig_url_without_protocol'));

		return $twig;
	}

}

