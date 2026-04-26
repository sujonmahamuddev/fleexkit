<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * FleexKit Template Widget
 * 
 * Allows users to embed any saved Elementor Template directly into the page.
 */
class FleexKit_Template_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'fleexkit-template'; }
    public function get_title()      { return __( 'FleexKit Template', 'fleexkit' ); }
    public function get_icon()       { return 'eicon-document-file'; }
    public function get_categories() { return [ 'fleexkit' ]; }

    protected function register_controls() {

        $this->start_controls_section(
            'section_template',
            [
                'label' => __( 'Template', 'fleexkit' ),
            ]
        );

        $templates = get_posts( [
            'post_type'      => 'elementor_library',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        ] );

        $options = [
            '' => __( 'Select a Template...', 'fleexkit' ),
        ];

        if ( ! empty( $templates ) ) {
            foreach ( $templates as $template ) {
                $options[ $template->ID ] = $template->post_title;
            }
        }

        $this->add_control(
            'template_id',
            [
                'label'       => __( 'Choose Template', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::SELECT2,
                'default'     => '',
                'options'     => $options,
                'label_block' => true,
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( empty( $settings['template_id'] ) ) {
            if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                echo '<div class="fleexkit-template-placeholder" style="padding: 30px; text-align: center; border: 2px dashed #ccc; color: #999;">';
                echo __( 'Please select a template to display.', 'fleexkit' );
                echo '</div>';
            }
            return;
        }

        // To prevent infinite loop if a user somehow selects the current template inside itself
        if ( get_the_ID() == $settings['template_id'] ) {
            if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                echo '<div class="fleexkit-template-error" style="padding: 20px; background: #ffebeb; border: 1px solid #ff0000; color: #ff0000;">';
                echo __( 'Cannot embed a template inside itself.', 'fleexkit' );
                echo '</div>';
            }
            return;
        }

        ?>
        <div class="fleexkit-template-wrapper">
            <?php 
                // Render the selected Elementor template content
                echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $settings['template_id'] ); 
            ?>
        </div>
        <?php
    }
}
