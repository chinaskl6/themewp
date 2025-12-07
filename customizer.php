<?php
/**
 * Configuración del Customizer
 * 
 * @package MinimalSEO
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Registrar opciones del Customizer
 */
function minimal_seo_customize_register($wp_customize) {
    
    // Sección: Información de contacto
    $wp_customize->add_section('minimal_seo_contact', array(
        'title' => __('Información de Contacto', 'minimal-seo'),
        'priority' => 30,
    ));
    
    // Email
    $wp_customize->add_setting('minimal_seo_email', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('minimal_seo_email', array(
        'label' => __('Email', 'minimal-seo'),
        'section' => 'minimal_seo_contact',
        'type' => 'email',
    ));
    
    // Teléfono
    $wp_customize->add_setting('minimal_seo_phone', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('minimal_seo_phone', array(
        'label' => __('Teléfono', 'minimal-seo'),
        'section' => 'minimal_seo_contact',
        'type' => 'text',
    ));
    
    // Redes sociales
    $social_networks = array(
        'facebook' => 'Facebook',
        'twitter' => 'Twitter',
        'linkedin' => 'LinkedIn',
        'instagram' => 'Instagram',
        'youtube' => 'YouTube',
    );
    
    foreach ($social_networks as $network => $label) {
        $wp_customize->add_setting('minimal_seo_' . $network, array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        
        $wp_customize->add_control('minimal_seo_' . $network, array(
            'label' => $label . ' URL',
            'section' => 'minimal_seo_contact',
            'type' => 'url',
        ));
    }
    
    // Sección: SEO
    $wp_customize->add_section('minimal_seo_settings', array(
        'title' => __('Configuración SEO', 'minimal-seo'),
        'priority' => 40,
    ));
    
    // Google Analytics ID
    $wp_customize->add_setting('minimal_seo_ga_id', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('minimal_seo_ga_id', array(
        'label' => __('Google Analytics ID', 'minimal-seo'),
        'description' => __('Ejemplo: G-XXXXXXXXXX', 'minimal-seo'),
        'section' => 'minimal_seo_settings',
        'type' => 'text',
    ));
    
}
add_action('customize_register', 'minimal_seo_customize_register');

/**
 * Añadir Google Analytics al head
 */
function minimal_seo_add_google_analytics() {
    $ga_id = get_theme_mod('minimal_seo_ga_id');
    
    if (empty($ga_id)) {
        return;
    }
    ?>
    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr($ga_id); ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?php echo esc_js($ga_id); ?>');
    </script>
    <?php
}
add_action('wp_head', 'minimal_seo_add_google_analytics');