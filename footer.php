 <footer id="colophon" class="site-footer" role="contentinfo">
        <div class="container">
            
            <div class="footer-content">
                
                <!-- Información del sitio -->
                <div class="footer-info">
                    <h3><?php bloginfo('name'); ?></h3>
                    <p><?php bloginfo('description'); ?></p>
                </div>
                
                <!-- Menú footer -->
                <?php if (has_nav_menu('footer')) : ?>
                <nav class="footer-navigation" aria-label="<?php esc_attr_e('Menú footer', 'minimal-seo'); ?>">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer',
                        'menu_class' => 'footer-menu',
                        'depth' => 1,
                    ));
                    ?>
                </nav>
                <?php endif; ?>
                
            </div>
            
            <!-- Copyright -->
            <div class="footer-bottom">
                <p class="copyright">
                    &copy; <?php echo date('Y'); ?> 
                    <a href="<?php echo esc_url(home_url('/')); ?>">
                        <?php bloginfo('name'); ?>
                    </a>. 
                    <?php esc_html_e('Todos los derechos reservados.', 'minimal-seo'); ?>
                </p>
            </div>
            
        </div>
    </footer>

<?php wp_footer(); ?>
</body>
</html>