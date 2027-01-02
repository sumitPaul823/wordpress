<?php
defined( 'ABSPATH' ) || exit;

function forma_classic_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    register_nav_menus( array( 'primary' => 'Header Menu', 'footer' => 'Footer Menu' ) );
}
add_action( 'after_setup_theme', 'forma_classic_setup' );

function forma_classic_assets() {
    wp_enqueue_style( 'forma-classic', get_stylesheet_uri(), array(), filemtime( get_stylesheet_directory() . '/style.css' ) );
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'forma_classic_assets' );

function forma_classic_defaults() {
    return array(
        'label' => 'Independent digital studio',
        'headline' => 'Design that feels human.',
        'intro' => 'We build brands and websites that make it easy for people to understand what you do and why it matters.',
        'email' => 'hello@example.com',
    );
}

function forma_classic_customize( $manager ) {
    $manager->add_section( 'forma_home', array( 'title' => 'Forma Homepage' ) );
    foreach ( forma_classic_defaults() as $key => $default ) {
        $id = 'forma_' . $key;
        $manager->add_setting( $id, array(
            'default' => $default,
            'sanitize_callback' => 'email' === $key ? 'sanitize_email' : 'sanitize_text_field',
        ) );
        $manager->add_control( $id, array(
            'label' => ucfirst( $key ),
            'section' => 'forma_home',
            'type' => 'email' === $key ? 'email' : 'text',
        ) );
    }
}
add_action( 'customize_register', 'forma_classic_customize' );

function forma_classic_value( $key ) {
    return get_theme_mod( 'forma_' . $key, forma_classic_defaults()[ $key ] );
}
function ds_register_student() {
  register_post_type('student', [
    'labels'       => ['name' => 'Students', 'singular_name' => 'Student'],
    'public'       => true,
    'menu_icon'    => 'dashicons-groups',
    'supports'     => ['title', 'editor', 'thumbnail'],
    'show_in_rest' => true,
  ]);
}
add_action('init', 'ds_register_student');