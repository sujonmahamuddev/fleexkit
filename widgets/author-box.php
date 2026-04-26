<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * FleexKit Author Box Widget
 * 
 * Displays an author box with dynamic data from the current post or custom data.
 */
class FleexKit_Author_Box_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'fleexkit-author-box'; }
    public function get_title()      { return __( 'FleexKit Author Box', 'fleexkit' ); }
    public function get_icon()       { return 'eicon-person'; }
    public function get_categories() { return [ 'fleexkit' ]; }

    protected function register_controls() {

        // --- Content Tab ---
        $this->start_controls_section(
            'section_author_info',
            [
                'label' => __( 'Author Info', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'source',
            [
                'label'   => __( 'Source', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'current',
                'options' => [
                    'current' => __( 'Current Author', 'fleexkit' ),
                    'custom'  => __( 'Custom', 'fleexkit' ),
                ],
            ]
        );

        // Custom Source Fields
        $this->add_control(
            'custom_image',
            [
                'label'     => __( 'Profile Picture', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::MEDIA,
                'condition' => [
                    'source' => 'custom',
                ],
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'custom_name',
            [
                'label'       => __( 'Name', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'John Doe', 'fleexkit' ),
                'condition'   => [
                    'source' => 'custom',
                ],
            ]
        );

        $this->add_control(
            'custom_bio',
            [
                'label'       => __( 'Biography', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => __( 'A short biography of the author goes here.', 'fleexkit' ),
                'condition'   => [
                    'source' => 'custom',
                ],
            ]
        );

        $this->add_control(
            'custom_link',
            [
                'label'       => __( 'Author Link', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'placeholder' => __( 'https://your-link.com', 'fleexkit' ),
                'condition'   => [
                    'source' => 'custom',
                ],
            ]
        );

        $this->add_control(
            'show_image',
            [
                'label'        => __( 'Show Profile Picture', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
                'separator'    => 'before',
            ]
        );

        $this->add_control(
            'link_to_author',
            [
                'label'        => __( 'Link Name to Archive', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
                'condition'    => [
                    'source' => 'current',
                ],
            ]
        );

        $this->add_responsive_control(
            'layout',
            [
                'label'   => __( 'Image Position', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::CHOOSE,
                'default' => 'left',
                'options' => [
                    'left' => [
                        'title' => __( 'Left', 'fleexkit' ),
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'top' => [
                        'title' => __( 'Top', 'fleexkit' ),
                        'icon'  => 'eicon-v-align-top',
                    ],
                    'right' => [
                        'title' => __( 'Right', 'fleexkit' ),
                        'icon'  => 'eicon-h-align-right',
                    ],
                ],
            ]
        );

        $this->end_controls_section();

        // --- Style Tab ---
        
        // Image Style
        $this->start_controls_section(
            'section_style_image',
            [
                'label' => __( 'Image', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_image' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_size',
            [
                'label'      => __( 'Size', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range'      => [
                    'px' => [ 'min' => 20, 'max' => 300 ],
                ],
                'default'    => [ 'size' => 100, 'unit' => 'px' ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-author-avatar img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'image_border_radius',
            [
                'label'      => __( 'Border Radius', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-author-avatar img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Text Style
        $this->start_controls_section(
            'section_style_text',
            [
                'label' => __( 'Text', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        
        $this->add_responsive_control(
            'text_align',
            [
                'label'   => __( 'Alignment', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left'   => [ 'title' => __( 'Left', 'fleexkit' ), 'icon' => 'eicon-text-align-left' ],
                    'center' => [ 'title' => __( 'Center', 'fleexkit' ), 'icon' => 'eicon-text-align-center' ],
                    'right'  => [ 'title' => __( 'Right', 'fleexkit' ), 'icon' => 'eicon-text-align-right' ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .fk-author-content' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'heading_name_style',
            [
                'type' => \Elementor\Controls_Manager::HEADING,
                'label' => __( 'Name', 'fleexkit' ),
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'name_color',
            [
                'label'     => __( 'Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fk-author-name' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .fk-author-name a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'name_typography',
                'selector' => '{{WRAPPER}} .fk-author-name',
            ]
        );
        
        $this->add_responsive_control(
            'name_margin',
            [
                'label'      => __( 'Margin', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em' ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-author-name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'heading_bio_style',
            [
                'type' => \Elementor\Controls_Manager::HEADING,
                'label' => __( 'Biography', 'fleexkit' ),
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'bio_color',
            [
                'label'     => __( 'Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fk-author-bio' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'bio_typography',
                'selector' => '{{WRAPPER}} .fk-author-bio',
            ]
        );

        $this->end_controls_section();
        
        // Container Style
        $this->start_controls_section(
            'section_style_container',
            [
                'label' => __( 'Container', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        
        $this->add_control(
            'container_bg',
            [
                'label'     => __( 'Background Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fk-author-box' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        
        $this->add_responsive_control(
            'container_padding',
            [
                'label'      => __( 'Padding', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em' ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-author-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        
        $this->add_control(
            'container_border_radius',
            [
                'label'      => __( 'Border Radius', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-author-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        
        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'container_shadow',
                'selector' => '{{WRAPPER}} .fk-author-box',
            ]
        );
        
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'container_border',
                'selector' => '{{WRAPPER}} .fk-author-box',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $author = [
            'name'   => '',
            'bio'    => '',
            'avatar' => '',
            'link'   => '',
        ];

        if ( $settings['source'] === 'current' ) {
            $author_id = get_post_field( 'post_author', get_the_ID() );
            if ( $author_id ) {
                $author['name']   = get_the_author_meta( 'display_name', $author_id );
                $author['bio']    = get_the_author_meta( 'description', $author_id );
                $author['avatar'] = get_avatar_url( $author_id, [ 'size' => 300 ] );
                if ( $settings['link_to_author'] === 'yes' ) {
                    $author['link'] = get_author_posts_url( $author_id );
                }
            }
        } else {
            $author['name']   = $settings['custom_name'];
            $author['bio']    = $settings['custom_bio'];
            if ( ! empty( $settings['custom_image']['url'] ) ) {
                $author['avatar'] = $settings['custom_image']['url'];
            }
            if ( ! empty( $settings['custom_link']['url'] ) ) {
                $author['link'] = $settings['custom_link']['url'];
                $this->add_link_attributes( 'custom_link', $settings['custom_link'] );
            }
        }

        // Apply Layout Classes
        $layout_class = 'fk-layout-' . $settings['layout'];
        if ( ! empty( $settings['layout_tablet'] ) ) {
            $layout_class .= ' fk-layout-tablet-' . $settings['layout_tablet'];
        }
        if ( ! empty( $settings['layout_mobile'] ) ) {
            $layout_class .= ' fk-layout-mobile-' . $settings['layout_mobile'];
        }

        ?>
        <div class="fk-author-box <?php echo esc_attr( $layout_class ); ?>">
            
            <?php if ( $settings['show_image'] === 'yes' && ! empty( $author['avatar'] ) ) : ?>
                <div class="fk-author-avatar">
                     <?php if ( ! empty( $author['link'] ) ) : ?>
                         <a href="<?php echo esc_url( $author['link'] ); ?>" <?php echo $settings['source'] === 'custom' ? $this->get_render_attribute_string('custom_link') : ''; ?>>
                     <?php endif; ?>
                     
                     <img src="<?php echo esc_url( $author['avatar'] ); ?>" alt="<?php echo esc_attr( $author['name'] ); ?>">
                     
                     <?php if ( ! empty( $author['link'] ) ) : ?>
                         </a>
                     <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="fk-author-content">
                <?php if ( ! empty( $author['name'] ) ) : ?>
                    <h4 class="fk-author-name">
                        <?php if ( ! empty( $author['link'] ) ) : ?>
                            <a href="<?php echo esc_url( $author['link'] ); ?>" <?php echo $settings['source'] === 'custom' ? $this->get_render_attribute_string('custom_link') : ''; ?>>
                                <?php echo esc_html( $author['name'] ); ?>
                            </a>
                        <?php else : ?>
                            <?php echo esc_html( $author['name'] ); ?>
                        <?php endif; ?>
                    </h4>
                <?php endif; ?>

                <?php if ( ! empty( $author['bio'] ) ) : ?>
                    <div class="fk-author-bio">
                        <?php echo wp_kses_post( wpautop( $author['bio'] ) ); ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>

        <style>
            .fk-author-box {
                display: flex;
                align-items: center;
                gap: 20px;
            }
            .fk-layout-top { flex-direction: column; text-align: center; }
            .fk-layout-right { flex-direction: row-reverse; }
            .fk-layout-left { flex-direction: row; }
            
            .fk-author-avatar img {
                object-fit: cover;
                display: block;
            }
            .fk-author-name {
                margin: 0 0 10px 0;
            }
            .fk-author-name a {
                text-decoration: none;
            }
            
            /* Add media queries inline for simple breakpoints based on Elementor standard */
            @media (max-width: 1024px) {
                .fk-author-box.fk-layout-tablet-top { flex-direction: column; text-align: center; }
                .fk-author-box.fk-layout-tablet-right { flex-direction: row-reverse; text-align: right; }
                .fk-author-box.fk-layout-tablet-left { flex-direction: row; text-align: left; }
            }
            @media (max-width: 767px) {
                .fk-author-box.fk-layout-mobile-top { flex-direction: column; text-align: center; }
                .fk-author-box.fk-layout-mobile-right { flex-direction: row-reverse; text-align: right; }
                .fk-author-box.fk-layout-mobile-left { flex-direction: row; text-align: left; }
            }
        </style>
        <?php
    }
}
