<?php
/**
 * Minimal SEO Theme - Functions
 *
 * @package MinimalSEO
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

// Definir constantes del tema
define('MINIMAL_SEO_VERSION', '1.0.0');
define('MINIMAL_SEO_DIR', get_template_directory());
define('MINIMAL_SEO_URI', get_template_directory_uri());

/**
 * Comprobar si ACF está activo
 */
function minimal_seo_check_acf_active() {
    if (!class_exists('ACF')) {
        add_action('admin_notices', function() {
            echo '<div class="notice notice-error is-dismissible">';
            echo '<p>' . esc_html__('El tema Minimal SEO requiere el plugin Advanced Custom Fields (ACF) para funcionar correctamente. Por favor, instálalo y actívalo.', 'minimal-seo') . '</p>';
            echo '</div>';
        });
    }
}
add_action('admin_init', 'minimal_seo_check_acf_active');

/**
 * Configuración básica del tema
 */
function minimal_seo_setup() {
    // Soporte para traducción
    load_theme_textdomain('minimal-seo', MINIMAL_SEO_DIR . '/languages');

    // Soporte para título dinámico
    add_theme_support('title-tag');

    // Soporte para imágenes destacadas
    add_theme_support('post-thumbnails');

    // Tamaños de imagen optimizados
    add_image_size('blog-thumb', 800, 450, true); // Para blog
    add_image_size('directorio-logo', 200, 200, true); // Para logos del directorio
    add_image_size('discover-image', 1200, 675, true); // Para Google Discover

    // Soporte para imágenes anchas
    add_theme_support('align-wide');

    // Soporte para HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'script',
        'style'
    ));

    // Soporte para editor de bloques
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor-style.css');

    // RSS feeds
    add_theme_support('automatic-feed-links');

    // Registrar menús
    register_nav_menus(array(
        'primary' => __('Menú Principal', 'minimal-seo'),
        'footer' => __('Menú Footer', 'minimal-seo')
    ));
}
add_action('after_setup_theme', 'minimal_seo_setup');

/**
 * Registrar y encolar estilos y scripts
 */
function minimal_seo_enqueue_assets() {
    // CSS principal
    wp_enqueue_style(
        'minimal-seo-main',
        MINIMAL_SEO_URI . '/assets/css/main.css',
        array(),
        MINIMAL_SEO_VERSION
    );

    // JavaScript principal (diferido para rendimiento)
    wp_enqueue_script(
        'minimal-seo-main',
        MINIMAL_SEO_URI . '/assets/js/main.js',
        array(),
        MINIMAL_SEO_VERSION,
        true // Cargar en footer
    );

    // Pasar datos al JavaScript
    wp_localize_script('minimal-seo-main', 'minimalSeoData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('minimal-seo-nonce')
    ));
}
add_action('wp_enqueue_scripts', 'minimal_seo_enqueue_assets');

/**
 * Registrar Custom Post Type: Directorio IA
 */
function minimal_seo_register_directorio_cpt() {
    $labels = array(
        'name' => __('Directorio IA', 'minimal-seo'),
        'singular_name' => __('Sitio IA', 'minimal-seo'),
        'menu_name' => __('Directorio IA', 'minimal-seo'),
        'add_new' => __('Añadir Nuevo', 'minimal-seo'),
        'add_new_item' => __('Añadir Nuevo Sitio', 'minimal-seo'),
        'edit_item' => __('Editar Sitio', 'minimal-seo'),
        'new_item' => __('Nuevo Sitio', 'minimal-seo'),
        'view_item' => __('Ver Sitio', 'minimal-seo'),
        'search_items' => __('Buscar Sitios', 'minimal-seo'),
        'not_found' => __('No se encontraron sitios', 'minimal-seo'),
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-networking',
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'directorio-ia'),
    );

    register_post_type('directorio_ia', $args);
}
add_action('init', 'minimal_seo_register_directorio_cpt');

/**
 * Registrar taxonomía para categorías del directorio
 */
function minimal_seo_register_directorio_taxonomy() {
    $labels = array(
        'name' => __('Categorías IA', 'minimal-seo'),
        'singular_name' => __('Categoría', 'minimal-seo'),
        'menu_name' => __('Categorías', 'minimal-seo'),
    );

    register_taxonomy('categoria_ia', array('directorio_ia'), array(
        'labels' => $labels,
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'categoria-ia'),
    ));
}
add_action('init', 'minimal_seo_register_directorio_taxonomy');

/**
 * Registrar campos ACF para Directorio IA
 */
function minimal_seo_register_acf_fields() {
    if (function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            'key' => 'group_directorio_ia',
            'title' => 'Información del Sitio IA',
            'fields' => array(
                array(
                    'key' => 'field_sitio_url',
                    'label' => 'URL del Sitio',
                    'name' => 'sitio_url',
                    'type' => 'url',
                    'required' => 1,
                ),
                array(
                    'key' => 'field_sitio_logo',
                    'label' => 'Logo',
                    'name' => 'sitio_logo',
                    'type' => 'image',
                    'return_format' => 'array',
                    'preview_size' => 'directorio-logo',
                ),
                array(
                    'key' => 'field_sitio_descripcion',
                    'label' => 'Descripción Corta',
                    'name' => 'sitio_descripcion',
                    'type' => 'textarea',
                    'rows' => 3,
                    'maxlength' => 200,
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'directorio_ia',
                    ),
                ),
            ),
        ));
    }
}
add_action('acf/init', 'minimal_seo_register_acf_fields');

/**
 * Registrar opciones del tema con ACF
 */
function minimal_seo_register_theme_options() {
    if (function_exists('acf_add_options_page')) {
        acf_add_options_page(array(
            'page_title' => 'Configuración del Tema',
            'menu_title' => 'Opciones del Tema',
            'menu_slug' => 'theme-options',
            'capability' => 'edit_theme_options',
            'icon_url' => 'dashicons-admin-settings',
        ));

        acf_add_local_field_group(array(
            'key' => 'group_home_sections',
            'title' => 'Secciones del Home',
            'fields' => array(
                // Sección: Hacer Sitios Web
                array(
                    'key' => 'field_seccion_web_titulo',
                    'label' => 'Título - Hacer Sitios Web',
                    'name' => 'seccion_web_titulo',
                    'type' => 'text',
                    'default_value' => 'Crear Sitios Web Profesionales',
                ),
                array(
                    'key' => 'field_seccion_web_descripcion',
                    'label' => 'Descripción - Hacer Sitios Web',
                    'name' => 'seccion_web_descripcion',
                    'type' => 'textarea',
                    'rows' => 3,
                ),
                array(
                    'key' => 'field_seccion_web_url',
                    'label' => 'URL - Hacer Sitios Web',
                    'name' => 'seccion_web_url',
                    'type' => 'url',
                    'default_value' => '/hacer-sitios-web',
                ),
                // Sección: SEO
                array(
                    'key' => 'field_seccion_seo_titulo',
                    'label' => 'Título - SEO',
                    'name' => 'seccion_seo_titulo',
                    'type' => 'text',
                    'default_value' => 'Optimización SEO Avanzada',
                ),
                array(
                    'key' => 'field_seccion_seo_descripcion',
                    'label' => 'Descripción - SEO',
                    'name' => 'seccion_seo_descripcion',
                    'type' => 'textarea',
                    'rows' => 3,
                ),
                array(
                    'key' => 'field_seccion_seo_url',
                    'label' => 'URL - SEO',
                    'name' => 'seccion_seo_url',
                    'type' => 'url',
                    'default_value' => '/seo',
                ),
                // Sección: Videos IA
                array(
                    'key' => 'field_seccion_videos_titulo',
                    'label' => 'Título - Videos IA',
                    'name' => 'seccion_videos_titulo',
                    'type' => 'text',
                    'default_value' => 'Videos con Inteligencia Artificial',
                ),
                array(
                    'key' => 'field_seccion_videos_descripcion',
                    'label' => 'Descripción - Videos IA',
                    'name' => 'seccion_videos_descripcion',
                    'type' => 'textarea',
                    'rows' => 3,
                ),
                array(
                    'key' => 'field_seccion_videos_url',
                    'label' => 'URL - Videos IA',
                    'name' => 'seccion_videos_url',
                    'type' => 'url',
                    'default_value' => '/videos-ia',
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'options_page',
                        'operator' => '==',
                        'value' => 'theme-options',
                    ),
                ),
            ),
        ));
    }
}
add_action('acf/init', 'minimal_seo_register_theme_options');

/**
 * Optimizar excerpts
 */
function minimal_seo_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'minimal_seo_excerpt_length');

function minimal_seo_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'minimal_seo_excerpt_more');

/**
 * Añadir Schema.org JSON-LD para posts
 */
function minimal_seo_add_schema_markup() {
    if (is_single()) {
        global $post;
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => get_the_title(),
            'datePublished' => get_the_date('c'),
            'dateModified' => get_the_modified_date('c'),
            'author' => array(
                '@type' => 'Person',
                'name' => get_the_author()
            ),
        );

        if (has_post_thumbnail()) {
            $schema['image'] = get_the_post_thumbnail_url($post->ID, 'discover-image');
        }

        echo '<script type="application/ld+json">' . json_encode($schema) . '</script>';
    }
}
add_action('wp_head', 'minimal_seo_add_schema_markup');

/**
 * Optimizaciones de rendimiento
 */
// Remover jQuery Migrate
function minimal_seo_remove_jquery_migrate($scripts) {
    if (!is_admin() && isset($scripts->registered['jquery'])) {
        $script = $scripts->registered['jquery'];
        if ($script->deps) {
            $script->deps = array_diff($script->deps, array('jquery-migrate'));
        }
    }
}
add_action('wp_default_scripts', 'minimal_seo_remove_jquery_migrate');

// Añadir atributos async/defer a scripts
function minimal_seo_defer_scripts($tag, $handle, $src) {
    $defer_scripts = array('minimal-seo-main');

    if (in_array($handle, $defer_scripts)) {
        return str_replace(' src', ' defer src', $tag);
    }

    return $tag;
}
add_filter('script_loader_tag', 'minimal_seo_defer_scripts', 10, 3);

// Deshabilitar emojis para mejor rendimiento
function minimal_seo_disable_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
}
add_action('init', 'minimal_seo_disable_emojis');

/**
 * Incluir archivos adicionales
 */
require_once MINIMAL_SEO_DIR . '/inc/template-functions.php';
require_once MINIMAL_SEO_DIR . '/inc/customizer.php';