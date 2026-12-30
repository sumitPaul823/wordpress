<footer class="wrap base">
    <span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
    <?php if ( has_nav_menu( 'footer' ) ) :
        wp_nav_menu( array( 'theme_location' => 'footer', 'container' => 'nav', 'container_aria_label' => 'Footer', 'menu_class' => 'links', 'depth' => 1 ) );
    endif; ?>
    <a href="#top">Back to top ↑</a>
</footer>
<?php wp_footer(); ?>
</body>
</html>
