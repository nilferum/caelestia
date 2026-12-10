<?php

function caelestia_scripts() {
    $uri = get_template_directory_uri();   // UR{x}三種のうちのIdentifier(=総称)
    $dir = get_template_directory();       // ピリオドがJSの+相当なので、"$dir . ${css/js}"でrootからファイルパスに繋げられる
    $css = '/assets/css/main.css';
    $js  = '/assets/js/main.js';

    wp_enqueue_style( 'caelestia_style', $uri . $css, array(), filemtime( $dir . $css ) );
    wp_enqueue_script( 'caelestia_script', $uri . $js, array(), filemtime( $dir . $js ), true );
}

add_action( 'wp_enqueue_scripts', 'caelestia_scripts' );

function caelestia_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'align-wide' );

    $main_css   = 'assets/css/main.css';
    $editor_css = 'assets/css/editor.css';

    add_theme_support( 'editor-styles' );
    add_editor_style( array( $main_css, $editor_css ) );

    register_nav_menus(
        array(
            'global' => 'グローバルナビ',
            'footer' => 'フッターナビ',
        )
    );
}

add_action( 'after_setup_theme', 'caelestia_setup' );
