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

// Registrerar en widget-area i sidfoten.
function bryggeri1_widgets_init()
{
    register_sidebar(array(
        'name'          => 'Sidfot Widget',
        'id'            => 'footer-widget-1',
        'description'   => 'Widget-område i sidfoten för t.ex. öppettider.',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ));
}

// Aktivera widget-området i sidfoten
add_action('widgets_init', 'bryggeri1_widgets_init');
