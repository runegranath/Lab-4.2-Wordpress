<?php get_header(); ?>

<main>
    <!-- Hero-sektion -->

    <?php
    // Hämtar uppladdad header-bild från Anpassa, eller använder hero.gif som reservbild.
    $hero_img = get_header_image() ? get_header_image() : get_template_directory_uri() . '/images/hero.gif'; ?>

    <section class="hero">
        <img src="<?php echo esc_url($hero_img); ?>" alt="Bryggeri1 Kafferosteri" class="hero__bg">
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

    <!-- Utvalda produkter -->
    <section class="section">
        <div class="container">
            <h2>Utvalda rostningar</h2>
            <div class="grid">
                <article class="card">
                    <h3>Mörkrost No. 1</h3>
                    <p>Kraftfull smak med toner av mörk choklad och rostade hasselnötter.</p>
                    <span class="price">129 kr / 250g</span>
                </article>
                <article class="card">
                    <h3>Skymningsbrygg</h3>
                    <p>Mellanmörk brygg med fyllig kropp och inslag av karamell.</p>
                    <span class="price">119 kr / 250g</span>
                </article>
                <article class="card">
                    <h3>Espresso Kol</h3>
                    <p>Vår mörkaste espressoblandning med tät crema och låg syra.</p>
                    <span class="price">135 kr / 250g</span>
                </article>
            </div>
        </div>
    </section>
</main>


<?php
// Hämtar sidfot
get_footer(); ?>