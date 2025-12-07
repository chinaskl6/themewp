<?php
/**
 * Template part: Blog Card
 * 
 * @package MinimalSEO
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('blog-card'); ?>>
    
    <?php if (has_post_thumbnail()) : ?>
    <div class="blog-card__image">
        <a href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
            <?php 
            the_post_thumbnail('blog-thumb', array(
                'loading' => 'lazy',
                'alt' => get_the_title(),
            )); 
            ?>
        </a>
    </div>
    <?php endif; ?>
    
    <div class="blog-card__content">
        
        <header class="blog-card__header">
            <h3 class="blog-card__title">
                <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </h3>
            
            <div class="blog-card__meta">
                <time datetime="<?php echo get_the_date('c'); ?>">
                    <?php echo get_the_date(); ?>
                </time>
            </div>
        </header>
        
        <div class="blog-card__excerpt">
            <?php the_excerpt(); ?>
        </div>
        
        <footer class="blog-card__footer">
            <a href="<?php the_permalink(); ?>" class="read-more">
                <?php esc_html_e('Leer más', 'minimal-seo'); ?>
                <span aria-hidden="true">→</span>
            </a>
        </footer>
        
    </div>
    
</article>