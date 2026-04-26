<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * FleexKit Nav Widget
 * 
 * A professional navigation menu widget for Elementor.
 */
class FleexKit_Nav_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'fleexkit-nav'; }
    public function get_title()      { return __( 'FleexKit Nav', 'fleexkit' ); }
    public function get_icon()       { return 'eicon-nav-menu'; }
    public function get_categories() { return [ 'fleexkit' ]; }
    
    public function get_style_depends()  { return [ 'fleexkit-nav' ]; }
    public function get_script_depends() { return [ 'fleexkit-nav' ]; }

    protected function register_controls() {

        // --- Content Tab ---
        $this->start_controls_section(
            'section_layout',
            [
                'label' => __( 'Layout', 'fleexkit' ),
            ]
        );

        $menus = $this->get_available_menus();
        if ( ! empty( $menus ) ) {
            $this->add_control(
                'menu',
                [
                    'label'   => __( 'Menu', 'fleexkit' ),
                    'type'    => \Elementor\Controls_Manager::SELECT,
                    'options' => $menus,
                    'default' => array_keys( $menus )[0],
                    'save_default' => true,
                ]
            );
        } else {
            $this->add_control(
                'menu_error',
                [
                    'type' => \Elementor\Controls_Manager::RAW_HTML,
                    'raw'  => '<strong>' . __( 'No menus found.', 'fleexkit' ) . '</strong><br>' . sprintf( __( 'Go to <a href="%s" target="_blank">Menus page</a> to create one.', 'fleexkit' ), admin_url( 'nav-menus.php' ) ),
                ]
            );
        }

        $this->add_control(
            'layout',
            [
                'label'   => __( 'Layout', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'horizontal',
                'options' => [
                    'horizontal' => __( 'Horizontal', 'fleexkit' ),
                    'vertical'   => __( 'Vertical', 'fleexkit' ),
                    'dropdown'   => __( 'Dropdown', 'fleexkit' ),
                ],
                'prefix_class' => 'fleexkit-nav-layout-',
            ]
        );

        $this->add_control(
            'pointer',
            [
                'label'   => __( 'Pointer', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'none',
                'options' => [
                    'none'      => __( 'None', 'fleexkit' ),
                    'underline' => __( 'Underline', 'fleexkit' ),
                    'overline'  => __( 'Overline', 'fleexkit' ),
                    'framed'    => __( 'Framed', 'fleexkit' ),
                ],
            ]
        );

        $this->add_control(
            'animation',
            [
                'label'   => __( 'Animation', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'fade',
                'options' => [
                    'fade' => __( 'Fade', 'fleexkit' ),
                    'grow' => __( 'Grow', 'fleexkit' ),
                ],
                'condition' => [
                    'pointer!' => 'none',
                ],
            ]
        );

        $this->end_controls_section();

        // --- Mobile Settings ---
        $this->start_controls_section(
            'section_mobile',
            [
                'label' => __( 'Mobile Settings', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'breakpoint',
            [
                'label'   => __( 'Breakpoint', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'tablet',
                'options' => [
                    'tablet' => __( 'Tablet (1024px)', 'fleexkit' ),
                    'mobile' => __( 'Mobile (768px)',  'fleexkit' ),
                    'none'   => __( 'None', 'fleexkit' ),
                ],
            ]
        );

        $this->add_control(
            'full_width',
            [
                'label'        => __( 'Full Width', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'Yes', 'fleexkit' ),
                'label_off'    => __( 'No', 'fleexkit' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'toggle_icon',
            [
                'label'   => __( 'Toggle Icon', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value'   => 'fas fa-bars',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $this->add_control(
            'close_icon',
            [
                'label'   => __( 'Close Icon', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value'   => 'fas fa-times',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $this->end_controls_section();

        // --- Style Tab: Main Menu ---
        $this->start_controls_section(
            'section_style_main',
            [
                'label' => __( 'Main Menu', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'menu_typography',
                'selector' => '{{WRAPPER}} .fleexkit-nav .menu-item a',
            ]
        );

        $this->start_controls_tabs( 'tabs_menu_item_style' );

        $this->start_controls_tab(
            'tab_menu_item_normal',
            [
                'label' => __( 'Normal', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'color_menu_item',
            [
                'label'     => __( 'Text Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-nav .menu-item a' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_menu_item_hover',
            [
                'label' => __( 'Hover', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'color_menu_item_hover',
            [
                'label'     => __( 'Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-nav .menu-item a:hover' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .fleexkit-nav .menu-item:hover > a' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_menu_item_active',
            [
                'label' => __( 'Active', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'color_menu_item_active',
            [
                'label'     => __( 'Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-nav .menu-item.current-menu-item a' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'padding_menu_item',
            [
                'label'      => __( 'Padding', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .fleexkit-nav .menu-item a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'space_between_items',
            [
                'label'     => __( 'Space Between', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [ 'min' => 0, 'max' => 100 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-nav .menu-item:not(:last-child)' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}}.fleexkit-nav-layout-vertical .fleexkit-nav .menu-item:not(:last-child)' => 'margin-bottom: {{SIZE}}{{UNIT}}; margin-right: 0;',
                ],
            ]
        );

        $this->end_controls_section();

        // --- Style Tab: Dropdown ---
        $this->start_controls_section(
            'section_style_dropdown',
            [
                'label' => __( 'Dropdown', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'dropdown_bg_color',
            [
                'label'     => __( 'Background Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-nav .sub-menu' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'submenu_typography',
                'label'    => __( 'Typography', 'fleexkit' ),
                'selector' => '{{WRAPPER}} .fleexkit-nav .sub-menu a',
            ]
        );

        $this->start_controls_tabs( 'tabs_submenu_item_style' );

        $this->start_controls_tab(
            'tab_submenu_item_normal',
            [
                'label' => __( 'Normal', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'color_submenu_item',
            [
                'label'     => __( 'Text Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-nav .sub-menu a' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_submenu_item_hover',
            [
                'label' => __( 'Hover', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'color_submenu_item_hover',
            [
                'label'     => __( 'Text Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-nav .sub-menu a:hover' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .fleexkit-nav .sub-menu .menu-item:hover > a' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'bg_submenu_item_hover',
            [
                'label'     => __( 'Background Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-nav .sub-menu a:hover' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'padding_submenu_item',
            [
                'label'      => __( 'Padding', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .fleexkit-nav .sub-menu a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'dropdown_border_radius',
            [
                'label'      => __( 'Border Radius', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .fleexkit-nav .sub-menu' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'dropdown_box_shadow',
                'selector' => '{{WRAPPER}} .fleexkit-nav .sub-menu',
            ]
        );

        $this->end_controls_section();

        // --- Style Tab: Mobile Menu ---
        $this->start_controls_section(
            'section_style_mobile_menu',
            [
                'label' => __( 'Mobile Menu', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'mobile_menu_bg_color',
            [
                'label'     => __( 'Background Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-nav-mobile' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'mobile_menu_padding',
            [
                'label'      => __( 'Drawer Padding', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .fleexkit-nav-mobile' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'mobile_menu_items_heading',
            [
                'label'     => __( 'Menu Items', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'mobile_menu_typography',
                'selector' => '{{WRAPPER}} .fleexkit-nav-mobile .menu-item a',
            ]
        );

        $this->add_control(
            'mobile_menu_item_color',
            [
                'label'     => __( 'Item Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-nav-mobile .menu-item a' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .fleexkit-nav-mobile .fk-nav-submenu-toggle' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'mobile_menu_item_padding',
            [
                'label'      => __( 'Item Padding', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .fleexkit-nav-mobile .menu-item a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // --- Style Tab: Mobile Toggle ---
        $this->start_controls_section(
            'section_style_toggle',
            [
                'label' => __( 'Mobile Toggle', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'heading_hamburger',
            [
                'label' => __( 'Hamburger Icon', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'toggle_size',
            [
                'label'     => __( 'Size', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [ 'min' => 10, 'max' => 200 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-nav-toggle' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} .fleexkit-nav-toggle svg' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                ],
            ]
        );

        $this->add_control(
            'toggle_color',
            [
                'label'     => __( 'Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-nav-toggle' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'toggle_bg_color',
            [
                'label'     => __( 'Background Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-nav-toggle' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'heading_close',
            [
                'label'     => __( 'Close Icon', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'close_size',
            [
                'label'     => __( 'Size', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [ 'min' => 10, 'max' => 200 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-nav-close' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} .fleexkit-nav-close svg' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                ],
            ]
        );

        $this->add_control(
            'close_color',
            [
                'label'     => __( 'Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-nav-close' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        if ( empty( $settings['menu'] ) ) return;

        $wrapper_classes = [ 'fleexkit-nav-wrapper' ];
        $wrapper_classes[] = 'fk-nav-pointer-' . $settings['pointer'];
        $wrapper_classes[] = 'fk-nav-breakpoint-' . $settings['breakpoint'];
        
        if ( $settings['full_width'] === 'yes' ) {
            $wrapper_classes[] = 'fk-nav-mobile-full-width';
        }

        ?>
        <div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
            
            <button class="fleexkit-nav-toggle" aria-label="Open Menu">
                <?php \Elementor\Icons_Manager::render_icon( $settings['toggle_icon'], [ 'aria-hidden' => 'true' ] ); ?>
            </button>

            <!-- Desktop Menu -->
            <nav class="fleexkit-nav-desktop">
                <?php
                wp_nav_menu( [
                    'menu'       => $settings['menu'],
                    'container'  => false,
                    'menu_class' => 'fleexkit-nav fleexkit-nav-' . $settings['layout'],
                    'walker'     => new FleexKit_Nav_Walker(),
                    'fallback_cb' => false,
                ] );
                ?>
            </nav>

            <!-- Mobile Menu (Drawer) -->
            <div class="fleexkit-nav-mobile">
                <div class="fleexkit-nav-close">
                    <?php \Elementor\Icons_Manager::render_icon( $settings['close_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                </div>
                <?php
                wp_nav_menu( [
                    'menu'       => $settings['menu'],
                    'container'  => false,
                    'menu_class' => 'fleexkit-nav fleexkit-nav-vertical',
                    'walker'     => new FleexKit_Nav_Walker(),
                    'fallback_cb' => false,
                ] );
                ?>
            </div>
        </div>
        <?php
    }

    private function get_available_menus() {
        $menus = wp_get_nav_menus();
        $options = [];

        foreach ( $menus as $menu ) {
            $options[ $menu->slug ] = $menu->name;
        }

        return $options;
    }
}

/**
 * Custom Walker for FleexKit Nav Menu
 */
class FleexKit_Nav_Walker extends \Walker_Nav_Menu {
    
    public function start_el( &$output, $item, $depth = 0, $args = [], $id = 0 ) {
        $indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

        $classes = empty( $item->classes ) ? [] : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;

        // Add standard WP classes if needed
        $class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth ) );
        $class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

        $output .= $indent . '<li' . $class_names . '>';

        $atts = [];
        $atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
        $atts['target'] = ! empty( $item->target )     ? $item->target     : '';
        $atts['rel']    = ! empty( $item->xfn )        ? $item->xfn        : '';
        $atts['href']   = ! empty( $item->url )        ? $item->url        : '';

        $atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( ! empty( $value ) ) {
                $value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $title = apply_filters( 'the_title', $item->title, $item->ID );

        $item_output = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= $args->link_before . $title . $args->link_after;
        $item_output .= '</a>';

        // Add dropdown toggle for items with children
        if ( in_array( 'menu-item-has-children', $classes ) ) {
            $item_output .= '<span class="fk-nav-submenu-toggle"><i class="fas fa-chevron-down"></i></span>';
        }

        $item_output .= $args->after;

        $output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
    }
}
