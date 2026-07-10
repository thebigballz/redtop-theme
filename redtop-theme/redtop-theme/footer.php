<?php
$address   = redtop_get_mod('redtop_address',  'P.O Box 4568-20100, Nakuru, Kenya');
$email     = redtop_get_mod('redtop_email',    'info@redtopconsultancy.co.ke');
$phone     = redtop_get_mod('redtop_phone',    '+254 723 732 396');
$tagline   = redtop_get_mod('redtop_footer_tagline', 'Premier ICT and Business Solutions provider delivering innovation for growth worldwide.');
$copyright = redtop_get_mod('redtop_copyright', 'Redtop Consultancy Ltd. All Rights Reserved.');
$fb  = redtop_get_mod_url('redtop_facebook',  '#');
$tw  = redtop_get_mod_url('redtop_twitter',   '#');
$li  = redtop_get_mod_url('redtop_linkedin',  '#');
$ig  = redtop_get_mod_url('redtop_instagram', '#');
?>

<footer role="contentinfo">
  <div class="container">
    <div class="footer-grid">

      <!-- Brand Column -->
      <div class="footer-brand">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo footer-logo">
          <?php redtop_custom_logo(); ?>
        </a>
        <p><?php echo esc_html($tagline); ?></p>
        <div class="footer-social">
          <a href="<?php echo $fb; ?>" aria-label="Facebook"  target="_blank" rel="noopener"><i class="fab fa-facebook-f"  aria-hidden="true"></i></a>
          <a href="<?php echo $tw; ?>" aria-label="Twitter/X" target="_blank" rel="noopener"><i class="fab fa-x-twitter"   aria-hidden="true"></i></a>
          <a href="<?php echo $li; ?>" aria-label="LinkedIn"  target="_blank" rel="noopener"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
          <a href="<?php echo $ig; ?>" aria-label="Instagram" target="_blank" rel="noopener"><i class="fab fa-instagram"   aria-hidden="true"></i></a>
        </div>
      </div>

      <!-- Services Column -->
      <div class="footer-col">
        <h4><?php esc_html_e('Services','redtop'); ?></h4>
        <?php if ( is_active_sidebar('footer-1') ) : ?>
          <?php dynamic_sidebar('footer-1'); ?>
        <?php else : ?>
        <ul class="footer-links">
          <li><a href="#services">Cloud Solutions</a></li>
          <li><a href="#services">Cybersecurity</a></li>
          <li><a href="#operations">Operations Support</a></li>
          <li><a href="#services">Web Development</a></li>
          <li><a href="#shop">Buy Services</a></li>
        </ul>
        <?php endif; ?>
      </div>

      <!-- Company Column -->
      <div class="footer-col">
        <h4><?php esc_html_e('Company','redtop'); ?></h4>
        <?php if ( is_active_sidebar('footer-2') ) : ?>
          <?php dynamic_sidebar('footer-2'); ?>
        <?php else : ?>
        <ul class="footer-links">
          <li><a href="#about">About Us</a></li>
          <li><a href="#industries">Industries</a></li>
          <li><a href="#process">How It Works</a></li>
          <li><a href="#contact">Contact</a></li>
          <li><a href="<?php echo esc_url(home_url('/careers')); ?>">Careers</a></li>
        </ul>
        <?php endif; ?>
      </div>

      <!-- Legal Column -->
      <div class="footer-col">
        <h4><?php esc_html_e('Legal','redtop'); ?></h4>
        <?php if ( is_active_sidebar('footer-3') ) : ?>
          <?php dynamic_sidebar('footer-3'); ?>
        <?php else : ?>
        <ul class="footer-links">
          <li><a href="#" class="policy-link" data-policy="privacy">Privacy Policy</a></li>
          <li><a href="#" class="policy-link" data-policy="terms">Terms of Service</a></li>
          <li><a href="#" class="policy-link" data-policy="refund">Refund Policy</a></li>
          <li><a href="#" class="policy-link" data-policy="delivery">Delivery Policy</a></li>
          <li><a href="#contact">Contact Support</a></li>
        </ul>
        <?php endif; ?>
      </div>

    </div><!-- .footer-grid -->

    <div class="footer-bottom">
      <p>&copy; <?php echo date('Y'); ?> <?php echo esc_html($copyright); ?></p>
      <p>
        <a href="#" class="policy-link" data-policy="privacy">Privacy</a> &middot;
        <a href="#" class="policy-link" data-policy="terms">Terms</a> &middot;
        <a href="#" class="policy-link" data-policy="refund">Refund Policy</a>
      </p>
    </div>
  </div>
</footer>

<?php get_template_part('template-parts/modal', 'checkout'); ?>
<?php get_template_part('template-parts/modal', 'policy'); ?>

<?php wp_footer(); ?>
</body>
</html>
