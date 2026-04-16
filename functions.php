<?php
/**
 * Euro Maticc theme functions.
 */

if (!defined('ABSPATH')) {
    exit;
}

function euromaticc_theme_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');

    register_nav_menus([
        'primary' => __('Primary Menu', 'euro-maticc'),
        'footer' => __('Footer Menu', 'euro-maticc'),
    ]);
}
add_action('after_setup_theme', 'euromaticc_theme_setup');

function euromaticc_enqueue_assets(): void
{
    wp_enqueue_style(
        'euromaticc-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'euromaticc-style',
        get_stylesheet_uri(),
        ['euromaticc-fonts'],
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'euromaticc_enqueue_assets');

function euromaticc_register_vehicle_cpt(): void
{
    register_post_type('vehicle', [
        'labels' => [
            'name' => __('Vehicle Catalog', 'euro-maticc'),
            'singular_name' => __('Vehicle', 'euro-maticc'),
        ],
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-car',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
        'has_archive' => true,
        'rewrite' => ['slug' => 'catalog'],
    ]);

    register_taxonomy('vehicle_brand', 'vehicle', [
        'label' => __('Vehicle Brands', 'euro-maticc'),
        'public' => true,
        'show_in_rest' => true,
        'hierarchical' => true,
        'rewrite' => ['slug' => 'vehicle-brand'],
    ]);
}
add_action('init', 'euromaticc_register_vehicle_cpt');

function euromaticc_register_services_cpt(): void
{
    register_post_type('service', [
        'labels' => [
            'name' => __('Services', 'euro-maticc'),
            'singular_name' => __('Service', 'euro-maticc'),
        ],
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-admin-tools',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
        'has_archive' => true,
        'rewrite' => ['slug' => 'services'],
    ]);
}
add_action('init', 'euromaticc_register_services_cpt');
