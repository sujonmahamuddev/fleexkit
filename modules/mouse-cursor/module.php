<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class FleexKit_Module_Cursor {

    public function __construct() {
        // Adds a custom cursor hovering effect wrapper logic
        add_action( 'elementor/element/common/_section_style/after_section_end', [ $this, 'register_controls' ], 10, 2 );
        add_action( 'elementor/element/section/section_advanced/after_section_end', [ $this, 'register_controls' ], 10, 2 );
        add_action( 'elementor/element/container/section_layout/after_section_end', [ $this, 'register_controls' ], 10, 2 );

        add_action( 'elementor/frontend/before_render', [ $this, 'before_render' ], 10, 1 );
    }

    public function register_controls( $element, $args ) {
        $element->start_controls_section(
            'fk_section_cursor',
            [
                'label' => __( 'Mouse Cursor (FleexKit)', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
            ]
        );

        $element->add_control(
            'fk_cursor_enable',
            [
                'label'        => __( 'Custom Cursor on Hover', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'On', 'fleexkit' ),
                'label_off'    => __( 'Off', 'fleexkit' ),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $element->add_control(
            'fk_cursor_image',
            [
                'label'   => __( 'Cursor Image (SVG/PNG)', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
                'condition' => [
                    'fk_cursor_enable' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}}'         => 'cursor: url("{{URL}}"), auto;',
                    '{{WRAPPER}} *'       => 'cursor: url("{{URL}}"), auto;',
                    '{{WRAPPER}} a'       => 'cursor: url("{{URL}}"), pointer;',
                    '{{WRAPPER}} a *'     => 'cursor: url("{{URL}}"), pointer;',
                    '{{WRAPPER}} button'  => 'cursor: url("{{URL}}"), pointer;',
                ],
            ]
        );

        $element->end_controls_section();
    }

    public function before_render( $element ) {
        // Handled purely via CSS mapping in register_controls
    }
}
