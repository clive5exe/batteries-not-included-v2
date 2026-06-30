<?php
/**
 * Batteries Not Included v2 — bold editorial reskin.
 */

function bniv2_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'bniv2_setup' );

function bniv2_assets() {
    $dir = get_template_directory_uri();
    $ver = '2.0.0';

    // Self-hosted grotesque fonts (@font-face)
    wp_enqueue_style( 'bniv2-fonts', $dir . '/css/fonts.css', array(), $ver );

    // Main stylesheet
    wp_enqueue_style( 'bniv2-main', $dir . '/css/v2.css', array( 'bniv2-fonts' ), $ver );

    // p5 for the generative sketches
    wp_enqueue_script( 'p5', 'https://cdnjs.cloudflare.com/ajax/libs/p5.js/1.9.0/p5.min.js', array(), '1.9.0', false );
    wp_enqueue_script( 'bniv2-sketches', $dir . '/js/p5-sketches.js', array( 'p5' ), $ver, true );

    // Interactions (burger menu, smooth scroll, reveal)
    wp_enqueue_script( 'bniv2-interactions', $dir . '/js/interactions.js', array(), $ver, true );
}
add_action( 'wp_enqueue_scripts', 'bniv2_assets' );
