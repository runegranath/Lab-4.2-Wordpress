<?php

/**
 * Template Name: Två kolumner (Med sidofält)
 */

get_header(); ?>

<main class="container two-column-layout">
    <div class="main-content">
        <?php
        while (have_posts()) :
            the_post();
        ?>
            <h1><?php the_title(); ?></h1>
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        <?php endwhile; ?>
    </div>

    <aside class="sidebar-area">
        <?php if (is_active_sidebar('primary-sidebar')) : ?>
            <?php dynamic_sidebar('primary-sidebar'); ?>
        <?php endif; ?>
    </aside>
</main>

<?php get_footer(); ?>