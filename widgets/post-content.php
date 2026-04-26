<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * FleexKit Post Content Widget
 * 
 * Dynamically outputs the content of the current post or page.
 */
class FleexKit_Post_Content_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'fleexkit-post-content'; }
    public function get_title()      { return __( 'FleexKit Post Content', 'fleexkit' ); }
    public function get_icon()       { return 'eicon-post-content'; }
    public function get_categories() { return [ 'fleexkit' ]; }

    protected function register_controls() {

        $this->start_controls_section(
            'section_style_content',
            [
                'label' => __( 'Content', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'alignment',
            [
                'label'   => __( 'Alignment', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left'   => [ 'title' => __( 'Left', 'fleexkit' ), 'icon' => 'eicon-text-align-left' ],
                    'center' => [ 'title' => __( 'Center', 'fleexkit' ), 'icon' => 'eicon-text-align-center' ],
                    'right'  => [ 'title' => __( 'Right', 'fleexkit' ), 'icon' => 'eicon-text-align-right' ],
                    'justify'=> [ 'title' => __( 'Justify', 'fleexkit' ), 'icon' => 'eicon-text-align-justify' ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-post-content' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label'     => __( 'Text Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fleexkit-post-content' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'typography',
                'selector' => '{{WRAPPER}} .fleexkit-post-content',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        ?>
        <div class="fleexkit-post-content">
            <?php
            // Output the main post content
            // Elementor will automatically hook into this if the post is built with Elementor
            echo apply_filters( 'the_content', get_the_content() );
            ?>
        </div>
        <?php
    }
}
