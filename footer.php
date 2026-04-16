<?php
/**
 * Site footer.
 */
?>
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h3><?php bloginfo('name'); ?></h3>
            <p class="section-copy"><?php esc_html_e('Premium European automotive care with trusted diagnostics, repairs, and concierge pick and drop convenience.', 'euro-maticc'); ?></p>
        </div>
        <div>
            <h4><?php esc_html_e('Quick Links', 'euro-maticc'); ?></h4>
            <?php
            wp_nav_menu([
                'theme_location' => 'footer',
                'container' => false,
                'fallback_cb' => '__return_false',
            ]);
            ?>
        </div>
        <div>
            <h4><?php esc_html_e('Business Hours', 'euro-maticc'); ?></h4>
            <p class="section-copy"><?php esc_html_e('Mon - Sat: 8:30 AM - 6:00 PM', 'euro-maticc'); ?><br><?php esc_html_e('Sunday: By appointment', 'euro-maticc'); ?></p>
        </div>
        <div>
            <h4><?php esc_html_e('Contact', 'euro-maticc'); ?></h4>
            <p class="section-copy">+94 00 000 0000<br>WhatsApp: +94 00 000 0000<br>info@euromaticc.lk</p>
        </div>
    </div>
    <div class="container footer-note">
        <?php echo esc_html(date_i18n('Y')); ?> © <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'euro-maticc'); ?>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
