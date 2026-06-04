<?php get_header(); while (have_posts()) : the_post(); global $product; $gallery_ids = $product->get_gallery_image_ids(); $meta = lauxuria_product_card_meta($product); ?>
<div class="pdp">
    <div class="pdp-grid">
        <div class="pdp-gallery">
            <div class="pdp-main-img" id="pdp-main-img"><?php echo $product->get_image('large'); ?></div>
            <div class="pdp-thumbs" id="pdp-thumbs">
                <div class="pdp-thumb active" data-full="<?php echo esc_url(wp_get_attachment_image_url($product->get_image_id(),'large')); ?>"><?php echo wp_get_attachment_image($product->get_image_id(),'thumbnail'); ?></div>
                <?php foreach ($gallery_ids as $gid) : ?><div class="pdp-thumb" data-full="<?php echo esc_url(wp_get_attachment_image_url($gid,'large')); ?>"><?php echo wp_get_attachment_image($gid,'thumbnail'); ?></div><?php endforeach; ?>
                <div class="pdp-thumb emoji-swatch" data-emoji="🍷">🍷</div><div class="pdp-thumb emoji-swatch" data-emoji="🍯">🍯</div><div class="pdp-thumb emoji-swatch" data-emoji="🌫️">🌫️</div>
            </div>
        </div>
        <div class="pdp-info">
            <div class="pdp-eyebrow">LAUXURIA Hair Color</div>
            <h1 class="pdp-title"><?php the_title(); ?></h1>
            <div class="pdp-rating"><div class="pdp-stars"><span>★★★★★</span></div><span class="pdp-rcount">4.9 · <?php echo esc_html($meta['reviews']); ?> reviews</span></div>
            <div class="pdp-price"><span class="pdp-sale"><?php echo wp_kses_post($product->get_price_html()); ?></span></div>
            <div class="pdp-promo"><strong>Bundle Saves:</strong> Buy 1 save 8%, buy 2 save 10%, buy 3 save 15%. Discount applied at checkout.</div>
            <div class="pdp-urgency">
                <div class="pdp-stock-bar"><div class="pdp-stock-label"><span>🔴 Only <?php echo esc_html($meta['stock']); ?> units left!</span><span>Selling fast</span></div><div class="pdp-bar-track"><div class="pdp-bar-fill" style="width:<?php echo esc_attr(max(8, min(45, $meta['stock'] * 4))); ?>%"></div></div></div>
                <div class="pdp-countdown"><p><strong>Sale ends in</strong> — don't miss out</p><div class="mini-timer"><div class="mt-block"><div class="mt-num" id="pt-h">00</div><div class="mt-lbl">Hrs</div></div><span class="mt-sep">:</span><div class="mt-block"><div class="mt-num" id="pt-m">00</div><div class="mt-lbl">Min</div></div><span class="mt-sep">:</span><div class="mt-block"><div class="mt-num" id="pt-s">00</div><div class="mt-lbl">Sec</div></div></div></div>
            </div>
            <div class="option-group"><div class="option-label">Size <span id="pdp-size-sel">100ml selected</span></div><div class="size-options"><button class="size-btn active" type="button">100ml</button><button class="size-btn" type="button">200ml</button><button class="size-btn" type="button">300ml</button></div></div>
            <div class="pdp-purchase"><div class="qty-ctrl"><button class="qbtn" type="button" data-qty-minus>-</button><div class="qval" id="pdp-qty">1</div><button class="qbtn" type="button" data-qty-plus>+</button></div><?php woocommerce_template_single_add_to_cart(); ?></div>
            <a class="btn-secondary" href="<?php echo esc_url(function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : home_url('/checkout')); ?>">Buy Now · Checkout Instantly</a>
            <div class="pdp-guarantees"><div class="pdp-guarantee">Secure Checkout</div><div class="pdp-guarantee">Free Shipping $40+</div><div class="pdp-guarantee">30-Day Returns</div><div class="pdp-guarantee">Cruelty-Free</div></div>
            <div id="social-proof">Lena from London just added to cart</div>
            <div class="accordion-item"><button class="accordion-trigger" type="button">How to Use <span class="accordion-icon">+</span></button><div class="accordion-body"><div class="accordion-body-inner">Wash hair and towel-dry. Apply the colour mask evenly section by section. Leave for 45–60 minutes, then rinse thoroughly.</div></div></div>
            <div class="accordion-item"><button class="accordion-trigger" type="button">Ingredients <span class="accordion-icon">+</span></button><div class="accordion-body"><div class="accordion-body-inner">Free from ammonia, peroxide, PPD, and formaldehyde. Enriched with argan oil and keratin for conditioning.</div></div></div>
            <div class="accordion-item"><button class="accordion-trigger" type="button">Shipping <span class="accordion-icon">+</span></button><div class="accordion-body"><div class="accordion-body-inner">Standard shipping 7–14 business days. Express 3–5 days available at checkout. Free shipping on orders over $40.</div></div></div>
        </div>
    </div>
</div>
<div class="pdp-reviews">
    <span class="sec-label">Customer Reviews</span>
    <h2 class="sec-title" style="text-align:left;margin-bottom:36px">Reviews for <?php the_title(); ?></h2>
    <div class="review-summary"><div class="review-big-score"><div class="rbs-num">4.9</div><div class="rbs-stars"><span>★★★★★</span></div><div class="rbs-max">out of 5</div></div><div class="review-bars"><div class="rbar-row"><span class="rbar-label">5</span><div class="rbar-track"><div class="rbar-fill" style="width:88%"></div></div><span class="rbar-count">274</span></div><div class="rbar-row"><span class="rbar-label">4</span><div class="rbar-track"><div class="rbar-fill" style="width:9%"></div></div><span class="rbar-count">28</span></div><div class="rbar-row"><span class="rbar-label">3</span><div class="rbar-track"><div class="rbar-fill" style="width:2%"></div></div><span class="rbar-count">6</span></div><div class="rbar-row"><span class="rbar-label">2</span><div class="rbar-track"><div class="rbar-fill" style="width:1%"></div></div><span class="rbar-count">3</span></div><div class="rbar-row"><span class="rbar-label">1</span><div class="rbar-track"><div class="rbar-fill" style="width:.5%"></div></div><span class="rbar-count">1</span></div></div></div>
    <div class="review-cards">
        <?php $reviews = [
            ['Amara T.','May 2026','Truly no bleach needed — unbelievable!','🍷'],
            ['Sofia M.','April 2026','Lasts way longer than expected.','🍯'],
            ['Jade R.','April 2026','Even impressed me as a stylist.','🌫️'],
            ['Priya K.','March 2026','Did it in my bathroom, felt like a pro.','💇'],
            ['Leila N.','March 2026','Beautiful colour, slightly strong scent.','✨'],
            ['Cassie W.','February 2026','My go-to now — bought all three sizes.','🧴'],
        ]; foreach ($reviews as $r) : ?>
        <div class="review-card"><div class="rc-header"><div class="rc-avatar"><?php echo esc_html(substr($r[0],0,1)); ?></div><div><div class="rc-name"><?php echo esc_html($r[0]); ?></div><div class="rc-date"><?php echo esc_html($r[1]); ?></div><div class="rc-verified2">Verified Purchase</div></div></div><div class="rc-stars"><span>★★★★★</span></div><div class="rc-title"><?php echo esc_html($r[2]); ?></div><div class="rc-body">Luxury dark editorial presentation, rich tone payoff, and an easy at-home routine made this feel premium from start to finish.</div><div class="rc-photo"><?php echo esc_html($r[3]); ?></div></div>
        <?php endforeach; ?>
    </div>
</div>
<?php endwhile; get_footer(); ?>
