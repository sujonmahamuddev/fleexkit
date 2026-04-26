<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * FleexKit Post Title Widget
 * 
 * Dinamically outputs the title of the current post.
 */
class FleexKit_Post_Title_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'fleexkit-post-title'; }
    public function get_title()      { return __( 'FleexKit Post Title', 'fleexkit' ); }
    public function get_icon()       { return 'eicon-post-title'; }
    public function get_categories() { return [ 'fleexkit' ]; }

    protected function register_controls() {

        // --- Content Tab ---
        $this->start_controls_section(
            'section_title',
            [
                'label' => __( 'Title', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'title_tag',
            [
                'label'   => __( 'HTML Tag', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'h1'   => 'H1',
                    'h2'   => 'H2',
                    'h3'   => 'H3',
                    'h4'   => 'H4',
                    'h5'   => 'H5',
                    'h6'   => 'H6',
                    'div'  => 'div',
                    'span' => 'span',
                    'p'    => 'p',
                ],
                'default' => 'h1',
            ]
        );

        $this->add_responsive_control(
            'align',
            [
                'label'   => __( 'Alignment', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __( 'Left', 'fleexkit' ),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __( 'Center', 'fleexkit' ),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __( 'Right', 'fleexkit' ),
                        'icon'  => 'eicon-text-align-right',
                    ],
                    'justify' => [
                        'title' => __( 'Justified', 'fleexkit' ),
                        'icon'  => 'eicon-text-align-justify',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-post-title' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'link_to',
            [
                'label'   => __( 'Link', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'none',
                'options' => [
                    'none'     => __( 'None', 'fleexkit' ),
                    'post_url' => __( 'Post URL', 'fleexkit' ),
                    'custom'   => __( 'Custom URL', 'fleexkit' ),
                ],
            ]
        );

        $this->add_control(
            'custom_link',
            [
                'label'       => __( 'Custom Link', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'placeholder' => __( 'https://your-link.com', 'fleexkit' ),
                'condition'   => [
                    'link_to' => 'custom',
                ],
            ]
        );

        $this->end_controls_section();

        // --- Style Tab ---
        $this->start_controls_section(
            'section_style_title',
            [
                'label' => __( 'Title', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label'     => __( 'Text Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-post-title' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .fleexkit-post-title a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_color_hover',
            [
                'label'     => __( 'Hover Text Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => [
                    'link_to!' => 'none',
                ],
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-post-title a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .fleexkit-post-title',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Text_Shadow::get_type(),
            [
                'name' => 'text_shadow',
                'selector' => '{{WRAPPER}} .fleexkit-post-title',
            ]
        );

        $this->add_control(
            'blend_mode',
            [
                'label' => esc_html__( 'Blend Mode', 'fleexkit' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    '' => esc_html__( 'Normal', 'fleexkit' ),
                    'multiply' => 'Multiply',
                    'screen' => 'Screen',
                    'overlay' => 'Overlay',
                    'darken' => 'Darken',
                    'lighten' => 'Lighten',
                    'color-dodge' => 'Color Dodge',
                    'saturation' => 'Saturation',
                    'color' => 'Color',
                    'difference' => 'Difference',
                    'exclusion' => 'Exclusion',
                    'hue' => 'Hue',
                    'luminosity' => 'Luminosity',
                ],
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-post-title' => 'mix-blend-mode: {{VALUE}}',
                ],
                'separator' => 'none',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $title = get_the_title();
        if ( empty( $title ) ) {
            return;
        }

        $link_url = '';
        if ( $settings['link_to'] === 'post_url' ) {
            $link_url = get_permalink();
        } elseif ( $settings['link_to'] === 'custom' && ! empty( $settings['custom_link']['url'] ) ) {
            $link_url = $settings['custom_link']['url'];
            $this->add_link_attributes( 'link', $settings['custom_link'] );
        }

        $tag = \Elementor\Utils::validate_html_tag( $settings['title_tag'] );

        $title_html = $title;

        if ( ! empty( $link_url ) ) {
            $title_html = sprintf( '<a href="%s" %s>%s</a>', esc_url( $link_url ), $this->get_render_attribute_string( 'link' ), $title );
        }

        printf( '<%1$s class="fleexkit-post-title">%2$s</%1$s>', $tag, $title_html );
    }
}
