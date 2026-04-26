<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class FleexKit_Module_Motion_Effects {

    public function __construct() {
        // Hook AFTER Elementor's native Motion Effects section ends — creates a new standalone section
        add_action( 'elementor/element/section/section_effects/after_section_end',   [ $this, 'register_section' ], 10, 2 );
        add_action( 'elementor/element/column/section_effects/after_section_end',    [ $this, 'register_section' ], 10, 2 );
        add_action( 'elementor/element/container/section_effects/after_section_end', [ $this, 'register_section' ], 10, 2 );
        add_action( 'elementor/element/common/_section_effects/after_section_end',   [ $this, 'register_section' ], 10, 2 );

        add_action( 'elementor/frontend/before_render', [ $this, 'before_render' ], 10, 1 );
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ] );
    }

    private function get_device_options() {
        return [
            'widescreen'       => __( 'Widescreen', 'fleexkit' ),
            'desktop'          => __( 'Desktop', 'fleexkit' ),
            'laptop'           => __( 'Laptop', 'fleexkit' ),
            'tablet_landscape' => __( 'Tablet Landscape', 'fleexkit' ),
            'tablet_portrait'  => __( 'Tablet Portrait', 'fleexkit' ),
            'mobile_landscape' => __( 'Mobile Landscape', 'fleexkit' ),
            'mobile_portrait'  => __( 'Mobile Portrait', 'fleexkit' ),
        ];
    }

    public function register_section( $element, $args ) {

        $element->start_controls_section(
            'fk_section_motion_effects',
            [
                'label' => __( 'FleexKit Motion Effects', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
            ]
        );

        // =============================================
        // SCROLLING EFFECTS
        // =============================================
        $element->add_control(
            'fk_scrolling_effects',
            [
                'label'     => __( 'Scrolling Effects', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SWITCHER,
                'label_off' => __( 'Off', 'fleexkit' ),
                'label_on'  => __( 'On', 'fleexkit' ),
                'default'   => '',
            ]
        );

        // Vertical Scroll
        $element->add_control(
            'fk_scroll_vertical_enable',
            [
                'label'     => __( 'Vertical Scroll', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SWITCHER,
                'label_off' => __( 'Off', 'fleexkit' ),
                'label_on'  => __( 'On', 'fleexkit' ),
                'condition' => [ 'fk_scrolling_effects' => 'yes' ],
            ]
        );
        $element->add_control(
            'fk_scroll_vertical_direction',
            [
                'label'     => __( 'Direction', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [ 'up' => __( 'Up', 'fleexkit' ), 'down' => __( 'Down', 'fleexkit' ) ],
                'default'   => 'up',
                'condition' => [ 'fk_scrolling_effects' => 'yes', 'fk_scroll_vertical_enable' => 'yes' ],
            ]
        );
        $element->add_control(
            'fk_scroll_vertical_speed',
            [
                'label'     => __( 'Speed', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [ 'px' => [ 'min' => 0, 'max' => 10, 'step' => 0.1 ] ],
                'default'   => [ 'size' => 1 ],
                'condition' => [ 'fk_scrolling_effects' => 'yes', 'fk_scroll_vertical_enable' => 'yes' ],
            ]
        );

        // Horizontal Scroll
        $element->add_control(
            'fk_scroll_horizontal_enable',
            [
                'label'     => __( 'Horizontal Scroll', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SWITCHER,
                'label_off' => __( 'Off', 'fleexkit' ),
                'label_on'  => __( 'On', 'fleexkit' ),
                'condition' => [ 'fk_scrolling_effects' => 'yes' ],
                'separator' => 'before',
            ]
        );
        $element->add_control(
            'fk_scroll_horizontal_direction',
            [
                'label'     => __( 'Direction', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [ 'left' => __( 'Left', 'fleexkit' ), 'right' => __( 'Right', 'fleexkit' ) ],
                'default'   => 'left',
                'condition' => [ 'fk_scrolling_effects' => 'yes', 'fk_scroll_horizontal_enable' => 'yes' ],
            ]
        );
        $element->add_control(
            'fk_scroll_horizontal_speed',
            [
                'label'     => __( 'Speed', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [ 'px' => [ 'min' => 0, 'max' => 10, 'step' => 0.1 ] ],
                'default'   => [ 'size' => 1 ],
                'condition' => [ 'fk_scrolling_effects' => 'yes', 'fk_scroll_horizontal_enable' => 'yes' ],
            ]
        );

        // Transparency
        $element->add_control(
            'fk_scroll_transparency_enable',
            [
                'label'     => __( 'Transparency', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SWITCHER,
                'label_off' => __( 'Off', 'fleexkit' ),
                'label_on'  => __( 'On', 'fleexkit' ),
                'condition' => [ 'fk_scrolling_effects' => 'yes' ],
                'separator' => 'before',
            ]
        );
        $element->add_control(
            'fk_scroll_transparency_dir',
            [
                'label'     => __( 'Effect', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'in'  => __( 'Fade In (0 → 1)', 'fleexkit' ),
                    'out' => __( 'Fade Out (1 → 0)', 'fleexkit' ),
                ],
                'default'   => 'out',
                'condition' => [ 'fk_scrolling_effects' => 'yes', 'fk_scroll_transparency_enable' => 'yes' ],
            ]
        );

        // Blur
        $element->add_control(
            'fk_scroll_blur_enable',
            [
                'label'     => __( 'Blur', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SWITCHER,
                'label_off' => __( 'Off', 'fleexkit' ),
                'label_on'  => __( 'On', 'fleexkit' ),
                'condition' => [ 'fk_scrolling_effects' => 'yes' ],
                'separator' => 'before',
            ]
        );
        $element->add_control(
            'fk_scroll_blur_level',
            [
                'label'     => __( 'Max Blur (px)', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [ 'px' => [ 'min' => 0, 'max' => 20, 'step' => 1 ] ],
                'default'   => [ 'size' => 5 ],
                'condition' => [ 'fk_scrolling_effects' => 'yes', 'fk_scroll_blur_enable' => 'yes' ],
            ]
        );

        // Rotate
        $element->add_control(
            'fk_scroll_rotate_enable',
            [
                'label'     => __( 'Rotate', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SWITCHER,
                'label_off' => __( 'Off', 'fleexkit' ),
                'label_on'  => __( 'On', 'fleexkit' ),
                'condition' => [ 'fk_scrolling_effects' => 'yes' ],
                'separator' => 'before',
            ]
        );
        $element->add_control(
            'fk_scroll_rotate_dir',
            [
                'label'     => __( 'Direction', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [ 'cw' => __( 'Clockwise', 'fleexkit' ), 'ccw' => __( 'Counter Clockwise', 'fleexkit' ) ],
                'default'   => 'cw',
                'condition' => [ 'fk_scrolling_effects' => 'yes', 'fk_scroll_rotate_enable' => 'yes' ],
            ]
        );
        $element->add_control(
            'fk_scroll_rotate_speed',
            [
                'label'     => __( 'Speed', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [ 'px' => [ 'min' => 0, 'max' => 10, 'step' => 0.1 ] ],
                'default'   => [ 'size' => 1 ],
                'condition' => [ 'fk_scrolling_effects' => 'yes', 'fk_scroll_rotate_enable' => 'yes' ],
            ]
        );

        // Scale
        $element->add_control(
            'fk_scroll_scale_enable',
            [
                'label'     => __( 'Scale', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SWITCHER,
                'label_off' => __( 'Off', 'fleexkit' ),
                'label_on'  => __( 'On', 'fleexkit' ),
                'condition' => [ 'fk_scrolling_effects' => 'yes' ],
                'separator' => 'before',
            ]
        );
        $element->add_control(
            'fk_scroll_scale_dir',
            [
                'label'     => __( 'Direction', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [ 'up' => __( 'Scale Up', 'fleexkit' ), 'down' => __( 'Scale Down', 'fleexkit' ) ],
                'default'   => 'up',
                'condition' => [ 'fk_scrolling_effects' => 'yes', 'fk_scroll_scale_enable' => 'yes' ],
            ]
        );
        $element->add_control(
            'fk_scroll_scale_speed',
            [
                'label'     => __( 'Speed', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [ 'px' => [ 'min' => 0, 'max' => 10, 'step' => 0.1 ] ],
                'default'   => [ 'size' => 1 ],
                'condition' => [ 'fk_scrolling_effects' => 'yes', 'fk_scroll_scale_enable' => 'yes' ],
            ]
        );

        // Apply Scrolling Effects On (Device select)
        $element->add_control(
            'fk_scroll_apply_on',
            [
                'label'       => __( 'Apply Effects On', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::SELECT2,
                'multiple'    => true,
                'options'     => $this->get_device_options(),
                'default'     => [ 'widescreen', 'desktop', 'laptop' ],
                'label_block' => true,
                'condition'   => [ 'fk_scrolling_effects' => 'yes' ],
                'separator'   => 'before',
            ]
        );

        // =============================================
        // MOUSE EFFECTS
        // =============================================
        $element->add_control(
            'fk_mouse_effects',
            [
                'label'     => __( 'Mouse Effects', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SWITCHER,
                'label_off' => __( 'Off', 'fleexkit' ),
                'label_on'  => __( 'On', 'fleexkit' ),
                'default'   => '',
                'separator' => 'before',
            ]
        );
        $element->add_control(
            'fk_mouse_direction',
            [
                'label'     => __( 'Track Direction', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'direct'   => __( 'Direct (Follow Mouse)', 'fleexkit' ),
                    'opposite' => __( 'Opposite', 'fleexkit' ),
                ],
                'default'   => 'direct',
                'condition' => [ 'fk_mouse_effects' => 'yes' ],
            ]
        );
        $element->add_control(
            'fk_mouse_speed',
            [
                'label'     => __( 'Speed', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [ 'px' => [ 'min' => 0, 'max' => 10, 'step' => 0.1 ] ],
                'default'   => [ 'size' => 1 ],
                'condition' => [ 'fk_mouse_effects' => 'yes' ],
            ]
        );
        $element->add_control(
            'fk_mouse_apply_on',
            [
                'label'       => __( 'Apply Effects On', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::SELECT2,
                'multiple'    => true,
                'options'     => $this->get_device_options(),
                'default'     => [ 'widescreen', 'desktop', 'laptop' ],
                'label_block' => true,
                'condition'   => [ 'fk_mouse_effects' => 'yes' ],
            ]
        );

        // =============================================
        // STICKY
        // =============================================
        $element->add_control(
            'fk_me_sticky',
            [
                'label'     => __( 'Sticky', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    ''       => __( 'None', 'fleexkit' ),
                    'top'    => __( 'Top', 'fleexkit' ),
                    'bottom' => __( 'Bottom', 'fleexkit' ),
                ],
                'default'   => '',
                'separator' => 'before',
            ]
        );

        // Sticky On (device multi-select)
        $element->add_control(
            'fk_me_sticky_on',
            [
                'label'       => __( 'Sticky On', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::SELECT2,
                'multiple'    => true,
                'options'     => $this->get_device_options(),
                'default'     => [ 'widescreen', 'desktop', 'laptop', 'tablet_landscape', 'tablet_portrait', 'mobile_landscape', 'mobile_portrait' ],
                'label_block' => true,
                'condition'   => [ 'fk_me_sticky!' => '' ],
            ]
        );

        // Sticky Offset (responsive)
        $element->add_responsive_control(
            'fk_me_sticky_offset',
            [
                'label'     => __( 'Sticky Offset', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::NUMBER,
                'default'   => 0,
                'condition' => [ 'fk_me_sticky!' => '' ],
            ]
        );

        // Effects Offset
        $element->add_responsive_control(
            'fk_me_effects_offset',
            [
                'label'       => __( 'Effects Offset', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::NUMBER,
                'default'     => 0,
                'description' => __( 'Offset from where scrolling effects begin.', 'fleexkit' ),
                'condition'   => [ 'fk_me_sticky!' => '' ],
            ]
        );

        // Anchor Offset
        $element->add_responsive_control(
            'fk_me_anchor_offset',
            [
                'label'       => __( 'Anchor Offset', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::NUMBER,
                'default'     => 0,
                'description' => __( 'Using the Anchor offset may require you to adjust the offset of other sticky elements.', 'fleexkit' ),
                'condition'   => [ 'fk_me_sticky!' => '' ],
            ]
        );

        // Stay In Column
        $element->add_control(
            'fk_me_sticky_stay_in_column',
            [
                'label'        => __( 'Stay In Column', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_off'    => __( 'No', 'fleexkit' ),
                'label_on'     => __( 'Yes', 'fleexkit' ),
                'return_value' => 'yes',
                'default'      => '',
                'condition'    => [ 'fk_me_sticky!' => '', 'fk_me_sticky' => 'top' ],
            ]
        );

        // Z-Index
        $element->add_control(
            'fk_me_sticky_zindex',
            [
                'label'     => __( 'Z-Index', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::NUMBER,
                'default'   => 99,
                'condition' => [ 'fk_me_sticky!' => '' ],
            ]
        );

        // =============================================
        // ENTRANCE ANIMATION
        // =============================================
        $element->add_control(
            'fk_entrance_animation',
            [
                'label'     => __( 'Entrance Animation', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    ''           => __( 'None', 'fleexkit' ),
                    'fade-in'    => __( 'Fade In', 'fleexkit' ),
                    'fade-up'    => __( 'Fade Up', 'fleexkit' ),
                    'fade-down'  => __( 'Fade Down', 'fleexkit' ),
                    'fade-left'  => __( 'Fade Left', 'fleexkit' ),
                    'fade-right' => __( 'Fade Right', 'fleexkit' ),
                    'zoom-in'    => __( 'Zoom In', 'fleexkit' ),
                    'zoom-out'   => __( 'Zoom Out', 'fleexkit' ),
                    'slide-up'   => __( 'Slide Up', 'fleexkit' ),
                    'flip-left'  => __( 'Flip Left', 'fleexkit' ),
                    'flip-right' => __( 'Flip Right', 'fleexkit' ),
                ],
                'default'   => '',
                'separator' => 'before',
            ]
        );
        $element->add_control(
            'fk_animation_duration',
            [
                'label'     => __( 'Duration (ms)', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [ 'px' => [ 'min' => 100, 'max' => 3000, 'step' => 50 ] ],
                'default'   => [ 'size' => 800 ],
                'condition' => [ 'fk_entrance_animation!' => '' ],
            ]
        );
        $element->add_control(
            'fk_animation_delay',
            [
                'label'     => __( 'Delay (ms)', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [ 'px' => [ 'min' => 0, 'max' => 3000, 'step' => 50 ] ],
                'default'   => [ 'size' => 0 ],
                'condition' => [ 'fk_entrance_animation!' => '' ],
            ]
        );

        $element->end_controls_section();
    }

    public function before_render( $element ) {
        $settings = $element->get_settings_for_display();

        // --- Scrolling Effects ---
        if ( ! empty( $settings['fk_scrolling_effects'] ) && $settings['fk_scrolling_effects'] === 'yes' ) {
            $data = [];
            if ( ! empty( $settings['fk_scroll_vertical_enable'] ) ) {
                $data['vert'] = [
                    'dir'   => $settings['fk_scroll_vertical_direction'] ?? 'up',
                    'speed' => $settings['fk_scroll_vertical_speed']['size'] ?? 1,
                ];
            }
            if ( ! empty( $settings['fk_scroll_horizontal_enable'] ) ) {
                $data['horiz'] = [
                    'dir'   => $settings['fk_scroll_horizontal_direction'] ?? 'left',
                    'speed' => $settings['fk_scroll_horizontal_speed']['size'] ?? 1,
                ];
            }
            if ( ! empty( $settings['fk_scroll_transparency_enable'] ) ) {
                $data['opacity'] = [ 'dir' => $settings['fk_scroll_transparency_dir'] ?? 'out' ];
            }
            if ( ! empty( $settings['fk_scroll_blur_enable'] ) ) {
                $data['blur'] = [ 'level' => $settings['fk_scroll_blur_level']['size'] ?? 5 ];
            }
            if ( ! empty( $settings['fk_scroll_rotate_enable'] ) ) {
                $data['rotate'] = [
                    'dir'   => $settings['fk_scroll_rotate_dir'] ?? 'cw',
                    'speed' => $settings['fk_scroll_rotate_speed']['size'] ?? 1,
                ];
            }
            if ( ! empty( $settings['fk_scroll_scale_enable'] ) ) {
                $data['scale'] = [
                    'dir'   => $settings['fk_scroll_scale_dir'] ?? 'up',
                    'speed' => $settings['fk_scroll_scale_speed']['size'] ?? 1,
                ];
            }
            if ( ! empty( $data ) ) {
                $element->add_render_attribute( '_wrapper', 'class', 'fk-me-scrolling' );
                $element->add_render_attribute( '_wrapper', 'data-fk-scroll', wp_json_encode( $data ) );
            }
        }

        // --- Mouse Effects ---
        if ( ! empty( $settings['fk_mouse_effects'] ) && $settings['fk_mouse_effects'] === 'yes' ) {
            $speed = $settings['fk_mouse_speed']['size'] ?? 1;
            $dir   = $settings['fk_mouse_direction'] ?? 'direct';
            $element->add_render_attribute( '_wrapper', 'class', 'fk-me-mouse' );
            $element->add_render_attribute( '_wrapper', 'data-fk-mouse', wp_json_encode( [ 'speed' => $speed, 'dir' => $dir ] ) );
        }

        // --- Sticky ---
        if ( ! empty( $settings['fk_me_sticky'] ) ) {
            $offset             = $settings['fk_me_sticky_offset'] ?? 0;
            $zindex             = $settings['fk_me_sticky_zindex'] ?? 99;
            $stay_in_column     = $settings['fk_me_sticky_stay_in_column'] ?? '';
            $css                = "position: -webkit-sticky; position: sticky; z-index: {$zindex};";
            $css               .= ( $settings['fk_me_sticky'] === 'top' ) ? " top: {$offset}px;" : " bottom: {$offset}px;";
            if ( $stay_in_column === 'yes' ) {
                $element->add_render_attribute( '_wrapper', 'class', 'fk-sticky-in-column' );
            }
            $element->add_render_attribute( '_wrapper', 'style', $css );
        }

        // --- Entrance Animation ---
        if ( ! empty( $settings['fk_entrance_animation'] ) ) {
            $element->add_render_attribute( '_wrapper', 'class', 'fk-me-entrance fk-anim-hidden' );
            $element->add_render_attribute( '_wrapper', 'data-fk-anim', $settings['fk_entrance_animation'] );
            $element->add_render_attribute( '_wrapper', 'data-fk-anim-duration', $settings['fk_animation_duration']['size'] ?? 800 );
            $element->add_render_attribute( '_wrapper', 'data-fk-anim-delay', $settings['fk_animation_delay']['size'] ?? 0 );
        }
    }

    public function enqueue_scripts() {
        $css = "
            .fk-anim-hidden { opacity: 0; }
            .fk-sticky-in-column { align-self: flex-start; }
            @keyframes fk-fade-in    { from{opacity:0}to{opacity:1} }
            @keyframes fk-fade-up    { from{opacity:0;transform:translateY(40px)}to{opacity:1;transform:translateY(0)} }
            @keyframes fk-fade-down  { from{opacity:0;transform:translateY(-40px)}to{opacity:1;transform:translateY(0)} }
            @keyframes fk-fade-left  { from{opacity:0;transform:translateX(40px)}to{opacity:1;transform:translateX(0)} }
            @keyframes fk-fade-right { from{opacity:0;transform:translateX(-40px)}to{opacity:1;transform:translateX(0)} }
            @keyframes fk-zoom-in    { from{opacity:0;transform:scale(0.8)}to{opacity:1;transform:scale(1)} }
            @keyframes fk-zoom-out   { from{opacity:0;transform:scale(1.2)}to{opacity:1;transform:scale(1)} }
            @keyframes fk-slide-up   { from{opacity:0;transform:translateY(100%)}to{opacity:1;transform:translateY(0)} }
            @keyframes fk-flip-left  { from{opacity:0;transform:perspective(400px) rotateY(-90deg)}to{opacity:1;transform:perspective(400px) rotateY(0)} }
            @keyframes fk-flip-right { from{opacity:0;transform:perspective(400px) rotateY(90deg)}to{opacity:1;transform:perspective(400px) rotateY(0)} }
        ";
        wp_add_inline_style( 'elementor-frontend', $css );

        $js = "
        document.addEventListener('DOMContentLoaded', function() {

            /* --- Scrolling Effects --- */
            var scrollEls = document.querySelectorAll('.fk-me-scrolling');
            if (scrollEls.length) {
                window.addEventListener('scroll', function() {
                    var scrollY = window.scrollY || window.pageYOffset;
                    var maxScroll = document.body.scrollHeight - window.innerHeight;
                    var progress = scrollY / maxScroll; // 0 to 1

                    scrollEls.forEach(function(el) {
                        var cfg = {};
                        try { cfg = JSON.parse(el.getAttribute('data-fk-scroll') || '{}'); } catch(e){}

                        var transforms = [];
                        var filters = [];
                        var opacity = null;

                        if (cfg.vert) {
                            var mul = cfg.vert.dir === 'down' ? 1 : -1;
                            transforms.push('translateY(' + (scrollY * cfg.vert.speed * 0.1 * mul) + 'px)');
                        }
                        if (cfg.horiz) {
                            var mul = cfg.horiz.dir === 'right' ? 1 : -1;
                            transforms.push('translateX(' + (scrollY * cfg.horiz.speed * 0.1 * mul) + 'px)');
                        }
                        if (cfg.rotate) {
                            var mul = cfg.rotate.dir === 'ccw' ? -1 : 1;
                            transforms.push('rotate(' + (scrollY * cfg.rotate.speed * 0.05 * mul) + 'deg)');
                        }
                        if (cfg.scale) {
                            var base = cfg.scale.dir === 'down' ? 1 + (progress * cfg.scale.speed * 0.3) : 1 - (progress * cfg.scale.speed * 0.3);
                            base = Math.max(0.1, Math.min(3, base));
                            transforms.push('scale(' + base + ')');
                        }
                        if (cfg.opacity) {
                            opacity = cfg.opacity.dir === 'in' ? Math.min(1, progress * 2) : Math.max(0, 1 - progress * 2);
                        }
                        if (cfg.blur) {
                            var blurVal = Math.max(0, cfg.blur.level * (1 - progress * 2));
                            filters.push('blur(' + blurVal + 'px)');
                        }

                        if (transforms.length) el.style.transform = transforms.join(' ');
                        if (filters.length) el.style.filter = filters.join(' ');
                        if (opacity !== null) el.style.opacity = opacity;
                    });
                }, { passive: true });
            }

            /* --- Mouse Effects --- */
            var mouseEls = document.querySelectorAll('.fk-me-mouse');
            if (mouseEls.length) {
                window.addEventListener('mousemove', function(e) {
                    var w2 = window.innerWidth / 2, h2 = window.innerHeight / 2;
                    mouseEls.forEach(function(el) {
                        var cfg = {};
                        try { cfg = JSON.parse(el.getAttribute('data-fk-mouse') || '{}'); } catch(e){}
                        var mul = cfg.dir === 'opposite' ? -1 : 1;
                        var mx  = (e.clientX - w2) * (cfg.speed || 1) * 0.01 * mul;
                        var my  = (e.clientY - h2) * (cfg.speed || 1) * 0.01 * mul;
                        el.style.transform = 'translate(' + mx + 'px, ' + my + 'px)';
                    });
                }, { passive: true });
            }

            /* --- Entrance Animations --- */
            var animEls = document.querySelectorAll('.fk-me-entrance');
            if (animEls.length && 'IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (!entry.isIntersecting) return;
                        var el = entry.target;
                        el.style.animationName = 'fk-' + el.getAttribute('data-fk-anim');
                        el.style.animationDuration = (el.getAttribute('data-fk-anim-duration') || 800) + 'ms';
                        el.style.animationDelay = (el.getAttribute('data-fk-anim-delay') || 0) + 'ms';
                        el.style.animationFillMode = 'both';
                        el.style.animationTimingFunction = 'ease';
                        el.classList.remove('fk-anim-hidden');
                        observer.unobserve(el);
                    });
                }, { threshold: 0.1 });
                animEls.forEach(function(el){ observer.observe(el); });
            }

        });
        ";
        wp_add_inline_script( 'elementor-frontend', $js );
    }
}
