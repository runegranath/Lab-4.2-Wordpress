<?php get_header(); ?>

<main>
    <section class="section">
        <div class="container">
            <h1><?php the_title(); ?></h1>
            <?php
            // WordPress-loopen som hämtar och skriver ut sidans titel och brödtext.
            if (have_posts()) : while (have_posts()) : the_post(); ?>
                    <?php the_content(); ?>
            <?php endwhile;
            endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>