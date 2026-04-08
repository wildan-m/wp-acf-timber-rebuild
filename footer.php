<?php
/**
 * Site footer.
 */
?>
</main>
<footer class="site-footer">
    <div class="container">
        <nav aria-label="Footer">
            <?php
            wp_nav_menu([
                'theme_location' => 'footer',
                'container'      => false,
                'menu_class'     => 'site-footer__list',
                'fallback_cb'    => false,
            ]);
            ?>
        </nav>
        <p class="site-footer__meta">
            &copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?>. All rights reserved.
        </p>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
