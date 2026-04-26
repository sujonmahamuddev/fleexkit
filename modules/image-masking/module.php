<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class FleexKit_Module_Masking {

    public function __construct() {
        // Masking is best applied to images and generic widgets
        add_action( 'elementor/element/common/_section_style/after_section_end', [ $this, 'register_controls' ], 10, 2 );
        add_action( 'elementor/element/section/section_advanced/after_section_end', [ $this, 'register_controls' ], 10, 2 );
        add_action( 'elementor/element/container/section_layout/after_section_end', [ $this, 'register_controls' ], 10, 2 );

        add_action( 'elementor/frontend/before_render', [ $this, 'before_render' ], 10, 1 );
    }

    public function register_controls( $element, $args ) {
        $element->start_controls_section(
            'fk_section_masking',
            [
                'label' => __( 'Image Masking (FleexKit)', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
            ]
        );

        $element->add_control(
            'fk_mask_enable',
            [
                'label'        => __( 'Enable Masking', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'On', 'fleexkit' ),
                'label_off'    => __( 'Off', 'fleexkit' ),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $element->add_control(
            'fk_mask_image',
            [
                'label'   => __( 'Mask Shape (SVG / PNG)', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
                'condition' => [
                    'fk_mask_enable' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}} > .elementor-widget-container, {{WRAPPER}} > .elementor-container' => 'mask-image: url("{{URL}}"); -webkit-mask-image: url("{{URL}}"); mask-size: contain; mask-repeat: no-repeat; mask-position: center; -webkit-mask-size: contain; -webkit-mask-repeat: no-repeat; -webkit-mask-position: center;',
                ],
            ]
        );

        $element->add_control(
            'fk_mask_size',
            [
                'label'   => __( 'Size', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'contain',
                'options' => [
                    'auto'    => __( 'Auto', 'fleexkit' ),
                    'cover'   => __( 'Cover', 'fleexkit' ),
                    'contain' => __( 'Contain', 'fleexkit' ),
                    'custom'  => __( 'Custom', 'fleexkit' ),
                ],
                'condition' => [
                    'fk_mask_enable' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}} > .elementor-widget-container, {{WRAPPER}} > .elementor-container' => 'mask-size: {{VALUE}}; -webkit-mask-size: {{VALUE}};',
                ],
            ]
        );

        $element->end_controls_section();
    }

    public function before_render( $element ) {
        // Logic exists purely via the Elementor CSS selectors injected above
    }
}
