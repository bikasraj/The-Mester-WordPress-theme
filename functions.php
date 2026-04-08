<?php
/**
 * The Mester Build Fab — functions.php
 */

if (!defined('ABSPATH')) exit;

define('MESTER_VERSION', '1.0.0');
define('MESTER_DIR', get_template_directory());
define('MESTER_URI', get_template_directory_uri());

// =============================================
// THEME SETUP
// =============================================
function mester_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption','style','script']);
    add_theme_support('custom-logo', [
        'height'      => 90,
        'width'       => 90,
        'flex-width'  => true,
        'flex-height' => true,
    ]);
    add_theme_support('customize-selective-refresh-widgets');

    register_nav_menus([
        'primary' => __('Primary Menu', 'mester'),
        'footer'  => __('Footer Menu', 'mester'),
    ]);

    add_image_size('portfolio-thumb', 600, 450, true);
    add_image_size('team-photo', 500, 500, true);
    add_image_size('service-card', 600, 300, true);
    add_image_size('hero-bg', 1920, 1080, true);
}
add_action('after_setup_theme', 'mester_setup');

// =============================================
// ENQUEUE SCRIPTS & STYLES
// =============================================
function mester_scripts() {
    wp_enqueue_style('mester-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap', [], null);
    wp_enqueue_style('mester-style', get_stylesheet_uri(), ['mester-fonts'], MESTER_VERSION);
    wp_enqueue_script('mester-main', MESTER_URI . '/assets/js/main.js', [], MESTER_VERSION, true);
    wp_localize_script('mester-main', 'mesterData', [
        'ajaxurl'  => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('mester_nonce'),
        'themeUri' => MESTER_URI,
    ]);
}
add_action('wp_enqueue_scripts', 'mester_scripts');

// =============================================
// CUSTOM POST TYPES
// =============================================
function mester_register_post_types() {

    // Portfolio
    register_post_type('portfolio', [
        'labels' => [
            'name'               => 'Portfolio',
            'singular_name'      => 'Project',
            'add_new'            => 'Add New Project',
            'add_new_item'       => 'Add New Project',
            'edit_item'          => 'Edit Project',
            'new_item'           => 'New Project',
            'view_item'          => 'View Project',
            'search_items'       => 'Search Projects',
            'not_found'          => 'No projects found',
            'not_found_in_trash' => 'No projects found in Trash',
        ],
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-images-alt2',
        'menu_position'=> 5,
        'supports'     => ['title', 'thumbnail', 'editor', 'custom-fields'],
        'rewrite'      => ['slug' => 'portfolio'],
        'show_in_rest' => true,
    ]);

    // Testimonials
    register_post_type('testimonial', [
        'labels' => [
            'name'          => 'Testimonials',
            'singular_name' => 'Testimonial',
            'add_new_item'  => 'Add Testimonial',
        ],
        'public'       => true,
        'has_archive'  => false,
        'menu_icon'    => 'dashicons-format-quote',
        'menu_position'=> 6,
        'supports'     => ['title', 'editor', 'thumbnail', 'custom-fields'],
        'show_in_rest' => true,
    ]);

    // Services
    register_post_type('service', [
        'labels' => [
            'name'          => 'Services',
            'singular_name' => 'Service',
            'add_new_item'  => 'Add Service',
        ],
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-hammer',
        'menu_position'=> 7,
        'supports'     => ['title', 'editor', 'thumbnail', 'custom-fields', 'excerpt'],
        'rewrite'      => ['slug' => 'services-detail'],
        'show_in_rest' => true,
    ]);
}
add_action('init', 'mester_register_post_types');

// =============================================
// TAXONOMIES
// =============================================
function mester_register_taxonomies() {
    register_taxonomy('portfolio_category', 'portfolio', [
        'labels' => [
            'name'          => 'Project Categories',
            'singular_name' => 'Category',
        ],
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => ['slug' => 'project-category'],
    ]);
}
add_action('init', 'mester_register_taxonomies');

// =============================================
// CUSTOMIZER
// =============================================
function mester_customize_register($wp_customize) {

    // Company Info
    $wp_customize->add_section('mester_company', [
        'title'    => __('Company Information', 'mester'),
        'priority' => 30,
    ]);

    $company_fields = [
        'mester_phone'    => ['Phone Number', '+1 (437) 955-7770'],
        'mester_email'    => ['Email Address', 'info@themester.ca'],
        'mester_address'  => ['Address', 'Ontario, Canada'],
        'mester_website'  => ['Website URL', 'www.themester.ca'],
        'mester_facebook' => ['Facebook URL', '#'],
        'mester_instagram'=> ['Instagram URL', '#'],
        'mester_linkedin' => ['LinkedIn URL', '#'],
    ];

    foreach ($company_fields as $key => [$label, $default]) {
        $wp_customize->add_setting($key, ['default' => $default, 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control($key, ['label' => $label, 'section' => 'mester_company', 'type' => 'text']);
    }

    // Hero Section
    $wp_customize->add_section('mester_hero', [
        'title'    => __('Homepage Hero', 'mester'),
        'priority' => 31,
    ]);
    $hero_fields = [
        'mester_hero_eyebrow' => ["Hero Eyebrow Text", "Fabricators and Suppliers"],
        'mester_hero_title1'  => ["Hero Title Line 1", "Aluminium, ACP and Glass"],
        'mester_hero_title2'  => ["Hero Title Line 2 (italic/gold)", "Fabrication and Supply."],
        'mester_hero_desc'    => ["Hero Description", "From Raw Material to Finished Product — We Provide It All."],
        'mester_hero_btn1'    => ["Button 1 Text", "Get a Quote"],
        'mester_hero_btn2'    => ["Button 2 Text", "View Our Products"],
        'mester_stat1_num'    => ["Stat 1 Number", "500+"],
        'mester_stat1_label'  => ["Stat 1 Label", "Projects Completed"],
        'mester_stat2_num'    => ["Stat 2 Number", "15+"],
        'mester_stat2_label'  => ["Stat 2 Label", "Years Experience"],
        'mester_stat3_num'    => ["Stat 3 Number", "100%"],
        'mester_stat3_label'  => ["Stat 3 Label", "Code Compliant"],
    ];
    foreach ($hero_fields as $key => [$label, $default]) {
        $wp_customize->add_setting($key, ['default' => $default, 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control($key, ['label' => $label, 'section' => 'mester_hero', 'type' => 'text']);
    }
    $wp_customize->add_setting('mester_hero_bg', ['sanitize_callback' => 'absint']);
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'mester_hero_bg', [
        'label'     => 'Hero Background Image',
        'section'   => 'mester_hero',
        'mime_type' => 'image',
    ]));

    // Why Section
    $wp_customize->add_section('mester_why', [
        'title'    => __('Why Choose Section', 'mester'),
        'priority' => 32,
    ]);
    $why_fields = [
        'mester_why_badge_num'   => ["Badge Number", "30+"],
        'mester_why_badge_label' => ["Badge Label", "Year Lifespan"],
        'mester_why_title1'      => ["Title Part 1", "Built to Last."],
        'mester_why_title2'      => ["Title Part 2 (italic)", " Built to Impress."],
        'mester_why_desc'        => ["Description", "Every structure we fabricate is engineered for the Canadian climate and designed to exceed your expectations — without ever needing a coat of paint."],
    ];
    foreach ($why_fields as $key => [$label, $default]) {
        $wp_customize->add_setting($key, ['default' => $default, 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control($key, ['label' => $label, 'section' => 'mester_why', 'type' => 'text']);
    }
    $wp_customize->add_setting('mester_why_image', ['sanitize_callback' => 'absint']);
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'mester_why_image', [
        'label'     => 'Why Section Image',
        'section'   => 'mester_why',
        'mime_type' => 'image',
    ]));

    // CTA Section
    $wp_customize->add_section('mester_cta', [
        'title' => __('CTA Section', 'mester'),
        'priority' => 33,
    ]);
    $wp_customize->add_setting('mester_cta_title', ['default' => 'Ready to start your project?', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('mester_cta_title', ['label' => 'CTA Title', 'section' => 'mester_cta', 'type' => 'text']);
    $wp_customize->add_setting('mester_cta_sub', ['default' => 'Request a free measurement and consultation today.', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('mester_cta_sub', ['label' => 'CTA Subtitle', 'section' => 'mester_cta', 'type' => 'text']);
    $wp_customize->add_setting('mester_cta_btn', ['default' => 'Request a Free Quote', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('mester_cta_btn', ['label' => 'CTA Button Text', 'section' => 'mester_cta', 'type' => 'text']);
}
add_action('customize_register', 'mester_customize_register');

// =============================================
// HELPER FUNCTIONS
// =============================================
function mester_get_option($key, $default = '') {
    return get_theme_mod($key, $default);
}

function mester_logo() {
    if (has_custom_logo()) {
        return get_custom_logo();
    }
    $logo_url = MESTER_URI . '/assets/images/logo.png';
    return '<img src="' . esc_url($logo_url) . '" alt="The Mester Build Fab" style="width:90px;height:87px;">';
}

function mester_social_icons() {
    $facebook  = mester_get_option('mester_facebook', '#');
    $instagram = mester_get_option('mester_instagram', '#');
    $linkedin  = mester_get_option('mester_linkedin', '#');
    return '
    <div class="social-links">
        <a href="' . esc_url($facebook) . '" class="social-link" aria-label="Facebook" target="_blank" rel="noopener">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
        </a>
        <a href="' . esc_url($instagram) . '" class="social-link" aria-label="Instagram" target="_blank" rel="noopener">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
        </a>
        <a href="' . esc_url($linkedin) . '" class="social-link" aria-label="LinkedIn" target="_blank" rel="noopener">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
        </a>
    </div>';
}

function mester_star_rating() {
    $star_svg = '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>';
    return '<div class="testimonial-stars">' . str_repeat($star_svg, 5) . '</div>';
}

// =============================================
// CONTACT FORM AJAX
// =============================================
function mester_handle_contact() {
    check_ajax_referer('mester_nonce', 'nonce');
    $name    = sanitize_text_field($_POST['name'] ?? '');
    $email   = sanitize_email($_POST['email'] ?? '');
    $service = sanitize_text_field($_POST['service'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');
    $to      = mester_get_option('mester_email', get_option('admin_email'));
    $subject = 'New Quote Request from ' . $name;
    $body    = "Name: $name\nEmail: $email\nService: $service\n\nMessage:\n$message";
    $headers = ['Content-Type: text/plain; charset=UTF-8', 'From: ' . $name . ' <' . $email . '>'];
    $sent = wp_mail($to, $subject, $body, $headers);
    wp_send_json(['success' => $sent]);
}
add_action('wp_ajax_mester_contact', 'mester_handle_contact');
add_action('wp_ajax_nopriv_mester_contact', 'mester_handle_contact');

// =============================================
// SETUP WIZARD
// =============================================
require_once MESTER_DIR . '/inc/setup-wizard.php';

// Flush rewrite rules on activation
function mester_rewrite_flush() {
    mester_register_post_types();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'mester_rewrite_flush');
