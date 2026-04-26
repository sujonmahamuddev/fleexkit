<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * FleexKit Search Widget
 * 
 * A customizable search form supporting post type restrictions and popup mode.
 */
class FleexKit_Search_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'fleexkit-search'; }
    public function get_title()      { return __( 'FleexKit Search', 'fleexkit' ); }
    public function get_icon()       { return 'eicon-search'; }
    public function get_categories() { return [ 'fleexkit' ]; }

    protected function register_controls() {

        // --- Content Tab ---
        $this->start_controls_section(
            'section_search',
            [
                'label' => __( 'Search Form', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'layout',
            [
                'label'   => __( 'Layout', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'inline',
                'options' => [
                    'inline' => __( 'Inline Form', 'fleexkit' ),
                    'popup'  => __( 'Popup Overlay', 'fleexkit' ),
                ],
            ]
        );

        $this->add_control(
            'search_type',
            [
                'label'   => __( 'Search For', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'any',
                'options' => [
                    'any'  => __( 'Everything', 'fleexkit' ),
                    'post' => __( 'Posts Only', 'fleexkit' ),
                    'page' => __( 'Pages Only', 'fleexkit' ),
                ],
            ]
        );

        $this->add_control(
            'placeholder',
            [
                'label'       => __( 'Placeholder', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'Search...', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'button_type',
            [
                'label'   => __( 'Button Style', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'icon',
                'options' => [
                    'text' => __( 'Text', 'fleexkit' ),
                    'icon' => __( 'Icon', 'fleexkit' ),
                    'both' => __( 'Icon & Text', 'fleexkit' ),
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label'       => __( 'Button Text', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'Search', 'fleexkit' ),
                'condition'   => [
                    'button_type' => [ 'text', 'both' ],
                ],
            ]
        );

        $this->add_control(
            'button_icon',
            [
                'label'     => __( 'Button Icon', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::ICONS,
                'default'   => [
                    'value'   => 'fas fa-search',
                    'library' => 'solid',
                ],
                'condition' => [
                    'button_type' => [ 'icon', 'both' ],
                ],
            ]
        );

        $this->end_controls_section();

        // --- Style Tab ---
        
        // Input Style
        $this->start_controls_section(
            'section_style_input',
            [
                'label' => __( 'Input Field', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'input_typography',
                'selector' => '{{WRAPPER}} .fk-search-input',
            ]
        );

        $this->start_controls_tabs( 'tabs_input_style' );

        $this->start_controls_tab( 'tab_input_normal', [ 'label' => __( 'Normal', 'fleexkit' ) ] );
        $this->add_control( 'input_color', [ 'label' => __( 'Text Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .fk-search-input' => 'color: {{VALUE}};' ] ] );
        $this->add_control( 'input_bg_color', [ 'label' => __( 'Background Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .fk-search-input' => 'background-color: {{VALUE}};' ] ] );
        $this->add_group_control( \Elementor\Group_Control_Border::get_type(), [ 'name' => 'input_border', 'selector' => '{{WRAPPER}} .fk-search-input' ] );
        $this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), [ 'name' => 'input_shadow', 'selector' => '{{WRAPPER}} .fk-search-input' ] );
        $this->end_controls_tab();

        $this->start_controls_tab( 'tab_input_focus', [ 'label' => __( 'Focus', 'fleexkit' ) ] );
        $this->add_control( 'input_color_focus', [ 'label' => __( 'Text Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .fk-search-input:focus' => 'color: {{VALUE}};' ] ] );
        $this->add_control( 'input_bg_color_focus', [ 'label' => __( 'Background Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .fk-search-input:focus' => 'background-color: {{VALUE}};' ] ] );
        $this->add_group_control( \Elementor\Group_Control_Border::get_type(), [ 'name' => 'input_border_focus', 'selector' => '{{WRAPPER}} .fk-search-input:focus' ] );
        $this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), [ 'name' => 'input_shadow_focus', 'selector' => '{{WRAPPER}} .fk-search-input:focus' ] );
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'input_padding',
            [
                'label'      => __( 'Padding', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em' ],
                'selectors'  => [ '{{WRAPPER}} .fk-search-input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
                'separator'  => 'before',
            ]
        );

        $this->add_control(
            'input_border_radius',
            [
                'label'      => __( 'Border Radius', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [ '{{WRAPPER}} .fk-search-input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
            ]
        );

        $this->end_controls_section();

        // Button Style
        $this->start_controls_section(
            'section_style_button',
            [
                'label' => __( 'Button / Toggle', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'button_typography',
                'selector' => '{{WRAPPER}} .fk-search-submit',
                'condition' => [ 'button_type!' => 'icon' ],
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label'      => __( 'Icon Size', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'selectors'  => [ 
                    '{{WRAPPER}} .fk-search-submit i' => 'font-size: {{SIZE}}{{UNIT}};', 
                    '{{WRAPPER}} .fk-search-submit svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [ 'button_type!' => 'text' ],
            ]
        );

        $this->start_controls_tabs( 'tabs_button_style' );

        $this->start_controls_tab( 'tab_button_normal', [ 'label' => __( 'Normal', 'fleexkit' ) ] );
        $this->add_control( 'button_color', [ 'label' => __( 'Text/Icon Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .fk-search-submit' => 'color: {{VALUE}};' ] ] );
        $this->add_control( 'button_bg_color', [ 'label' => __( 'Background Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .fk-search-submit' => 'background-color: {{VALUE}};' ] ] );
        $this->end_controls_tab();

        $this->start_controls_tab( 'tab_button_hover', [ 'label' => __( 'Hover', 'fleexkit' ) ] );
        $this->add_control( 'button_color_hover', [ 'label' => __( 'Text/Icon Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .fk-search-submit:hover' => 'color: {{VALUE}};' ] ] );
        $this->add_control( 'button_bg_color_hover', [ 'label' => __( 'Background Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .fk-search-submit:hover' => 'background-color: {{VALUE}};' ] ] );
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'button_padding',
            [
                'label'      => __( 'Padding', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em' ],
                'selectors'  => [ '{{WRAPPER}} .fk-search-submit' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
                'separator'  => 'before',
            ]
        );

        $this->add_control(
            'button_border_radius',
            [
                'label'      => __( 'Border Radius', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [ '{{WRAPPER}} .fk-search-submit' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
            ]
        );

        $this->end_controls_section();

        // Popup Overlay Style
        $this->start_controls_section(
            'section_style_popup',
            [
                'label' => __( 'Popup Settings', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [ 'layout' => 'popup' ],
            ]
        );

        $this->add_control(
            'popup_bg_color',
            [
                'label'     => __( 'Overlay Background', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-search-popup-overlay' => 'background-color: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'popup_close_color',
            [
                'label'     => __( 'Close Icon Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-search-popup-close' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_responsive_control(
            'popup_close_size',
            [
                'label'      => __( 'Close Icon Size', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'selectors'  => [ '{{WRAPPER}} .fk-search-popup-close' => 'font-size: {{SIZE}}{{UNIT}};' ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $search_query = get_search_query();
        $is_popup = ( $settings['layout'] === 'popup' );

        // Render Icon HTML
        $icon_html = '';
        if ( in_array( $settings['button_type'], [ 'icon', 'both' ] ) ) {
            ob_start();
            if ( ! empty( $settings['button_icon']['value'] ) ) {
                \Elementor\Icons_Manager::render_icon( $settings['button_icon'], [ 'aria-hidden' => 'true' ] );
            } else {
                echo '<i class="fas fa-search"></i>'; // Fallback default
            }
            $icon_html = ob_get_clean();
        }

        // Render Text HTML
        $text_html = '';
        if ( in_array( $settings['button_type'], [ 'text', 'both' ] ) ) {
            $text_html = '<span>' . esc_html( $settings['button_text'] ) . '</span>';
        }

        // The actual form string
        $form_action = esc_url( home_url( '/' ) );
        $post_type_input = ( $settings['search_type'] !== 'any' ) ? '<input type="hidden" name="post_type" value="' . esc_attr( $settings['search_type'] ) . '">' : '';
        
        $form_html = '
        <form class="fk-search-form" action="' . $form_action . '" method="get">
            <div class="fk-search-form-inner">
                <input type="search" name="s" class="fk-search-input" placeholder="' . esc_attr( $settings['placeholder'] ) . '" value="' . esc_attr( $search_query ) . '">
                ' . $post_type_input . '
                <button type="submit" class="fk-search-submit">
                    ' . $icon_html . $text_html . '
                </button>
            </div>
        </form>';

        if ( $is_popup ) {
            $unique_id = 'fk-popup-' . $this->get_id();
            ?>
            <div class="fk-search-widget-popup-mode">
                <!-- Trigger Button -->
                <button type="button" class="fk-search-submit fk-search-popup-toggle" data-target="<?php echo esc_attr( $unique_id ); ?>">
                    <?php echo $icon_html; ?>
                    <?php echo $text_html; ?>
                </button>

                <!-- Fullscreen Overlay -->
                <div id="<?php echo esc_attr( $unique_id ); ?>" class="fk-search-popup-overlay">
                    <div class="fk-search-popup-close-wrap">
                        <span class="fk-search-popup-close">&times;</span>
                    </div>
                    <div class="fk-search-popup-content">
                        <?php echo $form_html; ?>
                    </div>
                </div>
            </div>

            <script>
                jQuery(document).ready(function($){
                    var $toggle = $('.fk-search-popup-toggle[data-target="<?php echo esc_attr( $unique_id ); ?>"]');
                    var $overlay = $('#<?php echo esc_attr( $unique_id ); ?>');
                    var $close = $overlay.find('.fk-search-popup-close');

                    $toggle.on('click', function(e) {
                        e.preventDefault();
                        $overlay.addClass('fk-search-popup-active');
                        setTimeout(function(){
                            $overlay.find('input[type="search"]').focus();
                        }, 100);
                    });

                    $close.on('click', function() {
                        $overlay.removeClass('fk-search-popup-active');
                    });

                    // Close on hitting Escape key
                    $(document).keyup(function(e) {
                        if (e.key === "Escape" && $overlay.hasClass('fk-search-popup-active')) {
                            $overlay.removeClass('fk-search-popup-active');
                        }
                    });
                });
            </script>
            <?php
        } else {
            echo $form_html;
        }

        ?>
        <style>
            .fk-search-form-inner {
                display: flex;
                align-items: stretch;
                position: relative;
                width: 100%;
            }
            .fk-search-input {
                flex-grow: 1;
                border: 1px solid #ccc;
                padding: 0 15px;
                min-height: 50px;
                background: #fff;
                color: #333;
                width: 100%;
                outline: none;
                transition: all 0.3s ease;
            }
            .fk-search-submit {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                background: #333;
                color: #fff;
                border: none;
                padding: 0 25px;
                cursor: pointer;
                transition: all 0.3s ease;
                min-height: 50px;
            }

            /* Popup Overlay Styles */
            .fk-search-popup-overlay {
                position: fixed;
                top: 0; left: 0; width: 100%; height: 100%;
                background-color: rgba(255, 255, 255, 0.98);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 99999;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
            }
            .fk-search-popup-overlay.fk-search-popup-active {
                opacity: 1;
                visibility: visible;
            }
            .fk-search-popup-close-wrap {
                position: absolute;
                top: 30px;
                right: 40px;
                z-index: 100000;
            }
            .fk-search-popup-close {
                font-size: 40px;
                cursor: pointer;
                color: #333;
                line-height: 1;
                transition: all 0.3s ease;
            }
            .fk-search-popup-close:hover {
                transform: scale(1.1);
            }
            .fk-search-popup-content {
                width: 100%;
                max-width: 800px;
                padding: 20px;
                transform: translateY(20px);
                transition: transform 0.4s ease;
            }
            .fk-search-popup-active .fk-search-popup-content {
                transform: translateY(0);
            }
        </style>
        <?php
    }
}
