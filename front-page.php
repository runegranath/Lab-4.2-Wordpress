<?php get_header(); ?>

<main>
    <!-- Hero-sektion -->

    <?php
    // Hämtar uppladdad header-bild från Anpassa, eller använder hero.gif som reservbild.
    $hero_img = get_header_image() ? get_header_image() : get_template_directory_uri() . '/images/hero.gif'; ?>

    <section class="hero">
        <img src="<?php echo esc_url($hero_img); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" class="hero__bg">
        <div class="container hero__content">
            <?php
            // WordPress-loopen: hämtar och skriver ut startsidans titel och innehåll.
            if (have_posts()) :
                while (have_posts()) :
                    the_post();
            ?>
                    <h1><?php the_title(); ?></h1>
                    <?php the_content(); ?>
            <?php
                endwhile;
            endif; ?>
        </div>
    </section>

    <section class="featured-products">
        <h2>Utvalda rostningar</h2>
        <div class="product-grid">
            <?php
            $product_query = new WP_Query(array(
                'post_type'      => 'produkt',
                'posts_per_page' => 3, // Visar de 3 senaste produkterna 
            ));

            // Loopar igenom produkterna och skriver ut dem i ett rutnät med bild, titel, kort beskrivning och en länk till produktsidan.
            if ($product_query->have_posts()) :
                while ($product_query->have_posts()) : $product_query->the_post(); ?>
                    <article class="product-card">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="product-image">
                                <?php the_post_thumbnail('medium'); ?>
                            </div>
                        <?php endif; ?>
                        <h3><?php the_title(); ?></h3>
                        <div class="product-excerpt">
                            <?php the_excerpt(); ?>
                        </div>
                        <a href="<?php echo esc_url(get_permalink()); ?>" class="btn">Läs mer</a>
                    </article>
                <?php endwhile;
                wp_reset_postdata();

            // felhantering om inga produkter hittas
            else : ?>
                <p>Inga produkter hittades.</p>
            <?php endif; ?>
        </div>
    </section>
</main>


<?php
// Hämtar sidfot
get_footer(); ?>