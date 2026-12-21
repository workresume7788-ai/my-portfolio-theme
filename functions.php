<?php
/**
 * Portfolio Theme functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_Five
 * @since Portfolio Theme 1.0
 */

if ( ! function_exists( 'portfolio_theme_post_format_setup' ) ) :
	/**
	 * Adds theme support for post formats.
	 *
	 * @since Portfolio Theme 1.0
	 *
	 * @return void
	 */
	function portfolio_theme_post_format_setup() {
		add_theme_support( 'post-formats', array( 'aside', 'audio', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video' ) );
	}
endif;
add_action( 'after_setup_theme', 'portfolio_theme_post_format_setup' );

if ( ! function_exists( 'portfolio_theme_editor_style' ) ) :
	/**
	 * Enqueues editor-style.css in the editors.
	 *
	 * @since Portfolio Theme 1.0
	 *
	 * @return void
	 */
	function portfolio_theme_editor_style() {
		add_editor_style( 'assets/css/editor-style.css' );
	}
endif;
add_action( 'after_setup_theme', 'portfolio_theme_editor_style' );

if ( ! function_exists( 'portfolio_theme_enqueue_styles' ) ) :
	/**
	 * Enqueues the theme stylesheet on the front.
	 *
	 * @since Portfolio Theme 1.0
	 *
	 * @return void
	 */
	function portfolio_theme_enqueue_styles() {
		$suffix = SCRIPT_DEBUG ? '' : '.min';
		$src    = 'style' . $suffix . '.css';

		wp_enqueue_style(
			'portfolio-theme-style',
			get_parent_theme_file_uri( $src ),
			array(),
			wp_get_theme()->get( 'Version' )
		);
		wp_style_add_data(
			'portfolio-theme-style',
			'path',
			get_parent_theme_file_path( $src )
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'portfolio_theme_enqueue_styles' );

if ( ! function_exists( 'portfolio_theme_block_styles' ) ) :
	/**
	 * Registers custom block styles.
	 *
	 * @since Portfolio Theme 1.0
	 *
	 * @return void
	 */
	function portfolio_theme_block_styles() {
		register_block_style(
			'core/list',
			array(
				'name'         => 'checkmark-list',
				'label'        => __( 'Checkmark', 'portfolio-theme' ),
				'inline_style' => '
				ul.is-style-checkmark-list {
					list-style-type: "\2713";
				}

				ul.is-style-checkmark-list li {
					padding-inline-start: 1ch;
				}',
			)
		);
	}
endif;
add_action( 'init', 'portfolio_theme_block_styles' );

if ( ! function_exists( 'portfolio_theme_pattern_categories' ) ) :
	/**
	 * Registers pattern categories.
	 *
	 * @since Portfolio Theme 1.0
	 *
	 * @return void
	 */
	function portfolio_theme_pattern_categories() {

		register_block_pattern_category(
			'portfolio_theme_page',
			array(
				'label'       => __( 'Pages', 'portfolio-theme' ),
				'description' => __( 'A collection of full page layouts.', 'portfolio-theme' ),
			)
		);

		register_block_pattern_category(
			'portfolio_theme_post-format',
			array(
				'label'       => __( 'Post formats', 'portfolio-theme' ),
				'description' => __( 'A collection of post format patterns.', 'portfolio-theme' ),
			)
		);
	}
endif;
add_action( 'init', 'portfolio_theme_pattern_categories' );

if ( ! function_exists( 'portfolio_theme_register_block_bindings' ) ) :
	/**
	 * Registers the post format block binding source.
	 *
	 * @since Portfolio Theme 1.0
	 *
	 * @return void
	 */
	function portfolio_theme_register_block_bindings() {
		register_block_bindings_source(
			'portfolio-theme/format',
			array(
				'label'              => _x( 'Post format name', 'Label for the block binding placeholder in the editor', 'portfolio-theme' ),
				'get_value_callback' => 'portfolio_theme_format_binding',
			)
		);
	}
endif;
add_action( 'init', 'portfolio_theme_register_block_bindings' );

if ( ! function_exists( 'portfolio_theme_format_binding' ) ) :
	/**
	 * Callback function for the post format name block binding source.
	 *
	 * @since Portfolio Theme 1.0
	 *
	 * @return string|void Post format name, or nothing if the format is 'standard'.
	 */
	function portfolio_theme_format_binding() {
		$post_format_slug = get_post_format();

		if ( $post_format_slug && 'standard' !== $post_format_slug ) {
			return get_post_format_string( $post_format_slug );
		}
	}
endif;
function enqueue_local_styles() 
{
    wp_enqueue_style(
        "local-fontawesome",
        get_stylesheet_directory_uri()."/FontAwesome/css/all.min.css",
        []
    );
}
add_action( "wp_enqueue_scripts", "enqueue_local_styles" );
add_action( 'after_setup_theme', 'cosw240_bio_setup' );

function cosw240_bio_setup() 
{
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/bio-page.css' );
	add_editor_style( 'https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&display=swap' );
	add_editor_style( 'assets/css/reflection-journal.css' );
}

add_action( 'init', 'cosw240_register_bio_title' );

function cosw240_register_bio_title() 
{
	add_post_type_support( 'page', 'custom-fields' );
	register_post_meta(
		'page',
		'cosw240_bio_title',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'label'				=> 'Subtitle(new custom field)',
		)
	);
	
	add_post_type_support( 'post', 'custom-fields' );
	register_post_meta(
		'post',
		'cosw240_bio_title',
			[		
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'label'				=> 'Subtitle(new custom field)',
			]
	);
}

add_action( 'wp_enqueue_scripts', 'cosw240_enqueue_bio_styles' );

function cosw240_enqueue_bio_styles() 
{
	if ( ! is_page_template( 'bio-page' ) ) {
		return;
	}

	wp_enqueue_style(
		'cosw240-bio-page',
		get_theme_file_uri( 'assets/css/bio-page.css' ),
		array(),
		filemtime( get_theme_file_path( 'assets/css/bio-page.css' ) )
	);
}
add_action( 'wp_enqueue_scripts', 'cosw240_enqueue_journal_styles' );

function cosw240_enqueue_journal_styles() 
{ 
  if ( !is_page_template('reflection-journal' ) ) {
    return;
}   wp_enqueue_style(
		'cosw240-journal-font',
		'https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&display=swap',
		[]		
	);

	wp_enqueue_style(
		'cosw240-reflection-journal',
		get_theme_file_uri( 'assets/css/reflection-journal.css' ),
		['cosw240-journal-font'],
		filemtime( get_theme_file_path( 'assets/css/reflection-journal.css' ) )
	);
}
function register_portfolio_post_type() {
    $labels = [
        "name"          => "Portfolio",
        "singular_name" => "Portfolio Item",
        "add_new_item"  => "Add New Portfolio",
        "edit_item"     => "Edit Portfolio",
        "all_items"     => "All Portfolios",
	];

    register_post_type( "portfolio", [
        "labels"       => $labels,
        "public"       => true,
        "has_archive"  => true,
        "show_in_rest" => true,
        "menu_icon"    => 'dashicons-portfolio',
        "supports"    => ["author","title", "editor", "thumbnail", "excerpt"],
        "rewrite"      => ['slug' => 'books'],
    ] );
}
add_action( "init", "register_portfolio_post_type");
