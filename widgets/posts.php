<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * FleexKit Posts Widget
 * 
 * Displays a query of posts with multiple layout and styling options.
 */
class FleexKit_Posts_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'fleexkit-posts'; }
    public function get_title()      { return __( 'FleexKit Posts', 'fleexkit' ); }
    public function get_icon()       { return 'eicon-posts-grid'; }
    public function get_categories() { return [ 'fleexkit' ]; }

    protected function register_controls() {

        // --- Query Tab ---
        $this->start_controls_section(
            'section_query',
            [
                'label' => __( 'Query', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label'   => __( 'Posts Per Page', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => 6,
                'min'     => 1,
            ]
        );

        $this->add_control(
            'orderby',
            [
                'label'   => __( 'Order By', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'date',
                'options' => [
                    'date'          => __( 'Date', 'fleexkit' ),
                    'title'         => __( 'Title', 'fleexkit' ),
                    'menu_order'    => __( 'Menu Order', 'fleexkit' ),
                    'rand'          => __( 'Random', 'fleexkit' ),
                ],
            ]
        );

        $this->add_control(
            'order',
            [
                'label'   => __( 'Order', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => [
                    'DESC' => __( 'DESC', 'fleexkit' ),
                    'ASC'  => __( 'ASC', 'fleexkit' ),
                ],
            ]
        );
        
        $this->add_control(
            'offset',
            [
                'label'   => __( 'Offset', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => 0,
            ]
        );

        $this->end_controls_section();

        // --- Layout Tab ---
        $this->start_controls_section(
            'section_layout',
            [
                'label' => __( 'Layout', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'skin',
            [
                'label'   => __( 'Skin', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'layout1',
                'options' => [
                    'layout1' => __( 'Classic Grid', 'fleexkit' ),
                    'layout2' => __( 'List View', 'fleexkit' ),
                    'layout3' => __( 'Modern Overlay', 'fleexkit' ),
                    'layout4' => __( 'Bordered Card', 'fleexkit' ),
                    'layout5' => __( 'Minimal', 'fleexkit' ),
                ],
            ]
        );

        $this->add_responsive_control(
            'columns',
            [
                'label'   => __( 'Columns', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'tablet_default' => '2',
                'mobile_default' => '1',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                    '6' => '6',
                ],
            ]
        );

        $image_sizes = get_intermediate_image_sizes();
        $image_options = [ 'full' => __( 'Full', 'fleexkit' ) ];
        foreach ( $image_sizes as $size ) {
            $image_options[ $size ] = ucwords( str_replace( [ '-', '_' ], ' ', $size ) );
        }

        $this->add_control(
            'image_size',
            [
                'label'   => __( 'Image Size', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'medium_large',
                'options' => $image_options,
            ]
        );

        $this->end_controls_section();

        // --- Visibility Tab ---
        $this->start_controls_section(
            'section_visibility',
            [
                'label' => __( 'Elements', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'show_image',
            [
                'label'        => __( 'Show Image', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'show_title',
            [
                'label'        => __( 'Show Title', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'title_tag',
            [
                'label'     => __( 'Title HTML Tag', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6', 'div' => 'div', 'span' => 'span', 'p' => 'p' ],
                'default'   => 'h3',
                'condition' => [ 'show_title' => 'yes' ],
            ]
        );

        $this->add_control(
            'show_meta',
            [
                'label'        => __( 'Show Meta', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'show_excerpt',
            [
                'label'        => __( 'Show Excerpt', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'excerpt_length',
            [
                'label'     => __( 'Excerpt Length (words)', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::NUMBER,
                'default'   => 20,
                'condition' => [ 'show_excerpt' => 'yes' ],
            ]
        );

        $this->add_control(
            'show_button',
            [
                'label'        => __( 'Show Read More', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label'     => __( 'Button Text', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => __( 'Read More', 'fleexkit' ),
                'condition' => [ 'show_button' => 'yes' ],
            ]
        );
        
        $this->add_control(
            'button_icon',
            [
                'label'     => __( 'Button Icon', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::ICONS,
                'condition' => [ 'show_button' => 'yes' ],
            ]
        );

        $this->end_controls_section();

        // ========================================================
        // STYLE TABS
        // ========================================================
        
        // --- Grid Style ---
        $this->start_controls_section(
            'section_style_grid',
            [
                'label' => __( 'Grid Layout', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'column_gap',
            [
                'label'      => __( 'Column Gap', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em' ],
                'default'    => [ 'size' => 30 ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-posts-grid' => 'grid-column-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'row_gap',
            [
                'label'      => __( 'Row Gap', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em' ],
                'default'    => [ 'size' => 30 ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-posts-grid' => 'grid-row-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // --- Box / Card Style ---
        $this->start_controls_section(
            'section_style_box',
            [
                'label' => __( 'Card Settings', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'card_bg',
            [
                'label'     => __( 'Background Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fk-post-item' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'card_border',
                'selector' => '{{WRAPPER}} .fk-post-item',
            ]
        );

        $this->add_control(
            'card_border_radius',
            [
                'label'      => __( 'Border Radius', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-post-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .fk-post-img-wrap img' => 'border-top-left-radius: {{TOP}}{{UNIT}}; border-top-right-radius: {{RIGHT}}{{UNIT}}; border-bottom-right-radius: {{BOTTOM}}{{UNIT}}; border-bottom-left-radius: {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'card_shadow',
                'selector' => '{{WRAPPER}} .fk-post-item',
            ]
        );

        $this->end_controls_section();
        
        // --- Image Style ---
        $this->start_controls_section(
            'section_style_image',
            [
                'label' => __( 'Image', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [ 'show_image' => 'yes' ],
            ]
        );
        
        $this->add_responsive_control(
            'image_ratio',
            [
                'label'      => __( 'Image Aspect Ratio', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'range'      => [ 'px' => [ 'min' => 0.1, 'max' => 2, 'step' => 0.05 ] ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-post-img-wrap' => 'padding-bottom: calc( {{SIZE}} * 100% );',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'image_filters',
                'selector' => '{{WRAPPER}} .fk-post-img-wrap img',
            ]
        );

        $this->end_controls_section();
        
        // --- Content Style ---
        $this->start_controls_section(
            'section_style_content',
            [
                'label' => __( 'Content Padding', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label'      => __( 'Padding', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-post-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        
        $this->add_responsive_control(
            'text_align',
            [
                'label'   => __( 'Text Alignment', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left'   => [ 'title' => __( 'Left', 'fleexkit' ), 'icon' => 'eicon-text-align-left' ],
                    'center' => [ 'title' => __( 'Center', 'fleexkit' ), 'icon' => 'eicon-text-align-center' ],
                    'right'  => [ 'title' => __( 'Right', 'fleexkit' ), 'icon' => 'eicon-text-align-right' ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .fk-post-content' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // --- Typography Colors ---
        $this->start_controls_section(
            'section_style_typography',
            [
                'label' => __( 'Text Elements', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        
        // Title
        $this->add_control( 'heading__title', [ 'type' => \Elementor\Controls_Manager::HEADING, 'label' => __( 'Title', 'fleexkit' ), 'condition' => [ 'show_title' => 'yes' ] ] );
        $this->add_control( 'title_color', [ 'label' => __( 'Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .fk-post-title, {{WRAPPER}} .fk-post-title a' => 'color: {{VALUE}};' ], 'condition' => [ 'show_title' => 'yes' ] ] );
        $this->add_control( 'title_color_hover', [ 'label' => __( 'Hover Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .fk-post-item:hover .fk-post-title a' => 'color: {{VALUE}};' ], 'condition' => [ 'show_title' => 'yes' ] ] );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'title_typography', 'selector' => '{{WRAPPER}} .fk-post-title', 'condition' => [ 'show_title' => 'yes' ] ] );
        $this->add_responsive_control( 'title_spacing', [ 'label' => __( 'Spacing', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::SLIDER, 'selectors' => [ '{{WRAPPER}} .fk-post-title' => 'margin-bottom: {{SIZE}}{{UNIT}};' ], 'condition' => [ 'show_title' => 'yes' ] ] );

        // Meta
        $this->add_control( 'heading__meta', [ 'type' => \Elementor\Controls_Manager::HEADING, 'label' => __( 'Meta', 'fleexkit' ), 'separator' => 'before', 'condition' => [ 'show_meta' => 'yes' ] ] );
        $this->add_control( 'meta_color', [ 'label' => __( 'Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .fk-post-meta, {{WRAPPER}} .fk-post-meta a' => 'color: {{VALUE}};' ], 'condition' => [ 'show_meta' => 'yes' ] ] );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'meta_typography', 'selector' => '{{WRAPPER}} .fk-post-meta', 'condition' => [ 'show_meta' => 'yes' ] ] );
        $this->add_responsive_control( 'meta_spacing', [ 'label' => __( 'Spacing', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::SLIDER, 'selectors' => [ '{{WRAPPER}} .fk-post-meta' => 'margin-bottom: {{SIZE}}{{UNIT}};' ], 'condition' => [ 'show_meta' => 'yes' ] ] );

        // Excerpt
        $this->add_control( 'heading__excerpt', [ 'type' => \Elementor\Controls_Manager::HEADING, 'label' => __( 'Excerpt', 'fleexkit' ), 'separator' => 'before', 'condition' => [ 'show_excerpt' => 'yes' ] ] );
        $this->add_control( 'excerpt_color', [ 'label' => __( 'Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .fk-post-excerpt' => 'color: {{VALUE}};' ], 'condition' => [ 'show_excerpt' => 'yes' ] ] );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'excerpt_typography', 'selector' => '{{WRAPPER}} .fk-post-excerpt', 'condition' => [ 'show_excerpt' => 'yes' ] ] );
        $this->add_responsive_control( 'excerpt_spacing', [ 'label' => __( 'Spacing', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::SLIDER, 'selectors' => [ '{{WRAPPER}} .fk-post-excerpt' => 'margin-bottom: {{SIZE}}{{UNIT}};' ], 'condition' => [ 'show_excerpt' => 'yes' ] ] );

        $this->end_controls_section();
        
        // --- Button Style ---
        $this->start_controls_section(
            'section_style_button',
            [
                'label' => __( 'Button', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [ 'show_button' => 'yes' ],
            ]
        );
        
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'button_typography',
                'selector' => '{{WRAPPER}} .fk-post-read-more',
            ]
        );

        $this->start_controls_tabs( 'tabs_button_colors' );

        $this->start_controls_tab( 'tab_button_normal', [ 'label' => __( 'Normal', 'fleexkit' ) ] );
        $this->add_control( 'button_text_color', [ 'label' => __( 'Text Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .fk-post-read-more' => 'color: {{VALUE}};' ] ] );
        $this->add_control( 'button_bg_color', [ 'label' => __( 'Background Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .fk-post-read-more' => 'background-color: {{VALUE}};' ] ] );
        $this->end_controls_tab();

        $this->start_controls_tab( 'tab_button_hover', [ 'label' => __( 'Hover', 'fleexkit' ) ] );
        $this->add_control( 'button_text_color_hover', [ 'label' => __( 'Text Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .fk-post-read-more:hover' => 'color: {{VALUE}};' ] ] );
        $this->add_control( 'button_bg_color_hover', [ 'label' => __( 'Background Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .fk-post-read-more:hover' => 'background-color: {{VALUE}};' ] ] );
        $this->end_controls_tab();

        $this->end_controls_tabs();
        
        $this->add_responsive_control(
            'button_padding',
            [
                'label'      => __( 'Padding', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-post-read-more' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );
        $this->add_control(
            'button_border_radius2',
            [
                'label'      => __( 'Border Radius', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-post-read-more' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $query_args = [
            'post_type'           => 'post',
            'posts_per_page'      => $settings['posts_per_page'],
            'orderby'             => $settings['orderby'],
            'order'               => $settings['order'],
            'offset'              => $settings['offset'],
            'ignore_sticky_posts' => 1,
            'post_status'         => 'publish',
        ];

        $query = new \WP_Query( $query_args );

        if ( ! $query->have_posts() ) {
            echo '<p>' . __( 'No posts found.', 'fleexkit' ) . '</p>';
            return;
        }

        // Grid Configuration
        $col_desk = isset( $settings['columns'] ) ? $settings['columns'] : 3;
        $col_tab  = isset( $settings['columns_tablet'] ) ? $settings['columns_tablet'] : 2;
        $col_mob  = isset( $settings['columns_mobile'] ) ? $settings['columns_mobile'] : 1;
        $grid_class = "fk-posts-grid fk-cols-$col_desk fk-cols-tablet-$col_tab fk-cols-mobile-$col_mob fk-skin-{$settings['skin']}";

        ?>
        <div class="<?php echo esc_attr( $grid_class ); ?>">
            <?php while ( $query->have_posts() ) : $query->the_post(); 
                // Prepare elements
                $post_id   = get_the_ID();
                $post_url  = get_permalink();
                $title_tag = isset($settings['title_tag']) ? $settings['title_tag'] : 'h3';
                $img_size  = isset($settings['image_size']) ? $settings['image_size'] : 'medium_large';
                $image_url = get_the_post_thumbnail_url( $post_id, $img_size );
                
                // Excerpt Logic
                $excerpt = get_the_excerpt();
                if ( empty( $excerpt ) ) {
                    $excerpt = wp_trim_words( get_the_content(), $settings['excerpt_length'], '...' );
                } else {
                    $excerpt = wp_trim_words( $excerpt, $settings['excerpt_length'], '...' );
                }
            ?>
                <div class="fk-post-item">
                    
                    <?php if ( $settings['show_image'] === 'yes' && $image_url ) : ?>
                        <div class="fk-post-img-wrap">
                            <a href="<?php echo esc_url( $post_url ); ?>">
                                <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <div class="fk-post-content">
                        <?php if ( $settings['show_title'] === 'yes' ) : ?>
                            <<?php echo $title_tag; ?> class="fk-post-title">
                                <a href="<?php echo esc_url( $post_url ); ?>"><?php the_title(); ?></a>
                            </<?php echo $title_tag; ?>>
                        <?php endif; ?>

                        <?php if ( $settings['show_meta'] === 'yes' ) : ?>
                            <div class="fk-post-meta">
                                <span class="fk-meta-author"><i class="far fa-user"></i> <?php the_author(); ?></span>
                                <span class="fk-meta-date"><i class="far fa-calendar-alt"></i> <?php echo get_the_date(); ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ( $settings['show_excerpt'] === 'yes' && ! empty( $excerpt ) ) : ?>
                            <div class="fk-post-excerpt">
                                <?php echo wp_kses_post( $excerpt ); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ( $settings['show_button'] === 'yes' ) : ?>
                            <a href="<?php echo esc_url( $post_url ); ?>" class="fk-post-read-more">
                                <?php echo esc_html( $settings['button_text'] ); ?>
                                <?php if ( ! empty( $settings['button_icon']['value'] ) ) : ?>
                                    <i class="<?php echo esc_attr( $settings['button_icon']['value'] ); ?>"></i>
                                <?php endif; ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>

        <style>
            /* Base Grid System */
            .fk-posts-grid {
                display: grid;
                grid-gap: 30px;
            }
            .fk-cols-1 { grid-template-columns: repeat(1, 1fr); }
            .fk-cols-2 { grid-template-columns: repeat(2, 1fr); }
            .fk-cols-3 { grid-template-columns: repeat(3, 1fr); }
            .fk-cols-4 { grid-template-columns: repeat(4, 1fr); }
            .fk-cols-5 { grid-template-columns: repeat(5, 1fr); }
            .fk-cols-6 { grid-template-columns: repeat(6, 1fr); }
            
            @media (max-width: 1024px) {
                .fk-cols-tablet-1 { grid-template-columns: repeat(1, 1fr); }
                .fk-cols-tablet-2 { grid-template-columns: repeat(2, 1fr); }
                .fk-cols-tablet-3 { grid-template-columns: repeat(3, 1fr); }
                .fk-cols-tablet-4 { grid-template-columns: repeat(4, 1fr); }
            }
            
            @media (max-width: 767px) {
                .fk-cols-mobile-1 { grid-template-columns: repeat(1, 1fr); }
                .fk-cols-mobile-2 { grid-template-columns: repeat(2, 1fr); }
            }

            /* Base Components */
            .fk-post-item {
                position: relative;
                display: flex;
                flex-direction: column;
                background-color: #fff;
                overflow: hidden;
                transition: transform 0.3s ease;
            }
            .fk-post-img-wrap {
                position: relative;
                width: 100%;
                overflow: hidden;
                /* Default fallback if aspect ratio isn't set */
                padding-bottom: 60%; 
            }
            .fk-post-img-wrap img {
                position: absolute;
                top: 0; left: 0; width: 100%; height: 100%;
                object-fit: cover;
                transition: transform 0.4s ease;
            }
            .fk-post-item:hover .fk-post-img-wrap img {
                transform: scale(1.05);
            }
            .fk-post-content {
                padding: 20px;
                display: flex;
                flex-direction: column;
                flex-grow: 1;
            }
            .fk-post-title { margin: 0 0 10px; font-size: 22px; font-weight: 600; line-height: 1.3; }
            .fk-post-title a { text-decoration: none; color: #333; transition: color 0.3s; }
            .fk-post-meta { font-size: 13px; color: #777; margin-bottom: 15px; display: flex; flex-wrap: wrap; gap: 15px; }
            .fk-post-meta i { margin-right: 5px; }
            .fk-post-excerpt { margin-bottom: 20px; color: #555; line-height: 1.6; }
            .fk-post-read-more { 
                display: inline-flex; align-items: center; justify-content: center;
                background: #333; color: #fff; padding: 10px 20px; text-decoration: none;
                font-weight: 500; font-size: 14px; align-self: flex-start;
                margin-top: auto; transition: 0.3s;
            }
            .fk-post-read-more i { margin-left: 8px; }

            /* -------------------------------------
               SKIN 1: Classic Grid 
               (Base styling is enough)
               ------------------------------------- */

            /* -------------------------------------
               SKIN 2: List View 
               ------------------------------------- */
            .fk-skin-layout2 .fk-post-item {
                flex-direction: row;
                align-items: center;
            }
            .fk-skin-layout2 .fk-post-img-wrap {
                width: 40%;
                padding-bottom: 0; /* Clear aspect trick */
                height: 100%;
                min-height: 200px;
            }
            .fk-skin-layout2 .fk-post-content {
                width: 60%;
                padding: 30px;
            }
            @media (max-width: 767px) {
                .fk-skin-layout2 .fk-post-item { flex-direction: column; }
                .fk-skin-layout2 .fk-post-img-wrap, .fk-skin-layout2 .fk-post-content { width: 100%; }
            }

            /* -------------------------------------
               SKIN 3: Modern Overlay 
               ------------------------------------- */
            .fk-skin-layout3 .fk-post-item {
                border-radius: 10px;
            }
            .fk-skin-layout3 .fk-post-img-wrap {
                position: absolute;
                inset: 0;
                padding: 0;
            }
            .fk-skin-layout3 .fk-post-content {
                position: relative;
                z-index: 2;
                background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%);
                justify-content: flex-end;
                padding: 30px;
                min-height: 350px;
            }
            .fk-skin-layout3 .fk-post-title a, 
            .fk-skin-layout3 .fk-post-meta, 
            .fk-skin-layout3 .fk-post-excerpt {
                color: #fff;
            }
            .fk-skin-layout3 .fk-post-read-more {
                background: #fff;
                color: #000;
            }

            /* -------------------------------------
               SKIN 4: Bordered Card 
               ------------------------------------- */
            .fk-skin-layout4 .fk-post-item {
                border: 1px solid #eee;
                border-radius: 8px;
            }
            .fk-skin-layout4 .fk-post-meta {
                padding-top: 15px;
                border-top: 1px solid #eee;
                margin-top: auto;
                margin-bottom: 0;
            }
            .fk-skin-layout4 .fk-post-read-more { margin-top: 20px; }

            /* -------------------------------------
               SKIN 5: Minimal 
               ------------------------------------- */
            .fk-skin-layout5 .fk-post-item {
                background: transparent;
                box-shadow: none !important;
                border: none !important;
            }
            .fk-skin-layout5 .fk-post-img-wrap {
                border-radius: 12px;
            }
            .fk-skin-layout5 .fk-post-content {
                padding: 20px 0 0 0;
            }
            .fk-skin-layout5 .fk-post-excerpt,
            .fk-skin-layout5 .fk-post-read-more {
                display: none; /* Forced minimal styling */
            }

        </style>
        <?php
    }
}
