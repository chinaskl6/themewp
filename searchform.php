<?php
/**
 * Formulario de búsqueda
 * 
 * @package MinimalSEO
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label for="search-input" class="screen-reader-text">
        <?php esc_html_e('Buscar:', 'minimal-seo'); ?>
    </label>
    <div class="search-form-inner">
        <input 
            type="search" 
            id="search-input"
            class="search-field" 
            placeholder="<?php esc_attr_e('Buscar...', 'minimal-seo'); ?>" 
            value="<?php echo get_search_query(); ?>" 
            name="s"
            required
        />
        <button type="submit" class="search-submit">
            <span class="screen-reader-text"><?php esc_html_e('Buscar', 'minimal-seo'); ?></span>
            <span aria-hidden="true">🔍</span>
        </button>
    </div>
</form>

<style>
.search-form {
    width: 100%;
    max-width: 600px;
    margin: 0 auto;
}

.search-form-inner {
    display: flex;
    gap: 0.5rem;
}

.search-field {
    flex: 1;
    padding: 0.75rem 1rem;
    border: 1px solid var(--color-border);
    border-radius: var(--border-radius);
    font-size: 1rem;
    font-family: inherit;
}

.search-field:focus {
    outline: none;
    border-color: var(--color-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.search-submit {
    padding: 0.75rem 1.5rem;
    background-color: var(--color-primary);
    color: white;
    border: none;
    border-radius: var(--border-radius);
    cursor: pointer;
    font-size: 1.25rem;
    transition: background-color var(--transition-fast);
}

.search-submit:hover {
    background-color: var(--color-primary-hover);
}
</style>