<?php
/**
 * Redtop Consultancy — functions.php
 * Theme setup, enqueue, Customizer, CPTs, shortcodes, AJAX handlers
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'REDTOP_VERSION', '1.0.0' );
define( 'REDTOP_DIR', get_template_directory() );
define( 'REDTOP_URI', get_template_directory_uri() );

/* ═══════════════════════════════════════════
   1. THEME SETUP
═══════════════════════════════════════════ */
function redtop_setup() {
    load_theme_textdomain( 'redtop', REDTOP_DIR . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', [
        'height'      => 80,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support( 'html5', ['search-form','comment-form','comment-list','gallery','caption','script','style'] );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'editor-styles' );

    // Navigation menus
    register_nav_menus([
        'primary' => __( 'Primary Navigation', 'redtop' ),
        'footer'  => __( 'Footer Navigation',  'redtop' ),
    ]);

    // Image sizes
    add_image_size( 'redtop-service', 600, 400, true );
    add_image_size( 'redtop-testimonial', 100, 100, true );
}
add_action( 'after_setup_theme', 'redtop_setup' );

/* ═══════════════════════════════════════════
   2. ENQUEUE STYLES & SCRIPTS
═══════════════════════════════════════════ */
function redtop_enqueue() {
    // Google Fonts
    wp_enqueue_style( 'redtop-fonts',
        'https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap',
        [], null
    );

    // Font Awesome
    wp_enqueue_style( 'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        [], '6.4.0'
    );

    // Main stylesheet (style.css contains CSS vars; theme-main.css has all rules)
    wp_enqueue_style( 'redtop-style', get_stylesheet_uri(), [], REDTOP_VERSION );
    wp_enqueue_style( 'redtop-main',  REDTOP_URI . '/assets/css/theme-main.css', ['redtop-style'], REDTOP_VERSION );

    // Main JS (defer)
    wp_enqueue_script( 'redtop-main', REDTOP_URI . '/assets/js/theme-main.js', [], REDTOP_VERSION, true );

    // Pass PHP vars to JS (customizer colours, ajax URL, nonce)
    wp_localize_script( 'redtop-main', 'redtopData', [
        'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
        'nonce'      => wp_create_nonce( 'redtop_nonce' ),
        'primaryColor' => get_theme_mod( 'redtop_primary_color', '#DC2626' ),
        'siteUrl'    => get_site_url(),
    ]);
}
add_action( 'wp_enqueue_scripts', 'redtop_enqueue' );

/* ═══════════════════════════════════════════
   3. WIDGET AREAS (Footer + Sidebar)
═══════════════════════════════════════════ */
function redtop_widgets_init() {
    register_sidebar([
        'name'          => __( 'Footer Column 1', 'redtop' ),
        'id'            => 'footer-1',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ]);
    register_sidebar([
        'name'          => __( 'Footer Column 2', 'redtop' ),
        'id'            => 'footer-2',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ]);
    register_sidebar([
        'name'          => __( 'Footer Column 3', 'redtop' ),
        'id'            => 'footer-3',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ]);
}
add_action( 'widgets_init', 'redtop_widgets_init' );

/* ═══════════════════════════════════════════
   4. CUSTOM POST TYPES
═══════════════════════════════════════════ */

// Services CPT
function redtop_register_cpts() {

    // ── Services ──
    register_post_type( 'redtop_service', [
        'labels' => [
            'name'          => __( 'Services',     'redtop' ),
            'singular_name' => __( 'Service',      'redtop' ),
            'add_new_item'  => __( 'Add New Service', 'redtop' ),
            'edit_item'     => __( 'Edit Service', 'redtop' ),
        ],
        'public'       => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-networking',
        'supports'     => ['title','editor','thumbnail','excerpt','custom-fields'],
        'show_in_rest' => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'services'],
    ]);

    // ── Testimonials ──
    register_post_type( 'redtop_testimonial', [
        'labels' => [
            'name'          => __( 'Testimonials',        'redtop' ),
            'singular_name' => __( 'Testimonial',         'redtop' ),
            'add_new_item'  => __( 'Add New Testimonial', 'redtop' ),
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-format-quote',
        'supports'     => ['title','editor','custom-fields'],
        'show_in_rest' => true,
    ]);

    // ── Industries ──
    register_post_type( 'redtop_industry', [
        'labels' => [
            'name'          => __( 'Industries',        'redtop' ),
            'singular_name' => __( 'Industry',          'redtop' ),
            'add_new_item'  => __( 'Add New Industry',  'redtop' ),
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-building',
        'supports'     => ['title','editor','custom-fields'],
        'show_in_rest' => true,
    ]);

    // ── Team Members ──
    register_post_type( 'redtop_team', [
        'labels' => [
            'name'          => __( 'Team Members',       'redtop' ),
            'singular_name' => __( 'Team Member',        'redtop' ),
            'add_new_item'  => __( 'Add Team Member',    'redtop' ),
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-groups',
        'supports'     => ['title','editor','thumbnail','custom-fields'],
        'show_in_rest' => true,
    ]);
}
add_action( 'init', 'redtop_register_cpts' );

/* ═══════════════════════════════════════════
   5. CUSTOMIZER — live preview controls
═══════════════════════════════════════════ */
function redtop_customizer( $wp_customize ) {

    // ── Panel: Redtop Theme Options ──
    $wp_customize->add_panel( 'redtop_panel', [
        'title'    => __( 'Redtop Theme Options', 'redtop' ),
        'priority' => 30,
    ]);

    /* ── Section: Branding & Colours ── */
    $wp_customize->add_section( 'redtop_colors', [
        'title' => __( 'Brand Colours', 'redtop' ),
        'panel' => 'redtop_panel',
    ]);

    $color_controls = [
        'redtop_primary_color' => [ '#DC2626', 'Primary / Accent Colour' ],
        'redtop_dark_color'    => [ '#0A0A0F', 'Dark Background Colour'  ],
    ];
    foreach ( $color_controls as $id => [$default, $label] ) {
        $wp_customize->add_setting( $id, [ 'default' => $default, 'sanitize_callback' => 'sanitize_hex_color', 'transport' => 'postMessage' ] );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, [
            'label'   => __( $label, 'redtop' ),
            'section' => 'redtop_colors',
        ]));
    }

    /* ── Section: Hero ── */
    $wp_customize->add_section( 'redtop_hero', [
        'title' => __( 'Hero Section', 'redtop' ),
        'panel' => 'redtop_panel',
    ]);

    $hero_controls = [
        'redtop_hero_badge'    => [ 'Global ICT & Business Solutions', 'Hero Badge Text' ],
        'redtop_hero_heading'  => [ 'Transforming Businesses with Intelligence & Technology', 'Hero Heading' ],
        'redtop_hero_subtext'  => [ 'From cloud infrastructure and cybersecurity to strategic operational services and digital transformation — we engineer outcomes that accelerate growth across every market, every timezone, everywhere.', 'Hero Subtext' ],
        'redtop_hero_btn1'     => [ 'Explore Services', 'Primary Button Text' ],
        'redtop_hero_btn2'     => [ 'Free Consultation', 'Secondary Button Text' ],
        'redtop_stat1_num'     => [ '15+', 'Stat 1 Number' ],
        'redtop_stat1_label'   => [ 'Expert Professionals', 'Stat 1 Label' ],
        'redtop_stat2_num'     => [ '50+', 'Stat 2 Number' ],
        'redtop_stat2_label'   => [ 'Global Clients', 'Stat 2 Label' ],
        'redtop_stat3_num'     => [ '1M+', 'Stat 3 Number' ],
        'redtop_stat3_label'   => [ 'Social Reach', 'Stat 3 Label' ],
    ];
    foreach ( $hero_controls as $id => [$default, $label] ) {
        $wp_customize->add_setting( $id, [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ] );
        $wp_customize->add_control( $id, [ 'label' => __( $label, 'redtop' ), 'section' => 'redtop_hero', 'type' => 'text' ] );
    }

    /* ── Section: About ── */
    $wp_customize->add_section( 'redtop_about', [
        'title' => __( 'About Section', 'redtop' ),
        'panel' => 'redtop_panel',
    ]);
    $about_controls = [
        'redtop_about_heading' => [ 'Where Technology Meets Vision', 'About Heading' ],
        'redtop_about_text1'   => [ 'Redtop Consultancy Ltd is a premier ICT and Business Solutions enterprise founded by passionate technology professionals.', 'About Paragraph 1' ],
        'redtop_about_vision'  => [ 'Be the solutions provider of choice globally.', 'Vision Statement' ],
        'redtop_about_mission' => [ 'Champion customer-centric ICT & Business Development solutions.', 'Mission Statement' ],
    ];
    foreach ( $about_controls as $id => [$default, $label] ) {
        $wp_customize->add_setting( $id, [ 'default' => $default, 'sanitize_callback' => 'sanitize_textarea_field' ] );
        $type = str_contains($label,'Paragraph') ? 'textarea' : 'text';
        $wp_customize->add_control( $id, [ 'label' => __( $label, 'redtop' ), 'section' => 'redtop_about', 'type' => $type ] );
    }

    /* ── Section: Contact ── */
    $wp_customize->add_section( 'redtop_contact', [
        'title' => __( 'Contact Details', 'redtop' ),
        'panel' => 'redtop_panel',
    ]);
    $contact_controls = [
        'redtop_address'  => [ 'P.O Box 4568-20100, Nakuru, Kenya',     'Address'       ],
        'redtop_phone'    => [ '+254 723 732 396',                       'Phone'         ],
        'redtop_email'    => [ 'info@redtopconsultancy.co.ke',           'Email'         ],
        'redtop_facebook' => [ '#',  'Facebook URL'  ],
        'redtop_twitter'  => [ '#',  'Twitter/X URL' ],
        'redtop_linkedin' => [ '#',  'LinkedIn URL'  ],
        'redtop_instagram'=> [ '#',  'Instagram URL' ],
    ];
    foreach ( $contact_controls as $id => [$default, $label] ) {
        $wp_customize->add_setting( $id, [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $id, [ 'label' => __( $label, 'redtop' ), 'section' => 'redtop_contact', 'type' => 'text' ] );
    }

    /* ── Section: Footer ── */
    $wp_customize->add_section( 'redtop_footer', [
        'title' => __( 'Footer', 'redtop' ),
        'panel' => 'redtop_panel',
    ]);
    $wp_customize->add_setting( 'redtop_footer_tagline', [ 'default' => 'Premier ICT and Business Solutions provider delivering innovation for growth worldwide.', 'sanitize_callback' => 'sanitize_textarea_field' ] );
    $wp_customize->add_control( 'redtop_footer_tagline', [ 'label' => __( 'Footer Tagline', 'redtop' ), 'section' => 'redtop_footer', 'type' => 'textarea' ] );
    $wp_customize->add_setting( 'redtop_copyright', [ 'default' => 'Redtop Consultancy Ltd. All Rights Reserved.', 'sanitize_callback' => 'sanitize_text_field' ] );
    $wp_customize->add_control( 'redtop_copyright', [ 'label' => __( 'Copyright Text', 'redtop' ), 'section' => 'redtop_footer', 'type' => 'text' ] );
}
add_action( 'customize_register', 'redtop_customizer' );

/* ═══════════════════════════════════════════
   6. DYNAMIC CSS — inject customizer values
═══════════════════════════════════════════ */
function redtop_dynamic_css() {
    $primary = get_theme_mod( 'redtop_primary_color', '#DC2626' );
    $dark    = get_theme_mod( 'redtop_dark_color',    '#0A0A0F' );

    // Convert hex to rgb for rgba() usage
    list($r,$g,$b) = sscanf( $primary, '#%02x%02x%02x' );

    echo "<style id='redtop-dynamic-css'>
    :root {
        --red: {$primary};
        --red-dark: " . redtop_darken_hex($primary, 15) . ";
        --red-light: " . redtop_lighten_hex($primary, 15) . ";
        --red-glow: rgba({$r},{$g},{$b},0.25);
        --dark: {$dark};
    }
    </style>\n";
}
add_action( 'wp_head', 'redtop_dynamic_css', 99 );

function redtop_darken_hex($hex, $percent) {
    list($r,$g,$b) = sscanf($hex,'#%02x%02x%02x');
    $r = max(0, intval($r * (1 - $percent/100)));
    $g = max(0, intval($g * (1 - $percent/100)));
    $b = max(0, intval($b * (1 - $percent/100)));
    return sprintf('#%02x%02x%02x', $r, $g, $b);
}
function redtop_lighten_hex($hex, $percent) {
    list($r,$g,$b) = sscanf($hex,'#%02x%02x%02x');
    $r = min(255, intval($r + (255-$r) * $percent/100));
    $g = min(255, intval($g + (255-$g) * $percent/100));
    $b = min(255, intval($b + (255-$b) * $percent/100));
    return sprintf('#%02x%02x%02x', $r, $g, $b);
}

/* ═══════════════════════════════════════════
   7. SHORTCODES
═══════════════════════════════════════════ */

// [redtop_services count="6"] — render services from CPT
function redtop_services_shortcode( $atts ) {
    $atts = shortcode_atts( ['count' => 6, 'columns' => 3], $atts );
    $query = new WP_Query([
        'post_type'      => 'redtop_service',
        'posts_per_page' => intval( $atts['count'] ),
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ]);
    ob_start();
    if ( $query->have_posts() ) :
        echo '<div class="services-grid">';
        while ( $query->have_posts() ) : $query->the_post();
            $icon = get_post_meta( get_the_ID(), '_redtop_icon', true ) ?: 'fas fa-cog';
            echo '<div class="service-card fade-in">';
            echo '<div class="service-icon"><i class="' . esc_attr($icon) . '"></i></div>';
            echo '<h3>' . get_the_title() . '</h3>';
            echo '<p>' . get_the_excerpt() . '</p>';
            echo '</div>';
        endwhile;
        echo '</div>';
        wp_reset_postdata();
    endif;
    return ob_get_clean();
}
add_shortcode( 'redtop_services', 'redtop_services_shortcode' );

// [redtop_testimonials count="3"]
function redtop_testimonials_shortcode( $atts ) {
    $atts = shortcode_atts( ['count' => 3], $atts );
    $query = new WP_Query([
        'post_type'      => 'redtop_testimonial',
        'posts_per_page' => intval( $atts['count'] ),
    ]);
    ob_start();
    if ( $query->have_posts() ) :
        echo '<div class="testimonials-grid">';
        while ( $query->have_posts() ) : $query->the_post();
            $author  = get_post_meta( get_the_ID(), '_redtop_author',  true );
            $role    = get_post_meta( get_the_ID(), '_redtop_role',    true );
            $company = get_post_meta( get_the_ID(), '_redtop_company', true );
            $rating  = get_post_meta( get_the_ID(), '_redtop_rating',  true ) ?: 5;
            $initials = strtoupper( substr($author, 0, 1) . (strpos($author,' ') ? substr($author, strpos($author,' ')+1, 1) : '') );
            echo '<div class="testimonial-card fade-in">';
            echo '<div class="stars">' . str_repeat('<i class="fas fa-star"></i>', intval($rating)) . '</div>';
            echo '<p class="testimonial-text">' . get_the_content() . '</p>';
            echo '<div class="testimonial-author">';
            echo '<div class="author-avatar">' . esc_html($initials) . '</div>';
            echo '<div class="author-info"><h4>' . esc_html($author) . '</h4><p>' . esc_html($role) . ', ' . esc_html($company) . '</p></div>';
            echo '</div></div>';
        endwhile;
        echo '</div>';
        wp_reset_postdata();
    endif;
    return ob_get_clean();
}
add_shortcode( 'redtop_testimonials', 'redtop_testimonials_shortcode' );

/* ═══════════════════════════════════════════
   8. AJAX — Contact Form Handler
═══════════════════════════════════════════ */
function redtop_handle_contact() {
    check_ajax_referer( 'redtop_nonce', 'nonce' );

    $name    = sanitize_text_field( $_POST['name']    ?? '' );
    $email   = sanitize_email(      $_POST['email']   ?? '' );
    $phone   = sanitize_text_field( $_POST['phone']   ?? '' );
    $service = sanitize_text_field( $_POST['service'] ?? '' );
    $message = sanitize_textarea_field( $_POST['message'] ?? '' );

    if ( ! $name || ! is_email($email) ) {
        wp_send_json_error( ['message' => 'Please fill in all required fields.'] );
    }

    $to      = get_theme_mod( 'redtop_email', 'info@redtopconsultancy.co.ke' );
    $subject = "New Enquiry from {$name} — {$service}";
    $body    = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nService: {$service}\n\n{$message}";
    $headers = [ "From: {$name} <{$email}>", 'Content-Type: text/plain; charset=UTF-8' ];

    $sent = wp_mail( $to, $subject, $body, $headers );
    if ( $sent ) {
        wp_send_json_success( ['message' => 'Message sent! We will contact you within 24 hours.'] );
    } else {
        wp_send_json_error( ['message' => 'Could not send message. Please email us directly.'] );
    }
}
add_action( 'wp_ajax_redtop_contact',        'redtop_handle_contact' );
add_action( 'wp_ajax_nopriv_redtop_contact', 'redtop_handle_contact' );

/* ═══════════════════════════════════════════
   9. AJAX — Checkout / PesaPal Payment Init
═══════════════════════════════════════════ */
function redtop_handle_checkout() {
    check_ajax_referer( 'redtop_nonce', 'nonce' );

    $name    = sanitize_text_field( $_POST['name']    ?? '' );
    $email   = sanitize_email(      $_POST['email']   ?? '' );
    $phone   = sanitize_text_field( $_POST['phone']   ?? '' );
    $amount  = floatval(            $_POST['amount']  ?? 0  );
    $product = sanitize_text_field( $_POST['product'] ?? '' );
    $company = sanitize_text_field( $_POST['company'] ?? '' );
    $notes   = sanitize_textarea_field( $_POST['notes'] ?? '' );

    if ( ! $name || ! is_email($email) || ! $phone || $amount <= 0 ) {
        wp_send_json_error( ['message' => 'Please complete all required fields.'] );
    }

    /*
     * ──────────────────────────────────────────────────────────
     * PESAPAL v3 INTEGRATION — replace the block below with live keys
     *
     * Step 1: Obtain access token
     *   POST https://pay.pesapal.com/v3/api/Auth/RequestToken
     *   Body: { "consumer_key": "YOUR_KEY", "consumer_secret": "YOUR_SECRET" }
     *   Returns: { "token": "...", "expiryDate": "..." }
     *
     * Step 2: Register IPN URL (one-time setup)
     *   POST https://pay.pesapal.com/v3/api/URLSetup/RegisterIPN
     *   Body: { "url": "YOUR_IPN_URL", "ipn_notification_type": "GET" }
     *
     * Step 3: Submit Order
     *   POST https://pay.pesapal.com/v3/api/Transactions/SubmitOrderRequest
     *   Headers: Authorization: Bearer {token}
     *   Body: {
     *     "id": "UNIQUE_ORDER_ID",
     *     "currency": "KES",
     *     "amount": AMOUNT,
     *     "description": "SERVICE_DESCRIPTION",
     *     "callback_url": "https://yoursite.com/payment-complete/",
     *     "notification_id": "IPN_ID_FROM_STEP_2",
     *     "billing_address": {
     *       "email_address": "CLIENT_EMAIL",
     *       "phone_number": "CLIENT_PHONE",
     *       "first_name": "FIRST",
     *       "last_name": "LAST"
     *     }
     *   }
     *   Returns: { "redirect_url": "https://pay.pesapal.com/iframe/..." }
     *
     * Step 4: Redirect client to redirect_url
     *
     * Sandbox: https://cybqa.pesapal.com/pesapalv3
     * Docs:    https://developer.pesapal.com/how-to-integrate/e-commerce/api-30-json/getting-started
     * ──────────────────────────────────────────────────────────
     */

    // DEMO MODE — log and notify team, return success
    // Replace this entire block with the PesaPal API calls above when ready
    $ref = 'RT-' . strtoupper( wp_generate_password(8, false) );

    // Notify team by email
    $to      = get_theme_mod( 'redtop_email', 'info@redtopconsultancy.co.ke' );
    $subject = "New Service Payment Request — {$product} [{$ref}]";
    $body    = "Reference: {$ref}\nService: {$product}\nAmount (KES): {$amount}\nClient: {$name}\nEmail: {$email}\nPhone: {$phone}\nCompany: {$company}\nNotes: {$notes}";
    wp_mail( $to, $subject, $body );

    wp_send_json_success([
        'message'   => 'Order received! We will contact you within 24 hours to confirm payment.',
        'reference' => $ref,
        // When PesaPal is live, return: 'redirect_url' => $pesapal_redirect_url
    ]);
}
add_action( 'wp_ajax_redtop_checkout',        'redtop_handle_checkout' );
add_action( 'wp_ajax_nopriv_redtop_checkout', 'redtop_handle_checkout' );

/* ═══════════════════════════════════════════
   10. ADMIN: Meta boxes for CPTs
═══════════════════════════════════════════ */
function redtop_add_meta_boxes() {
    add_meta_box( 'redtop_service_meta', 'Service Details', 'redtop_service_meta_cb', 'redtop_service', 'normal' );
    add_meta_box( 'redtop_testimonial_meta', 'Testimonial Details', 'redtop_testimonial_meta_cb', 'redtop_testimonial', 'normal' );
    add_meta_box( 'redtop_industry_meta', 'Industry Details', 'redtop_industry_meta_cb', 'redtop_industry', 'normal' );
}
add_action( 'add_meta_boxes', 'redtop_add_meta_boxes' );

function redtop_service_meta_cb( $post ) {
    $icon = get_post_meta( $post->ID, '_redtop_icon', true );
    echo '<p><label><strong>Font Awesome Icon Class</strong><br>';
    echo '<input type="text" name="_redtop_icon" value="' . esc_attr($icon) . '" style="width:100%;" placeholder="e.g. fas fa-cloud"></label></p>';
    echo '<p style="color:#666;font-size:12px;">Browse icons at <a href="https://fontawesome.com/icons" target="_blank">fontawesome.com/icons</a></p>';
}

function redtop_testimonial_meta_cb( $post ) {
    $author  = get_post_meta( $post->ID, '_redtop_author',  true );
    $role    = get_post_meta( $post->ID, '_redtop_role',    true );
    $company = get_post_meta( $post->ID, '_redtop_company', true );
    $rating  = get_post_meta( $post->ID, '_redtop_rating',  true ) ?: 5;
    echo '<p><label>Author Name<br><input type="text" name="_redtop_author" value="' . esc_attr($author) . '" style="width:100%;"></label></p>';
    echo '<p><label>Role / Title<br><input type="text" name="_redtop_role" value="' . esc_attr($role) . '" style="width:100%;"></label></p>';
    echo '<p><label>Company<br><input type="text" name="_redtop_company" value="' . esc_attr($company) . '" style="width:100%;"></label></p>';
    echo '<p><label>Rating (1-5)<br><input type="number" name="_redtop_rating" value="' . esc_attr($rating) . '" min="1" max="5" style="width:80px;"></label></p>';
}

function redtop_industry_meta_cb( $post ) {
    $icon = get_post_meta( $post->ID, '_redtop_icon', true );
    $desc = get_post_meta( $post->ID, '_redtop_short_desc', true );
    echo '<p><label>Font Awesome Icon<br><input type="text" name="_redtop_icon" value="' . esc_attr($icon) . '" style="width:100%;"></label></p>';
    echo '<p><label>Short Description<br><input type="text" name="_redtop_short_desc" value="' . esc_attr($desc) . '" style="width:100%;"></label></p>';
}

function redtop_save_meta( $post_id ) {
    if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) return;
    $fields = ['_redtop_icon','_redtop_author','_redtop_role','_redtop_company','_redtop_rating','_redtop_short_desc'];
    foreach ( $fields as $field ) {
        if ( isset($_POST[$field]) ) {
            update_post_meta( $post_id, $field, sanitize_text_field($_POST[$field]) );
        }
    }
}
add_action( 'save_post', 'redtop_save_meta' );

/* ═══════════════════════════════════════════
   11. HELPER FUNCTIONS used in templates
═══════════════════════════════════════════ */
function redtop_get_mod( $key, $default = '' ) {
    return esc_html( get_theme_mod( $key, $default ) );
}
function redtop_get_mod_url( $key, $default = '#' ) {
    return esc_url( get_theme_mod( $key, $default ) );
}
function redtop_custom_logo() {
    if ( has_custom_logo() ) {
        the_custom_logo();
    } else {
        echo '<div class="logo-fallback">';
        echo '<div class="logo-icon">RT</div>';
        echo '<div class="logo-text"><div class="main">RED<span>TOP</span></div><div class="sub">CONSULTANCY LTD</div></div>';
        echo '</div>';
    }
}
