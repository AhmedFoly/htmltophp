<?php
// Theme setup
function folytheme_setup() {
    load_theme_textdomain('folytheme', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
    register_nav_menus(['primary' => __('القائمة الرئيسية', 'folytheme')]);
}
add_action('after_setup_theme', 'folytheme_setup');

// Enqueue scripts & styles
function folytheme_scripts() {
    wp_enqueue_style('bootstrap-rtl', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css');
    wp_enqueue_style('bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css');
    wp_enqueue_style('owl-carousel', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css');
    wp_enqueue_style('owl-theme', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css');
    wp_enqueue_style('folytheme-style', get_template_directory_uri() . '/assets/css/style.css');

    wp_enqueue_script('jquery');
    wp_enqueue_script('owl-carousel-js', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js', ['jquery'], null, true);
    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', [], null, true);
    wp_enqueue_script('folytheme-script', get_template_directory_uri() . '/assets/js/script.js', ['jquery'], null, true);
}
add_action('wp_enqueue_scripts', 'folytheme_scripts');

// Site info from Customizer
function folytheme_customize_register($wp_customize) {
    $wp_customize->add_section('folytheme_info', [
        'title' => __('معلومات الموقع', 'folytheme'),
        'priority' => 30
    ]);
    $fields = [
        'site_email' => 'البريد الإلكتروني',
        'site_phone' => 'رقم الهاتف',
        'site_address' => 'العنوان'
    ];
    foreach ($fields as $key => $label) {
        $wp_customize->add_setting($key, ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control($key, ['label' => $label, 'section' => 'folytheme_info']);
    }
}
add_action('customize_register', 'folytheme_customize_register');

// Add nav-link class to menu <a> tags for Bootstrap styling
function folytheme_nav_menu_link_attributes($atts, $item, $args) {
    if ($args->theme_location === 'primary') {
        $atts['class'] = 'nav-link';
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'folytheme_nav_menu_link_attributes', 10, 3);
