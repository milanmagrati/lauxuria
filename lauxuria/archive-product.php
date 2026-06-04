<?php get_header(); ?>
<section class="section">
    <span class="sec-label">Collection</span>
    <h1 class="sec-title"><?php woocommerce_page_title(); ?></h1>
    <p class="sec-sub">Luxury semi-permanent shades, add-to-cart merchandising, and premium catalog presentation.</p>
    <div class="pgrid">
        <?php if (woocommerce_product_loop()) : while (have_posts()) : the_post(); wc_get_template_part('content', 'product'); endwhile; endif; ?>
    </div>
</section>
<?php get_footer(); ?>
