<?php
function isee_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'isee_theme_setup' );

function isee_theme_scripts() {
    // Google Fonts
    wp_enqueue_style( 'isee-google-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap', array(), null );

    // Tailwind CSS CDN
    wp_enqueue_script( 'tailwindcss-cdn', 'https://cdn.tailwindcss.com', array(), null, false );

    // JS Assets
    wp_enqueue_script( 'isee-animations', get_template_directory_uri() . '/assets/animations.js', array(), null, true );
    wp_enqueue_script( 'isee-social-proof', get_template_directory_uri() . '/assets/social-proof.js', array(), null, true );
    wp_enqueue_script( 'isee-main', get_template_directory_uri() . '/assets/main.js', array(), null, true );
}
add_action( 'wp_enqueue_scripts', 'isee_theme_scripts' );
