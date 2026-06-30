<!DOCTYPE html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <header>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" aria-label="القائمة الرئيسية">
      <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo home_url('/'); ?>">
          <i class="bi bi-hexagon-fill me-1"></i><?php bloginfo('name'); ?>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="فتح القائمة">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
          <?php
          wp_nav_menu([
            'theme_location' => 'primary',
            'menu_class'     => 'navbar-nav ms-auto mb-2 mb-lg-0',
            'container'      => false,
            'fallback_cb'    => 'folytheme_primary_fallback',
            'depth'          => 2,
          ]);
          ?>
        </div>
      </div>
    </nav>
  </header>

<?php
if (!function_exists('folytheme_primary_fallback')):
function folytheme_primary_fallback() {
  $pages = [
    home_url('/')     => 'الرئيسية',
    home_url('/about')  => 'من نحن',
    home_url('/services') => 'خدماتنا',
    home_url('/blog')   => 'المقالات',
    home_url('/contact') => 'تواصل معنا',
  ];
  echo '<ul class="navbar-nav ms-auto mb-2 mb-lg-0">';
  foreach ($pages as $url => $label) {
    $active = (trailingslashit($_SERVER['REQUEST_URI']) === trailingslashit(parse_url($url, PHP_URL_PATH))) ? 'active' : '';
    echo '<li class="nav-item"><a class="nav-link ' . $active . '" href="' . $url . '">' . $label . '</a></li>';
  }
  echo '</ul>';
}
endif;
?>
