<?php if (!defined('ABSPATH')) exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<!-- Login Modal -->
<div id="login-overlay" class="login-overlay"></div>
<div id="login-modal" class="login-modal">
    <div class="login-header">
        <h2>Welcome to LAUXURIA</h2>
        <button type="button" class="login-close" data-login-close>×</button>
    </div>
    <form id="login-form" class="login-form">
        <div class="login-group">
            <label for="login-email">Email Address</label>
            <input type="email" id="login-email" name="email" placeholder="your@email.com" required>
        </div>
        <div class="login-group">
            <label for="login-password">Password</label>
            <input type="password" id="login-password" name="password" placeholder="••••••••" required>
            <a href="#" class="login-forgot">Forgot password?</a>
        </div>
        <div class="login-remember">
            <input type="checkbox" id="login-remember" name="remember">
            <label for="login-remember">Keep me logged in</label>
        </div>
        <button type="submit" class="login-btn">Sign In</button>
        <div class="login-divider">or</div>
        <button type="button" class="login-social" id="login-google">
            <span>Login with Google</span>
        </button>
        <button type="button" class="login-social" id="login-facebook">
            <span>Login with Facebook</span>
        </button>
        <p class="login-signup">Don't have an account? <a href="#" class="login-signup-link">Create one</a></p>
    </form>
</div>
<div class="ann">
    <span><b><?php echo esc_html(lauxuria_get_option('lx_announcement')); ?></b></span>
    <span><?php echo esc_html(lauxuria_get_option('lx_announcement_2')); ?></span>
    <span><?php echo esc_html(lauxuria_get_option('lx_announcement_3')); ?></span>
</div>
<header>
    <div class="hdr">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">LAUX<span>URIA</span></a>
        <nav>
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop')); ?>">Shop Colors</a>
            <a href="#tracking">Order Tracking</a>
            <a href="#contact">Contact</a>
        </nav>
        <div class="hdr-right">
            <button class="hdr-icon" type="button" data-search-open>Search</button>
            <button class="hdr-icon" type="button" data-login-open>Login</button>
            <button class="cart-trigger" type="button" data-cart-open>Cart <span class="cbadge" id="cart-count"><?php echo esc_html(lauxuria_cart_count()); ?></span></button>
        </div>
    </div>
</header>
