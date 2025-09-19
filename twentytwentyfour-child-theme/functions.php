<?php
/**
 * Indlæser parent- og child-theme stylesheets i WordPress
 */
add_action( 'wp_enqueue_scripts', 'my_child_theme_enqueue_styles' );

function my_child_theme_enqueue_styles() {
    $parenthandle = 'twentytwentyfour-parent-style'; // Parent theme handle
    $theme = wp_get_theme();

    // Parent theme stylesheet
    wp_enqueue_style(
        $parenthandle,
        get_template_directory_uri() . '/style.css'
    );

    // Child theme stylesheet
    wp_enqueue_style(
        'twentytwentyfour-child-style',
        get_stylesheet_uri(),
        array( $parenthandle ),
        $theme->get( 'Version' )
    );
}
