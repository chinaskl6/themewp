<?php
/**
 * Template part: Directorio Card
 * 
 * @package MinimalSEO
 */

$sitio_url = get_field('sitio_url');
$sitio_logo = get_field('sitio_logo');
$sitio_descripcion = get_field('sitio_descripcion');
?>

<article id="directorio-<?php the_ID(); ?>" <?php post_class('directorio-card'); ?>>
    
    <div class="directorio-card__inner">
        
        <?php if ($sitio_logo) : ?>
        <div class="directorio-card__logo">
            <img 
                src="<?php echo esc_url($sitio_logo['sizes']['directorio-logo']); ?>" 
                alt="<?php echo esc_attr(get_the_title()); ?>"
                width="<?php echo esc_attr($sitio_logo['sizes']['directorio-logo-width']); ?>"
                height="<?php echo esc_attr($sitio_logo['sizes']['directorio-logo-height']); ?>"
                loading="lazy"
            >
        </div>
        <?php endif; ?>
        
        <div class="directorio-card__content">
            
            <h3 class="directorio-card__title">
                <?php if ($sitio_url) : ?>
                    <a href="<?php echo esc_url($sitio_url); ?>" target="_blank" rel="noopener noreferrer nofollow">
                        <?php the_title(); ?>
                    </a>
                <?php else : ?>
                    <?php the_title(); ?>
                <?php endif; ?>
            </h3>
            
            <?php if ($sitio_descripcion) : ?>
            <p class="directorio-card__description">
                <?php echo esc_html($sitio_descripcion); ?>
            </p>
            <?php endif; ?>
            
            <?php
            $categorias = get_the_terms(get_the_ID(), 'categoria_ia');
            if ($categorias && !is_wp_error($categorias)) :
            ?>
            <div class="directorio-card__categories">
                <?php foreach ($categorias as $categoria) : ?>
                    <span class="category-tag"><?php echo esc_html($categoria->name); ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            
        </div>
        
        <?php if ($sitio_url) : ?>
        <div class="directorio-card__footer">
            <a href="<?php echo esc_url($sitio_url); ?>" class="btn btn-sm" target="_blank" rel="noopener noreferrer nofollow">
                <?php esc_html_e('Visitar', 'minimal-seo'); ?>
                <span aria-hidden="true">↗</span>
            </a>
        </div>
        <?php endif; ?>
        
    </div>
    
</article>