<?php if (!defined('ABSPATH')) exit; global $product; if (empty($product) || !$product->is_visible()) return; $meta = lauxuria_product_card_meta($product); ?>
<article class="pcard">
    <?php if ($meta['hot']) : ?><div class="pbadge hot">Low Stock</div><?php else: ?><div class="pbadge">Sale</div><?php endif; ?>
    <a href="<?php the_permalink(); ?>" class="pthumb"><?php echo $product->get_image('medium'); ?><div class="pthumb-overlay"></div></a>
    <div class="pinfo">
        <div class="pname"><?php the_title(); ?></div>
        <div class="ppricing"><span class="pfrom">From</span><span class="psale"><?php echo wp_kses_post($product->get_price_html()); ?></span></div>
        <?php if ($meta['stock'] <= 6) : ?><div class="pstock">Only <?php echo esc_html($meta['stock']); ?> left</div><?php endif; ?>
        <a class="padd" href="<?php the_permalink(); ?>">Add to Cart</a>
    </div>
</article>
