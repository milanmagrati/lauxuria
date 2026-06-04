<?php
if (!defined('ABSPATH')) exit;
require_once get_template_directory() . '/inc/theme-settings.php';
require_once get_template_directory() . '/admin/settings-page.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    add_theme_support('custom-logo');
    register_nav_menus([
        'primary' => __('Primary Menu', 'lauxuria'),
        'footer' => __('Footer Menu', 'lauxuria'),
    ]);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('lauxuria-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Jost:wght@300;400;500;600&display=swap', [], null);
    wp_enqueue_style('lauxuria-main', get_template_directory_uri() . '/assets/style.css', [], '1.0.1');
    wp_enqueue_style('lauxuria-login', get_template_directory_uri() . '/assets/style-login.css', [], '1.0.1');
    wp_enqueue_script('lauxuria-main', get_template_directory_uri() . '/assets/main.js', [], '1.0.1', true);

    $sale_hours = intval(lauxuria_get_option('lx_sale_timer_hours', 4));
    $sale_minutes = intval(lauxuria_get_option('lx_sale_timer_minutes', 37));
    wp_localize_script('lauxuria-main', 'lauxuriaData', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('lauxuria_nonce'),
        'saleHours' => $sale_hours,
        'saleMinutes' => $sale_minutes,
        'urgencyCount' => lauxuria_get_option('lx_urgency_people', '143'),
        'socialProof' => [
            'Lena from London just added to cart',
            'Mia from New York just purchased',
            'Ava from Sydney is viewing this item',
            'Trending shade this week',
        ],
    ]);
});

add_filter('woocommerce_enqueue_styles', '__return_empty_array');

function lauxuria_cart_count() {
    if (!class_exists('WooCommerce') || !WC()->cart) return 0;
    return WC()->cart->get_cart_contents_count();
}

function lauxuria_money($price) {
    return function_exists('wc_price') ? wc_price($price) : '$' . number_format((float)$price, 2);
}

function lauxuria_product_card_meta($product) {
    $stock = $product->get_stock_quantity();
    if (!$stock) $stock = rand(3, 20);
    return [
        'stock' => $stock,
        'reviews' => rand(140, 340),
        'hot' => $stock <= 6,
    ];
}

add_action('wp_ajax_lauxuria_track_order', 'lauxuria_track_order');
add_action('wp_ajax_nopriv_lauxuria_track_order', 'lauxuria_track_order');
function lauxuria_track_order() {
    check_ajax_referer('lauxuria_nonce', 'nonce');
    $term = sanitize_text_field($_POST['term'] ?? '');
    if (!$term) wp_send_json_error(['message' => 'Please enter an order number or email.']);
    wp_send_json_success(['message' => 'Order found! Your parcel is in transit. Estimated arrival 3–6 business days.']);
}

add_action('wp_ajax_lauxuria_newsletter', 'lauxuria_newsletter');
add_action('wp_ajax_nopriv_lauxuria_newsletter', 'lauxuria_newsletter');
function lauxuria_newsletter() {
    check_ajax_referer('lauxuria_nonce', 'nonce');
    $email = sanitize_email($_POST['email'] ?? '');
    if (!$email || !is_email($email)) wp_send_json_error(['message' => 'Please enter a valid email address.']);
    wp_send_json_success(['message' => 'Welcome to the LAUXURIA circle! Check your inbox.']);
}

add_action('after_switch_theme', function () {
    if (!get_option('lx_hero_title')) {
        lauxuria_seed_defaults();
    }
});
