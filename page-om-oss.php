<?php get_header(); ?>

<main>
    <section class="section">
        <div class="container">
            <!-- Företagspresentation -->
            <h1>Om Bryggeri1</h1>
            <p class="about-intro">
                Bryggeri1 grundades i Sundsvall med en enkel idé: att rosta kaffe med karaktär utan krångel. I vårt
                kombinerade rosteri och kafé på Storgatan välkomnar vi både kaffeentusiaster och gäster som bara
                vill ta en lugn kopp i dämpad miljö.
            </p>

            <!-- Teamsektion med medarbetare -->
            <h2>Vårt team</h2>
            <div class="grid team-grid">
                <article class="card">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/images/EL.webp'); ?>" alt="Erik Lindström, Rosterimästare">
                    <h3>Erik Lindström</h3>
                    <span class="date">Grundare &amp; Rosterimästare</span>
                    <p>Ansvarar för inköp av råkaffe och tar fram alla våra rostningsprofiler.</p>
                </article>
                <article class="card">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/images/SH.webp'); ?>" alt="Sara Holm, Kaféchef">
                    <h3>Sara Holm</h3>
                    <span class="date">Kaféchef &amp; Huvudbarista</span>
                    <p>Ser till att varje espresso sitter perfekt och leder våra bryggkurser.</p>
                </article>
                <article class="card">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/images/JB.webp'); ?>" alt="Johan Berg, Bageriansvarig">
                    <h3>Johan Berg</h3>
                    <span class="date">Bagare</span>
                    <p>Bakar allt fikabröd och surdegsbröd från grunden varje morgon.</p>
                </article>
            </div>

            <!-- Kontaktformulär -->
            <h2>Kontakta oss</h2>
            <div class="wpforms-container wpforms-container-full">
                <form class="wpforms-form" method="post" action="#kontakt-bekraftelse" id="kontakt-bekraftelse">
                    <div class="wpforms-field-container">
                        <div class="wpforms-field">
                            <label class="wpforms-field-label" for="kontakt-namn">Namn <span class="wpforms-required-label">*</span></label>
                            <input type="text" id="kontakt-namn" name="namn" required>
                        </div>
                        <div class="wpforms-field">
                            <label class="wpforms-field-label" for="kontakt-epost">E-post <span class="wpforms-required-label">*</span></label>
                            <input type="email" id="kontakt-epost" name="epost" required>
                        </div>
                        <div class="wpforms-field">
                            <label class="wpforms-field-label" for="kontakt-meddelande">Meddelande <span class="wpforms-required-label">*</span></label>
                            <textarea id="kontakt-meddelande" name="meddelande" rows="5" required></textarea>
                        </div>
                    </div>
                    <div class="wpforms-submit-container">
                        <button type="submit" name="skicka_kontakt" class="wpforms-submit">Skicka meddelande</button>
                    </div>
                </form>
                <?php
                // Kontrollerar om formuläret har skickats och visar bekräftelsetext.
                if (isset($_POST['skicka_kontakt'])) :
                ?>
                    <p class="wpforms-confirmation-container-full">Tack för ditt meddelande! Vi återkommer till dig inom kort.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>