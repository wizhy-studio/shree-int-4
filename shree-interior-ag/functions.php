<?php
/**
 * Shree Interior AG Theme Functions
 *
 * @package Shree_Interior_AG
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Theme Setup
 */
function shree_theme_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title.
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support( 'post-thumbnails' );

    // Switch default core markup to output valid HTML5.
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Register primary & mobile navigation menus.
    register_nav_menus( array(
        'primary' => __( 'Primary Navigation', 'shree-interior-ag' ),
        'mobile'  => __( 'Mobile Navigation', 'shree-interior-ag' ),
    ) );
}
add_action( 'after_setup_theme', 'shree_theme_setup' );

/**
 * Enqueue Styles and Scripts
 */
function shree_enqueue_assets() {
    $theme_version = '1.0.4';

    // Google Fonts
    wp_enqueue_style(
        'shree-google-fonts',
        'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display:ital@0;1&display=swap',
        array(),
        null
    );

    // Main Theme Stylesheet (Minified)
    wp_enqueue_style(
        'shree-style-main',
        get_theme_file_uri( '/css/style.min.css' ),
        array(),
        $theme_version
    );

    // Root Theme CSS for WP declaration
    wp_enqueue_style(
        'shree-style',
        get_stylesheet_uri(),
        array( 'shree-style-main' ),
        $theme_version
    );

    // Main JavaScript
    wp_enqueue_script(
        'shree-main-js',
        get_theme_file_uri( '/js/main.min.js' ),
        array(),
        $theme_version,
        true // in footer
    );

    // Form Submission JS
    wp_enqueue_script(
        'shree-form-handler',
        get_theme_file_uri( '/js/form-handler.js' ),
        array( 'shree-main-js' ),
        $theme_version,
        true
    );

    // Pass data to JS
    wp_localize_script( 'shree-main-js', 'shreeData', array(
        'themeUri' => get_template_directory_uri(),
        'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'shree_enquiry_nonce' ),
        'siteUrl'  => home_url(),
    ) );
}
add_action( 'wp_enqueue_scripts', 'shree_enqueue_assets' );

/**
 * Add Preconnect & LCP Image Preload in <head>
 */
function shree_resource_hints() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    echo '<link rel="preload" as="image" href="' . esc_url( get_theme_file_uri( '/assets/images/hero/Modular_Kitchen_Desktop_view.webp' ) ) . '" type="image/webp" fetchpriority="high">' . "\n";
    echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( get_theme_file_uri( '/assets/images/logo.svg' ) ) . '">' . "\n";
}
add_action( 'wp_head', 'shree_resource_hints', 1 );

/**
 * AJAX Handler for Enquiry Form Submissions (Supabase + WP fallback)
 */
function shree_handle_enquiry() {
    check_ajax_referer( 'shree_enquiry_nonce', 'nonce' );

    $name     = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
    $phone    = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
    $email    = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    $interest = isset( $_POST['interest'] ) ? sanitize_text_field( wp_unslash( $_POST['interest'] ) ) : '';
    $city     = isset( $_POST['city'] ) ? sanitize_text_field( wp_unslash( $_POST['city'] ) ) : '';
    $message  = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

    if ( empty( $name ) || empty( $phone ) ) {
        wp_send_json_error( array( 'message' => 'Please provide your name and phone number.' ) );
    }

    $supabase_success = false;

    // Send to Supabase REST API if configured
    if ( defined( 'SUPABASE_URL' ) && defined( 'SUPABASE_KEY' ) && ! empty( SUPABASE_URL ) && ! empty( SUPABASE_KEY ) ) {
        $endpoint = rtrim( SUPABASE_URL, '/' ) . '/rest/v1/enquiries';
        $payload  = array(
            'name'       => $name,
            'phone'      => $phone,
            'email'      => $email,
            'service'    => $interest,
            'city'       => $city,
            'message'    => $message,
            'source'     => 'website_modal',
            'created_at' => current_time( 'mysql' ),
        );

        $response = wp_remote_post( $endpoint, array(
            'headers' => array(
                'apikey'        => SUPABASE_KEY,
                'Authorization' => 'Bearer ' . SUPABASE_KEY,
                'Content-Type'  => 'application/json',
                'Prefer'        => 'return=minimal',
            ),
            'body'    => wp_json_encode( $payload ),
            'timeout' => 15,
        ) );

        if ( ! is_wp_error( $response ) && wp_remote_retrieve_response_code( $response ) < 300 ) {
            $supabase_success = true;
        }
    }

    wp_send_json_success( array(
        'message'  => 'Enquiry received successfully.',
        'supabase' => $supabase_success,
    ) );
}
add_action( 'wp_ajax_nopriv_shree_enquiry', 'shree_handle_enquiry' );
add_action( 'wp_ajax_shree_enquiry', 'shree_handle_enquiry' );

// Clean URLs for Portfolio category tabs: /portfolio/<tab>/
add_action( 'init', function() {
    add_rewrite_rule( '^portfolio/([^/]+)/?$', 'index.php?pagename=portfolio&portfolio_tab=$matches[1]', 'top' );
} );
add_filter( 'query_vars', function( $vars ) {
    $vars[] = 'portfolio_tab';
    return $vars;
} );

// Helper: resolve active portfolio category slug on Portfolio page
function shree_get_portfolio_category() {
    if ( ! is_page( 'portfolio' ) ) {
        return '';
    }
    if ( isset( $_GET['category'] ) ) {
        return sanitize_title( wp_unslash( $_GET['category'] ) );
    }
    if ( get_query_var( 'portfolio_tab', '' ) ) {
        return sanitize_title( get_query_var( 'portfolio_tab', '' ) );
    }
    if ( isset( $_GET['tab'] ) ) {
        return sanitize_title( wp_unslash( $_GET['tab'] ) );
    }
    if ( isset( $_SERVER['REQUEST_URI'] ) && preg_match( '#/portfolio/([^/?]+)/?#', wp_unslash( $_SERVER['REQUEST_URI'] ), $m ) ) {
        return sanitize_title( $m[1] );
    }
    return '';
}

// Fix canonical URL, title, and meta description for front page (/ instead of /home/) & portfolio categories
add_filter( 'wpseo_canonical', function( $canonical ) {
    if ( is_front_page() ) {
        return home_url( '/' );
    }
    $cat = shree_get_portfolio_category();
    if ( $cat && 'all' !== $cat ) {
        return home_url( '/portfolio/' . $cat . '/' );
    }
    return $canonical;
} );
add_filter( 'wpseo_opengraph_url', function( $url ) {
    if ( is_front_page() ) {
        return home_url( '/' );
    }
    $cat = shree_get_portfolio_category();
    if ( $cat && 'all' !== $cat ) {
        return home_url( '/portfolio/' . $cat . '/' );
    }
    return $url;
} );
add_filter( 'wpseo_title', function( $title ) {
    if ( is_front_page() ) {
        return 'Shree Interior — Premium Home Interior Design | Vellore & Chennai';
    }
    $cat = shree_get_portfolio_category();
    if ( $cat && 'all' !== $cat ) {
        return ucwords( str_replace( '-', ' ', $cat ) ) . ' Interior Portfolio — Shree Interior';
    }
    return $title;
} );
add_filter( 'wpseo_opengraph_title', function( $title ) {
    if ( is_front_page() ) {
        return 'Shree Interior — Premium Home Interior Design | Vellore & Chennai';
    }
    $cat = shree_get_portfolio_category();
    if ( $cat && 'all' !== $cat ) {
        return ucwords( str_replace( '-', ' ', $cat ) ) . ' Interior Portfolio — Shree Interior';
    }
    return $title;
} );
add_filter( 'wpseo_metadesc', function( $desc ) {
    if ( is_front_page() ) {
        return 'Shree Interior provides luxury interior design in Vellore & Chennai. Modular kitchens, false ceilings, and turnkey home renovations. Get a free quote today!';
    }
    $cat = shree_get_portfolio_category();
    if ( $cat && 'all' !== $cat ) {
        return 'Explore ' . strtolower( str_replace( '-', ' ', $cat ) ) . ' interior design projects across Vellore & Chennai by Shree Interior.';
    }
    return $desc;
} );
