<?php
/**
 * Template para páginas individuales
 * 
 * @package MinimalSEO
 */

get_header(); ?>

<main id="main-content" class="site-main single-page" role="main">
    
    <?php while (have_posts()) : the_post(); ?>
    
    <article id="page-<?php the_ID(); ?>" <?php post_class('page-content'); ?>>
        
        <div class="container container-narrow">
            
            <!-- Breadcrumbs -->
            <?php minimal_seo_breadcrumbs(); ?>
            
            <!-- Encabezado de la página -->
            <header class="page-header">
                <h1 class="page-title"><?php the_title(); ?></h1>
            </header>
            
            <!-- Imagen destacada -->
            <?php if (has_post_thumbnail()) : ?>
            <figure class="page-thumbnail">
                <?php the_post_thumbnail('discover-image'); ?>
            </figure>
            <?php endif; ?>
            
            <!-- Contenido de la página -->
            <div class="page-body">
                <?php the_content(); ?>
            </div>
            
        </div>
        
    </article>
    
    <?php endwhile; ?>
    
</main>

<?php get_footer(); ?>