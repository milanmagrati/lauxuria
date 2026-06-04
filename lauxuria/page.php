<?php get_header(); ?>
<section class="section"><div class="content-wrap"><?php while (have_posts()) : the_post(); the_title('<h1 class="sec-title" style="text-align:left">','</h1>'); the_content(); endwhile; ?></div></section>
<?php get_footer(); ?>
