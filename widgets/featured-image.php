<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * FleexKit Featured Image Widget
 * 
 * Dinamically outputs the featured image of the current post.
 */
class FleexKit_Featured_Image_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'fleexkit-featured-image'; }
    public function get_title()      { return __( 'FleexKit Featured Image', 'fleexkit' ); }
    public function get_icon()       { return 'eicon-featured-image'; }
    public function get_categories() { return [ 'fleexkit' ]; }

    protected function register_controls() {

        // --- Content Tab ---
        $this->start_controls_section(
            'section_image',
            [
                'label' => __( 'Image', 'fleexkit' ),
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
                'default' => 'none',
                'options' => [
                    'none'      => __( 'None', 'fleexkit' ),
                    'post_url'  => __( 'Post URL', 'fleexkit' ),
                    'custom'    => __( 'Custom URL', 'fleexkit' ),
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
                    'px' => [ 'min' => 10, 'max' => 1200 ],
                    '%'  => [ 'min' => 0, 'max' => 100 ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} img' => 'width: {{SIZE}}{{UNIT}};',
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
                    'px' => [ 'min' => 10, 'max' => 1200 ],
                    '%'  => [ 'min' => 0, 'max' => 100 ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} img' => 'max-width: {{SIZE}}{{UNIT}};',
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
                    'px' => [ 'min' => 10, 'max' => 1200 ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} img' => 'height: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} img' => 'object-fit: {{VALUE}};',
                ],
                'condition' => [
                    'height[size]!' => '',
                ],
            ]
        );
        
        $this->add_control(
            'border_radius',
            [
                'label'      => __( 'Border Radius', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'image_box_shadow',
                'selector' => '{{WRAPPER}} img',
            ]
        );

        $this->start_controls_tabs( 'image_effects' );

        $this->start_controls_tab( 'normal', [ 'label' => __( 'Normal', 'fleexkit' ) ] );

        $this->add_group_control(
            \Elementor\Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'css_filters',
                'selector' => '{{WRAPPER}} img',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab( 'hover', [ 'label' => __( 'Hover', 'fleexkit' ) ] );

        $this->add_group_control(
            \Elementor\Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'css_filters_hover',
                'selector' => '{{WRAPPER}} img:hover',
            ]
        );

        $this->add_control(
            'hover_transition',
            [
                'label'     => __( 'Transition Duration', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'default'   => [ 'size' => 0.3 ],
                'selectors' => [
                    '{{WRAPPER}} img' => 'transition-duration: {{SIZE}}s',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( ! has_post_thumbnail() ) {
            if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                echo '<div class="fleexkit-missing-thumbnail" style="background:#f1f1f1; padding:40px; text-align:center; color:#666;">' . __( 'Post has no featured image.', 'fleexkit' ) . '</div>';
            }
            return;
        }

        $link_url = '';
        if ( $settings['link_to'] === 'post_url' ) {
            $link_url = get_permalink();
        } elseif ( $settings['link_to'] === 'custom' && ! empty( $settings['custom_link']['url'] ) ) {
            $link_url = $settings['custom_link']['url'];
            $this->add_link_attributes( 'link', $settings['custom_link'] );
        }

        ?>
        <div class="fleexkit-featured-image-wrapper">
            <?php if ( ! empty( $link_url ) ) : ?>
                <a href="<?php echo esc_url( $link_url ); ?>" <?php echo $this->get_render_attribute_string( 'link' ); ?>>
                    <?php the_post_thumbnail( 'full' ); ?>
                </a>
            <?php else : ?>
                <?php the_post_thumbnail( 'full' ); ?>
            <?php endif; ?>
        </div>
        <?php
    }
}
