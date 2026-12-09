<?php get_header(); ?>

<main>
    <section class="section">
        <div class="container">
            <div class="narrow-content">
                <?php
                // WordPress-loopen: hämtar och skriver ut det enskilda inlägget.
                if (have_posts()) :
                    while (have_posts()) :
                        the_post();
                ?>
                        <!-- Publiceringsdatum och rubrik -->
                        <span class="date"><?php echo get_the_date(); ?></span>
                        <h1><?php the_title(); ?></h1>

                        <?php
                        // Kontrollerar om inlägget har en utvald bild och skriver ut den.
                        if (has_post_thumbnail()) :
                        ?>
                            <div class="single-thumb">
                                <?php the_post_thumbnail('large'); ?>
                            </div>
                        <?php endif; ?>

                        <!-- Inläggets brödtext -->
                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>

                        <!-- Tillbakalänk till nyhetsarkivet -->
                        <p class="back-link">
                            <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="btn">← Tillbaka till alla nyheter</a>
                        </p>
                <?php endwhile;
                endif; ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>