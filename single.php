<?php
/**
 * Template para posts individuales
 * 
 * @package MinimalSEO
 */

get_header(); ?>

<main id="main-content" class="site-main single-post" role="main">
    
    <?php while (have_posts()) : the_post(); ?>
    
    <article id="post-<?php the_ID(); ?>" <?php post_class('post-content'); ?>>
        
        <div class="container container-narrow">
            
            <!-- Breadcrumbs -->
            <?php minimal_seo_breadcrumbs(); ?>
            
            <!-- Encabezado del post -->
            <header class="post-header">
                <h1 class="post-title"><?php the_title(); ?></h1>
                
                <div class="post-meta">
                    <time datetime="<?php echo get_the_date('c'); ?>">
                        <?php echo get_the_date(); ?>
                    </time>
                    <span class="separator">•</span>
                    <span class="author"><?php the_author(); ?></span>
                    <span class="separator">•</span>
                    <span class="reading-time"><?php echo minimal_seo_reading_time(); ?></span>
                </div>
            </header>
            
            <!-- Imagen destacada -->
            <?php if (has_post_thumbnail()) : ?>
            <figure class="post-thumbnail">
                <?php the_post_thumbnail('discover-image', array('loading' => 'eager')); ?>
                <?php if (get_the_post_thumbnail_caption()) : ?>
                    <figcaption><?php echo get_the_post_thumbnail_caption(); ?></figcaption>
                <?php endif; ?>
            </figure>
            <?php endif; ?>
            
            <!-- Contenido del post -->
            <div class="post-body">
                <?php the_content(); ?>
            </div>
            
            <!-- Categorías y etiquetas -->
            <?php if (has_category() || has_tag()) : ?>
            <footer class="post-footer">
                <?php if (has_category()) : ?>
                <div class="post-categories">
                    <strong><?php esc_html_e('Categorías:', 'minimal-seo'); ?></strong>
                    <?php the_category(', '); ?>
                </div>
                <?php endif; ?>
                
                <?php if (has_tag()) : ?>
                <div class="post-tags">
                    <strong><?php esc_html_e('Etiquetas:', 'minimal-seo'); ?></strong>
                    <?php the_tags('', ', ', ''); ?>
                </div>
                <?php endif; ?>
            </footer>
            <?php endif; ?>
            
        </div>
        
    </article>
    
    <!-- Posts relacionados -->
    <?php
    $related_posts = minimal_seo_related_posts(get_the_ID(), 3);
    if (!empty($related_posts)) :
    ?>
    <section class="related-posts section-spacing">
        <div class="container">
            <h2 class="section-title"><?php esc_html_e('Artículos relacionados', 'minimal-seo'); ?></h2>
            
            <div class="blog-grid">
                <?php foreach ($related_posts as $post) : setup_postdata($post); ?>
                    <?php get_template_part('template-parts/content', 'blog-card'); ?>
                <?php endforeach; wp_reset_postdata(); ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
    
    <?php endwhile; ?>
    
</main>

<?php get_footer(); ?>