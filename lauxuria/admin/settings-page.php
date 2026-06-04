<?php
if (!defined('ABSPATH')) exit;

add_action('admin_menu', function () {
    add_menu_page('LAUXURIA Settings', 'LAUXURIA', 'manage_options', 'lauxuria-settings', 'lauxuria_settings_dashboard', 'dashicons-store', 20);
    add_submenu_page('lauxuria-settings', 'Theme Dashboard', 'Dashboard', 'manage_options', 'lauxuria-settings', 'lauxuria_settings_dashboard');
    add_submenu_page('lauxuria-settings', 'Hero', 'Hero', 'manage_options', 'lauxuria-hero', 'lauxuria_hero_page');
    add_submenu_page('lauxuria-settings', 'Store Content', 'Store Content', 'manage_options', 'lauxuria-store', 'lauxuria_store_page');
    add_submenu_page('lauxuria-settings', 'Testimonials', 'Testimonials', 'manage_options', 'lauxuria-reviews', 'lauxuria_reviews_page');
    add_submenu_page('lauxuria-settings', 'Footer & Contact', 'Footer', 'manage_options', 'lauxuria-footer', 'lauxuria_footer_page');
});

add_action('admin_init', function () {
    $fields = [
        'lx_announcement','lx_announcement_2','lx_announcement_3','lx_hero_eyebrow','lx_hero_title','lx_hero_subtitle','lx_hero_cta_text',
        'lx_timer_label','lx_sale_timer_hours','lx_sale_timer_minutes','lx_urgency_people','lx_features_json','lx_testimonials_json',
        'lx_trust_customers','lx_trust_rating','lx_trust_duration','lx_trust_shades','lx_tracking_title','lx_tracking_subtitle',
        'lx_newsletter_title','lx_newsletter_subtitle','lx_footer_tagline','lx_footer_email'
    ];
    foreach ($fields as $field) register_setting('lauxuria_settings_group', $field);
});

function lauxuria_admin_wrap_start($title) {
    echo '<div class="wrap"><h1 style="margin-bottom:18px">' . esc_html($title) . '</h1><div style="background:#fff;padding:24px;border:1px solid #e5e2db;max-width:1100px">';
}
function lauxuria_admin_wrap_end() { echo '</div></div>'; }
function lauxuria_input($label, $name, $type = 'text') {
    echo '<tr><th scope="row">' . esc_html($label) . '</th><td><input type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr(lauxuria_get_option($name)) . '" class="regular-text"></td></tr>';
}
function lauxuria_textarea($label, $name, $rows = 4) {
    echo '<tr><th scope="row">' . esc_html($label) . '</th><td><textarea name="' . esc_attr($name) . '" rows="' . intval($rows) . '" class="large-text code">' . esc_textarea(lauxuria_get_option($name)) . '</textarea></td></tr>';
}

function lauxuria_settings_dashboard() {
    lauxuria_admin_wrap_start('LAUXURIA Theme Dashboard');
    echo '<p>Edit homepage content, urgency labels, testimonials, trust stats, order tracking text, newsletter copy, and footer content from the admin menu.</p>';
    echo '<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-top:20px">';
    $cards = [
        ['Hero','lauxuria-hero','Dramatic dark hero, timer, urgency'],
        ['Store Content','lauxuria-store','Trust stats, features, tracking, newsletter'],
        ['Testimonials','lauxuria-reviews','Homepage review cards JSON'],
        ['Footer','lauxuria-footer','Footer email and brand copy'],
    ];
    foreach ($cards as $c) {
        echo '<a href="' . esc_url(admin_url('admin.php?page=' . $c[1])) . '" style="display:block;padding:18px;border:1px solid #e5e2db;text-decoration:none;color:#111;background:#faf8f4">';
        echo '<strong style="display:block;font-size:16px;margin-bottom:6px">' . esc_html($c[0]) . '</strong><span>' . esc_html($c[2]) . '</span></a>';
    }
    echo '</div>';
    lauxuria_admin_wrap_end();
}

function lauxuria_hero_page() {
    lauxuria_admin_wrap_start('Hero & Urgency');
    echo '<form method="post" action="options.php">'; settings_fields('lauxuria_settings_group');
    echo '<table class="form-table">';
    lauxuria_input('Announcement 1', 'lx_announcement');
    lauxuria_input('Announcement 2', 'lx_announcement_2');
    lauxuria_input('Announcement 3', 'lx_announcement_3');
    lauxuria_input('Hero Eyebrow', 'lx_hero_eyebrow');
    lauxuria_input('Hero Title', 'lx_hero_title');
    lauxuria_textarea('Hero Subtitle', 'lx_hero_subtitle', 4);
    lauxuria_input('Hero CTA Text', 'lx_hero_cta_text');
    lauxuria_input('Timer Label', 'lx_timer_label');
    lauxuria_input('Sale Timer Hours', 'lx_sale_timer_hours', 'number');
    lauxuria_input('Sale Timer Minutes', 'lx_sale_timer_minutes', 'number');
    lauxuria_input('Urgency People Count', 'lx_urgency_people', 'number');
    echo '</table>'; submit_button('Save Hero Settings'); echo '</form>';
    lauxuria_admin_wrap_end();
}

function lauxuria_store_page() {
    lauxuria_admin_wrap_start('Store Content');
    echo '<form method="post" action="options.php">'; settings_fields('lauxuria_settings_group');
    echo '<table class="form-table">';
    lauxuria_textarea('Features JSON', 'lx_features_json', 8);
    lauxuria_input('Trust Customers', 'lx_trust_customers');
    lauxuria_input('Trust Rating', 'lx_trust_rating');
    lauxuria_input('Trust Duration', 'lx_trust_duration');
    lauxuria_input('Trust Shades', 'lx_trust_shades');
    lauxuria_input('Order Tracking Title', 'lx_tracking_title');
    lauxuria_textarea('Order Tracking Subtitle', 'lx_tracking_subtitle', 3);
    lauxuria_input('Newsletter Title', 'lx_newsletter_title');
    lauxuria_textarea('Newsletter Subtitle', 'lx_newsletter_subtitle', 3);
    echo '</table>'; submit_button('Save Store Content'); echo '</form>';
    lauxuria_admin_wrap_end();
}

function lauxuria_reviews_page() {
    lauxuria_admin_wrap_start('Testimonials');
    echo '<form method="post" action="options.php">'; settings_fields('lauxuria_settings_group');
    echo '<p>Enter testimonial cards as JSON array: [{"name":"Amara T.","meta":"Verified Purchase","quote":"Loved it"}]</p>';
    echo '<table class="form-table">';
    lauxuria_textarea('Testimonials JSON', 'lx_testimonials_json', 12);
    echo '</table>'; submit_button('Save Testimonials'); echo '</form>';
    lauxuria_admin_wrap_end();
}

function lauxuria_footer_page() {
    lauxuria_admin_wrap_start('Footer & Contact');
    echo '<form method="post" action="options.php">'; settings_fields('lauxuria_settings_group');
    echo '<table class="form-table">';
    lauxuria_textarea('Footer Tagline', 'lx_footer_tagline', 4);
    lauxuria_input('Footer Email', 'lx_footer_email', 'email');
    echo '</table>'; submit_button('Save Footer'); echo '</form>';
    lauxuria_admin_wrap_end();
}
