<?php get_header(); ?>

<main>
    <section class="section">
        <div class="container">
            <h1>Nyheter från rosteriet</h1>

            <?php if (have_posts()) : ?>
                <div class="grid">
                    <?php while (have_posts()) : the_post(); ?>
                        <article class="card">
                            <?php if (has_post_thumbnail()) : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium_large'); ?>
                                </a>
                            <?php endif; ?>

                            <span class="date"><?php echo get_the_date(); ?></span>

                            <h3>
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>

                            <?php the_excerpt(); ?>

                            <a href="<?php the_permalink(); ?>" class="btn">Läs mer</a>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php else : ?>
                <p>Inga nyheter har publicerats ännu.</p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>