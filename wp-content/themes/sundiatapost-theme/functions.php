<?php
// -------------------------------------------------
// Theme setup & support
// -------------------------------------------------
function sundiatapost_theme_setup() {
    // Featured images
    add_theme_support( 'post-thumbnails' );
    // Title tag support
    add_theme_support( 'title-tag' );
    // Register navigation menu (optional)
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'sundiatapost' ),
        'footer'  => __( 'Footer Menu', 'sundiatapost' ),
    ) );
}
add_action( 'after_setup_theme', 'sundiatapost_theme_setup' );

// -------------------------------------------------
// Register Custom Post Type: product (multiple products allowed)
// -------------------------------------------------
function sundiatapost_register_product_cpt() {
    $labels = array(
        'name'               => _x( 'Products', 'post type general name', 'sundiatapost' ),
        'singular_name'      => _x( 'Product', 'post type singular name', 'sundiatapost' ),
        'menu_name'          => _x( 'Products', 'admin menu', 'sundiatapost' ),
        'name_admin_bar'     => _x( 'Product', 'add new on admin bar', 'sundiatapost' ),
        'add_new'            => _x( 'Add New', 'product', 'sundiatapost' ),
        'add_new_item'       => __( 'Add New Product', 'sundiatapost' ),
        'new_item'           => __( 'New Product', 'sundiatapost' ),
        'edit_item'          => __( 'Edit Product', 'sundiatapost' ),
        'view_item'          => __( 'View Product', 'sundiatapost' ),
        'all_items'          => __( 'All Products', 'sundiatapost' ),
        'search_items'       => __( 'Search Products', 'sundiatapost' ),
        'parent_item_colon'  => __( 'Parent Products:', 'sundiatapost' ),
        'not_found'          => __( 'No products found.', 'sundiatapost' ),
        'not_found_in_trash' => __( 'No products found in Trash.', 'sundiatapost' ),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'product' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => null,
        'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
        'show_in_rest'       => true,
    );
    register_post_type( 'product', $args );
}
add_action( 'init', 'sundiatapost_register_product_cpt' );

// -------------------------------------------------
// Register taxonomy for "Featured" categories that will appear on the homepage
// -------------------------------------------------
function sundiatapost_register_featured_taxonomy() {
    $labels = array(
        'name'          => _x( 'Featured Categories', 'taxonomy general name', 'sundiatapost' ),
        'singular_name' => _x( 'Featured Category', 'taxonomy singular name', 'sundiatapost' ),
        'search_items'  => __( 'Search Featured Categories', 'sundiatapost' ),
        'all_items'     => __( 'All Featured Categories', 'sundiatapost' ),
        'parent_item'   => __( 'Parent Category', 'sundiatapost' ),
        'edit_item'     => __( 'Edit Category', 'sundiatapost' ),
        'update_item'   => __( 'Update Category', 'sundiatapost' ),
        'add_new_item'  => __( 'Add New Category', 'sundiatapost' ),
        'menu_name'     => __( 'Featured Categories', 'sundiatapost' ),
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'featured' ),
        'show_in_rest'      => true,
    );
    register_taxonomy( 'featured', array( 'post', 'product' ), $args );
}
add_action( 'init', 'sundiatapost_register_featured_taxonomy' );

// -------------------------------------------------
// Customizer: select which featured categories should be shown on the homepage
// -------------------------------------------------
function sundiatapost_customize_register( $wp_customize ) {
    // Section
    $wp_customize->add_section( 'sundiatapost_homepage', array(
        'title'    => __( 'Homepage Settings', 'sundiatapost' ),
        'priority' => 30,
    ) );

    // Setting (store as CSV of term IDs)
    $wp_customize->add_setting( 'sundiatapost_home_categories', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    // Control – multi‑select using a checklist
    $wp_customize->add_control( new WP_Customize_Control( $wp_customize, 'sundiatapost_home_categories_control', array(
        'label'    => __( 'Featured Categories to Display', 'sundiatapost' ),
        'section'  => 'sundiatapost_homepage',
        'settings' => 'sundiatapost_home_categories',
        'type'     => 'dropdown-multiple', // works in WP 5.8+; fallback to checklist below
        'choices'  => sundiatapost_get_featured_category_choices(),
    ) ) );
}
add_action( 'customize_register', 'sundiatapost_customize_register' );

// Helper: return an array id => name for all featured terms
function sundiatapost_get_featured_category_choices() {
    $terms = get_terms( array(
        'taxonomy'   => 'featured',
        'hide_empty' => false,
    ) );
    $choices = array();
    if ( ! is_wp_error( $terms ) ) {
        foreach ( $terms as $term ) {
            $choices[ $term->term_id ] = $term->name;
        }
    }
    return $choices;
}

// -------------------------------------------------
// Sovereignty Call design: helpers, fonts, styles, scripts
// -------------------------------------------------
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/pdf.php';

function sundiatapost_design_setup() {
    add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'responsive-embeds' ); // videos and other embeds scale to the column
    add_theme_support( 'align-wide' );
    add_image_size( 'sp-card', 960, 540, true );   // 16:9 post cards
    add_image_size( 'sp-lead', 1600, 900, true );  // lead essay / article hero
}
add_action( 'after_setup_theme', 'sundiatapost_design_setup' );

function sundiatapost_assets() {
    // Version by file modification time so browsers fetch the new file whenever it changes.
    $dir = get_template_directory();

    // Bitter (headlines), Poppins (body/labels), Spline Sans Mono (meta), as in the design.
    wp_enqueue_style(
        'sundiatapost-fonts',
        'https://fonts.googleapis.com/css2?family=Bitter:wght@600;700&family=Poppins:wght@400;500;600;700&family=Spline+Sans+Mono:wght@500&display=swap',
        array(),
        null
    );
    wp_enqueue_style( 'sundiatapost-style', get_stylesheet_uri(), array( 'sundiatapost-fonts' ), (string) filemtime( $dir . '/style.css' ) );
    wp_enqueue_script( 'sundiatapost-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), (string) filemtime( $dir . '/assets/js/theme.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'sundiatapost_assets' );

/**
 * wp-login.php: show the site footer below the login form.
 * Uses a small self-contained stylesheet; the full theme CSS would restyle the login form.
 * Skipped for the in-dashboard "session expired" login popup (interim login).
 */
function sundiatapost_login_footer_enabled() {
    return empty( $GLOBALS['interim_login'] ) && ! isset( $_REQUEST['interim-login'] ); // phpcs:ignore WordPress.Security.NonceVerification
}

function sundiatapost_login_assets() {
    if ( ! sundiatapost_login_footer_enabled() ) {
        return;
    }
    $dir = get_template_directory();
    wp_enqueue_style( 'sundiatapost-login-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap', array(), null );
    wp_enqueue_style( 'sundiatapost-login-footer', get_template_directory_uri() . '/assets/css/login-footer.css', array( 'login', 'sundiatapost-login-fonts' ), (string) filemtime( $dir . '/assets/css/login-footer.css' ) );
}
add_action( 'login_enqueue_scripts', 'sundiatapost_login_assets' );

function sundiatapost_login_footer() {
    if ( sundiatapost_login_footer_enabled() ) {
        get_template_part( 'template-parts/site-footer' );
    }
}
add_action( 'login_footer', 'sundiatapost_login_footer' );

function sundiatapost_resource_hints( $urls, $relation ) {
    if ( 'preconnect' === $relation ) {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
    }
    return $urls;
}
add_filter( 'wp_resource_hints', 'sundiatapost_resource_hints', 10, 2 );

