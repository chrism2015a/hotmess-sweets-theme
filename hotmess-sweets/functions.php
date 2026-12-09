<?php
/**
 * Hotmess Sweets theme functions and definitions.
 *
 * @package Hotmess_Sweets
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'HOTMESS_SWEETS_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function hotmess_sweets_setup() {
	load_theme_textdomain( 'hotmess-sweets', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 110,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'custom-background', array( 'default-color' => 'fff8f2' ) );

	add_image_size( 'hotmess-sweets-card', 640, 400, true );
	add_image_size( 'hotmess-sweets-hero', 1600, 700, true );

	register_nav_menus(
		array(
			'primary' => esc__( 'Primary Menu', 'hotmess-sweets' ),
			'footer'  => esc__( 'Footer Menu', 'hotmess-sweets' ),
		)
	);

	$GLOBALS['content_width'] = 780;
}
add_action( 'after_setup_theme', 'hotmess_sweets_setup' );

/**
 * Enqueue scripts and styles.
 */
function hotmess_sweets_scripts() {
	$theme = wp_get_theme();

	// Google Fonts: Fredoka for headings, Nunito for body.
	wp_enqueue_style(
		'hotmess-sweets-fonts',
		'https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Nunito:ital,wght@0,400;0,600;0,700;0,800;1,400&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'hotmess-sweets-style', get_stylesheet_uri(), array(), $theme->get( 'Version' ) );

	wp_enqueue_script( 'hotmess-sweets-nav', get_template_directory_uri() . '/assets/js/navigation.js', array(), $theme->get( 'Version' ), true );
}
add_action( 'wp_enqueue_scripts', 'hotmess_sweets_scripts' );

/**
 * Widget areas.
 */
function hotmess_sweets_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc__( 'Blog Sidebar', 'hotmess-sweets' ),
			'id'            => 'sidebar-1',
			'description'   => esc__( 'Widgets shown on blog and archive pages.', 'hotmess-sweets' ),
			'before_widget' => '<section id="%1$s" class="hs-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="hs-widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc__( 'Footer Column 1', 'hotmess-sweets' ),
			'id'            => 'footer-1',
			'before_widget' => '<div id="%1$s" class="hs-footer-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="hs-footer-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc__( 'Footer Column 2', 'hotmess-sweets' ),
			'id'            => 'footer-2',
			'before_widget' => '<div id="%1$s" class="hs-footer-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="hs-footer-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'hotmess_sweets_widgets_init' );

/**
 * Fallback menu when no menu is assigned.
 */
function hotmess_sweets_menu_fallback() {
	echo '<ul id="hs-primary-menu" class="hs-menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'hotmess-sweets' ) . '</a></li>';
	echo '</ul>';
}

/**
 * Customize: hero settings defaults.
 */
function hotmess_sweets_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'hotmess_sweets_hero',
		array(
			'title'    => esc__( 'Front Page Hero', 'hotmess-sweets' ),
			'priority' => 30,
		)
	);

	$wp_customize->add_setting(
		'hotmess_sweets_hero_kicker',
		array(
			'default'           => esc__( 'Welcome to the sweet spot', 'hotmess-sweets' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hotmess_sweets_hero_kicker',
		array(
			'label'   => esc__( 'Kicker (small text above heading)', 'hotmess-sweets' ),
			'section' => 'hotmess_sweets_hero',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'hotmess_sweets_hero_text',
		array(
			'default'           => esc__( 'Hand-crafted sweets baked with love, sunshine and a whole lot of sugar.', 'hotmess-sweets' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'hotmess_sweets_hero_text',
		array(
			'label'   => esc__( 'Hero subtitle', 'hotmess-sweets' ),
			'section' => 'hotmess_sweets_hero',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'hotmess_sweets_hero_btn',
		array(
			'default'           => esc__( 'Explore Our Sweets', 'hotmess-sweets' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hotmess_sweets_hero_btn',
		array(
			'label'   => esc__( 'Hero button label', 'hotmess-sweets' ),
			'section' => 'hotmess_sweets_hero',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'hotmess_sweets_hero_btn_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'hotmess_sweets_hero_btn_url',
		array(
			'label'   => esc__( 'Hero button link', 'hotmess-sweets' ),
			'section' => 'hotmess_sweets_hero',
			'type'    => 'url',
		)
	);
}
add_action( 'customize_register', 'hotmess_sweets_customize_register' );

/**
 * Custom walker class file.
 */
require get_template_directory() . '/inc/class-hotmess-sweets-walker-nav.php';

/**
 * Template tags.
 */
require get_template_directory() . '/inc/template-tags.php';