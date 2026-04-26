<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * FleexKit Site Logo Widget
 * 
 * A custom site logo widget with flexible sizing and linking options.
 */
class FleexKit_Site_Logo_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'fleexkit-site-logo'; }
    public function get_title()      { return __( 'FleexKit Site Logo', 'fleexkit' ); }
    public function get_icon()       { return 'eicon-site-logo'; }
    public function get_categories() { return [ 'fleexkit' ]; }

    protected function register_controls() {

        // --- Content Tab ---
        $this->start_controls_section(
            'section_image',
            [
                'label' => __( 'Logo', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'logo_image',
            [
                'label'   => __( 'Choose Image', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Image_Size::get_type(),
            [
                'name'    => 'logo_image', // Usage: `{name}_size` and `{name}_custom_dimension`
                'default' => 'full',
                'separator' => 'none',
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
                ],
                'selectors' => [
                    '{{WRAPPER}}' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'link_to',
            [
                'label'   => __( 'Link To', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'site_url',
                'options' => [
                    'none'     => __( 'None', 'fleexkit' ),
                    'site_url' => __( 'Site URL', 'fleexkit' ),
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
                'dynamic'     => [
                    'active' => true,
                ],
            ]
        );

        $this->end_controls_section();

        // --- Style Tab ---
        $this->start_controls_section(
            'section_style_image',
            [
                'label' => __( 'Image', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'width',
            [
                'label'      => __( 'Width', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'vw' ],
                'range'      => [
                    'px' => [ 'min' => 10, 'max' => 1000 ],
                    '%'  => [ 'min' => 0, 'max' => 100 ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-site-logo-img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'max_width',
            [
                'label'      => __( 'Max Width', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'vw' ],
                'range'      => [
                    'px' => [ 'min' => 10, 'max' => 1000 ],
                    '%'  => [ 'min' => 0, 'max' => 100 ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-site-logo-img' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'height',
            [
                'label'      => __( 'Height', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'vh' ],
                'range'      => [
                    'px' => [ 'min' => 10, 'max' => 500 ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-site-logo-img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'object_fit',
            [
                'label'   => __( 'Object Fit', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => '',
                'options' => [
                    ''        => __( 'Default', 'fleexkit' ),
                    'fill'    => __( 'Fill', 'fleexkit' ),
                    'cover'   => __( 'Cover', 'fleexkit' ),
                    'contain' => __( 'Contain', 'fleexkit' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .fk-site-logo-img' => 'object-fit: {{VALUE}};',
                ],
                'condition' => [
                    'height[size]!' => '',
                ],
            ]
        );

        $this->start_controls_tabs( 'image_effects' );

        $this->start_controls_tab( 'normal', [ 'label' => __( 'Normal', 'fleexkit' ) ] );

        $this->add_control(
            'opacity',
            [
                'label'     => __( 'Opacity', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [ 'max' => 1, 'min' => 0.10, 'step' => 0.01 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .fk-site-logo-img' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'css_filters',
                'selector' => '{{WRAPPER}} .fk-site-logo-img',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab( 'hover', [ 'label' => __( 'Hover', 'fleexkit' ) ] );

        $this->add_control(
            'opacity_hover',
            [
                'label'     => __( 'Opacity', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [ 'max' => 1, 'min' => 0.10, 'step' => 0.01 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .fk-site-logo-img:hover' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'css_filters_hover',
                'selector' => '{{WRAPPER}} .fk-site-logo-img:hover',
            ]
        );

        $this->add_control(
            'hover_transition',
            [
                'label'     => __( 'Transition Duration', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'default'   => [ 'size' => 0.3 ],
                'selectors' => [
                    '{{WRAPPER}} .fk-site-logo-img' => 'transition-duration: {{SIZE}}s',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( empty( $settings['logo_image']['url'] ) ) {
            return;
        }

        $link_url = '';
        if ( $settings['link_to'] === 'site_url' ) {
            $link_url = site_url();
        } elseif ( $settings['link_to'] === 'custom' && ! empty( $settings['custom_link']['url'] ) ) {
            $link_url = $settings['custom_link']['url'];
            $this->add_link_attributes( 'link', $settings['custom_link'] );
        }

        $image_html = \Elementor\Group_Control_Image_Size::get_attachment_image_html( $settings, 'logo_image', 'logo_image' );

        // Add custom class to the image for easier targeting
        $image_html = str_replace( '<img ', '<img class="fk-site-logo-img" ', $image_html );

        ?>
        <div class="fleexkit-site-logo-wrapper">
            <?php if ( ! empty( $link_url ) ) : ?>
                <a href="<?php echo esc_url( $link_url ); ?>" <?php echo $this->get_render_attribute_string( 'link' ); ?>>
                    <?php echo wp_kses_post( $image_html ); ?>
                </a>
            <?php else : ?>
                <?php echo wp_kses_post( $image_html ); ?>
            <?php endif; ?>
        </div>
        <?php
    }
}
