<?php

// Aktivera menyer
add_action("init", "register_my_menus");

function register_my_menus()
{
    register_nav_menus(
        array(
            "main-menu" => __("Huvudmeny")
        )
    );
}

// Aktivera dynamisk headerbild
add_theme_support("custom-header", [
    "width" => 1600,
    "height" => 940,
    "flex-width" => true,
    "flex-height" => true,
    "default-image" => get_template_directory_uri() . "/images/hero.gif"
]);


// Aktivera utvald bild
add_theme_support("post-thumbnails");

// Aktivera titelsupport
add_theme_support('title-tag');
