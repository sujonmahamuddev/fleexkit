<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class FleexKit_Reviews_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'fleexkit-reviews'; }
    public function get_title()      { return __( 'FleexKit Reviews', 'fleexkit' ); }
    public function get_icon()       { return 'eicon-review'; }
    public function get_categories() { return [ 'fleexkit' ]; }
    public function get_keywords()   { return [ 'review', 'testimonial', 'rating', 'stars', 'feedback' ]; }

    protected function register_controls() {

        // =============================================
        // CONTENT — REVIEWS REPEATER
        // =============================================
        $this->start_controls_section(
            'section_reviews',
            [ 'label' => __( 'Reviews', 'fleexkit' ) ]
        );

        $this->add_control(
            'layout',
            [
                'label'   => __( 'Layout', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'grid'     => __( 'Grid', 'fleexkit' ),
                    'list'     => __( 'List', 'fleexkit' ),
                    'masonry'  => __( 'Masonry', 'fleexkit' ),
                    'carousel' => __( 'Carousel / Slider', 'fleexkit' ),
                ],
                'default' => 'grid',
            ]
        );

        $this->add_responsive_control(
            'columns',
            [
                'label'          => __( 'Columns', 'fleexkit' ),
                'type'           => \Elementor\Controls_Manager::SELECT,
                'options'        => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                ],
                'default'        => '3',
                'tablet_default' => '2',
                'mobile_default' => '1',
                'selectors'      => [
                    '{{WRAPPER}} .fk-reviews-grid'    => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                    '{{WRAPPER}} .fk-reviews-masonry' => 'column-count: {{VALUE}};',
                ],
                'condition' => [ 'layout' => [ 'grid', 'masonry' ] ],
            ]
        );

        $this->add_control(
            'rating_icon_type',
            [
                'label'   => __( 'Rating Icon', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'star'   => __( '★ Stars', 'fleexkit' ),
                    'heart'  => __( '♥ Hearts', 'fleexkit' ),
                    'thumb'  => __( '👍 Thumbs Up', 'fleexkit' ),
                    'custom' => __( 'Custom Icon', 'fleexkit' ),
                ],
                'default'   => 'star',
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'rating_custom_icon',
            [
                'label'     => __( 'Custom Icon', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::ICONS,
                'condition' => [ 'rating_icon_type' => 'custom' ],
            ]
        );

        $this->add_control(
            'rating_max',
            [
                'label'   => __( 'Max Rating', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    '5'  => '5',
                    '10' => '10',
                ],
                'default' => '5',
            ]
        );

        // Reviews Repeater
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'reviewer_name',
            [
                'label'       => __( 'Name', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'John Doe', 'fleexkit' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'reviewer_position',
            [
                'label'       => __( 'Position / Company', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'CEO, Acme Inc.', 'fleexkit' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'reviewer_avatar',
            [
                'label'   => __( 'Avatar', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [ 'url' => '' ],
            ]
        );

        $repeater->add_control(
            'review_rating',
            [
                'label'   => __( 'Rating', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'min'     => 0,
                'max'     => 10,
                'step'    => 0.5,
                'default' => 5,
            ]
        );

        $repeater->add_control(
            'review_title',
            [
                'label'       => __( 'Review Title', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'Excellent experience!', 'fleexkit' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'review_content',
            [
                'label'   => __( 'Review Content', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'The service was outstanding. Highly recommend to anyone looking for quality and reliability.', 'fleexkit' ),
                'rows'    => 5,
            ]
        );

        $repeater->add_control(
            'review_date',
            [
                'label'       => __( 'Date', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'January 2025',
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'review_platform',
            [
                'label'   => __( 'Platform Badge', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'none'    => __( 'None', 'fleexkit' ),
                    'google'  => __( 'Google', 'fleexkit' ),
                    'yelp'    => __( 'Yelp', 'fleexkit' ),
                    'trustpilot' => __( 'Trustpilot', 'fleexkit' ),
                    'facebook'  => __( 'Facebook', 'fleexkit' ),
                    'custom'  => __( 'Custom', 'fleexkit' ),
                ],
                'default' => 'none',
            ]
        );

        $repeater->add_control(
            'platform_custom_icon',
            [
                'label'     => __( 'Custom Platform Icon', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::ICONS,
                'condition' => [ 'review_platform' => 'custom' ],
            ]
        );

        $repeater->add_control(
            'review_verified',
            [
                'label'        => __( 'Verified Badge', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'Show', 'fleexkit' ),
                'label_off'    => __( 'Hide', 'fleexkit' ),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->add_control(
            'reviews',
            [
                'label'       => __( 'Reviews', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'reviewer_name'     => 'Sarah Anderson',
                        'reviewer_position' => 'Marketing Director, BrandCo',
                        'review_rating'     => 5,
                        'review_title'      => 'Absolutely love this service!',
                        'review_content'    => 'From start to finish, the experience was seamless. The team went above and beyond to deliver exceptional results.',
                        'review_date'       => 'March 2025',
                        'review_platform'   => 'google',
                        'review_verified'   => 'yes',
                    ],
                    [
                        'reviewer_name'     => 'Michael Johnson',
                        'reviewer_position' => 'Founder, TechStart',
                        'review_rating'     => 4.5,
                        'review_title'      => 'Professional and reliable',
                        'review_content'    => 'Very impressed with the quality of work. Communication was excellent throughout the entire project.',
                        'review_date'       => 'February 2025',
                        'review_platform'   => 'trustpilot',
                        'review_verified'   => 'yes',
                    ],
                    [
                        'reviewer_name'     => 'Emily Chen',
                        'reviewer_position' => 'Small Business Owner',
                        'review_rating'     => 5,
                        'review_title'      => 'Game changer for our business',
                        'review_content'    => 'This has completely transformed how we work. The results exceeded our expectations significantly.',
                        'review_date'       => 'January 2025',
                        'review_platform'   => 'google',
                        'review_verified'   => '',
                    ],
                ],
                'title_field' => '{{{ reviewer_name }}} — {{{ review_rating }}}⭐',
            ]
        );

        $this->end_controls_section();

        // =============================================
        // CONTENT — DISPLAY OPTIONS
        // =============================================
        $this->start_controls_section(
            'section_display',
            [ 'label' => __( 'Display Options', 'fleexkit' ) ]
        );

        $this->add_control(
            'show_rating',
            [
                'label'        => __( 'Show Rating', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'Show', 'fleexkit' ),
                'label_off'    => __( 'Hide', 'fleexkit' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'show_title',
            [
                'label'        => __( 'Show Review Title', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'show_date',
            [
                'label'        => __( 'Show Date', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'show_platform',
            [
                'label'        => __( 'Show Platform Badge', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'show_verified',
            [
                'label'        => __( 'Show Verified Badge', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'show_avatar',
            [
                'label'        => __( 'Show Avatar', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'avatar_position',
            [
                'label'     => __( 'Avatar Position', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'top'   => __( 'Top', 'fleexkit' ),
                    'left'  => __( 'Left', 'fleexkit' ),
                    'right' => __( 'Right', 'fleexkit' ),
                ],
                'default'   => 'top',
                'condition' => [ 'show_avatar' => 'yes' ],
            ]
        );

        $this->add_control(
            'content_length',
            [
                'label'     => __( 'Content Max Words', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::NUMBER,
                'default'   => 0,
                'min'       => 0,
                'max'       => 500,
                'separator' => 'before',
                'description' => __( 'Set to 0 to show full content.', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'read_more_text',
            [
                'label'     => __( 'Read More Text', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => __( 'Read more', 'fleexkit' ),
                'condition' => [ 'content_length!' => [ 0, '' ] ],
            ]
        );

        $this->end_controls_section();

        // =============================================
        // CONTENT — OVERALL RATING SUMMARY
        // =============================================
        $this->start_controls_section(
            'section_summary',
            [ 'label' => __( 'Overall Rating Summary', 'fleexkit' ) ]
        );

        $this->add_control(
            'show_summary',
            [
                'label'        => __( 'Show Summary Block', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->add_control(
            'summary_position',
            [
                'label'     => __( 'Summary Position', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'top'    => __( 'Above Reviews', 'fleexkit' ),
                    'bottom' => __( 'Below Reviews', 'fleexkit' ),
                ],
                'default'   => 'top',
                'condition' => [ 'show_summary' => 'yes' ],
            ]
        );

        $this->add_control(
            'summary_label',
            [
                'label'     => __( 'Label', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => __( 'Overall Rating', 'fleexkit' ),
                'condition' => [ 'show_summary' => 'yes' ],
            ]
        );

        $this->end_controls_section();

        // ============================================================
        // STYLE — CARD
        // ============================================================
        $this->start_controls_section(
            'section_style_card',
            [
                'label' => __( 'Review Card', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'card_gap',
            [
                'label'      => __( 'Gap Between Cards', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'default'    => [ 'unit' => 'px', 'size' => 24 ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-reviews-grid' => 'gap: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .fk-reviews-list .fk-review-card' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'card_bg',
            [
                'label'     => __( 'Background', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [ '{{WRAPPER}} .fk-review-card' => 'background-color: {{VALUE}};' ],
            ]
        );

        $this->add_responsive_control(
            'card_padding',
            [
                'label'     => __( 'Padding', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors' => [ '{{WRAPPER}} .fk-review-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
            ]
        );

        $this->add_control(
            'card_radius',
            [
                'label'     => __( 'Border Radius', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors' => [ '{{WRAPPER}} .fk-review-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'card_border',
                'selector' => '{{WRAPPER}} .fk-review-card',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'card_shadow',
                'selector' => '{{WRAPPER}} .fk-review-card',
            ]
        );

        // Hover
        $this->add_control( 'card_hover_heading', [ 'label' => __( 'On Hover', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ] );
        $this->add_control(
            'card_bg_hover',
            [
                'label'     => __( 'Background', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-review-card:hover' => 'background-color: {{VALUE}};' ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'card_shadow_hover',
                'selector' => '{{WRAPPER}} .fk-review-card:hover',
            ]
        );

        $this->end_controls_section();

        // ============================================================
        // STYLE — RATING STARS
        // ============================================================
        $this->start_controls_section(
            'section_style_rating',
            [
                'label' => __( 'Rating Stars', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'star_color_filled',
            [
                'label'     => __( 'Filled Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#F5A623',
                'selectors' => [ '{{WRAPPER}} .fk-star-filled' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'star_color_empty',
            [
                'label'     => __( 'Empty Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#DDDDDD',
                'selectors' => [ '{{WRAPPER}} .fk-star-empty' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_responsive_control(
            'star_size',
            [
                'label'     => __( 'Icon Size', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [ 'px' => [ 'min' => 10, 'max' => 60 ] ],
                'default'   => [ 'unit' => 'px', 'size' => 18 ],
                'selectors' => [ '{{WRAPPER}} .fk-review-stars span' => 'font-size: {{SIZE}}{{UNIT}};' ],
            ]
        );

        $this->add_responsive_control(
            'star_gap',
            [
                'label'     => __( 'Gap Between Stars', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [ 'px' => [ 'min' => 0, 'max' => 20 ] ],
                'default'   => [ 'unit' => 'px', 'size' => 2 ],
                'selectors' => [ '{{WRAPPER}} .fk-review-stars' => 'gap: {{SIZE}}{{UNIT}};' ],
            ]
        );

        $this->add_responsive_control(
            'rating_spacing',
            [
                'label'     => __( 'Bottom Spacing', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'selectors' => [ '{{WRAPPER}} .fk-review-stars' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
            ]
        );

        $this->end_controls_section();

        // ============================================================
        // STYLE — CONTENT
        // ============================================================
        $this->start_controls_section(
            'section_style_content',
            [
                'label' => __( 'Content & Title', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        // Title
        $this->add_control( 'heading_review_title', [ 'label' => __( 'Review Title', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::HEADING ] );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'title_typography', 'selector' => '{{WRAPPER}} .fk-review-title' ] );
        $this->add_control( 'title_color', [ 'label' => __( 'Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#1a1a2e', 'selectors' => [ '{{WRAPPER}} .fk-review-title' => 'color: {{VALUE}};' ] ] );
        $this->add_responsive_control( 'title_spacing', [ 'label' => __( 'Bottom Spacing', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::SLIDER, 'selectors' => [ '{{WRAPPER}} .fk-review-title' => 'margin-bottom: {{SIZE}}{{UNIT}};' ] ] );

        // Body text
        $this->add_control( 'heading_review_body', [ 'label' => __( 'Review Body', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ] );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'body_typography', 'selector' => '{{WRAPPER}} .fk-review-body' ] );
        $this->add_control( 'body_color', [ 'label' => __( 'Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#666666', 'selectors' => [ '{{WRAPPER}} .fk-review-body' => 'color: {{VALUE}};' ] ] );

        // Quote icon
        $this->add_control(
            'show_quote_icon',
            [
                'label'        => __( 'Show Quote Icon', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
                'separator'    => 'before',
            ]
        );
        $this->add_control(
            'quote_color',
            [
                'label'     => __( 'Quote Icon Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#e8e8f0',
                'selectors' => [ '{{WRAPPER}} .fk-quote-icon' => 'color: {{VALUE}};' ],
                'condition' => [ 'show_quote_icon' => 'yes' ],
            ]
        );

        $this->end_controls_section();

        // ============================================================
        // STYLE — AVATAR
        // ============================================================
        $this->start_controls_section(
            'section_style_avatar',
            [
                'label' => __( 'Avatar', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'avatar_size',
            [
                'label'     => __( 'Size', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [ 'px' => [ 'min' => 20, 'max' => 150 ] ],
                'default'   => [ 'unit' => 'px', 'size' => 60 ],
                'selectors' => [
                    '{{WRAPPER}} .fk-reviewer-avatar' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .fk-avatar-initials' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'avatar_shape',
            [
                'label'   => __( 'Shape', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'circle'  => __( 'Circle', 'fleexkit' ),
                    'square'  => __( 'Square', 'fleexkit' ),
                    'rounded' => __( 'Rounded Square', 'fleexkit' ),
                ],
                'default' => 'circle',
            ]
        );

        $this->add_control(
            'avatar_bg_color',
            [
                'label'     => __( 'Initials Background', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#6A3DE8',
                'selectors' => [ '{{WRAPPER}} .fk-avatar-initials' => 'background-color: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'avatar_text_color',
            [
                'label'     => __( 'Initials Text Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [ '{{WRAPPER}} .fk-avatar-initials' => 'color: {{VALUE}};' ],
            ]
        );

        $this->end_controls_section();

        // ============================================================
        // STYLE — AUTHOR META
        // ============================================================
        $this->start_controls_section(
            'section_style_author',
            [
                'label' => __( 'Author Info', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control( 'author_name_heading', [ 'label' => __( 'Name', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::HEADING ] );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'name_typography', 'selector' => '{{WRAPPER}} .fk-reviewer-name' ] );
        $this->add_control( 'name_color', [ 'label' => __( 'Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#1a1a2e', 'selectors' => [ '{{WRAPPER}} .fk-reviewer-name' => 'color: {{VALUE}};' ] ] );

        $this->add_control( 'author_pos_heading', [ 'label' => __( 'Position / Company', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ] );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'position_typography', 'selector' => '{{WRAPPER}} .fk-reviewer-position' ] );
        $this->add_control( 'position_color', [ 'label' => __( 'Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#999999', 'selectors' => [ '{{WRAPPER}} .fk-reviewer-position' => 'color: {{VALUE}};' ] ] );

        $this->add_control( 'date_heading', [ 'label' => __( 'Date', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ] );
        $this->add_control( 'date_color', [ 'label' => __( 'Color', 'fleexkit' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#bbbbbb', 'selectors' => [ '{{WRAPPER}} .fk-review-date' => 'color: {{VALUE}};' ] ] );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'date_typography', 'selector' => '{{WRAPPER}} .fk-review-date' ] );

        $this->end_controls_section();

        // ============================================================
        // STYLE — PLATFORM BADGES
        // ============================================================
        $this->start_controls_section(
            'section_style_badges',
            [
                'label' => __( 'Platform Badges', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'badge_icon_size',
            [
                'label'     => __( 'Badge Icon Size', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'default'   => [ 'unit' => 'px', 'size' => 20 ],
                'selectors' => [ '{{WRAPPER}} .fk-platform-badge' => 'font-size: {{SIZE}}{{UNIT}};' ],
            ]
        );

        $this->add_control(
            'verified_color',
            [
                'label'     => __( 'Verified Badge Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#27ae60',
                'selectors' => [ '{{WRAPPER}} .fk-verified-badge' => 'color: {{VALUE}};' ],
            ]
        );

        $this->end_controls_section();
    }

    // Helper: render stars
    private function render_stars( $rating, $max, $icon_type, $custom_icon ) {
        $icons = [
            'star'  => [ 'filled' => '★', 'empty' => '☆' ],
            'heart' => [ 'filled' => '♥', 'empty' => '♡' ],
            'thumb' => [ 'filled' => '👍', 'empty' => '👎' ],
        ];
        $filled_char = $icons[ $icon_type ]['filled'] ?? '★';
        $empty_char  = $icons[ $icon_type ]['empty'] ?? '☆';

        $output = '<div class="fk-review-stars">';
        for ( $i = 1; $i <= $max; $i++ ) {
            if ( $i <= floor( $rating ) ) {
                $output .= "<span class=\"fk-star-filled\">{$filled_char}</span>";
            } elseif ( $i == ceil( $rating ) && $rating != floor( $rating ) ) {
                $output .= "<span class=\"fk-star-filled\" style=\"opacity:0.5;\">{$filled_char}</span>";
            } else {
                $output .= "<span class=\"fk-star-empty\">{$empty_char}</span>";
            }
        }
        $output .= '</div>';
        return $output;
    }

    // Helper: platform badge HTML
    private function get_platform_badge( $platform, $custom_icon ) {
        $badges = [
            'google'      => '<svg width="20" height="20" viewBox="0 0 488 512" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M488 261.8C488 403.3 391.1 504 248 504 110.8 504 0 393.2 0 256S110.8 8 248 8c66.8 0 123 24.5 166.3 64.9l-67.5 64.9C258.5 52.6 94.3 116.6 94.3 256c0 86.5 69.1 156.6 153.7 156.6 98.2 0 135-70.4 140.8-106.9H248v-85.3h236.1c2.3 12.7 3.9 24.9 3.9 41.4z" fill="#4285F4"/></svg>',
            'yelp'        => '<svg width="20" height="20" viewBox="0 0 384 512" xmlns="http://www.w3.org/2000/svg"><path d="M42.9 240.3l99.6 48.5c16.5 8 14.6 31.5-2.9 36.9L34.2 357c-14.2 4.5-28.1-8-24.5-23.2 8.4-36.6 14.7-62.5 29.7-89.4 3.6-6.4 12.7-8.6 3.5-4.1zm52.3 261.7c19.3-2.3 52-1.5 61-8.2 4.2-3.1 8.5-9.1 8.5-14.1v-82.2c0-11.2-9.4-11.7-15.5-7.8L3.9 445.5c-11.3 7.2-7.9 26.7 7.6 29.2z" fill="#d32323"/></svg>',
            'trustpilot'  => '<svg width="20" height="20" viewBox="0 0 488 512" xmlns="http://www.w3.org/2000/svg"><path d="M244 0L0 512h488L244 0zm0 96l176 320H68L244 96z" fill="#00B67A"/></svg>',
            'facebook'    => '<svg width="20" height="20" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M504 256C504 119 393 8 256 8S8 119 8 256c0 123.78 90.69 226.38 209.25 245V327.69h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48 27.14 0 55.52 4.84 55.52 4.84v61h-31.28c-30.8 0-40.41 19.12-40.41 38.73V256h68.78l-11 71.69h-57.78V501C413.31 482.38 504 379.78 504 256z" fill="#1877F2"/></svg>',
        ];
        if ( $platform === 'none' ) return '';
        if ( isset( $badges[ $platform ] ) ) {
            return '<span class="fk-platform-badge fk-platform-' . esc_attr( $platform ) . '">' . $badges[ $platform ] . '</span>';
        }
        return '';
    }

    protected function render() {
        $settings     = $this->get_settings_for_display();
        $layout       = $settings['layout'];
        $icon_type    = $settings['rating_icon_type'];
        $custom_icon  = $settings['rating_custom_icon'] ?? [];
        $rating_max   = (int) $settings['rating_max'];
        $reviews      = $settings['reviews'];
        $avatar_shape = $settings['avatar_shape'] ?? 'circle';

        // Calculate average for summary
        $total_rating = 0;
        $count        = count( $reviews );
        foreach ( $reviews as $r ) {
            $total_rating += floatval( $r['review_rating'] );
        }
        $avg_rating = $count > 0 ? round( $total_rating / $count, 1 ) : 0;

        $wrapper_class = 'fk-reviews-wrapper fk-reviews-layout-' . $layout . ' fk-avatar-pos-' . ( $settings['avatar_position'] ?? 'top' );

        $shape_map = [
            'circle'  => '50%',
            'square'  => '0',
            'rounded' => '10px',
        ];
        $avatar_radius = $shape_map[ $avatar_shape ] ?? '50%';
        ?>
        <div class="<?php echo esc_attr( $wrapper_class ); ?>">

            <?php
            // Summary block — top position
            if ( $settings['show_summary'] === 'yes' && $settings['summary_position'] === 'top' ) {
                $this->render_summary( $avg_rating, $rating_max, $icon_type, $custom_icon, $settings, $count );
            }
            ?>

            <div class="fk-reviews-<?php echo esc_attr( $layout === 'carousel' ? 'slider' : $layout ); ?>"
                 <?php if ( $layout === 'carousel' ) echo 'data-fk-slider="1"'; ?>>

                <?php foreach ( $reviews as $index => $review ) :
                    $rating       = floatval( $review['review_rating'] );
                    $name         = $review['reviewer_name'];
                    $position     = $review['reviewer_position'];
                    $avatar_url   = $review['reviewer_avatar']['url'] ?? '';
                    $title        = $review['review_title'];
                    $content      = $review['review_content'];
                    $date         = $review['review_date'];
                    $platform     = $review['review_platform'];
                    $verified     = $review['review_verified'];
                    $custom_plat  = $review['platform_custom_icon'] ?? [];

                    // Truncate content
                    if ( ! empty( $settings['content_length'] ) && $settings['content_length'] > 0 ) {
                        $words = explode( ' ', $content );
                        if ( count( $words ) > $settings['content_length'] ) {
                            $content = implode( ' ', array_slice( $words, 0, $settings['content_length'] ) ) . '…';
                        }
                    }

                    // Avatar initials fallback
                    $initials = '';
                    $parts    = explode( ' ', $name );
                    $initials = strtoupper( substr( $parts[0], 0, 1 ) . ( isset( $parts[1] ) ? substr( $parts[1], 0, 1 ) : '' ) );
                ?>
                <div class="fk-review-card" style="border-radius: inherit; transition: all 0.3s;">

                    <!-- Top Bar: Platform + Verified -->
                    <?php if ( $settings['show_platform'] === 'yes' || $settings['show_verified'] === 'yes' ) : ?>
                    <div class="fk-card-topbar">
                        <?php if ( $settings['show_platform'] === 'yes' && $platform !== 'none' ) : ?>
                            <?php if ( $platform === 'custom' && !empty($custom_plat['value']) ) : ?>
                                <span class="fk-platform-badge"><?php \Elementor\Icons_Manager::render_icon( $custom_plat, ['aria-hidden' => 'true'] ); ?></span>
                            <?php else : ?>
                                <?php echo $this->get_platform_badge( $platform, $custom_plat ); ?>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if ( $settings['show_verified'] === 'yes' && $verified === 'yes' ) : ?>
                            <span class="fk-verified-badge" title="<?php esc_attr_e( 'Verified Review', 'fleexkit' ); ?>">
                                <svg width="16" height="16" viewBox="0 0 512 512" fill="currentColor"><path d="M504 256c0 136.967-111.033 248-248 248S8 392.967 8 256 119.033 8 256 8s248 111.033 248 248zM227.314 387.314l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.249-16.379-6.249-22.628 0L216 308.118l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.249 16.379 6.249 22.628.001z"/></svg>
                                <?php esc_html_e( 'Verified', 'fleexkit' ); ?>
                            </span>
                        <?php endif; ?>

                        <?php if ( $settings['show_date'] === 'yes' && !empty($date) ) : ?>
                            <span class="fk-review-date"><?php echo esc_html( $date ); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Stars -->
                    <?php if ( $settings['show_rating'] === 'yes' ) : ?>
                        <?php echo $this->render_stars( $rating, $rating_max, $icon_type, $custom_icon ); ?>
                    <?php endif; ?>

                    <!-- Review Title -->
                    <?php if ( $settings['show_title'] === 'yes' && !empty($title) ) : ?>
                        <h4 class="fk-review-title"><?php echo esc_html( $title ); ?></h4>
                    <?php endif; ?>

                    <!-- Quote Icon + Content -->
                    <div class="fk-review-content-wrap">
                        <?php if ( $settings['show_quote_icon'] === 'yes' ) : ?>
                            <span class="fk-quote-icon" aria-hidden="true">❝</span>
                        <?php endif; ?>
                        <p class="fk-review-body"><?php echo wp_kses_post( $content ); ?></p>
                    </div>

                    <!-- Author -->
                    <div class="fk-reviewer-wrap fk-avatar-pos-<?php echo esc_attr( $settings['avatar_position'] ?? 'top' ); ?>">
                        <?php if ( $settings['show_avatar'] === 'yes' ) : ?>
                        <div class="fk-avatar-wrap">
                            <?php if ( !empty($avatar_url) ) : ?>
                                <img class="fk-reviewer-avatar" src="<?php echo esc_url($avatar_url); ?>" alt="<?php echo esc_attr($name); ?>" style="border-radius: <?php echo esc_attr($avatar_radius); ?>; object-fit:cover;">
                            <?php else : ?>
                                <div class="fk-avatar-initials" style="border-radius: <?php echo esc_attr($avatar_radius); ?>; font-weight:700; text-align:center; display:flex; align-items:center; justify-content:center; font-size:20px;">
                                    <?php echo esc_html( $initials ); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        <div class="fk-reviewer-info">
                            <strong class="fk-reviewer-name"><?php echo esc_html($name); ?></strong>
                            <?php if ( !empty($position) ) : ?>
                                <span class="fk-reviewer-position"><?php echo esc_html($position); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
                <?php endforeach; ?>
            </div>

            <?php
            if ( $settings['show_summary'] === 'yes' && $settings['summary_position'] === 'bottom' ) {
                $this->render_summary( $avg_rating, $rating_max, $icon_type, $custom_icon, $settings, $count );
            }
            ?>

        </div>

        <style>
            .fk-reviews-wrapper { width: 100%; }

            /* Grid */
            .fk-reviews-grid { display: grid; grid-template-columns: repeat(3,1fr); }

            /* List */
            .fk-reviews-list .fk-review-card { width: 100%; }

            /* Masonry */
            .fk-reviews-masonry { column-count: 3; column-gap: 24px; }
            .fk-reviews-masonry .fk-review-card { break-inside: avoid; margin-bottom: 24px; }

            /* Card */
            .fk-review-card {
                background: #fff;
                padding: 28px;
                border-radius: 14px;
                transition: box-shadow 0.3s, transform 0.3s;
                display: flex;
                flex-direction: column;
                gap: 12px;
            }
            .fk-review-card:hover { transform: translateY(-3px); }

            /* Top Bar */
            .fk-card-topbar { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

            /* Stars */
            .fk-review-stars { display: flex; align-items: center; gap: 2px; }
            .fk-review-stars span { font-size: 18px; line-height: 1; }
            .fk-star-filled { color: #F5A623; }
            .fk-star-empty  { color: #DDDDDD; }

            /* Review title */
            .fk-review-title { margin: 0; font-size: 16px; font-weight: 700; color: #1a1a2e; }

            /* Content */
            .fk-review-content-wrap { position: relative; }
            .fk-quote-icon { font-size: 48px; line-height: 0.5; display: block; color: #e8e8f0; margin-bottom: 8px; }
            .fk-review-body { margin: 0; font-size: 14px; line-height: 1.7; color: #666; flex-grow: 1; }

            /* Author */
            .fk-reviewer-wrap { display: flex; align-items: center; gap: 14px; margin-top: auto; padding-top: 16px; border-top: 1px solid #f0f0f0; }
            .fk-reviewer-wrap.fk-avatar-pos-right { flex-direction: row-reverse; }
            .fk-reviewer-info { display: flex; flex-direction: column; gap: 3px; }
            .fk-reviewer-name { font-size: 14px; font-weight: 700; color: #1a1a2e; display: block; }
            .fk-reviewer-position { font-size: 12px; color: #999; }

            /* Avatar */
            .fk-reviewer-avatar, .fk-avatar-initials {
                width: 60px; height: 60px; border-radius: 50%; flex-shrink: 0;
            }
            .fk-avatar-initials { background: #6A3DE8; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 20px; }

            /* Verified */
            .fk-verified-badge { display: inline-flex; align-items: center; gap: 4px; font-size: 12px; color: #27ae60; font-weight: 600; }
            .fk-review-date { font-size: 12px; color: #bbb; margin-left: auto; }

            /* Platform */
            .fk-platform-badge { display: inline-flex; align-items: center; }
            .fk-platform-badge svg { width: 20px; height: 20px; }

            /* Summary */
            .fk-reviews-summary { text-align: center; padding: 30px 20px; margin-bottom: 30px; }
            .fk-summary-score { font-size: 56px; font-weight: 800; line-height: 1; color: #1a1a2e; }
            .fk-summary-label { font-size: 14px; color: #999; margin-top: 6px; }
            .fk-summary-count { font-size: 13px; color: #bbb; }

            /* Slider */
            .fk-reviews-slider { display: flex; gap: 24px; overflow-x: auto; scroll-snap-type: x mandatory; -webkit-overflow-scrolling: touch; padding-bottom: 10px; }
            .fk-reviews-slider::-webkit-scrollbar { height: 4px; }
            .fk-reviews-slider::-webkit-scrollbar-thumb { background: #ddd; border-radius: 2px; }
            .fk-reviews-slider .fk-review-card { min-width: 320px; scroll-snap-align: start; flex-shrink: 0; }

            @media (max-width: 1024px) {
                .fk-reviews-grid { grid-template-columns: repeat(2, 1fr); }
                .fk-reviews-masonry { column-count: 2; }
            }
            @media (max-width: 600px) {
                .fk-reviews-grid { grid-template-columns: 1fr; }
                .fk-reviews-masonry { column-count: 1; }
            }
        </style>
        <?php
    }

    private function render_summary( $avg, $max, $icon_type, $custom_icon, $settings, $count ) {
        ?>
        <div class="fk-reviews-summary">
            <div class="fk-summary-score"><?php echo esc_html( $avg ); ?></div>
            <?php echo $this->render_stars( $avg, $max, $icon_type, $custom_icon ); ?>
            <div class="fk-summary-label"><?php echo esc_html( $settings['summary_label'] ?? 'Overall Rating' ); ?></div>
            <div class="fk-summary-count"><?php printf( _n( 'Based on %d review', 'Based on %d reviews', $count, 'fleexkit' ), $count ); ?></div>
        </div>
        <?php
    }
}
