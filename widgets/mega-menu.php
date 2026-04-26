<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class FleexKit_Mega_Menu_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'fleexkit-mega-menu'; }
    public function get_title()      { return __( 'FleexKit Mega Menu', 'fleexkit' ); }
    public function get_icon()       { return 'eicon-mega-menu'; }
    public function get_categories() { return [ 'fleexkit' ]; }
    public function get_keywords()   { return [ 'menu', 'mega', 'nav', 'navigation', 'responsive' ]; }

    private function get_elementor_templates() {
        $templates = get_posts( [
            'post_type'      => [ 'elementor_library', 'fleexkit_theme' ],
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        ] );
        
        $options = [ '0' => __( '— Select Template —', 'fleexkit' ) ];
        foreach ( $templates as $t ) {
            $options[ $t->ID ] = $t->post_title . ' (' . $t->post_type . ')';
        }
        return $options;
    }

    protected function register_controls() {

        // --- Menu Items ---
        $this->start_controls_section(
            'section_items',
            [
                'label' => __( 'Menu Items', 'fleexkit' ),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'title',
            [
                'label'       => __( 'Title', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'Menu Item', 'fleexkit' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'link',
            [
                'label' => __( 'Link', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::URL,
                'dynamic' => [ 'active' => true ],
                'default' => [ 'url' => '#' ],
            ]
        );
        
        $repeater->add_control(
            'icon',
            [
                'label' => __( 'Icon', 'fleexkit' ),
                'type' => \Elementor\Controls_Manager::ICONS,
            ]
        );

        $repeater->add_control(
            'enable_mega',
            [
                'label'        => __( 'Enable Mega Menu', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'Yes', 'fleexkit' ),
                'label_off'    => __( 'No', 'fleexkit' ),
                'return_value' => 'yes',
                'default'      => '',
                'separator'    => 'before',
            ]
        );

        $repeater->add_control(
            'template_id',
            [
                'label'     => __( 'Select Template', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => $this->get_elementor_templates(),
                'default'   => '0',
                'condition' => [ 'enable_mega' => 'yes' ],
            ]
        );

        $repeater->add_control(
            'mega_width',
            [
                'label'     => __( 'Mega Menu Width', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'content'  => __( 'Content Width (Match Menu Container)', 'fleexkit' ),
                    'full'     => __( 'Full Viewport Width (100vw)', 'fleexkit' ),
                    'custom'   => __( 'Custom Width', 'fleexkit' ),
                ],
                'default'   => 'content',
                'condition' => [ 'enable_mega' => 'yes' ],
            ]
        );

        $repeater->add_control(
            'custom_width_val',
            [
                'label'      => __( 'Custom Width', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'vw' ],
                'range'      => [
                    'px' => [ 'min' => 200, 'max' => 1200 ],
                ],
                'default'    => [ 'unit' => 'px', 'size' => 600 ],
                'selectors'  => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .fk-mega-menu-dropdown-wrapper' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'enable_mega' => 'yes',
                    'mega_width'  => 'custom'
                ],
            ]
        );

        $this->add_control(
            'items',
            [
                'label'       => __( 'Menu Items', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [ 'title' => __( 'Home', 'fleexkit' ), 'link' => ['url' => '#'] ],
                    [ 'title' => __( 'Services (Mega)', 'fleexkit' ), 'link' => ['url' => '#'] ],
                    [ 'title' => __( 'About', 'fleexkit' ), 'link' => ['url' => '#'] ],
                    [ 'title' => __( 'Contact', 'fleexkit' ), 'link' => ['url' => '#'] ],
                ],
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->end_controls_section();

        // --- Layout Options ---
        $this->start_controls_section(
            'section_layout',
            [
                'label' => __( 'Menu Layout', 'fleexkit' ),
            ]
        );

        $this->add_responsive_control(
            'alignment',
            [
                'label'   => __( 'Alignment', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [ 'title' => __( 'Left', 'fleexkit' ), 'icon' => 'eicon-text-align-left' ],
                    'center'     => [ 'title' => __( 'Center', 'fleexkit' ), 'icon' => 'eicon-text-align-center' ],
                    'flex-end'   => [ 'title' => __( 'Right', 'fleexkit' ), 'icon' => 'eicon-text-align-right' ],
                    'space-between'   => [ 'title' => __( 'Justify', 'fleexkit' ), 'icon' => 'eicon-text-align-justify' ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .fk-mega-menu-list' => 'justify-content: {{VALUE}};',
                ],
                'default' => 'center'
            ]
        );

        $this->add_responsive_control(
            'space_between',
            [
                'label'      => __( 'Space Between Items', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-mega-menu-list' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // --- Mobile Setup ---
        $this->start_controls_section(
            'section_mobile',
            [
                'label' => __( 'Mobile Layout', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'breakpoint',
            [
                'label'   => __( 'Mobile Breakpoint', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    '1024' => __( 'Tablet (< 1024px)', 'fleexkit' ),
                    '768'  => __( 'Mobile (< 768px)', 'fleexkit' ),
                    'none' => __( 'None', 'fleexkit' ),
                ],
                'default' => '1024',
            ]
        );

        $this->end_controls_section();

        // --- STYLE: Top Level Items ---
        $this->start_controls_section(
            'section_style_main_menu',
            [
                'label' => __( 'Main Menu Items', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'menu_typography',
                'selector' => '{{WRAPPER}} .fk-mega-menu-link',
            ]
        );

        $this->start_controls_tabs( 'tabs_menu_item_style' );

        $this->start_controls_tab( 'tab_normal', [ 'label' => __( 'Normal', 'fleexkit' ) ] );
        $this->add_control(
            'menu_color',
            [
                'label'     => __( 'Text Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-mega-menu-link' => 'color: {{VALUE}};' ],
                'default'   => '#333333'
            ]
        );
        $this->end_controls_tab();

        $this->start_controls_tab( 'tab_hover', [ 'label' => __( 'Hover', 'fleexkit' ) ] );
        $this->add_control(
            'menu_color_hover',
            [
                'label'     => __( 'Text Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-mega-menu-link:hover' => 'color: {{VALUE}};' ],
                'default'   => '#FF5A5F'
            ]
        );
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'menu_padding',
            [
                'label'      => __( 'Padding', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em' ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-mega-menu-link' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'  => 'before'
            ]
        );

        $this->end_controls_section();

        // --- STYLE: Dropdown Container ---
        $this->start_controls_section(
            'section_style_dropdown',
            [
                'label' => __( 'Mega Menu Dropdown', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'dropdown_bg',
            [
                'label'     => __( 'Background Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-mega-menu-dropdown-wrapper' => 'background-color: {{VALUE}};' ],
                'default'   => '#ffffff'
            ]
        );

        $this->add_responsive_control(
            'dropdown_padding',
            [
                'label'      => __( 'Padding', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-mega-menu-dropdown-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'dropdown_radius',
            [
                'label'      => __( 'Border Radius', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors'  => [
                    '{{WRAPPER}} .fk-mega-menu-dropdown-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'dropdown_shadow',
                'selector' => '{{WRAPPER}} .fk-mega-menu-dropdown-wrapper',
            ]
        );

        $this->end_controls_section();

        // --- STYLE: Mobile Drawer ---
        $this->start_controls_section(
            'section_style_mobile',
            [
                'label' => __( 'Mobile Drawer', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'mobile_drawer_bg',
            [
                'label'     => __( 'Background Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-mega-menu-mobile-container' => 'background-color: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'mobile_toggle_color',
            [
                'label'     => __( 'Toggle Icons Color (Open/Close)', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-mega-menu-toggle, {{WRAPPER}} .fk-mega-menu-close' => 'color: {{VALUE}};' ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $id = $this->get_id();
        $breakpoint = $settings['breakpoint'];
        
        ?>
        <nav class="fk-mega-menu-widget" id="fk-mega-<?php echo esc_attr( $id ); ?>" data-breakpoint="<?php echo esc_attr( $breakpoint ); ?>">
            
            <button class="fk-mega-menu-toggle" aria-label="Open Menu">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="fk-mega-menu-mobile-overlay"></div>
            
            <div class="fk-mega-menu-mobile-container">
                <button class="fk-mega-menu-close" aria-label="Close Menu">
                    <i class="fas fa-times"></i>
                </button>
                
                <ul class="fk-mega-menu-list">
                    <?php 
                    if ( !empty( $settings['items'] ) ) {
                        foreach ( $settings['items'] as $index => $item ) {
                            
                            $is_mega = ( $item['enable_mega'] === 'yes' && !empty( $item['template_id'] ) );
                            $width_class = 'fk-mega-width-none';
                            
                            if ( $is_mega ) {
                                $width_class = 'fk-mega-width-' . $item['mega_width'];
                            }
                            
                            $li_classes = [ 'fk-mega-menu-item', 'elementor-repeater-item-' . $item['_id'], $width_class ];
                            if ( $is_mega ) $li_classes[] = 'fk-has-mega-menu';
                            
                            // Link
                            $link_url = !empty( $item['link']['url'] ) ? $item['link']['url'] : '#';
                            $target = !empty( $item['link']['is_external'] ) ? ' target="_blank"' : '';
                            $rel    = !empty( $item['link']['nofollow'] ) ? ' rel="nofollow"' : '';
                            ?>
                            <li class="<?php echo esc_attr( implode( ' ', $li_classes ) ); ?>">
                                <a href="<?php echo esc_url( $link_url ); ?>" class="fk-mega-menu-link" <?php echo $target . $rel; ?>>
                                    <?php 
                                    if ( !empty( $item['icon']['value'] ) ) {
                                        echo '<span class="fk-mega-icon" style="margin-right: 8px;">';
                                        \Elementor\Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] );
                                        echo '</span>';
                                    }
                                    echo wp_kses_post( $item['title'] ); 
                                    
                                    if ( $is_mega ) {
                                        echo '<i class="fas fa-chevron-down fk-indicator"></i>';
                                    }
                                    ?>
                                </a>
                                
                                <?php if ( $is_mega ) : 
                                    $template_id = $item['template_id'];
                                    
                                    // Inject CSS for the template
                                    if ( class_exists( '\Elementor\Core\Files\CSS\Post' ) ) {
                                        $css_file = \Elementor\Core\Files\CSS\Post::create( $template_id );
                                        $css_file->enqueue();
                                    }
                                    $builder_content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $template_id );
                                ?>
                                    <div class="fk-mega-menu-dropdown-wrapper">
                                        <?php echo $builder_content; ?>
                                    </div>
                                <?php endif; ?>
                            </li>
                            <?php
                        }
                    }
                    ?>
                </ul>
            </div>
        </nav>

        <style>
            /* Base Reset & Variables */
            #fk-mega-<?php echo $id; ?> {
                position: relative;
                width: 100%;
            }
            .fk-mega-menu-list {
                display: flex;
                flex-wrap: wrap;
                list-style: none;
                margin: 0;
                padding: 0;
                /* By default relative, so content-width dropdowns hook onto the ul */
                position: relative; 
            }
            .fk-mega-menu-item {
                list-style: none;
                padding: 0;
                margin: 0;
            }
            .fk-mega-menu-link {
                display: flex;
                align-items: center;
                text-decoration: none;
                transition: all 0.3s;
                position: relative;
            }
            .fk-mega-menu-link .fk-indicator {
                margin-left: 8px;
                font-size: 0.8em;
                transition: transform 0.3s ease;
            }
            
            /* Toggle Buttons logic */
            .fk-mega-menu-toggle {
                display: none;
                background: none;
                border: none;
                font-size: 24px;
                cursor: pointer;
                padding: 10px 0;
            }
            .fk-mega-menu-mobile-overlay {
                display: none;
            }
            .fk-mega-menu-close {
                display: none;
            }

            /* -----------------------------
               DESKTOP LAYOUT (Not Active Mobile)
               We use JS to add .fk-mobile-active class based on Breakpoint 
            ----------------------------- */

            /* Mega Dropdown common desktop */
            .fk-mega-menu-widget:not(.fk-mobile-active) .fk-mega-menu-dropdown-wrapper {
                position: absolute;
                top: 100%;
                opacity: 0;
                visibility: hidden;
                transform: translateY(15px);
                transition: all 0.3s ease;
                background: #fff;
                box-shadow: 0px 10px 30px rgba(0,0,0,0.1);
                z-index: 999;
                /* reset standard list behaviors inside */
                text-align: left;
            }
            
            /* Hover logic desktop */
            .fk-mega-menu-widget:not(.fk-mobile-active) .fk-mega-menu-item:hover > .fk-mega-menu-dropdown-wrapper {
                opacity: 1;
                visibility: visible;
                transform: translateY(0);
            }
            .fk-mega-menu-widget:not(.fk-mobile-active) .fk-mega-menu-item:hover > .fk-mega-menu-link .fk-indicator {
                transform: rotate(180deg);
            }

            /* Width: Content (Spans entire Menu UL width) */
            .fk-mega-menu-widget:not(.fk-mobile-active) .fk-mega-width-content .fk-mega-menu-dropdown-wrapper {
                left: 0;
                right: 0;
                width: 100%;
            }

            /* Width: Full Viewport Width (100vw centered via js hook generally, or hack) */
            .fk-mega-menu-widget:not(.fk-mobile-active) .fk-mega-width-full .fk-mega-menu-dropdown-wrapper {
                /* standard hack for breaking out of containers assuming body is 100vw and overflow-x hidden */
                width: 100vw;
                left: calc(-50vw + 50%);
                box-sizing: border-box;
            }

            /* Width: Custom (Anchored specifically to to the LI) */
            .fk-mega-menu-widget:not(.fk-mobile-active) .fk-mega-width-custom {
                position: relative; /* makes dropdown absolute relative to the item */
            }
            .fk-mega-menu-widget:not(.fk-mobile-active) .fk-mega-width-custom .fk-mega-menu-dropdown-wrapper {
                left: 50%;
                transform: translate(-50%, 15px);
            }
            .fk-mega-menu-widget:not(.fk-mobile-active) .fk-mega-width-custom:hover > .fk-mega-menu-dropdown-wrapper {
                transform: translate(-50%, 0);
            }

            /* -----------------------------
               MOBILE LAYOUT (When JS adds .fk-mobile-active)
            ----------------------------- */
            .fk-mobile-active .fk-mega-menu-toggle {
                display: block;
            }
            
            /* Overlay */
            .fk-mobile-active .fk-mega-menu-mobile-overlay.active {
                display: block;
                position: fixed;
                top: 0; left: 0; width: 100vw; height: 100vh;
                background: rgba(0,0,0,0.5);
                z-index: 9998;
            }

            /* Container Drawer */
            .fk-mobile-active .fk-mega-menu-mobile-container {
                position: fixed;
                top: 0;
                right: -100%;
                width: 320px;
                max-width: 100vw;
                height: 100vh;
                background: #fff;
                z-index: 9999;
                transition: right 0.4s cubic-bezier(0.77, 0, 0.175, 1);
                overflow-y: auto;
                overflow-x: hidden;
            }
            .fk-mobile-active.fk-drawer-open .fk-mega-menu-mobile-container {
                right: 0;
                box-shadow: -10px 0 30px rgba(0,0,0,0.15);
            }

            /* Inside Mobile Drawer */
            .fk-mobile-active .fk-mega-menu-close {
                display: block;
                background: none;
                border: none;
                font-size: 24px;
                width: 100%;
                padding: 20px;
                text-align: right;
                cursor: pointer;
            }
            .fk-mobile-active .fk-mega-menu-list {
                flex-direction: column;
                align-items: stretch !important;
                padding: 0 20px 20px 20px;
                gap: 0 !important;
            }
            .fk-mobile-active .fk-mega-menu-item {
                position: static !important;
                width: 100%;
            }
            .fk-mobile-active .fk-mega-menu-link {
                width: 100%;
                justify-content: space-between;
                padding: 15px 0;
                border-bottom: 1px solid #f0f0f0;
            }

            /* Accordion Logic Mobile */
            .fk-mobile-active .fk-mega-menu-dropdown-wrapper {
                position: static !important;
                opacity: 1 !important;
                visibility: visible !important;
                transform: none !important;
                display: none; /* hidden by default in accordion */
                width: 100% !important;
                left: auto !important; right: auto !important;
                box-shadow: none !important;
                background: transparent;
                padding-left: 10px;
            }
            /* Active class attached via JS clicks */
            .fk-mobile-active .fk-mega-menu-item.fk-accordion-active .fk-mega-menu-dropdown-wrapper {
                display: block;
                animation: fkFadeIn 0.3s ease;
            }
            .fk-mobile-active .fk-mega-menu-item.fk-accordion-active .fk-mega-menu-link {
                color: var(--e-global-color-primary, #FF5A5F); /* typical fallback highlight */
            }
            .fk-mobile-active .fk-mega-menu-item.fk-accordion-active .fk-indicator {
                transform: rotate(180deg);
            }

            @keyframes fkFadeIn {
                from { opacity: 0; transform: translateY(-5px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>

        <script>
        (function() {
            var widgetId = 'fk-mega-<?php echo esc_js( $id ); ?>';
            var widgetConfig = document.getElementById(widgetId);
            if(!widgetConfig) return;

            var breakpoint = parseInt(widgetConfig.getAttribute('data-breakpoint'), 10);
            
            var toggleBtn = widgetConfig.querySelector('.fk-mega-menu-toggle');
            var closeBtn = widgetConfig.querySelector('.fk-mega-menu-close');
            var overlay = widgetConfig.querySelector('.fk-mega-menu-mobile-overlay');
            
            // Setup Breakpoint Listener
            function onResize() {
                if ( !breakpoint ) {
                    widgetConfig.classList.remove('fk-mobile-active');
                    closeMobileMenu();
                    return;
                }
                if ( window.innerWidth <= breakpoint ) {
                    widgetConfig.classList.add('fk-mobile-active');
                } else {
                    widgetConfig.classList.remove('fk-mobile-active');
                    closeMobileMenu();
                }
            }
            
            window.addEventListener('resize', onResize);
            onResize(); // Init

            // Actions
            function openMobileMenu() {
                widgetConfig.classList.add('fk-drawer-open');
                if(overlay) overlay.classList.add('active');
            }
            function closeMobileMenu() {
                widgetConfig.classList.remove('fk-drawer-open');
                if(overlay) overlay.classList.remove('active');
            }

            if(toggleBtn) toggleBtn.addEventListener('click', openMobileMenu);
            if(closeBtn) closeBtn.addEventListener('click', closeMobileMenu);
            if(overlay) overlay.addEventListener('click', closeMobileMenu);

            // Accordion Logic for Mega Menu items inside Drawer
            var menuLinksWithMega = widgetConfig.querySelectorAll('.fk-mega-menu-item.fk-has-mega-menu > .fk-mega-menu-link');
            
            menuLinksWithMega.forEach(function(link) {
                link.addEventListener('click', function(e) {
                    if ( widgetConfig.classList.contains('fk-mobile-active') ) {
                        e.preventDefault(); // Prevent navigating if it's an accordion toggle in mobile
                        var li = this.closest('li');
                        
                        // Close others
                        var siblings = widgetConfig.querySelectorAll('.fk-mega-menu-item.fk-has-mega-menu');
                        siblings.forEach(function(sib) {
                            if(sib !== li) sib.classList.remove('fk-accordion-active');
                        });
                        
                        li.classList.toggle('fk-accordion-active');
                    }
                });
            });

        })();
        </script>
        <?php
    }
}
