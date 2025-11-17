<?php

function shopco_enqueue_assets() {
    // Main stylesheet
    wp_enqueue_style('shopco-style', get_stylesheet_uri(), [], '1.0');

    // Optional: separate CSS file if you split later
    // wp_enqueue_style('shopco-app', get_template_directory_uri() . '/assets/css/app.css', ['shopco-style'], '1.0');
}
add_action('wp_enqueue_scripts', 'shopco_enqueue_assets');
add_theme_support('post-thumbnails');

function shopco_register_product_post_type() {
  register_post_type('product', [
    'labels' => [
      'name' => 'Products',
      'singular_name' => 'Product',
      'add_new_item' => 'Add New Product',
      'edit_item' => 'Edit Product',
      'new_item' => 'New Product',
      'view_item' => 'View Product',
      'search_items' => 'Search Products',
    ],
    'public' => true,
    'has_archive' => false,
    'menu_icon' => 'dashicons-cart',
    'supports' => ['title', 'thumbnail'],
    'show_in_rest' => true,
  ]);
}
add_action('init', 'shopco_register_product_post_type');
?>