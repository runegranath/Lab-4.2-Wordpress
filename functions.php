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

// Registrerar en Custom Post Type (CPT) för att hantera produkter i WordPress.
function register_produkt_cpt()
{
    $args = array(
        'labels' => array(
            'name'          => 'Produkter',
            'singular_name' => 'Produkt',
            'add_new_item'  => 'Lägg till ny produkt',
            'edit_item'     => 'Redigera produkt',
        ),
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-cart',
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt'), // Titel, beskrivning, produktbild och kort beskrivning
    );
    register_post_type('produkt', $args);
}
add_action('init', 'register_produkt_cpt');

// Registrerar en sidofält-widgetarea för sidor som använder tvåkolumnsmallen.
register_sidebar(array(
    'name'          => 'Sidofält (Två kolumner)',
    'id'            => 'primary-sidebar',
    'description'   => 'Visas i högerkolumnen på sidor som använder tvåkolumnsmallen.',
    'before_widget' => '<div class="widget">',
    'after_widget'  => '</div>',
    'before_title'  => '<h3>',
    'after_title'   => '</h3>',
));
