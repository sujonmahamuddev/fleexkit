<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class FleexKit_Gallery_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'fleexkit-gallery'; }
    public function get_title()      { return __( 'FleexKit Gallery', 'fleexkit' ); }
    public function get_icon()       { return 'eicon-gallery-grid'; }
    public function get_categories() { return [ 'fleexkit' ]; }
    public function get_keywords()   { return [ 'gallery', 'image', 'masonry', 'grid', 'overlay', 'lightbox' ]; }

    protected function register_controls() {

        // --- Items Section ---
        $this->start_controls_section(
            'section_items',
            [
                'label' => __( 'Gallery Items', 'fleexkit' ),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'image',
            [
                'label'   => __( 'Choose Image', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label'       => __( 'Title', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'Gallery Item Title', 'fleexkit' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label'       => __( 'Description', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => __( 'This is a description for the gallery item.', 'fleexkit' ),
            ]
        );
        
        $repeater->add_control(
            'icon',
            [
                'label' => __( 'Icon', 'fleexkit' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-plus',
                    'library' => 'solid',
                ],
            ]
        );

        $repeater->add_control(
            'button_text',
            [
                'label'   => __( 'Button Text', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Read More', 'fleexkit' ),
            ]
        );

        $repeater->add_control(
            'link',
            [
                'label' => __( 'Link', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::URL,
                'dynamic' => [ 'active' => true ],
                'placeholder' => __( 'https://your-link.com', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'items',
            [
                'label'       => __( 'Items', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [ 'title' => __( 'Gallery Item #1', 'fleexkit' ) ],
                    [ 'title' => __( 'Gallery Item #2', 'fleexkit' ) ],
                    [ 'title' => __( 'Gallery Item #3', 'fleexkit' ) ],
                    [ 'title' => __( 'Gallery Item #4', 'fleexkit' ) ],
                ],
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->end_controls_section();

        // --- Layout Section ---
        $this->start_controls_section(
            'section_layout',
            [
                'label' => __( 'Layout Options', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'layout_type',
            [
                'label'   => __( 'Layout Concept', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'grid'    => __( 'Normal Grid', 'fleexkit' ),
                    'masonry' => __( 'Masonry', 'fleexkit' ),
                ],
                'default' => 'grid',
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
                    '5' => '5',
                    '6' => '6',
                ],
                'default'         => '3',
                'tablet_default'  => '2',
                'mobile_default'  => '1',
                'selectors'       => [
                    '{{WRAPPER}} .fk-gallery-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                    '{{WRAPPER}} .fk-gallery-masonry' => 'column-count: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'gap',
            [
                'label'      => __( 'Gap', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem' ],
                'default'    => [ 'unit' => 'px', 'size' => 15 ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-gallery-grid' => 'gap: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .fk-gallery-masonry' => 'column-gap: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .fk-gallery-masonry .fk-gallery-item' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'item_height',
            [
                'label'      => __( 'Image Height', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'vh', 'em' ],
                'range'      => [ 'px' => [ 'min' => 100, 'max' => 1000 ] ],
                'default'    => [ 'unit' => 'px', 'size' => 300 ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-gallery-grid .fk-gallery-image' => 'height: {{SIZE}}{{UNIT}}; object-fit: cover;',
                ],
                'condition'  => [
                    'layout_type' => 'grid',
                ]
            ]
        );

        $this->end_controls_section();
        
        // --- Settings Section ---
        $this->start_controls_section(
            'section_settings',
            [
                'label' => __( 'Overlay & Settings', 'fleexkit' ),
            ]
        );
        
        $this->add_control(
            'link_to',
            [
                'label'   => __( 'Image Linking', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'none'     => __( 'None', 'fleexkit' ),
                    'lightbox' => __( 'Lightbox Popup', 'fleexkit' ),
                    'custom'   => __( 'Custom Link (From Item Settings)', 'fleexkit' ),
                ],
                'default' => 'lightbox',
            ]
        );

        $this->add_control(
            'overlay_hover_anim',
            [
                'label'   => __( 'Overlay Hover Animation', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'fade'       => __( 'Fade', 'fleexkit' ),
                    'slide-up'   => __( 'Slide Up', 'fleexkit' ),
                    'zoom'       => __( 'Zoom In', 'fleexkit' ),
                ],
                'default' => 'fade',
            ]
        );

        $this->add_control(
            'show_title',
            [
                'label'   => __( 'Show Title', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_desc',
            [
                'label'   => __( 'Show Description', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_icon',
            [
                'label'   => __( 'Show Icon', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_button',
            [
                'label'   => __( 'Show Button', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        // --- STYLE TAB ---
        
        // Items Style
        $this->start_controls_section(
            'section_style_items',
            [
                'label' => __( 'Items Wrapper', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'border_radius',
            [
                'label'      => __( 'Border Radius', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-gallery-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'item_box_shadow',
                'selector' => '{{WRAPPER}} .fk-gallery-item',
            ]
        );
        $this->end_controls_section();

        // Overlay Style
        $this->start_controls_section(
            'section_style_overlay',
            [
                'label' => __( 'Overlay Options', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'overlay_bg',
            [
                'label'     => __( 'Background Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fk-gallery-overlay' => 'background-color: {{VALUE}};',
                ],
                'default'   => 'rgba(0,0,0,0.6)',
            ]
        );
        
        $this->add_responsive_control(
            'overlay_alignment',
            [
                'label'   => __( 'Alignment', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [ 'title' => __( 'Left', 'fleexkit' ), 'icon' => 'eicon-text-align-left' ],
                    'center' => [ 'title' => __( 'Center', 'fleexkit' ), 'icon' => 'eicon-text-align-center' ],
                    'right' => [ 'title' => __( 'Right', 'fleexkit' ), 'icon' => 'eicon-text-align-right' ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .fk-gallery-overlay-inner' => 'text-align: {{VALUE}};',
                ],
                'default' => 'center'
            ]
        );

        $this->add_responsive_control(
            'overlay_padding',
            [
                'label'      => __( 'Padding', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-gallery-overlay-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Sub categories for Text properties
        $this->add_control( 'heading_style_title', [ 'label' => __( 'Title', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ] );
        $this->add_control(
            'title_color',
            [
                'label'     => __( 'Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-gallery-title' => 'color: {{VALUE}};' ],
                'default'   => '#fff'
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .fk-gallery-title',
            ]
        );
        $this->add_responsive_control(
            'title_margin',
            [
                'label'      => __( 'Margin Bottom', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'selectors'  => [ '{{WRAPPER}} .fk-gallery-title' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
            ]
        );

        $this->add_control( 'heading_style_desc', [ 'label' => __( 'Description', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ] );
        $this->add_control(
            'desc_color',
            [
                'label'     => __( 'Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-gallery-desc' => 'color: {{VALUE}};' ],
                'default'   => '#eee'
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'desc_typography',
                'selector' => '{{WRAPPER}} .fk-gallery-desc',
            ]
        );
        $this->add_responsive_control(
            'desc_margin',
            [
                'label'      => __( 'Margin Bottom', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'selectors'  => [ '{{WRAPPER}} .fk-gallery-desc' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
            ]
        );

        $this->add_control( 'heading_style_icon', [ 'label' => __( 'Icon', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ] );
        $this->add_control(
            'icon_color',
            [
                'label'     => __( 'Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-gallery-icon i, {{WRAPPER}} .fk-gallery-icon svg' => 'color: {{VALUE}}; fill: {{VALUE}};' ],
                'default'   => '#fff'
            ]
        );
        $this->add_responsive_control(
            'icon_size',
            [
                'label'      => __( 'Icon Size', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'selectors'  => [ '{{WRAPPER}} .fk-gallery-icon i' => 'font-size: {{SIZE}}{{UNIT}};', '{{WRAPPER}} .fk-gallery-icon svg' => 'width: {{SIZE}}{{UNIT}}; fill: currentColor;' ],
            ]
        );
        $this->add_responsive_control(
            'icon_margin',
            [
                'label'      => __( 'Margin Bottom', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'selectors'  => [ '{{WRAPPER}} .fk-gallery-icon' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
            ]
        );

        $this->end_controls_section();

        // Button Style
        $this->start_controls_section(
            'section_style_button',
            [
                'label' => __( 'Button Style', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'btn_color',
            [
                'label'     => __( 'Text Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-gallery-btn' => 'color: {{VALUE}};' ],
                'default'   => '#000'
            ]
        );
        $this->add_control(
            'btn_bg',
            [
                'label'     => __( 'Background', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-gallery-btn' => 'background-color: {{VALUE}};' ],
                'default'   => '#fff'
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'btn_typography',
                'selector' => '{{WRAPPER}} .fk-gallery-btn',
            ]
        );
        $this->add_responsive_control(
            'btn_padding',
            [
                'label'      => __( 'Padding', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-gallery-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'btn_border_radius',
            [
                'label'      => __( 'Border Radius', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-gallery-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( empty( $settings['items'] ) ) return;

        $layout  = $settings['layout_type'];
        $anim    = $settings['overlay_hover_anim'];
        $gid     = $this->get_id();
        
        $wrapper_class = ( $layout === 'masonry' ) ? 'fk-gallery-masonry' : 'fk-gallery-grid';

        // Lightbox tracking string. Elementor handles data-elementor-lightbox-slideshow to group.
        $lightbox_group = "fk_gallery_" . $gid;

        ?>
        <div class="fk-gallery-wrapper <?php echo esc_attr( $wrapper_class ); ?>">
            <?php foreach ( $settings['items'] as $index => $item ) : 
                
                $image_url = !empty( $item['image']['url'] ) ? $item['image']['url'] : '';
                if ( empty( $image_url ) ) continue;
                
                // Set Custom Link Attributes
                $custom_link_attr = '';
                if ( !empty( $item['link']['url'] ) ) {
                    $target = !empty( $item['link']['is_external'] ) ? ' target="_blank"' : '';
                    $rel    = !empty( $item['link']['nofollow'] ) ? ' rel="nofollow"' : '';
                    $custom_link_attr = 'href="' . esc_url( $item['link']['url'] ) . '"' . $target . $rel;
                }
                
                // Lightbox Link Attribute
                $lightbox_attr = 'href="' . esc_url( $image_url ) . '" data-elementor-open-lightbox="yes" data-elementor-lightbox-slideshow="' . esc_attr($lightbox_group) . '"';

            ?>
            <div class="fk-gallery-item fk-overlay-anim-<?php echo esc_attr( $anim ); ?>">
                <div class="fk-gallery-item-inner">
                    
                    <img class="fk-gallery-image" src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy" />
                    
                    <div class="fk-gallery-overlay">
                        <div class="fk-gallery-overlay-inner">
                            <?php if ( $settings['show_icon'] === 'yes' && !empty( $item['icon']['value'] ) ) : ?>
                                <a class="fk-gallery-icon" <?php echo $lightbox_attr; ?>>
                                    <?php \Elementor\Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] ); ?>
                                </a>
                            <?php endif; ?>
                            
                            <?php if ( $settings['show_title'] === 'yes' && !empty( $item['title'] ) ) : ?>
                                <?php if ( !empty( $custom_link_attr ) ) : ?>
                                    <a class="fk-gallery-title-link" <?php echo $custom_link_attr; ?>>
                                        <h4 class="fk-gallery-title"><?php echo wp_kses_post( $item['title'] ); ?></h4>
                                    </a>
                                <?php else : ?>
                                    <h4 class="fk-gallery-title"><?php echo wp_kses_post( $item['title'] ); ?></h4>
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <?php if ( $settings['show_desc'] === 'yes' && !empty( $item['description'] ) ) : ?>
                                <div class="fk-gallery-desc"><?php echo wp_kses_post( $item['description'] ); ?></div>
                            <?php endif; ?>
                            
                            <?php if ( $settings['show_button'] === 'yes' && !empty( $item['button_text'] ) ) : ?>
                                <?php if ( !empty( $custom_link_attr ) ) : ?>
                                    <a class="fk-gallery-btn" <?php echo $custom_link_attr; ?>><?php echo esc_html( $item['button_text'] ); ?></a>
                                <?php else: ?>
                                    <span class="fk-gallery-btn"><?php echo esc_html( $item['button_text'] ); ?></span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <style>
            /* Base Grid */
            .fk-gallery-grid {
                display: grid;
            }
            .fk-gallery-masonry {
                display: block;
            }
            .fk-gallery-item {
                position: relative;
                overflow: hidden;
                width: 100%;
                /* break inside for masonry */
                -webkit-column-break-inside: avoid;
                page-break-inside: avoid;
                break-inside: avoid;
            }
            .fk-gallery-item:hover {
                z-index: 10;
            }
            .fk-gallery-item-inner {
                display: block;
                position: relative;
                width: 100%;
                height: 100%;
            }
            .fk-gallery-image {
                width: 100%;
                display: block;
                transition: transform 0.4s ease;
            }
            .fk-gallery-item:hover .fk-gallery-image {
                transform: scale(1.05); /* subtle zoom on hover */
            }
            
            /* Overlay */
            .fk-gallery-overlay {
                position: absolute;
                top: 0; left: 0; right: 0; bottom: 0;
                display: flex;
                flex-direction: column;
                justify-content: center;
                opacity: 0;
                transition: all 0.4s ease;
            }
            .fk-gallery-overlay-inner {
                padding: 30px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                height: 100%;
                width: 100%;
            }
            .fk-gallery-item:hover .fk-gallery-overlay {
                opacity: 1;
            }
            
            /* Inner elements spacing */
            .fk-gallery-icon { 
                margin-bottom: 10px; 
                display: inline-block;
                cursor: pointer;
                text-decoration: none;
            }
            .fk-gallery-title-link {
                text-decoration: none;
                display: inline-block;
            }
            .fk-gallery-title { margin: 0 0 10px 0; }
            .fk-gallery-desc { margin-bottom: 15px; }
            .fk-gallery-btn { 
                display: inline-block; 
                padding: 10px 20px; 
                transition: all 0.3s ease; 
                font-weight: 600;
                text-decoration: none;
                cursor: pointer;
            }
            
            /* Overlay Animations */
            .fk-overlay-anim-slide-up .fk-gallery-overlay-inner {
                transform: translateY(30px);
                transition: transform 0.4s ease;
            }
            .fk-overlay-anim-slide-up:hover .fk-gallery-overlay-inner {
                transform: translateY(0);
            }
            
            .fk-overlay-anim-zoom .fk-gallery-overlay-inner {
                transform: scale(0.8);
                transition: transform 0.4s ease;
            }
            .fk-overlay-anim-zoom:hover .fk-gallery-overlay-inner {
                transform: scale(1);
            }
        </style>
        <?php
    }
}
