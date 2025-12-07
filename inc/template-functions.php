<?php
/**
 * Funciones de template personalizadas
 * 
 * @package MinimalSEO
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Menú de fallback si no hay menú asignado
 */
function minimal_seo_fallback_menu() {
    echo '<ul id="primary-menu" class="menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Inicio', 'minimal-seo') . '</a></li>';
    echo '<li><a href="' . esc_url(get_permalink(get_option('page_for_posts'))) . '">' . esc_html__('Blog', 'minimal-seo') . '</a></li>';
    echo '<li><a href="' . esc_url(get_post_type_archive_link('directorio_ia')) . '">' . esc_html__('Directorio', 'minimal-seo') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/contacto')) . '">' . esc_html__('Contacto', 'minimal-seo') . '</a></li>';
    echo '</ul>';
}

/**
 * Obtener tiempo estimado de lectura
 */
function minimal_seo_reading_time() {
    $content = get_post_field('post_content', get_the_ID());
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200); // 200 palabras por minuto
    
    return sprintf(
        _n('%d min de lectura', '%d min de lectura', $reading_time, 'minimal-seo'),
        $reading_time
    );
}

/**
 * Obtener la URL de la imagen destacada optimizada
 */
function minimal_seo_get_optimized_thumbnail($post_id = null, $size = 'blog-thumb') {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    if (!has_post_thumbnail($post_id)) {
        return false;
    }
    
    $image_id = get_post_thumbnail_id($post_id);
    $image_data = wp_get_attachment_image_src($image_id, $size);
    
    return array(
        'url' => $image_data[0],
        'width' => $image_data[1],
        'height' => $image_data[2],
        'alt' => get_post_meta($image_id, '_wp_attachment_image_alt', true) ?: get_the_title($post_id),
    );
}

/**
 * Generar breadcrumbs
 */
function minimal_seo_breadcrumbs() {
    if (is_front_page()) {
        return;
    }
    
    $breadcrumbs = array();
    $breadcrumbs[] = '<a href="' . esc_url(home_url('/')) . '">' . esc_html__('Inicio', 'minimal-seo') . '</a>';
    
    if (is_category() || is_single()) {
        $category = get_the_category();
        if ($category) {
            $breadcrumbs[] = '<a href="' . esc_url(get_category_link($category[0]->term_id)) . '">' . esc_html($category[0]->name) . '</a>';
        }
        if (is_single()) {
            $breadcrumbs[] = '<span>' . get_the_title() . '</span>';
        }
    } elseif (is_page()) {
        if (wp_get_post_parent_id(get_the_ID())) {
            $parent = get_post(wp_get_post_parent_id(get_the_ID()));
            $breadcrumbs[] = '<a href="' . esc_url(get_permalink($parent->ID)) . '">' . esc_html($parent->post_title) . '</a>';
        }
        $breadcrumbs[] = '<span>' . get_the_title() . '</span>';
    } elseif (is_archive()) {
        $breadcrumbs[] = '<span>' . get_the_archive_title() . '</span>';
    }
    
    if (!empty($breadcrumbs)) {
        echo '<nav class="breadcrumbs" aria-label="' . esc_attr__('Breadcrumb', 'minimal-seo') . '">';
        echo implode(' <span aria-hidden="true">/</span> ', $breadcrumbs);
        echo '</nav>';
    }
}

/**
 * Obtener enlaces relacionados
 */
function minimal_seo_related_posts($post_id = null, $limit = 3) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $categories = wp_get_post_categories($post_id);
    
    if (empty($categories)) {
        return array();
    }
    
    $args = array(
        'category__in' => $categories,
        'post__not_in' => array($post_id),
        'posts_per_page' => $limit,
        'ignore_sticky_posts' => 1,
    );
    
    return get_posts($args);
}

/**
 * Limpiar salida de excerpt
 */
function minimal_seo_clean_excerpt($text) {
    $text = strip_shortcodes($text);
    $text = wp_strip_all_tags($text);
    return $text;
}
add_filter('the_excerpt', 'minimal_seo_clean_excerpt');