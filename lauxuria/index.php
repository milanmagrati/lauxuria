<?php get_header(); ?>
<section class="section"><div class="content-wrap"><?php if (have_posts()) : while (have_posts()) : the_post(); ?><article><?php the_title('<h1 class="sec-title" style="text-align:left">','</h1>'); the_content(); ?></article><?php endwhile; endif; ?></div></section>
<?php get_footer(); ?>
