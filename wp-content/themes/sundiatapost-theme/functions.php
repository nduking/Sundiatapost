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
// Enqueue main stylesheet
// -------------------------------------------------
function sundiatapost_assets() {
    wp_enqueue_style( 'sundiatapost-style', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'sundiatapost_assets' );

?>
