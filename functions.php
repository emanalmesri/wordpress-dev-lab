<?php

function dev_lab_enqueue_styles() {
    wp_enqueue_style(
        'blocksy-child-style',
        get_stylesheet_uri(),
        array(),
        '1.0.0'
    );
}

add_action('wp_enqueue_scripts', 'dev_lab_enqueue_styles', 100);

function dev_lab_enqueue_scripts() {
    wp_enqueue_script(
        'dev-lab-custom-js',
        get_stylesheet_directory_uri() . '/js/custom.js',
        array(),
        '1.0.0',
        true
    );
}

add_action('wp_enqueue_scripts', 'dev_lab_enqueue_scripts');