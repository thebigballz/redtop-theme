<?php get_header(); ?>
<main style="min-height:80vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:40px;">
  <div>
    <h1 style="font-family:'Syne',sans-serif;font-size:6rem;color:#DC2626;margin-bottom:0;">404</h1>
    <h2 style="font-family:'Syne',sans-serif;font-size:1.8rem;margin-bottom:16px;">Page Not Found</h2>
    <p style="color:#6A6A8A;margin-bottom:28px;">The page you're looking for doesn't exist or has been moved.</p>
    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary"><i class="fas fa-home"></i> Back to Home</a>
  </div>
</main>
<?php get_footer(); ?>
