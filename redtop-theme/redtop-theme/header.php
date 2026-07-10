<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ══ HEADER ══ -->
<header id="header" role="banner">
  <div class="container">
    <nav role="navigation" aria-label="<?php esc_attr_e('Primary Navigation','redtop'); ?>">

      <a href="<?php echo esc_url(home_url('/')); ?>" class="logo" aria-label="<?php bloginfo('name'); ?> Home">
        <?php redtop_custom_logo(); ?>
      </a>

      <div class="nav-links" id="navLinks">
        <?php
        wp_nav_menu([
          'theme_location' => 'primary',
          'container'      => false,
          'items_wrap'     => '%3$s',
          'fallback_cb'    => 'redtop_fallback_menu',
          'walker'         => new Redtop_Walker_Nav_Menu(),
        ]);
        ?>
        <a href="#contact" class="btn btn-primary" style="padding:10px 22px;border-radius:50px;">
          <?php esc_html_e('Get Started','redtop'); ?>
        </a>
      </div>

      <button class="mobile-toggle" id="mobileToggle" aria-label="<?php esc_attr_e('Toggle Menu','redtop'); ?>" aria-expanded="false">
        <i class="fas fa-bars" aria-hidden="true"></i>
      </button>

    </nav>
  </div>
</header>

<?php
// Fallback menu if no menu assigned
function redtop_fallback_menu() {
    echo '<a href="#about">About</a>';
    echo '<a href="#services">Services</a>';
    echo '<a href="#operations">Operations</a>';
    echo '<a href="#shop">Buy Services</a>';
    echo '<a href="#industries">Industries</a>';
    echo '<a href="#contact">Contact</a>';
}

// Custom walker for flat nav items
class Redtop_Walker_Nav_Menu extends Walker_Nav_Menu {
    function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $url     = $item->url ?? '#';
        $title   = $item->title ?? '';
        $classes = implode(' ', $item->classes ?? []);
        $output .= '<a href="' . esc_url($url) . '" class="' . esc_attr($classes) . '">' . esc_html($title) . '</a>';
    }
    function end_el( &$output, $item, $depth = 0, $args = null ) {}
    function start_lvl( &$output, $depth = 0, $args = null ) {}
    function end_lvl( &$output, $depth = 0, $args = null ) {}
}