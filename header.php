<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/images/favicon.png">
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
    <?php wp_head(); ?>
</head>

<body>

    <header class="site-header">
        <div class="container header-inner">
            <a href="<?php echo home_url(); ?>" class="logo">
                <img src="<?php echo get_template_directory_uri(); ?>/images/logo.webp" alt="Bryggeri1 logotyp">
                <span>BRYGGERI<em>1</em></span>
            </a>

            <nav id="main-nav">
                <?php wp_nav_menu(["theme_locations" => "main-menu", 'container' => false]); ?>
            </nav>

        </div>
    </header>