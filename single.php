<?php get_header(); ?>

<main>
    <section class="section">
        <div class="container">
            <div class="narrow-content">
                <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                        <span class="date"><?php echo get_the_date(); ?></span>
                        <h1><?php the_title(); ?></h1>

                        <?php if (has_post_thumbnail()) : ?>
                            <div class="single-thumb">
                                <?php the_post_thumbnail('large'); ?>
                            </div>
                        <?php endif; ?>

                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>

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