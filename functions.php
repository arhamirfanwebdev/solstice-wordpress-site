<?php
/**
 * Solstice Studio WordPress Theme Functions
 * Security-Hardened & Core Web Vitals Optimized
 */
defined('ABSPATH') || exit;

// 1. Security Hardening
remove_action('wp_head', 'wp_generator');
add_filter('xmlrpc_enabled', '__return_false');

// Block unauthenticated REST API user enumeration
add_filter('rest_endpoints', function ($endpoints) {
    if (!is_user_logged_in()) {
        unset($endpoints['/wp/v2/users']);
        unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
    }
    return $endpoints;
});

// 2. Performance: Remove WordPress emoji & embed overhead
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

// 3. Theme Support & Enqueue
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    register_nav_menus(['primary' => __('Primary Menu', 'solstice-studio')]);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('solstice-main', get_stylesheet_directory_uri() . '/assets/css/solstice.css', [], '1.0.0');
});
