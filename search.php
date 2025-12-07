<?php
/**
 * Template para página de error 404
 * 
 * @package MinimalSEO
 */

get_header(); ?>

<main id="main-content" class="site-main error-404" role="main">
    
    <div class="container">
        
        <section class="error-404-content section-spacing">
            
            <header class="error-header">
                <h1 class="error-title">404</h1>
                <h2><?php esc_html_e('Página no encontrada', 'minimal-seo'); ?></h2>
            </header>
            
            <div class="error-body">
                <p><?php esc_html_e('Lo sentimos, la página que buscas no existe o ha sido movida.', 'minimal-seo'); ?></p>
                
                <!-- Búsqueda -->
                <div class="error-search">
                    <h3><?php esc_html_e('Intenta buscar:', 'minimal-seo'); ?></h3>
                    <?php get_search_form(); ?>
                </div>
                
                <!-- Enlaces útiles -->
                <div class="error-links">
                    <h3><?php esc_html_e('O visita estas secciones:', 'minimal-seo'); ?></h3>
                    <ul>
                        <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Inicio', 'minimal-seo'); ?></a></li>
                        <li><a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>"><?php esc_html_e('Blog', 'minimal-seo'); ?></a></li>
                        <li><a href="<?php echo esc_url(get_post_type_archive_link('directorio_ia')); ?>"><?php esc_html_e('Directorio IA', 'minimal-seo'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/contacto')); ?>"><?php esc_html_e('Contacto', 'minimal-seo'); ?></a></li>
                    </ul>
                </div>
                
            </div>
            
        </section>
        
    </div>
    
</main>

<style>
.error-404-content {
    text-align: center;
    max-width: 600px;
    margin: 0 auto;
}

.error-title {
    font-size: 6rem;
    font-weight: 700;
    color: var(--color-primary);
    margin-bottom: 0;
    line-height: 1;
}

.error-header h2 {
    font-size: 2rem;
    margin-bottom: 1rem;
}

.error-body p {
    font-size: 1.125rem;
    color: var(--color-text-light);
    margin-bottom: 2rem;
}

.error-search,
.error-links {
    margin-top: 3rem;
}

.error-search h3,
.error-links h3 {
    font-size: 1.25rem;
    margin-bottom: 1rem;
}

.error-links ul {
    list-style: none;
    padding: 0;
}

.error-links li {
    margin-bottom: 0.5rem;
}

.error-links a {
    font-size: 1.125rem;
}
</style>

<?php get_footer(); ?>