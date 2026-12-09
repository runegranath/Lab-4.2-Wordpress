<?php get_header(); ?>

<main>
    <section class="section">
        <div class="container">
            <h1>Nyheter från rosteriet</h1>

            <?php
            // Kontrollerar om det finns publicerade nyhetsinlägg att visa.
            if (have_posts()) :
            ?>
                <div class="grid">
                    <?php
                    // WordPress-loopen: loopar igenom och skriver ut varje nyhetsinlägg som ett kort.
                    while (have_posts()) :
                        the_post(); ?>
                        <article class="card">
                            <?php
                            // Kontrollerar om inlägget har en utvald bild och skriver ut den.
                            if (has_post_thumbnail()) : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium_large'); ?>
                                </a>
                            <?php endif; ?>

                            <!-- Publiceringsdatum och klickbar rubrik -->
                            <span class="date"><?php echo get_the_date(); ?></span>

                            <h3>
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>

                            <!-- Kort utdrag av inlägget samt länk till hela artikeln -->
                            <?php the_excerpt(); ?>

                            <a href="<?php the_permalink(); ?>" class="btn">Läs mer</a>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php else : ?>
                <!-- Reservmeddelande om inga inlägg ännu har publicerats -->
                <p>Inga nyheter har publicerats ännu.</p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>