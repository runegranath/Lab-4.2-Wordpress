<!-- Sidfot -->
<footer class="site-footer">
    <div class="container footer-inner">
        <p>&copy; 2026 Bryggeri1 Kafferosteri AB | Storgatan 12, Sundsvall</p>
        <p><a href="<?php echo esc_url(get_permalink(28)); ?>">Redovisning av AI-verktyg</a></p>

        <?php
        // Skriver ut widget-arean i sidfoten om den innehåller aktiva widgets.
        if (is_active_sidebar('footer-widget-1')) :
        ?>
            <div class="footer-widgets">
                <?php dynamic_sidebar('footer-widget-1'); ?>
            </div>
        <?php endif; ?>
    </div>
</footer>

<?php
// Laddar in WordPress och tilläggens skript före stängande body-tagg.
wp_footer();
?>
</body>

</html>