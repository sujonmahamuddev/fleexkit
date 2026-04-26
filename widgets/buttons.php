<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class FleexKit_Buttons_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'fleexkit-buttons'; }
    public function get_title()      { return __( 'FleexKit Buttons', 'fleexkit' ); }
    public function get_icon()       { return 'eicon-button'; }
    public function get_categories() { return [ 'fleexkit' ]; }
    public function get_keywords()   { return [ 'button', 'btn', 'cta', 'link', 'fleexkit' ]; }

    protected function register_controls() {

        // ─── CONTENT: Button ─────────────────────────────────────────────────
        $this->start_controls_section( 'section_button', [
            'label' => __( 'Button', 'fleexkit' ),
        ] );

        $this->add_control( 'btn_layout', [
            'label'   => __( 'Layout Style', 'fleexkit' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'layout-1',
            'options' => [
                'layout-1' => __( 'Style 1 – Filled', 'fleexkit' ),
                'layout-2' => __( 'Style 2 – Outlined', 'fleexkit' ),
                'layout-3' => __( 'Style 3 – Ghost / Transparent', 'fleexkit' ),
                'layout-4' => __( 'Style 4 – Icon Pill (icon in circle)', 'fleexkit' ),
                'layout-5' => __( 'Style 5 – Split (text + icon box)', 'fleexkit' ),
            ],
        ] );

        $this->add_control( 'btn_text', [
            'label'       => __( 'Button Text', 'fleexkit' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => __( 'Get Started', 'fleexkit' ),
            'label_block' => true,
        ] );

        $this->add_control( 'btn_link', [
            'label'   => __( 'Link', 'fleexkit' ),
            'type'    => \Elementor\Controls_Manager::URL,
            'default' => [ 'url' => '#' ],
        ] );

        $this->add_control( 'btn_id', [
            'label'       => __( 'Button ID (optional)', 'fleexkit' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'description' => __( 'A unique ID to use for JS or anchors. No spaces.', 'fleexkit' ),
        ] );

        $this->end_controls_section();

        // ─── CONTENT: Icon ───────────────────────────────────────────────────
        $this->start_controls_section( 'section_icon', [
            'label' => __( 'Icon', 'fleexkit' ),
        ] );

        $this->add_control( 'icon_show', [
            'label'        => __( 'Show Icon', 'fleexkit' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'label_on'     => __( 'Yes', 'fleexkit' ),
            'label_off'    => __( 'No', 'fleexkit' ),
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'btn_icon', [
            'label'     => __( 'Icon', 'fleexkit' ),
            'type'      => \Elementor\Controls_Manager::ICONS,
            'default'   => [ 'value' => 'fas fa-arrow-right', 'library' => 'solid' ],
            'condition' => [ 'icon_show' => 'yes' ],
        ] );

        $this->add_control( 'icon_position', [
            'label'     => __( 'Icon Position', 'fleexkit' ),
            'type'      => \Elementor\Controls_Manager::SELECT,
            'default'   => 'after',
            'options'   => [
                'before' => __( 'Before Text', 'fleexkit' ),
                'after'  => __( 'After Text', 'fleexkit' ),
            ],
            'condition' => [ 'icon_show' => 'yes' ],
        ] );

        $this->add_control( 'icon_bg_enable', [
            'label'        => __( 'Icon Background', 'fleexkit' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'label_on'     => __( 'Yes', 'fleexkit' ),
            'label_off'    => __( 'No', 'fleexkit' ),
            'return_value' => 'yes',
            'default'      => '',
            'condition'    => [ 'icon_show' => 'yes' ],
        ] );

        $this->end_controls_section();

        // ─── STYLE: Button ───────────────────────────────────────────────────
        $this->start_controls_section( 'section_style_btn', [
            'label' => __( 'Button Style', 'fleexkit' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_responsive_control( 'btn_align', [
            'label'     => __( 'Alignment', 'fleexkit' ),
            'type'      => \Elementor\Controls_Manager::CHOOSE,
            'options'   => [
                'left'   => [ 'title' => __( 'Left', 'fleexkit' ),   'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => __( 'Center', 'fleexkit' ), 'icon' => 'eicon-text-align-center' ],
                'right'  => [ 'title' => __( 'Right', 'fleexkit' ),  'icon' => 'eicon-text-align-right' ],
            ],
            'default'   => 'left',
            'selectors' => [ '{{WRAPPER}} .fk-btn-wrap' => 'text-align: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'btn_typography',
            'selector' => '{{WRAPPER}} .fk-btn',
        ] );

        $this->add_responsive_control( 'btn_padding', [
            'label'      => __( 'Padding', 'fleexkit' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em', '%' ],
            'default'    => [ 'top' => '14', 'right' => '32', 'bottom' => '14', 'left' => '32', 'unit' => 'px', 'isLinked' => false ],
            'selectors'  => [ '{{WRAPPER}} .fk-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ] );

        $this->add_control( 'btn_border_radius', [
            'label'      => __( 'Border Radius', 'fleexkit' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%' ],
            'default'    => [ 'top' => '50', 'right' => '50', 'bottom' => '50', 'left' => '50', 'unit' => 'px', 'isLinked' => true ],
            'selectors'  => [ '{{WRAPPER}} .fk-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ] );

        $this->add_responsive_control( 'btn_icon_gap', [
            'label'      => __( 'Icon Gap', 'fleexkit' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
            'default'    => [ 'size' => 10, 'unit' => 'px' ],
            'selectors'  => [ '{{WRAPPER}} .fk-btn' => 'gap: {{SIZE}}{{UNIT}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), [
            'name'     => 'btn_shadow',
            'selector' => '{{WRAPPER}} .fk-btn',
        ] );

        // Normal / Hover Tabs
        $this->start_controls_tabs( 'tabs_btn_state' );

        $this->start_controls_tab( 'tab_btn_normal', [ 'label' => __( 'Normal', 'fleexkit' ) ] );

        $this->add_control( 'btn_color', [
            'label'     => __( 'Text Color', 'fleexkit' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .fk-btn' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Background::get_type(), [
            'name'     => 'btn_bg',
            'label'    => __( 'Background', 'fleexkit' ),
            'types'    => [ 'classic', 'gradient' ],
            'selector' => '{{WRAPPER}} .fk-btn',
            'fields_options' => [
                'background' => [ 'default' => 'classic' ],
                'color'      => [ 'default' => '#6c47ff' ],
            ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Border::get_type(), [
            'name'     => 'btn_border',
            'selector' => '{{WRAPPER}} .fk-btn',
        ] );

        $this->end_controls_tab();

        $this->start_controls_tab( 'tab_btn_hover', [ 'label' => __( 'Hover', 'fleexkit' ) ] );

        $this->add_control( 'btn_color_hover', [
            'label'     => __( 'Text Color', 'fleexkit' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .fk-btn:hover' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Background::get_type(), [
            'name'     => 'btn_bg_hover',
            'label'    => __( 'Background', 'fleexkit' ),
            'types'    => [ 'classic', 'gradient' ],
            'selector' => '{{WRAPPER}} .fk-btn:hover',
        ] );

        $this->add_group_control( \Elementor\Group_Control_Border::get_type(), [
            'name'     => 'btn_border_hover',
            'selector' => '{{WRAPPER}} .fk-btn:hover',
        ] );

        $this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), [
            'name'     => 'btn_shadow_hover',
            'selector' => '{{WRAPPER}} .fk-btn:hover',
        ] );

        $this->add_control( 'btn_hover_animation', [
            'label'  => __( 'Hover Animation', 'fleexkit' ),
            'type'   => \Elementor\Controls_Manager::HOVER_ANIMATION,
        ] );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->end_controls_section();

        // ─── STYLE: Icon ─────────────────────────────────────────────────────
        $this->start_controls_section( 'section_style_icon', [
            'label'     => __( 'Icon Style', 'fleexkit' ),
            'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
            'condition' => [ 'icon_show' => 'yes' ],
        ] );

        $this->add_responsive_control( 'icon_size', [
            'label'      => __( 'Icon Size', 'fleexkit' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', 'em' ],
            'range'      => [ 'px' => [ 'min' => 8, 'max' => 80 ] ],
            'default'    => [ 'size' => 16, 'unit' => 'px' ],
            'selectors'  => [
                '{{WRAPPER}} .fk-btn-icon'     => 'font-size: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .fk-btn-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
            ],
        ] );

        $this->add_responsive_control( 'icon_box_size', [
            'label'      => __( 'Icon Box Size', 'fleexkit' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 20, 'max' => 100 ] ],
            'default'    => [ 'size' => 40, 'unit' => 'px' ],
            'condition'  => [ 'icon_bg_enable' => 'yes' ],
            'selectors'  => [
                '{{WRAPPER}} .fk-btn-icon-wrap' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
            ],
        ] );

        $this->add_control( 'icon_border_radius', [
            'label'      => __( 'Icon Box Radius', 'fleexkit' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%' ],
            'condition'  => [ 'icon_bg_enable' => 'yes' ],
            'selectors'  => [ '{{WRAPPER}} .fk-btn-icon-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ] );

        $this->start_controls_tabs( 'tabs_icon_state' );

        $this->start_controls_tab( 'tab_icon_normal', [ 'label' => __( 'Normal', 'fleexkit' ) ] );

        $this->add_control( 'icon_color', [
            'label'     => __( 'Icon Color', 'fleexkit' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .fk-btn-icon'     => 'color: {{VALUE}};',
                '{{WRAPPER}} .fk-btn-icon svg' => 'fill: {{VALUE}};',
            ],
        ] );

        $this->add_control( 'icon_bg_color', [
            'label'     => __( 'Icon Background', 'fleexkit' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => 'rgba(255,255,255,0.2)',
            'condition' => [ 'icon_bg_enable' => 'yes' ],
            'selectors' => [ '{{WRAPPER}} .fk-btn-icon-wrap' => 'background-color: {{VALUE}};' ],
        ] );

        $this->end_controls_tab();

        $this->start_controls_tab( 'tab_icon_hover', [ 'label' => __( 'Hover', 'fleexkit' ) ] );

        $this->add_control( 'icon_color_hover', [
            'label'     => __( 'Icon Color', 'fleexkit' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .fk-btn:hover .fk-btn-icon'     => 'color: {{VALUE}};',
                '{{WRAPPER}} .fk-btn:hover .fk-btn-icon svg' => 'fill: {{VALUE}};',
            ],
        ] );

        $this->add_control( 'icon_bg_color_hover', [
            'label'     => __( 'Icon Background', 'fleexkit' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'condition' => [ 'icon_bg_enable' => 'yes' ],
            'selectors' => [ '{{WRAPPER}} .fk-btn:hover .fk-btn-icon-wrap' => 'background-color: {{VALUE}};' ],
        ] );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->end_controls_section();

        // ─── STYLE: Layout 5 Divider (Split) ────────────────────────────────
        $this->start_controls_section( 'section_style_split', [
            'label'     => __( 'Split Divider (Style 5)', 'fleexkit' ),
            'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
            'condition' => [ 'btn_layout' => 'layout-5' ],
        ] );

        $this->add_control( 'split_divider_color', [
            'label'     => __( 'Divider Color', 'fleexkit' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => 'rgba(255,255,255,0.3)',
            'selectors' => [ '{{WRAPPER}} .fk-btn-split-divider' => 'background-color: {{VALUE}};' ],
        ] );

        $this->add_responsive_control( 'split_divider_width', [
            'label'      => __( 'Divider Width', 'fleexkit' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 1, 'max' => 5 ] ],
            'default'    => [ 'size' => 1, 'unit' => 'px' ],
            'selectors'  => [ '{{WRAPPER}} .fk-btn-split-divider' => 'width: {{SIZE}}{{UNIT}};' ],
        ] );

        $this->end_controls_section();

    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $layout      = $settings['btn_layout'];
        $text        = $settings['btn_text'];
        $icon_show   = $settings['icon_show'] === 'yes';
        $icon_pos    = $settings['icon_position'];
        $icon_bg     = $settings['icon_bg_enable'] === 'yes';
        $hover_anim  = ! empty( $settings['btn_hover_animation'] ) ? 'elementor-animation-' . $settings['btn_hover_animation'] : '';

        // Link attrs
        $this->add_render_attribute( 'btn', 'class', [ 'fk-btn', 'fk-' . $layout, $hover_anim ] );
        $this->add_render_attribute( 'btn', 'class', 'fk-icon-' . $icon_pos );

        if ( ! empty( $settings['btn_id'] ) ) {
            $this->add_render_attribute( 'btn', 'id', sanitize_html_class( $settings['btn_id'] ) );
        }

        $tag = 'a';
        if ( ! empty( $settings['btn_link']['url'] ) ) {
            $this->add_link_attributes( 'btn', $settings['btn_link'] );
        } else {
            $tag = 'button';
        }

        // Icon markup
        $icon_html = '';
        if ( $icon_show && ! empty( $settings['btn_icon']['value'] ) ) {
            $icon_inner = '<span class="fk-btn-icon">';
            ob_start();
            \Elementor\Icons_Manager::render_icon( $settings['btn_icon'], [ 'aria-hidden' => 'true' ] );
            $icon_inner .= ob_get_clean() . '</span>';

            if ( $icon_bg ) {
                $icon_html = '<span class="fk-btn-icon-wrap">' . $icon_inner . '</span>';
            } else {
                $icon_html = $icon_inner;
            }
        }

        $text_html = '<span class="fk-btn-text">' . esc_html( $text ) . '</span>';

        // Layout 5 – Split divider between text and icon
        if ( $layout === 'layout-5' && $icon_show ) {
            $divider = '<span class="fk-btn-split-divider"></span>';
            if ( $icon_pos === 'before' ) {
                $inner = $icon_html . $divider . $text_html;
            } else {
                $inner = $text_html . $divider . $icon_html;
            }
        } else {
            if ( $icon_pos === 'before' ) {
                $inner = $icon_html . $text_html;
            } else {
                $inner = $text_html . $icon_html;
            }
        }

        ?>
        <div class="fk-btn-wrap">
            <<?php echo $tag; ?> <?php $this->print_render_attribute_string( 'btn' ); ?>>
                <?php echo $inner; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </<?php echo $tag; ?>>
        </div>

        <style>
        /* ── FleexKit Buttons Base ──────────────────────────────── */
        .fk-btn-wrap { display: block; }
        .fk-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            cursor: pointer;
            border: none;
            outline: none;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            padding: 14px 32px;
            border-radius: 50px;
            transition: all 0.35s ease;
            position: relative;
            overflow: hidden;
            background: none;
            line-height: 1;
        }
        .fk-btn.fk-icon-before { flex-direction: row; }
        .fk-btn.fk-icon-after  { flex-direction: row; }

        /* ── Layout 1: Filled ───────────────────────────────────── */
        .fk-btn.fk-layout-1 {
            background: #6c47ff;
            color: #fff;
        }
        .fk-btn.fk-layout-1:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(108, 71, 255, 0.4);
        }

        /* ── Layout 2: Outlined ─────────────────────────────────── */
        .fk-btn.fk-layout-2 {
            background: transparent;
            color: #6c47ff;
            border: 2px solid #6c47ff;
        }
        .fk-btn.fk-layout-2:hover {
            background: #6c47ff;
            color: #fff;
        }

        /* ── Layout 3: Ghost ────────────────────────────────────── */
        .fk-btn.fk-layout-3 {
            background: transparent;
            color: inherit;
            border: 2px solid currentColor;
        }
        .fk-btn.fk-layout-3:hover {
            background: rgba(108, 71, 255, 0.08);
        }

        /* ── Layout 4: Icon Pill ────────────────────────────────── */
        .fk-btn.fk-layout-4 {
            background: #6c47ff;
            color: #fff;
        }
        .fk-btn.fk-layout-4 .fk-btn-icon-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            flex-shrink: 0;
            transition: background 0.3s;
        }
        .fk-btn.fk-layout-4:hover .fk-btn-icon-wrap {
            background: rgba(255,255,255,0.35);
        }

        /* ── Layout 5: Split ────────────────────────────────────── */
        .fk-btn.fk-layout-5 {
            background: #6c47ff;
            color: #fff;
            padding: 0;
            overflow: visible;
        }
        .fk-btn.fk-layout-5 .fk-btn-text {
            padding: 14px 24px;
        }
        .fk-btn.fk-layout-5 .fk-btn-split-divider {
            display: block;
            width: 1px;
            height: 100%;
            background: rgba(255,255,255,0.3);
            align-self: stretch;
            flex-shrink: 0;
        }
        .fk-btn.fk-layout-5 .fk-btn-icon-wrap,
        .fk-btn.fk-layout-5 .fk-btn-icon {
            padding: 14px 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .fk-btn.fk-layout-5 .fk-btn-icon-wrap {
            background: rgba(255,255,255,0.15);
            border-radius: 0 50px 50px 0;
            transition: background 0.3s;
        }
        .fk-btn.fk-layout-5:hover .fk-btn-icon-wrap {
            background: rgba(255,255,255,0.28);
        }

        /* ── Icon generic ───────────────────────────────────────── */
        .fk-btn-icon-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }
        .fk-btn-icon {
            display: inline-flex;
            align-items: center;
            line-height: 1;
            transition: transform 0.3s ease;
        }
        .fk-btn:hover .fk-btn-icon {
            transform: translateX(3px);
        }
        .fk-btn.fk-icon-before:hover .fk-btn-icon {
            transform: translateX(-3px);
        }
        </style>
        <?php
    }
}
