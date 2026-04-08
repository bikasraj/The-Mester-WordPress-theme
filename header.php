<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
  <nav id="site-nav">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="logo" aria-label="<?php bloginfo('name'); ?>">
      <?php echo mester_logo(); ?>
    </a>
    <ul class="nav-links" id="nav-links">
      <?php
      wp_nav_menu([
        'theme_location' => 'primary',
        'container'      => false,
        'items_wrap'     => '%3$s',
        'depth'          => 1,
        'fallback_cb'    => 'mester_fallback_menu',
      ]);
      ?>
    </ul>
    <button class="hamburger" id="hamburger" aria-label="Toggle Menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </nav>
</header>

<?php
function mester_fallback_menu() {
    $contact_page = get_page_by_path('contact');
    $contact_url  = $contact_page ? get_permalink($contact_page->ID) : home_url('/contact/');
    $portfolio_page = get_page_by_path('portfolio');
    $portfolio_url  = $portfolio_page ? get_permalink($portfolio_page->ID) : home_url('/portfolio/');
    echo '
    <li><a href="' . esc_url(home_url('/')) . '">Home</a></li>
    <li><a href="' . esc_url(home_url('/services/')) . '">Services</a></li>
    <li><a href="' . esc_url($portfolio_url) . '">Portfolio</a></li>
    <li><a href="' . esc_url(home_url('/about/')) . '">About Us</a></li>
    <li><a href="' . esc_url($contact_url) . '" class="nav-cta">Get a Quote</a></li>';
}
?>
