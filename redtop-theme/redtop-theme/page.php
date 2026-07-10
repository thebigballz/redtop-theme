<?php get_header(); ?>
<main id="main" class="site-main" style="padding:120px 0 80px;">
  <div class="container" style="max-width:860px;">
    <?php while(have_posts()):the_post(); ?>
    <article <?php post_class(); ?>>
      <h1 style="font-family:'Syne',sans-serif;font-size:2.2rem;margin-bottom:24px;"><?php the_title(); ?></h1>
      <div class="entry-content" style="font-size:1.05rem;line-height:1.9;color:#3A3A5E;"><?php the_content(); ?></div>
    </article>
    <?php endwhile; ?>
  </div>
</main>
<?php get_footer(); ?>
