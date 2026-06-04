<footer>
    <div class="footer-inner">
        <div class="fbrand">
            <div class="logo">LAUX<span>URIA</span></div>
            <p><?php echo esc_html(lauxuria_get_option('lx_footer_tagline')); ?></p>
            <div class="fbrand-email"><?php echo esc_html(lauxuria_get_option('lx_footer_email')); ?></div>
        </div>
        <div class="fcol">
            <h5>Shop</h5>
            <a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop')); ?>">All Shades</a>
            <a href="#">Blondes</a>
            <a href="#">Blues & Greens</a>
            <a href="#">Reds & Pinks</a>
            <a href="#">Hair Care</a>
        </div>
        <div class="fcol">
            <h5>Service</h5>
            <a href="#">About LAUXURIA</a>
            <a href="#">Shipping Info</a>
            <a href="#">FAQ</a>
            <a href="#">Return Policy</a>
            <a href="#">Contact Us</a>
        </div>
        <div class="fcol">
            <h5>Legal</h5>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
            <a href="#">Cookie Policy</a>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© <?php echo esc_html(date('Y')); ?> LAUXURIA. All rights reserved.</p>
        <div class="socials"><a href="#">T</a><a href="#">I</a></div>
    </div>
</footer>
<div class="overlay" id="cart-overlay"></div>
<aside class="cart-drawer" id="cart-drawer">
    <div class="cd-header"><h3 class="cd-title">Your Cart</h3><button class="cd-close" type="button" data-cart-close>×</button></div>
    <div class="cd-body" id="cd-body"><div class="cd-empty"><div class="cd-empty-icon">🛍️</div><p>Your cart is empty.<br>Discover your perfect shade.</p></div></div>
    <div class="cd-footer" id="cd-footer" style="display:none">
        <div class="cd-subtotal"><span>Subtotal</span><span id="cd-total">$0.00</span></div>
        <p class="cd-note">Taxes & shipping calculated at checkout</p>
        <a class="cd-checkout" href="<?php echo esc_url(function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : home_url('/checkout')); ?>">Proceed to Checkout</a>
        <button class="cd-continue" type="button" data-cart-close>Continue Shopping</button>
    </div>
</aside>
<div class="search-overlay" id="search-overlay">
    <div class="search-box">
        <input type="text" placeholder="Search shades" id="search-in">
        <button class="btn-gold" type="button" data-search-run>Search</button>
    </div>
</div>
<div class="toast" id="toast"></div>
<?php wp_footer(); ?>
</body>
</html>
