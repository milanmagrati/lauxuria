<?php
if (!defined('ABSPATH')) exit;

function lauxuria_defaults() {
    return [
        'lx_announcement' => 'Free Shipping on orders over $40',
        'lx_announcement_2' => 'No Bleach · No Damage · 6-Month Lasting',
        'lx_announcement_3' => 'Ships to 50 Countries',
        'lx_hero_eyebrow' => 'Luxury Hair Color',
        'lx_hero_title' => 'Transform Your Hair Without the Bleach',
        'lx_hero_subtitle' => 'Semi-permanent, non-destructive colour that lasts 6 months. 25 shades. Done at home in one hour.',
        'lx_hero_cta_text' => 'Explore All Shades',
        'lx_timer_label' => 'Flash Sale Ends In',
        'lx_sale_timer_hours' => '4',
        'lx_sale_timer_minutes' => '37',
        'lx_urgency_people' => '143',
        'lx_features_json' => wp_json_encode([
            ['title' => 'No Bleach Formula', 'desc' => 'Works on natural dark hair. Zero damage.'],
            ['title' => '1 Hour at Home', 'desc' => 'Salon results from your bathroom.'],
            ['title' => '6-Month Lasting', 'desc' => 'Fades beautifully, never abruptly.'],
            ['title' => 'Global Shipping', 'desc' => 'Delivered to 50 countries worldwide.'],
        ]),
        'lx_testimonials_json' => wp_json_encode([
            ['name' => 'Amara T.', 'meta' => 'Verified Purchase · Wine Red & Strawberry', 'quote' => 'This actually gave me the most gorgeous wine red without bleach.'],
            ['name' => 'Sofia M.', 'meta' => 'Verified Purchase · Honey Blonde', 'quote' => 'The colour came out exactly like the photos and still looks incredible.'],
            ['name' => 'Jade R.', 'meta' => 'Professional Stylist · Graphite Gray', 'quote' => 'The formula deposits colour beautifully without stripping.'],
        ]),
        'lx_trust_customers' => '48K',
        'lx_trust_rating' => '4.9★',
        'lx_trust_duration' => '6mo',
        'lx_trust_shades' => '25+',
        'lx_tracking_title' => 'Track Your Delivery',
        'lx_tracking_subtitle' => 'Enter your order number or email address below',
        'lx_newsletter_title' => 'Join the LAUXURIA Circle',
        'lx_newsletter_subtitle' => 'New shades, exclusive offers, colour tips delivered to your inbox.',
        'lx_footer_tagline' => 'Luxury semi-permanent hair colour formulated for dark hair. No bleach. No damage. Pure transformation.',
        'lx_footer_email' => 'hello@lauxuria.com',
    ];
}

function lauxuria_seed_defaults() {
    foreach (lauxuria_defaults() as $key => $value) {
        if (get_option($key) === false) update_option($key, $value);
    }
}

function lauxuria_get_option($key, $fallback = '') {
    $defaults = lauxuria_defaults();
    return get_option($key, $defaults[$key] ?? $fallback);
}
