<?php get_header();
$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop');
$products = function_exists('wc_get_products') ? wc_get_products(['status' => 'publish', 'limit' => 25]) : [];
$testimonials = json_decode(lauxuria_get_option('lx_testimonials_json'), true) ?: [];
$features = json_decode(lauxuria_get_option('lx_features_json'), true) ?: [];
?>
<section class="hero">
    <div class="hero-grain"></div>
    <div class="hero-glow"></div>
    <div class="hero-lines"></div>
    <div class="hero-content">
        <div class="hero-eyebrow"><?php echo esc_html(lauxuria_get_option('lx_hero_eyebrow')); ?></div>
        <h1><?php echo wp_kses_post(str_replace('Without the Bleach', '<em>Without the Bleach</em>', esc_html(lauxuria_get_option('lx_hero_title')))); ?></h1>
        <p class="hero-sub"><?php echo esc_html(lauxuria_get_option('lx_hero_subtitle')); ?></p>
        <div class="hero-pills">
            <span class="hero-pill">No Bleach Required</span>
            <span class="hero-pill">6-Month Colour</span>
            <span class="hero-pill">Works on Dark Hair</span>
            <span class="hero-pill">Done in 1 Hour</span>
        </div>
        <a class="btn-gold" href="<?php echo esc_url($shop_url); ?>"><?php echo esc_html(lauxuria_get_option('lx_hero_cta_text')); ?></a>
    </div>
</section>
<div class="promo-bar"><span>Buy 1 · Save 8%</span><span>Buy 2 · Save 10%</span><span>Buy 3 · Save 15%</span></div>
<div class="features-strip"><div class="features-inner"><?php foreach ($features as $f) : ?><div class="feat"><div class="feat-title"><?php echo esc_html($f['title'] ?? ''); ?></div><div class="feat-desc"><?php echo esc_html($f['desc'] ?? ''); ?></div></div><?php endforeach; ?></div></div>
<div class="urgency-bar">
    <p><strong><?php echo esc_html(lauxuria_get_option('lx_timer_label')); ?></strong> Up to 15% off sitewide</p>
    <div class="timer-display" id="home-timer"><div class="tblock"><div class="tnum" id="ht-h">00</div><div class="tlabel">Hours</div></div><span class="tsep">:</span><div class="tblock"><div class="tnum" id="ht-m">00</div><div class="tlabel">Mins</div></div><span class="tsep">:</span><div class="tblock"><div class="tnum" id="ht-s">00</div><div class="tlabel">Secs</div></div></div>
    <p><strong><?php echo esc_html(lauxuria_get_option('lx_urgency_people')); ?> people</strong> shopping right now</p>
</div>
<section class="section" id="products">
    <span class="sec-label">Our Collection</span>
    <h2 class="sec-title">Find Your Perfect Shade</h2>
    <p class="sec-sub">Every colour formulated to transform dark hair without bleaching — rich, vivid, lasting.</p>
    <div class="pgrid" id="product-grid">
        <?php if ($products) : foreach ($products as $product) : $meta = lauxuria_product_card_meta($product); ?>
            <article class="pcard">
                <?php if ($meta['hot']) : ?><div class="pbadge hot">Low Stock</div><?php else: ?><div class="pbadge">Sale</div><?php endif; ?>
                <a href="<?php echo esc_url(get_permalink($product->get_id())); ?>" class="pthumb"><?php echo $product->get_image('medium'); ?><div class="pthumb-overlay"></div></a>
                <div class="pinfo">
                    <div class="pname"><?php echo esc_html($product->get_name()); ?></div>
                    <div class="ppricing"><span class="pfrom">From</span><span class="psale"><?php echo wp_kses_post(lauxuria_money($product->get_sale_price() ?: $product->get_price())); ?></span><?php if ($product->get_regular_price()) : ?><span class="porig"><?php echo wp_kses_post(lauxuria_money($product->get_regular_price())); ?></span><?php endif; ?></div>
                    <?php if ($meta['stock'] <= 6) : ?><div class="pstock">Only <?php echo esc_html($meta['stock']); ?> left</div><?php endif; ?>
                    <a class="padd" href="<?php echo esc_url(get_permalink($product->get_id())); ?>">Add to Cart</a>
                </div>
            </article>
        <?php endforeach; else: ?>
            <p>Add WooCommerce products to show the 25-product luxury grid.</p>
        <?php endif; ?>
    </div>
</section>
<section class="testimonials-section">
    <div style="max-width:900px;margin:0 auto 56px;position:relative">
        <span class="sec-label">Real Results</span>
        <h2 class="sec-title">What Our Customers Say</h2>
        <p class="sec-sub">Thousands of transformations, zero regrets.</p>
    </div>
    <div class="testimonials-grid">
        <?php foreach ($testimonials as $t) : ?>
            <div class="tcard"><div class="trating"><span class="tstar">★★★★★</span></div><p class="ttext"><?php echo esc_html($t['quote'] ?? ''); ?></p><div class="tauthor"><div class="tavatar"><?php echo esc_html(substr($t['name'] ?? 'A',0,1)); ?></div><div><div class="tname"><?php echo esc_html($t['name'] ?? ''); ?></div><div class="tmeta"><?php echo esc_html($t['meta'] ?? ''); ?></div><span class="tverified">Verified Buyer</span></div></div></div>
        <?php endforeach; ?>
    </div>
    <div class="trust-numbers">
        <div class="tnum-item"><div class="tnum-val"><?php echo esc_html(lauxuria_get_option('lx_trust_customers')); ?></div><div class="tnum-label">Happy Customers</div></div>
        <div class="tnum-item"><div class="tnum-val"><?php echo esc_html(lauxuria_get_option('lx_trust_rating')); ?></div><div class="tnum-label">Average Rating</div></div>
        <div class="tnum-item"><div class="tnum-val"><?php echo esc_html(lauxuria_get_option('lx_trust_duration')); ?></div><div class="tnum-label">Colour Duration</div></div>
        <div class="tnum-item"><div class="tnum-val"><?php echo esc_html(lauxuria_get_option('lx_trust_shades')); ?></div><div class="tnum-label">Shades Available</div></div>
    </div>
</section>
<section class="tracking-sec" id="tracking">
    <div style="position:relative">
        <span class="sec-label">Order Tracking</span>
        <h2 class="sec-title"><?php echo esc_html(lauxuria_get_option('lx_tracking_title')); ?></h2>
        <p class="sec-sub"><?php echo esc_html(lauxuria_get_option('lx_tracking_subtitle')); ?></p>
        <div class="track-form"><input class="track-input" id="track-input" placeholder="Order number or email"><button class="track-btn" type="button" data-track-btn>Track</button></div>
        <div class="track-result" id="track-result"></div>
    </div>
</section>
<section class="newsletter" id="contact">
    <span class="sec-label">Stay Connected</span>
    <h2 class="sec-title" style="margin-bottom:8px"><?php echo esc_html(lauxuria_get_option('lx_newsletter_title')); ?></h2>
    <p style="color:var(--muted);font-size:14px;margin-bottom:28px;font-weight:300"><?php echo esc_html(lauxuria_get_option('lx_newsletter_subtitle')); ?></p>
    <div class="nl-form"><input class="nl-input" type="email" placeholder="Your email address" id="nl-email"><button class="nl-btn" type="button" data-newsletter-btn>Subscribe</button></div>
</section>
<?php get_footer(); ?>
