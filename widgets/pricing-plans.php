<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class FleexKit_Pricing_Plans_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'fleexkit-pricing-plans'; }
    public function get_title()      { return __( 'FleexKit Pricing Plans', 'fleexkit' ); }
    public function get_icon()       { return 'eicon-price-table'; }
    public function get_categories() { return [ 'fleexkit' ]; }
    public function get_keywords()   { return [ 'pricing', 'plans', 'table', 'monthly', 'yearly', 'toggle' ]; }

    protected function register_controls() {

        // --- Global Settings ---
        $this->start_controls_section(
            'section_global_settings',
            [
                'label' => __( 'Global Settings', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'show_toggle',
            [
                'label'        => __( 'Show Pricing Toggle', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'Show', 'fleexkit' ),
                'label_off'    => __( 'Hide', 'fleexkit' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'monthly_label',
            [
                'label'     => __( 'Monthly Label', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => __( 'Monthly', 'fleexkit' ),
                'condition' => [ 'show_toggle' => 'yes' ],
            ]
        );

        $this->add_control(
            'yearly_label',
            [
                'label'     => __( 'Yearly Label', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => __( 'Yearly', 'fleexkit' ),
                'condition' => [ 'show_toggle' => 'yes' ],
            ]
        );

        $this->add_control(
            'currency_symbol',
            [
                'label'   => __( 'Currency Symbol', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => '$',
            ]
        );

        $this->add_control(
            'global_feature_icon',
            [
                'label'   => __( 'Features Icon', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value'   => 'fas fa-star', // Sparkle/star fallback
                    'library' => 'solid',
                ],
            ]
        );

        $this->add_control(
            'global_btn_icon',
            [
                'label'   => __( 'Button Icon', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value'   => 'fas fa-arrow-right',
                    'library' => 'solid',
                ],
            ]
        );

        $this->add_responsive_control(
            'columns',
            [
                'label'           => __( 'Columns', 'fleexkit' ),
                'type'            => \Elementor\Controls_Manager::SELECT,
                'options'         => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                ],
                'default'         => '3',
                'tablet_default'  => '2',
                'mobile_default'  => '1',
                'selectors'       => [
                    '{{WRAPPER}} .fk-pricing-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
            ]
        );

        $this->end_controls_section();

        // --- Pricing Plans Repeater ---
        $this->start_controls_section(
            'section_plans',
            [
                'label' => __( 'Pricing Plans', 'fleexkit' ),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'is_highlighted',
            [
                'label'        => __( 'Highlight Card?', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $repeater->add_control(
            'badge_text',
            [
                'label'   => __( 'Badge Text', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Starter', 'fleexkit' ),
            ]
        );
        $repeater->add_control(
            'badge_icon',
            [
                'label'   => __( 'Badge Icon', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::ICONS,
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label'       => __( 'Title', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'Startups Plan', 'fleexkit' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'subtitle',
            [
                'label'       => __( 'Subtitle', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'Best For Small businesses', 'fleexkit' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'monthly_price',
            [
                'label'   => __( 'Monthly Price', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => '2500',
            ]
        );

        $repeater->add_control(
            'yearly_price',
            [
                'label'   => __( 'Yearly Price', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => '25000',
            ]
        );

        $repeater->add_control(
            'price_suffix',
            [
                'label'   => __( 'Price Suffix', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => '/month',
            ]
        );

        $repeater->add_control(
            'features',
            [
                'label'       => __( 'Features (One per line)', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => "Social media management\nEmail marketing campaigns\nMonthly performance report\nStrategy consultation",
                'description' => __( 'Hit enter to add a new feature line.', 'fleexkit' ),
            ]
        );

        $repeater->add_control(
            'btn_text',
            [
                'label'   => __( 'Button Text', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Let\'s Get Started', 'fleexkit' ),
            ]
        );

        $repeater->add_control(
            'btn_link',
            [
                'label' => __( 'Button Link', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::URL,
            ]
        );

        $repeater->add_control(
            'btn_style',
            [
                'label'   => __( 'Button Style', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'primary'   => __( 'Primary (Filled)', 'fleexkit' ),
                    'secondary' => __( 'Secondary (Outlined)', 'fleexkit' ),
                ],
                'default' => 'secondary',
            ]
        );

        $this->add_control(
            'plans',
            [
                'label'       => __( 'Plans', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'title'          => __( 'Startups Plan', 'fleexkit' ),
                        'badge_text'     => 'Starter',
                        'monthly_price'  => '2500',
                        'yearly_price'   => '25000',
                        'btn_style'      => 'primary',
                        'is_highlighted' => 'yes',
                    ],
                    [
                        'title'          => __( 'Growth Plan', 'fleexkit' ),
                        'badge_text'     => 'Popular',
                        'monthly_price'  => '5000',
                        'yearly_price'   => '50000',
                        'btn_style'      => 'secondary',
                        'is_highlighted' => '',
                    ],
                    [
                        'title'          => __( 'Enterprise Plan', 'fleexkit' ),
                        'badge_text'     => 'Recommended',
                        'monthly_price'  => '10000',
                        'yearly_price'   => '100000',
                        'btn_style'      => 'secondary',
                        'is_highlighted' => '',
                    ],
                ],
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->end_controls_section();


        // --- STYLE: Layout & Cards ---
        $this->start_controls_section(
            'section_style_layout',
            [
                'label' => __( 'Layout & Cards', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_responsive_control(
            'grid_gap',
            [
                'label'      => __( 'Grid Gap', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'default'    => [ 'unit' => 'px', 'size' => 30 ],
                'selectors'  => [ '{{WRAPPER}} .fk-pricing-grid' => 'gap: {{SIZE}}{{UNIT}};' ],
            ]
        );
        $this->add_responsive_control(
            'card_padding',
            [
                'label'      => __( 'Card Padding', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors'  => [ '{{WRAPPER}} .fk-pricing-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
            ]
        );
        $this->add_control(
            'card_bg',
            [
                'label'     => __( 'Background', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-pricing-card' => 'background-color: {{VALUE}};' ],
                'default'   => '#fff',
            ]
        );
        $this->add_control(
            'card_border',
            [
                'label'     => __( 'Border Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-pricing-card' => 'border: 1px solid {{VALUE}};' ],
                'default'   => '#F1F3F5',
            ]
        );
        $this->add_control(
            'card_radius',
            [
                'label'      => __( 'Border Radius', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors'  => [ '{{WRAPPER}} .fk-pricing-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
            ]
        );
        
        $this->add_control( 'heading_highlight', [ 'label' => __( 'Highlighted Card', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ] );
        $this->add_control(
            'card_hl_bg',
            [
                'label'     => __( 'Background Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-pricing-card.fk-highlighted' => 'background-color: {{VALUE}};' ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'card_hl_shadow',
                'selector' => '{{WRAPPER}} .fk-pricing-card.fk-highlighted',
            ]
        );
        $this->end_controls_section();


        // --- STYLE: Toggle ---
        $this->start_controls_section(
            'section_style_toggle',
            [
                'label' => __( 'Pricing Toggle', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'toggle_bg',
            [
                'label'     => __( 'Wrapper Background', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-pricing-toggle-wrap' => 'background-color: {{VALUE}};' ],
                'default'   => '#ffffff',
            ]
        );
        $this->add_control(
            'toggle_border',
            [
                'label'     => __( 'Wrapper Border', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-pricing-toggle-wrap' => 'border: 1px solid {{VALUE}};' ],
                'default'   => '#f0f0f0',
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'toggle_typography',
                'selector' => '{{WRAPPER}} .fk-toggle-btn',
            ]
        );
        $this->add_control(
            'toggle_color',
            [
                'label'     => __( 'Text Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-toggle-btn' => 'color: {{VALUE}};' ],
                'default'   => '#777777',
            ]
        );
        $this->add_control(
            'toggle_active_color',
            [
                'label'     => __( 'Active Text Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-toggle-btn.active' => 'color: {{VALUE}};' ],
                'default'   => '#333333',
            ]
        );
        $this->add_control(
            'toggle_active_bg',
            [
                'label'     => __( 'Active Background', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-toggle-btn.active' => 'background-color: {{VALUE}};' ],
                'default'   => '#EFEFEF',
            ]
        );
        $this->end_controls_section();


        // --- STYLE: Content ---
        $this->start_controls_section(
            'section_style_content',
            [
                'label' => __( 'Typography & Colors', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        
        // Badge
        $this->add_control( 'heading_badge', [ 'label' => __( 'Badge', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::HEADING ] );
        $this->add_control(
            'badge_bg',
            [
                'label' => __( 'Background', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-card-badge' => 'background-color: {{VALUE}};' ],
                'default' => '#f9f9f9'
            ]
        );
        $this->add_control(
            'badge_color',
            [
                'label' => __( 'Color', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-card-badge' => 'color: {{VALUE}};' ],
                'default' => '#777'
            ]
        );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'badge_typ', 'selector' => '{{WRAPPER}} .fk-card-badge' ] );

        // Title
        $this->add_control( 'heading_title', [ 'label' => __( 'Title', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ] );
        $this->add_control(
            'title_color',
            [
                'label' => __( 'Color', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-card-title' => 'color: {{VALUE}};' ],
                'default' => '#4D6B30'
            ]
        );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'title_typ', 'selector' => '{{WRAPPER}} .fk-card-title' ] );

        // Subtitle
        $this->add_control( 'heading_sub', [ 'label' => __( 'Subtitle', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ] );
        $this->add_control(
            'sub_color',
            [
                'label' => __( 'Color', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-card-subtitle' => 'color: {{VALUE}};' ],
                'default' => '#aaaaaa'
            ]
        );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'sub_typ', 'selector' => '{{WRAPPER}} .fk-card-subtitle' ] );

        // Pricing
        $this->add_control( 'heading_price', [ 'label' => __( 'Price Value', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ] );
        $this->add_control(
            'price_color',
            [
                'label' => __( 'Color', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-card-price-value' => 'color: {{VALUE}};' ],
                'default' => '#4D6B30'
            ]
        );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'price_typ', 'selector' => '{{WRAPPER}} .fk-card-price-value' ] );

        // Suffix
        $this->add_control( 'heading_suffix', [ 'label' => __( 'Price Suffix', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ] );
        $this->add_control(
            'suffix_color',
            [
                'label' => __( 'Color', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-card-price-suffix' => 'color: {{VALUE}};' ],
                'default' => '#888888'
            ]
        );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'suffix_typ', 'selector' => '{{WRAPPER}} .fk-card-price-suffix' ] );
        
        $this->end_controls_section();


        // --- STYLE: Features Array ---
        $this->start_controls_section(
            'section_style_features',
            [
                'label' => __( 'Features List', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'feat_color',
            [
                'label' => __( 'Text Color', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-feat-list li' => 'color: {{VALUE}};' ],
                'default' => '#666666'
            ]
        );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'feat_typ', 'selector' => '{{WRAPPER}} .fk-feat-list li' ] );
        
        $this->add_control(
            'feat_icon_color',
            [
                'label' => __( 'Icon Color', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-feat-icon' => 'color: {{VALUE}}; fill: {{VALUE}};' ],
                'default' => '#4D6B30'
            ]
        );
        $this->add_responsive_control(
            'feat_spacing',
            [
                'label'      => __( 'Space Between', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'selectors'  => [ '{{WRAPPER}} .fk-feat-list li' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
            ]
        );
        $this->end_controls_section();


        // --- STYLE: Buttons ---
        $this->start_controls_section(
            'section_style_buttons',
            [
                'label' => __( 'Buttons', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'btn_typ', 'selector' => '{{WRAPPER}} .fk-card-btn' ] );
        $this->add_responsive_control(
            'btn_padding',
            [
                'label'      => __( 'Padding', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors'  => [ '{{WRAPPER}} .fk-card-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
            ]
        );
        $this->add_control(
            'btn_radius',
            [
                'label'      => __( 'Border Radius', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors'  => [ '{{WRAPPER}} .fk-card-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
            ]
        );

        $this->start_controls_tabs( 'tabs_btn_types' );
        // PRIMARY
        $this->start_controls_tab( 'tab_btn_primary', [ 'label' => __( 'Primary', 'fleexkit' ) ] );
        $this->add_control(
            'btn_pri_color',
            [
                'label' => __( 'Text Color', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-btn-primary' => 'color: {{VALUE}};' ],
                'default' => '#000000'
            ]
        );
        $this->add_control(
            'btn_pri_bg',
            [
                'label' => __( 'Background', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-btn-primary' => 'background-color: {{VALUE}};' ],
                'default' => '#C5F228' // bright green yellow
            ]
        );
        $this->add_control(
            'btn_pri_color_hover',
            [
                'label' => __( 'Hover Text Color', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-btn-primary:hover' => 'color: {{VALUE}};' ],
            ]
        );
        $this->add_control(
            'btn_pri_bg_hover',
            [
                'label' => __( 'Hover Background', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-btn-primary:hover' => 'background-color: {{VALUE}};' ],
            ]
        );
        $this->end_controls_tab();

        // SECONDARY
        $this->start_controls_tab( 'tab_btn_secondary', [ 'label' => __( 'Secondary', 'fleexkit' ) ] );
        $this->add_control(
            'btn_sec_color',
            [
                'label' => __( 'Text Color', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-btn-secondary' => 'color: {{VALUE}};' ],
                'default' => '#aaa'
            ]
        );
        $this->add_control(
            'btn_sec_border',
            [
                'label' => __( 'Border Color', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-btn-secondary' => 'border: 1px solid {{VALUE}};' ],
                'default' => '#E0E0E0'
            ]
        );
        $this->add_control(
            'btn_sec_bg',
            [
                'label' => __( 'Background', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-btn-secondary' => 'background-color: {{VALUE}};' ],
                'default' => '#ffffff'
            ]
        );
        $this->add_control(
            'btn_sec_color_hover',
            [
                'label' => __( 'Hover Text Color', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-btn-secondary:hover' => 'color: {{VALUE}};' ],
            ]
        );
        $this->add_control(
            'btn_sec_border_hover',
            [
                'label' => __( 'Hover Border Color', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-btn-secondary:hover' => 'border-color: {{VALUE}};' ],
            ]
        );
        $this->add_control(
            'btn_sec_bg_hover',
            [
                'label' => __( 'Hover Background', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-btn-secondary:hover' => 'background-color: {{VALUE}};' ],
            ]
        );
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $id = $this->get_id();
        
        $show_toggle = $settings['show_toggle'] === 'yes';
        $sym         = $settings['currency_symbol'];
        ?>

        <div class="fk-pricing-wrapper" id="fk-pricing-<?php echo esc_attr($id); ?>">
            
            <?php if ( $show_toggle ) : ?>
            <div class="fk-pricing-toggle-wrap">
                <button class="fk-toggle-btn active" data-period="monthly"><?php echo esc_html( $settings['monthly_label'] ); ?></button>
                <button class="fk-toggle-btn" data-period="yearly"><?php echo esc_html( $settings['yearly_label'] ); ?></button>
            </div>
            <?php endif; ?>

            <div class="fk-pricing-grid">
                <?php foreach ( $settings['plans'] as $index => $plan ) : 
                    
                    $hl_class = ( $plan['is_highlighted'] === 'yes' ) ? 'fk-highlighted' : '';
                    $btn_class = 'fk-btn-' . $plan['btn_style'];
                    
                    // Link setup
                    $btn_tag = 'span';
                    $btn_attr = '';
                    if ( !empty( $plan['btn_link']['url'] ) ) {
                        $btn_tag = 'a';
                        $target = !empty( $plan['btn_link']['is_external'] ) ? ' target="_blank"' : '';
                        $rel    = !empty( $plan['btn_link']['nofollow'] ) ? ' rel="nofollow"' : '';
                        $btn_attr = 'href="' . esc_url( $plan['btn_link']['url'] ) . '"' . $target . $rel;
                    }

                    // Process Features
                    $featuresList = array_map('trim', explode("\n", $plan['features']));
                ?>
                <div class="fk-pricing-card <?php echo esc_attr( $hl_class ); ?> elementor-repeater-item-<?php echo esc_attr( $plan['_id'] ); ?>">
                    
                    <div class="fk-card-header">
                        <?php if ( !empty( $plan['badge_text'] ) ) : ?>
                            <div class="fk-card-badge">
                                <?php if ( !empty( $plan['badge_icon']['value'] ) ) : ?>
                                    <span class="fk-badge-icon"><?php \Elementor\Icons_Manager::render_icon( $plan['badge_icon'], [ 'aria-hidden' => 'true' ] ); ?></span>
                                <?php endif; ?>
                                <?php echo esc_html( $plan['badge_text'] ); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ( !empty( $plan['title'] ) ) : ?>
                            <h3 class="fk-card-title"><?php echo wp_kses_post( $plan['title'] ); ?></h3>
                        <?php endif; ?>
                        
                        <?php if ( !empty( $plan['subtitle'] ) ) : ?>
                            <p class="fk-card-subtitle"><?php echo wp_kses_post( $plan['subtitle'] ); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="fk-card-pricing">
                        <div class="fk-price-wrap fk-price-monthly active">
                            <span class="fk-card-price-value"><span class="fk-symbol"><?php echo esc_html($sym); ?></span><?php echo esc_html( $plan['monthly_price'] ); ?></span><span class="fk-card-price-suffix"><?php echo esc_html( $plan['price_suffix'] ); ?></span>
                        </div>
                        <?php if ( $show_toggle ) : ?>
                        <div class="fk-price-wrap fk-price-yearly">
                            <span class="fk-card-price-value"><span class="fk-symbol"><?php echo esc_html($sym); ?></span><?php echo esc_html( $plan['yearly_price'] ); ?></span><span class="fk-card-price-suffix"><?php echo esc_html( $plan['price_suffix'] ); ?></span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="fk-card-features">
                        <ul class="fk-feat-list">
                            <?php foreach ( $featuresList as $feat ) : 
                                if ( empty( $feat ) ) continue;
                            ?>
                                <li>
                                    <span class="fk-feat-icon">
                                        <?php \Elementor\Icons_Manager::render_icon( $settings['global_feature_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                                    </span>
                                    <span class="fk-feat-text"><?php echo wp_kses_post( $feat ); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="fk-card-footer">
                        <<?php echo $btn_tag; ?> class="fk-card-btn <?php echo esc_attr( $btn_class ); ?>" <?php echo $btn_attr; ?>>
                            <?php echo esc_html( $plan['btn_text'] ); ?>
                            <?php if ( !empty( $settings['global_btn_icon']['value'] ) ) : ?>
                                <span class="fk-btn-icon"><?php \Elementor\Icons_Manager::render_icon( $settings['global_btn_icon'], [ 'aria-hidden' => 'true' ] ); ?></span>
                            <?php endif; ?>
                        </<?php echo $btn_tag; ?>>
                    </div>

                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <style>
            .fk-pricing-wrapper {
                font-family: inherit;
            }
            .fk-pricing-toggle-wrap {
                display: inline-flex;
                justify-content: center;
                align-items: center;
                padding: 5px;
                border-radius: 40px;
                margin: 0 auto 50px auto;
                position: relative;
                left: 50%;
                transform: translateX(-50%);
            }
            .fk-toggle-btn {
                background: transparent;
                border: none;
                padding: 10px 25px;
                border-radius: 30px;
                cursor: pointer;
                font-weight: 500;
                transition: all 0.3s;
            }
            .fk-pricing-grid {
                display: grid;
                align-items: stretch;
            }
            .fk-pricing-card {
                display: flex;
                flex-direction: column;
                padding: 40px;
                transition: all 0.3s;
                position: relative;
            }
            
            /* Header */
            .fk-card-badge {
                display: inline-flex;
                align-items: center;
                padding: 8px 15px;
                border-radius: 20px;
                font-size: 13px;
                font-weight: 600;
                margin-bottom: 25px;
            }
            .fk-badge-icon { margin-right: 8px; display: flex; align-items: center;}
            .fk-badge-icon svg { width: 14px; height: 14px; }
            .fk-card-title { margin: 0 0 10px 0; font-size: 24px; font-weight: 600; }
            .fk-card-subtitle { margin: 0; font-size: 14px; }
            
            /* Pricing */
            .fk-card-pricing {
                margin: 30px 0 25px 0;
                border-bottom: 1px solid #F1F3F5;
                padding-bottom: 25px;
            }
            .fk-price-wrap { display: none; }
            .fk-price-wrap.active { display: block; }
            .fk-card-price-value { font-size: 40px; font-weight: 700; display: inline-flex; align-items: flex-start;}
            .fk-symbol { font-size: 20px; font-weight: 500; margin-top: 5px; margin-right: 2px;}
            .fk-card-price-suffix { font-size: 14px; font-weight: 500; margin-left: 2px; }
            
            /* Features */
            .fk-card-features { flex-grow: 1; margin-bottom: 30px; }
            .fk-feat-list { list-style: none; padding: 0; margin: 0; }
            .fk-feat-list li { display: flex; align-items: flex-start; margin-bottom: 15px; font-size: 14px; line-height: 1.5; }
            .fk-feat-icon { margin-right: 12px; display: flex; align-items: center; margin-top: 2px;}
            .fk-feat-icon svg { width: 14px; height: 14px; }
            
            /* Button */
            .fk-card-btn {
                display: flex; justify-content: space-between; align-items: center;
                width: 100%; text-decoration: none; padding: 15px 25px;
                border-radius: 30px; font-weight: 600; transition: all 0.3s;
                cursor: pointer; border: none; box-sizing: border-box;
            }
            .fk-btn-primary { border: 1px solid transparent; }
            .fk-btn-secondary { }
        </style>

        <?php if ( $show_toggle ) : ?>
        <script>
        (function() {
            var widgetWrap = document.getElementById('fk-pricing-<?php echo esc_js($id); ?>');
            if(!widgetWrap) return;

            var toggleBtns = widgetWrap.querySelectorAll('.fk-toggle-btn');
            
            toggleBtns.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    // Update toggles
                    toggleBtns.forEach(function(b){ b.classList.remove('active'); });
                    this.classList.add('active');
                    
                    var period = this.getAttribute('data-period'); // monthly or yearly
                    
                    // Update prices
                    var monthlyPrices = widgetWrap.querySelectorAll('.fk-price-monthly');
                    var yearlyPrices = widgetWrap.querySelectorAll('.fk-price-yearly');
                    
                    if ( period === 'monthly' ) {
                        monthlyPrices.forEach(function(el){ el.classList.add('active'); });
                        yearlyPrices.forEach(function(el){ el.classList.remove('active'); });
                    } else {
                        monthlyPrices.forEach(function(el){ el.classList.remove('active'); });
                        yearlyPrices.forEach(function(el){ el.classList.add('active'); });
                    }
                });
            });
        })();
        </script>
        <?php endif; ?>

        <?php
    }
}
