<?php
/**
 * Petro-Drill Global Theme Functions
 *
 * @package Petro_Drill_Theme
 */

// Define theme constants
define( 'PETRODRILL_THEME_DIR', get_template_directory() );
define( 'PETRODRILL_THEME_URI', get_template_directory_uri() );
define( 'PETRODRILL_ASSETS_URI', PETRODRILL_THEME_URI . '/assets' );

// Load custom navigation walker
require_once PETRODRILL_THEME_DIR . '/includes/nav-walker.php';

/**
 * Theme Setup
 */
function petrodrill_theme_setup() {
    // Add theme support
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-header' );
    add_theme_support( 'custom-background' );
    add_theme_support( 'html5', array(
        'comment-list',
        'comment-form',
        'search-form',
        'gallery',
        'caption',
        'script',
        'style',
    ) );

    // Register navigation menus
    register_nav_menus( array(
        'main-menu'   => esc_html__( 'Main Menu', 'petrodrill-theme' ),
        'footer-menu' => esc_html__( 'Footer Menu', 'petrodrill-theme' ),
        'mobile-menu' => esc_html__( 'Mobile Menu', 'petrodrill-theme' ),
    ) );

    // Set content width
    global $content_width;
    if ( ! isset( $content_width ) ) {
        $content_width = 1200;
    }

    // Load text domain
    load_theme_textdomain( 'petrodrill-theme', PETRODRILL_THEME_DIR . '/languages' );
}
add_action( 'after_setup_theme', 'petrodrill_theme_setup' );

/**
 * Enqueue stylesheets and scripts
 */
function petrodrill_enqueue_assets() {
    // Main stylesheet
    wp_enqueue_style( 'petrodrill-style', PETRODRILL_ASSETS_URI . '/css/template.css', array(), '1.0.0' );
    wp_enqueue_style( 'petrodrill-main', get_stylesheet_uri(), array( 'petrodrill-style' ), '1.0.0' );

    // Google Fonts
    wp_enqueue_style( 'google-fonts-raleway', 'https://fonts.googleapis.com/css?family=Raleway:300,400,700', array(), null );

    // Font Awesome
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css', array(), '6.0.0' );

    // Bootstrap (optional, if needed)
    wp_enqueue_style( 'bootstrap', PETRODRILL_ASSETS_URI . '/css/bootstrap.min.css', array(), '3.3.7' );

    // jQuery (WordPress default)
    wp_enqueue_script( 'jquery' );

    // Bootstrap JS (optional)
    wp_enqueue_script( 'bootstrap-js', '//maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js', array( 'jquery' ), '3.3.7', true );

    // Theme main script
    wp_enqueue_script( 'petrodrill-main', PETRODRILL_ASSETS_URI . '/js/main.js', array( 'jquery' ), '1.0.0', true );

    // Localize script with data for JavaScript
    wp_localize_script( 'petrodrill-main', 'petrodrillData', array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'homeurl' => home_url(),
        'themeurl' => PETRODRILL_THEME_URI,
    ) );

    // Comment reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'petrodrill_enqueue_assets' );

/**
 * Register custom post types
 */
function petrodrill_register_post_types() {
    // Services post type
    register_post_type( 'service', array(
        'labels'       => array(
            'name'          => esc_html__( 'Services', 'petrodrill-theme' ),
            'singular_name' => esc_html__( 'Service', 'petrodrill-theme' ),
        ),
        'description'  => esc_html__( 'Service offerings', 'petrodrill-theme' ),
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array( 'slug' => 'services' ),
        'menu_icon'    => 'dashicons-briefcase',
    ) );

    // Products post type
    register_post_type( 'product', array(
        'labels'       => array(
            'name'          => esc_html__( 'Products', 'petrodrill-theme' ),
            'singular_name' => esc_html__( 'Product', 'petrodrill-theme' ),
        ),
        'description'  => esc_html__( 'Product listings', 'petrodrill-theme' ),
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array( 'slug' => 'products' ),
        'menu_icon'    => 'dashicons-shopping-cart',
    ) );

    // Team members post type
    register_post_type( 'team', array(
        'labels'       => array(
            'name'          => esc_html__( 'Team Members', 'petrodrill-theme' ),
            'singular_name' => esc_html__( 'Team Member', 'petrodrill-theme' ),
        ),
        'description'  => esc_html__( 'Team member profiles', 'petrodrill-theme' ),
        'supports'     => array( 'title', 'editor', 'thumbnail' ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array( 'slug' => 'team' ),
        'menu_icon'    => 'dashicons-groups',
    ) );

    // Testimonials post type
    register_post_type( 'testimonial', array(
        'labels'       => array(
            'name'          => esc_html__( 'Testimonials', 'petrodrill-theme' ),
            'singular_name' => esc_html__( 'Testimonial', 'petrodrill-theme' ),
        ),
        'description'  => esc_html__( 'Client testimonials', 'petrodrill-theme' ),
        'supports'     => array( 'title', 'editor', 'thumbnail' ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array( 'slug' => 'testimonials' ),
        'menu_icon'    => 'dashicons-format-quote',
    ) );
}
add_action( 'init', 'petrodrill_register_post_types' );

/**
 * Register custom taxonomies
 */
function petrodrill_register_taxonomies() {
    // Service categories
    register_taxonomy( 'service_category', 'service', array(
        'labels'       => array(
            'name'          => esc_html__( 'Service Categories', 'petrodrill-theme' ),
            'singular_name' => esc_html__( 'Service Category', 'petrodrill-theme' ),
        ),
        'hierarchical' => true,
        'public'       => true,
        'rewrite'      => array( 'slug' => 'service-category' ),
    ) );

    // Product categories
    register_taxonomy( 'product_category', 'product', array(
        'labels'       => array(
            'name'          => esc_html__( 'Product Categories', 'petrodrill-theme' ),
            'singular_name' => esc_html__( 'Product Category', 'petrodrill-theme' ),
        ),
        'hierarchical' => true,
        'public'       => true,
        'rewrite'      => array( 'slug' => 'product-category' ),
    ) );
}
add_action( 'init', 'petrodrill_register_taxonomies' );

/**
 * Register widget areas
 */
function petrodrill_register_widgets() {
    register_sidebar( array(
        'name'          => esc_html__( 'Footer Area 1', 'petrodrill-theme' ),
        'id'            => 'footer-1',
        'description'   => esc_html__( 'First footer widget area', 'petrodrill-theme' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Area 2', 'petrodrill-theme' ),
        'id'            => 'footer-2',
        'description'   => esc_html__( 'Second footer widget area', 'petrodrill-theme' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Area 3', 'petrodrill-theme' ),
        'id'            => 'footer-3',
        'description'   => esc_html__( 'Third footer widget area', 'petrodrill-theme' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Area 4', 'petrodrill-theme' ),
        'id'            => 'footer-4',
        'description'   => esc_html__( 'Fourth footer widget area', 'petrodrill-theme' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'petrodrill_register_widgets' );

/**
 * Get logo
 */
function petrodrill_get_logo() {
    if ( has_custom_logo() ) {
        return get_custom_logo();
    }
    return '<div class="logo"></div>';
}

/**
 * Get logo URL
 */
function petrodrill_get_logo_url() {
    $custom_logo_id = get_theme_mod( 'custom_logo' );
    $image = wp_get_attachment_image_src( $custom_logo_id, 'full' );
    return $image ? $image[0] : false;
}

/**
 * Custom excerpt length
 */
function petrodrill_excerpt_length( $length ) {
    return 30;
}
add_filter( 'excerpt_length', 'petrodrill_excerpt_length' );

/**
 * Custom excerpt more
 */
function petrodrill_excerpt_more( $more ) {
    return ' ... <a href="' . get_permalink() . '" class="read-more">' . esc_html__( 'Read More', 'petrodrill-theme' ) . '</a>';
}
add_filter( 'excerpt_more', 'petrodrill_excerpt_more' );

/**
 * Add custom body classes
 */
function petrodrill_body_classes( $classes ) {
    if ( is_home() ) {
        $classes[] = 'menu-home';
    } elseif ( is_page_template( 'template-about.php' ) ) {
        $classes[] = 'menu-about';
    } elseif ( is_page_template( 'template-services.php' ) ) {
        $classes[] = 'menu-service';
    } elseif ( is_page_template( 'template-exploration.php' ) ) {
        $classes[] = 'menu-exploration';
    } elseif ( is_page_template( 'template-contact.php' ) ) {
        $classes[] = 'menu-contact';
    } elseif ( is_page_template( 'template-careers.php' ) ) {
        $classes[] = 'menu-careers';
    }

    return $classes;
}
add_filter( 'body_class', 'petrodrill_body_classes' );
