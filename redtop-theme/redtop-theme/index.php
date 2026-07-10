<?php
/**
 * Redtop — Front Page / Home Template
 * This file renders the full one-page site. Each section
 * is a separate template part for easy editing.
 */
get_header();
?>

<?php get_template_part('template-parts/section', 'hero');        ?>
<?php get_template_part('template-parts/section', 'trust');       ?>
<?php get_template_part('template-parts/section', 'about');       ?>
<?php get_template_part('template-parts/section', 'metrics');     ?>
<?php get_template_part('template-parts/section', 'services');    ?>
<?php get_template_part('template-parts/section', 'operations');  ?>
<?php get_template_part('template-parts/section', 'shop');        ?>
<?php get_template_part('template-parts/section', 'why-us');      ?>
<?php get_template_part('template-parts/section', 'process');     ?>
<?php get_template_part('template-parts/section', 'industries');  ?>
<?php get_template_part('template-parts/section', 'testimonials');?>
<?php get_template_part('template-parts/section', 'cta');         ?>
<?php get_template_part('template-parts/section', 'contact');     ?>

<?php get_footer(); ?>
