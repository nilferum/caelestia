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

function caelestia_register_post_type( $name, $label, $icon ) {
    register_post_type(
        $name,
        array(
            'labels'        => array(
                'name'          => $label,
                'menu_name'     => $label . 'の投稿',           // メニューから確認すると、｢投稿｣｢プログラム｣｢イベント｣｢メディア｣｢固定ページ｣...と続いて紛らわしいので追加
            ),
            'public'        => true,
            'has_archive'   => true,
            'show_in_rest'  => true,
            'menu_position' => 5,
            'menu_icon'     => $icon,
            'supports'      => array( 'title', 'editor', 'thumbnail' ),
            'rewrite'       => array(
                'slug'          => $name,
                'with_front'    => false,
            ),
        )
    );
}

function caelestia_register_post_types() {
    caelestia_register_post_type( 'program', 'プログラム', 'dashicons-star-filled' );
    caelestia_register_post_type( 'event', 'イベント', 'dashicons-calendar-alt' );
}

add_action( 'init', 'caelestia_register_post_types' );
