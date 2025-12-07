<?php
/**
 * Template principal
 * 
 * @package MinimalSEO
 */

get_header(); ?>

<main id="main-content" class="site-main" role="main">
    
    <!-- Sección: Últimos Posts del Blog -->
    <section class="blog-section section-spacing" aria-label="<?php esc_attr_e('Últimos artículos del blog', 'minimal-seo'); ?>">
        <div class="container">
            <header class="section-header">
                <h2 class="section-title"><?php esc_html_e('Blog', 'minimal-seo'); ?></h2>
            </header>
            
            <div class="blog-grid">
                <?php
                $blog_query = new WP_Query(array(
                    'post_type' => 'post',
                    'posts_per_page' => 6,
                    'post_status' => 'publish',
                ));
                
                if ($blog_query->have_posts()) :
                    while ($blog_query->have_posts()) : $blog_query->the_post();
                        get_template_part('template-parts/content', 'blog-card');
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p>' . esc_html__('No hay artículos disponibles.', 'minimal-seo') . '</p>';
                endif;
                ?>
            </div>
            
            <div class="section-cta">
                <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="btn btn-primary">
                    <?php esc_html_e('Ver todos los artículos', 'minimal-seo'); ?>
                </a>
            </div>
        </div>
    </section>
    
    <!-- Sección: Directorio de Sitios IA -->
    <section class="directorio-section section-spacing" aria-label="<?php esc_attr_e('Directorio de sitios IA', 'minimal-seo'); ?>">
        <div class="container">
            <header class="section-header">
                <h2 class="section-title"><?php esc_html_e('Directorio de Sitios IA', 'minimal-seo'); ?></h2>
                <p class="section-description"><?php esc_html_e('Descubre las mejores herramientas de inteligencia artificial', 'minimal-seo'); ?></p>
            </header>
            
            <div class="directorio-grid">
                <?php
                $directorio_query = new WP_Query(array(
                    'post_type' => 'directorio_ia',
                    'posts_per_page' => 12,
                    'post_status' => 'publish',
                    'orderby' => 'date',
                    'order' => 'DESC',
                ));
                
                if ($directorio_query->have_posts()) :
                    while ($directorio_query->have_posts()) : $directorio_query->the_post();
                        get_template_part('template-parts/content', 'directorio-card');
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p>' . esc_html__('No hay sitios en el directorio todavía.', 'minimal-seo') . '</p>';
                endif;
                ?>
            </div>
            
            <div class="section-cta">
                <a href="<?php echo esc_url(get_post_type_archive_link('directorio_ia')); ?>" class="btn btn-primary">
                    <?php esc_html_e('Ver directorio completo', 'minimal-seo'); ?>
                </a>
            </div>
        </div>
    </section>
    
    <!-- Sección: Contacto -->
    <section class="contact-section section-spacing" aria-label="<?php esc_attr_e('Contacto', 'minimal-seo'); ?>">
        <div class="container">
            <div class="contact-card">
                <h2><?php esc_html_e('¿Tienes un proyecto en mente?', 'minimal-seo'); ?></h2>
                <p><?php esc_html_e('Hablemos sobre cómo podemos ayudarte a alcanzar tus objetivos digitales.', 'minimal-seo'); ?></p>
                <a href="<?php echo esc_url(home_url('/contacto')); ?>" class="btn btn-secondary">
                    <?php esc_html_e('Contactar ahora', 'minimal-seo'); ?>
                </a>
            </div>
        </div>
    </section>
    
    <!-- Secciones de Servicios -->
    <section class="services-section section-spacing" aria-label="<?php esc_attr_e('Servicios', 'minimal-seo'); ?>">
        <div class="container">
            <div class="services-grid">
                
                <!-- Hacer Sitios Web -->
                <article class="service-card">
                    <h3><?php echo esc_html(get_field('seccion_web_titulo', 'option') ?: 'Crear Sitios Web Profesionales'); ?></h3>
                    <p><?php echo esc_html(get_field('seccion_web_descripcion', 'option') ?: 'Diseñamos y desarrollamos sitios web modernos, rápidos y optimizados para convertir visitantes en clientes.'); ?></p>
                    <a href="<?php echo esc_url(get_field('seccion_web_url', 'option') ?: home_url('/hacer-sitios-web')); ?>" class="btn btn-outline">
                        <?php esc_html_e('Más información', 'minimal-seo'); ?>
                    </a>
                </article>
                
                <!-- SEO -->
                <article class="service-card">
                    <h3><?php echo esc_html(get_field('seccion_seo_titulo', 'option') ?: 'Optimización SEO Avanzada'); ?></h3>
                    <p><?php echo esc_html(get_field('seccion_seo_descripcion', 'option') ?: 'Mejoramos tu posicionamiento en buscadores con estrategias probadas y resultados medibles.'); ?></p>
                    <a href="<?php echo esc_url(get_field('seccion_seo_url', 'option') ?: home_url('/seo')); ?>" class="btn btn-outline">
                        <?php esc_html_e('Más información', 'minimal-seo'); ?>
                    </a>
                </article>
                
                <!-- Videos IA -->
                <article class="service-card">
                    <h3><?php echo esc_html(get_field('seccion_videos_titulo', 'option') ?: 'Videos con Inteligencia Artificial'); ?></h3>
                    <p><?php echo esc_html(get_field('seccion_videos_descripcion', 'option') ?: 'Creamos contenido audiovisual impactante utilizando las últimas tecnologías de IA.'); ?></p>
                    <a href="<?php echo esc_url(get_field('seccion_videos_url', 'option') ?: home_url('/videos-ia')); ?>" class="btn btn-outline">
                        <?php esc_html_e('Más información', 'minimal-seo'); ?>
                    </a>
                </article>
                
            </div>
        </div>
    </section>
    
</main>

<?php get_footer(); ?>