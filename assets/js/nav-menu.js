(function($) {
    /**
     * FleexKit Nav Handler
     */
    const FleexKitNavHandler = ($scope) => {
        const wrapper = $scope.find('.fleexkit-nav-wrapper');
        const toggle = wrapper.find('.fleexkit-nav-toggle');
        const close = wrapper.find('.fleexkit-nav-close');
        const mobileMenu = wrapper.find('.fleexkit-nav-mobile');
        
        if (toggle.length && mobileMenu.length) {
            toggle.on('click', function(e) {
                e.preventDefault();
                wrapper.addClass('fk-mobile-menu-active');
                $('body').css('overflow', 'hidden');
            });
        }
        
        if (close.length && mobileMenu.length) {
            close.on('click', function(e) {
                e.preventDefault();
                wrapper.removeClass('fk-mobile-menu-active');
                $('body').css('overflow', '');
            });
        }

        // Handle mobile sub-menus (Toggle when clicking icon OR text)
        const mobileLinks = wrapper.find('.fleexkit-nav-mobile .menu-item-has-children > a');
        const submenuToggles = wrapper.find('.fleexkit-nav-mobile .fk-nav-submenu-toggle');
        
        const toggleSubmenu = function(item, btn) {
            const subMenu = item.find('> .sub-menu');
            if (subMenu.length) {
                const isOpen = subMenu.is(':visible');
                subMenu.slideToggle(300);
                btn.css({
                    'transform': isOpen ? 'rotate(0deg)' : 'rotate(180deg)',
                    'transition': 'transform 0.3s ease'
                });
            }
        };

        mobileLinks.on('click', function(e) {
            e.preventDefault();
            const item = $(this).closest('.menu-item-has-children');
            const btn = item.find('> .fk-nav-submenu-toggle');
            toggleSubmenu(item, btn);
        });

        submenuToggles.on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const item = $(this).closest('.menu-item-has-children');
            toggleSubmenu(item, $(this));
        });
    };

    // Initialize the handler when Elementor is ready
    $(window).on('elementor/frontend/init', () => {
        elementorFrontend.hooks.addAction('frontend/element_ready/fleexkit-nav.default', FleexKitNavHandler);
    });
})(jQuery);
