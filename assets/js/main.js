/**
 * Minimal SEO Theme - Main JavaScript
 * Optimizado para rendimiento
 */

(function() {
    'use strict';
    
    /**
     * Toggle del menú móvil
     */
    function initMobileMenu() {
        const menuToggle = document.querySelector('.menu-toggle');
        const navigation = document.querySelector('.main-navigation');
        
        if (!menuToggle || !navigation) return;
        
        menuToggle.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !isExpanded);
            navigation.classList.toggle('toggled');
        });
        
        // Cerrar menú al hacer clic fuera
        document.addEventListener('click', function(event) {
            if (!navigation.contains(event.target) && navigation.classList.contains('toggled')) {
                menuToggle.setAttribute('aria-expanded', 'false');
                navigation.classList.remove('toggled');
            }
        });
    }
    
    /**
     * Smooth scroll para enlaces internos
     */
    function initSmoothScroll() {
        const links = document.querySelectorAll('a[href^="#"]');
        
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    e.preventDefault();
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }
    
    /**
     * Lazy loading de imágenes (fallback para navegadores antiguos)
     */
    function initLazyLoading() {
        if ('loading' in HTMLImageElement.prototype) {
            // El navegador soporta lazy loading nativo
            return;
        }
        
        // Fallback para navegadores sin soporte nativo
        const images = document.querySelectorAll('img[loading="lazy"]');
        
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                        }
                        img.removeAttribute('loading');
                        imageObserver.unobserve(img);
                    }
                });
            });
            
            images.forEach(function(img) {
                imageObserver.observe(img);
            });
        } else {
            // Cargar todas las imágenes si no hay soporte para IntersectionObserver
            images.forEach(function(img) {
                if (img.dataset.src) {
                    img.src = img.dataset.src;
                }
            });
        }
    }
    
    /**
     * Añadir atributo rel a enlaces externos
     */
    function initExternalLinks() {
        const links = document.querySelectorAll('a[href^="http"]');
        const currentDomain = window.location.hostname;
        
        links.forEach(link => {
            const linkDomain = new URL(link.href).hostname;
            if (linkDomain !== currentDomain) {
                link.setAttribute('rel', 'noopener noreferrer');
                // Opcional: añadir indicador visual
                link.classList.add('external-link');
            }
        });
    }
    
    /**
     * Inicialización cuando el DOM está listo
     */
    function init() {
        initMobileMenu();
        initSmoothScroll();
        initLazyLoading();
        initExternalLinks();
        
        // Evento personalizado para cuando todo está cargado
        document.dispatchEvent(new Event('minimalSeoReady'));
    }
    
    // Ejecutar cuando el DOM esté listo
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
    
})();