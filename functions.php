<?php

// Funções para limpar o header
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'start_post_rel_link', 10, 0);
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);
remove_action('wp_head', 'feed_links_extra', 3);
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_styles', 'print_emoji_styles');

define("THEME_URL", get_stylesheet_directory_uri());
define("THEME_DIR", get_stylesheet_directory());

function register_styles_and_scripts()
{
    wp_register_style( "reset_css", THEME_URL . "/assets/css/reset.css");
    wp_register_style( "form_css", THEME_URL . '/assets/css/form.css');

    wp_register_style("template_css", THEME_URL . "/assets/css/template.css", [
        "reset_css",
        "form_css"
        ]
    );

    // wp_register_script("jquery_min", THEME_URL . "/assets/js/jquery.min.js", [], '3.7.1', true);
    wp_register_script("form_js", THEME_URL . "/assets/js/form.js", [], '', true);
    
    wp_register_script("template_js", THEME_URL . "/assets/js/template.js", [
        'form_js'
    ], false, true);

}

function init_scripts()
{
    register_styles_and_scripts();
    wp_enqueue_style('template_css');
    wp_enqueue_script('template_js');
}

add_action('wp_enqueue_scripts', 'init_scripts', 10);