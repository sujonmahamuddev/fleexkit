<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class FleexKit_Form_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'fleexkit-form'; }
    public function get_title()      { return __( 'FleexKit Form', 'fleexkit' ); }
    public function get_icon()       { return 'eicon-form-horizontal'; }
    public function get_categories() { return [ 'fleexkit' ]; }
    public function get_keywords()   { return [ 'form', 'contact', 'input', 'email', 'textarea' ]; }

    protected function register_controls() {

        // =============================================
        // CONTENT TAB — FORM FIELDS
        // =============================================
        $this->start_controls_section(
            'section_form_fields',
            [ 'label' => __( 'Form Fields', 'fleexkit' ) ]
        );

        $this->add_control(
            'form_name',
            [
                'label'   => __( 'Form Name', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'New Form', 'fleexkit' ),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'field_type',
            [
                'label'   => __( 'Type', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'text'     => __( 'Text', 'fleexkit' ),
                    'email'    => __( 'Email', 'fleexkit' ),
                    'number'   => __( 'Number', 'fleexkit' ),
                    'tel'      => __( 'Telephone', 'fleexkit' ),
                    'url'      => __( 'URL', 'fleexkit' ),
                    'password' => __( 'Password', 'fleexkit' ),
                    'textarea' => __( 'Textarea', 'fleexkit' ),
                    'select'   => __( 'Select', 'fleexkit' ),
                    'checkbox' => __( 'Checkbox', 'fleexkit' ),
                    'radio'    => __( 'Radio', 'fleexkit' ),
                    'date'     => __( 'Date', 'fleexkit' ),
                    'time'     => __( 'Time', 'fleexkit' ),
                    'file'     => __( 'File Upload', 'fleexkit' ),
                    'hidden'   => __( 'Hidden', 'fleexkit' ),
                ],
                'default' => 'text',
            ]
        );

        $repeater->add_control(
            'field_label',
            [
                'label'       => __( 'Label', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'Name', 'fleexkit' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'field_placeholder',
            [
                'label'       => __( 'Placeholder', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'label_block' => true,
                'condition'   => [
                    'field_type!' => [ 'select', 'checkbox', 'radio', 'hidden' ],
                ],
            ]
        );

        $repeater->add_control(
            'field_default_value',
            [
                'label'       => __( 'Default Value', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'label_block' => true,
                'dynamic'     => [ 'active' => true ],
            ]
        );

        $repeater->add_control(
            'field_required',
            [
                'label'        => __( 'Required', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $repeater->add_control(
            'field_width',
            [
                'label'   => __( 'Column Width', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    '100' => __( 'Full Width (100%)', 'fleexkit' ),
                    '75'  => __( '75%', 'fleexkit' ),
                    '66'  => __( '66%', 'fleexkit' ),
                    '50'  => __( '50%', 'fleexkit' ),
                    '33'  => __( '33%', 'fleexkit' ),
                    '25'  => __( '25%', 'fleexkit' ),
                ],
                'default' => '100',
            ]
        );

        $repeater->add_control(
            'field_options',
            [
                'label'       => __( 'Options (one per line)', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => "Option 1\nOption 2\nOption 3",
                'description' => __( 'Enter each option on a new line. Prefix with value| e.g. "val|Label"', 'fleexkit' ),
                'condition'   => [
                    'field_type' => [ 'select', 'checkbox', 'radio' ],
                ],
            ]
        );

        $repeater->add_control(
            'textarea_rows',
            [
                'label'     => __( 'Rows', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::NUMBER,
                'default'   => 5,
                'min'       => 2,
                'max'       => 30,
                'condition' => [ 'field_type' => 'textarea' ],
            ]
        );

        $repeater->add_control(
            'field_id',
            [
                'label'       => __( 'Field ID (for CSS/JS)', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'label_block' => true,
                'separator'   => 'before',
            ]
        );

        $this->add_control(
            'form_fields',
            [
                'label'       => __( 'Form Fields', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [ 'field_type' => 'text',     'field_label' => 'Name',    'field_placeholder' => 'Your name',    'field_required' => 'yes' ],
                    [ 'field_type' => 'email',    'field_label' => 'Email',   'field_placeholder' => 'Your email',   'field_required' => 'yes' ],
                    [ 'field_type' => 'textarea', 'field_label' => 'Message', 'field_placeholder' => 'Your message', 'field_required' => '' ],
                ],
                'title_field' => '{{{ field_label }}}',
            ]
        );

        $this->add_control(
            'input_size',
            [
                'label'     => __( 'Input Size', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'xs' => __( 'Extra Small', 'fleexkit' ),
                    'sm' => __( 'Small', 'fleexkit' ),
                    'md' => __( 'Medium', 'fleexkit' ),
                    'lg' => __( 'Large', 'fleexkit' ),
                    'xl' => __( 'Extra Large', 'fleexkit' ),
                ],
                'default'   => 'sm',
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'show_labels',
            [
                'label'        => __( 'Label', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'Show', 'fleexkit' ),
                'label_off'    => __( 'Hide', 'fleexkit' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'show_required_mark',
            [
                'label'        => __( 'Required Mark', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'Show', 'fleexkit' ),
                'label_off'    => __( 'Hide', 'fleexkit' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->end_controls_section();

        // =============================================
        // CONTENT TAB — SUBMIT BUTTON
        // =============================================
        $this->start_controls_section(
            'section_submit_button',
            [ 'label' => __( 'Buttons', 'fleexkit' ) ]
        );

        $this->add_control(
            'button_text',
            [
                'label'   => __( 'Text', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Send Message', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'button_icon',
            [
                'label' => __( 'Icon', 'fleexkit' ),
                'type'  => \Elementor\Controls_Manager::ICONS,
            ]
        );

        $this->add_control(
            'button_icon_position',
            [
                'label'   => __( 'Icon Position', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'before' => __( 'Before Text', 'fleexkit' ),
                    'after'  => __( 'After Text', 'fleexkit' ),
                ],
                'default'   => 'after',
                'condition' => [ 'button_icon[value]!' => '' ],
            ]
        );

        $this->add_responsive_control(
            'button_width',
            [
                'label'   => __( 'Width', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'auto'  => __( 'Auto', 'fleexkit' ),
                    '100%'  => __( 'Full Width', 'fleexkit' ),
                    '50%'   => __( '50%', 'fleexkit' ),
                ],
                'default'   => 'auto',
                'selectors' => [
                    '{{WRAPPER}} .fk-form-submit-btn' => 'width: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_align',
            [
                'label'   => __( 'Alignment', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left'   => [ 'title' => __( 'Left', 'fleexkit' ), 'icon' => 'eicon-text-align-left' ],
                    'center' => [ 'title' => __( 'Center', 'fleexkit' ), 'icon' => 'eicon-text-align-center' ],
                    'right'  => [ 'title' => __( 'Right', 'fleexkit' ), 'icon' => 'eicon-text-align-right' ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .fk-form-submit-wrap' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // =============================================
        // CONTENT TAB — ACTIONS AFTER SUBMIT
        // =============================================
        $this->start_controls_section(
            'section_actions_after_submit',
            [ 'label' => __( 'Actions After Submit', 'fleexkit' ) ]
        );

        $this->add_control(
            'action_after_submit',
            [
                'label'   => __( 'Action', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'message'  => __( 'Show Message', 'fleexkit' ),
                    'redirect' => __( 'Redirect URL', 'fleexkit' ),
                    'both'     => __( 'Message + Redirect', 'fleexkit' ),
                ],
                'default' => 'message',
            ]
        );

        $this->add_control(
            'success_message',
            [
                'label'       => __( 'Success Message', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'Your message has been sent successfully!', 'fleexkit' ),
                'label_block' => true,
                'condition'   => [ 'action_after_submit' => [ 'message', 'both' ] ],
            ]
        );

        $this->add_control(
            'error_message',
            [
                'label'       => __( 'Error Message', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'Something went wrong. Please try again.', 'fleexkit' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'redirect_url',
            [
                'label'       => __( 'Redirect URL', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'dynamic'     => [ 'active' => true ],
                'placeholder' => 'https://your-site.com/thank-you',
                'label_block' => true,
                'condition'   => [ 'action_after_submit' => [ 'redirect', 'both' ] ],
            ]
        );

        $this->add_control(
            'redirect_delay',
            [
                'label'     => __( 'Redirect Delay (seconds)', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::NUMBER,
                'default'   => 2,
                'min'       => 0,
                'max'       => 30,
                'condition' => [ 'action_after_submit' => 'both' ],
            ]
        );

        $this->add_control(
            'webhook_url',
            [
                'label'       => __( 'Webhook URL (optional)', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'placeholder' => 'https://hooks.zapier.com/...',
                'label_block' => true,
                'separator'   => 'before',
                'description' => __( 'Send form data to a webhook (e.g. Zapier, Make, n8n).', 'fleexkit' ),
            ]
        );

        $this->end_controls_section();

        // =============================================
        // CONTENT TAB — COLLECT SUBMISSIONS
        // =============================================
        $this->start_controls_section(
            'section_collect_submissions',
            [ 'label' => __( 'Collect Submissions', 'fleexkit' ) ]
        );

        $this->add_control(
            'save_to_db',
            [
                'label'        => __( 'Save Submissions to Database', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'Yes', 'fleexkit' ),
                'label_off'    => __( 'No', 'fleexkit' ),
                'return_value' => 'yes',
                'default'      => '',
                'description'  => __( 'Saves each submission to the WordPress database for later review.', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'submissions_notice',
            [
                'type'      => \Elementor\Controls_Manager::RAW_HTML,
                'raw'       => '<div style="background:#1a1a2e;border-left:3px solid #6A3DE8;padding:10px 14px;border-radius:4px;font-size:12px;line-height:1.5;color:#aaa;">Submissions are stored under <strong style="color:#fff;">FleexKit → Form Submissions</strong> in your WordPress admin.</div>',
                'condition' => [ 'save_to_db' => 'yes' ],
            ]
        );

        $this->end_controls_section();
        $this->start_controls_section(
            'section_email',
            [ 'label' => __( 'Email', 'fleexkit' ) ]
        );

        $this->add_control(
            'email_to',
            [
                'label'       => __( 'To Email', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => get_option( 'admin_email' ),
                'label_block' => true,
                'dynamic'     => [ 'active' => true ],
            ]
        );

        $this->add_control(
            'email_subject',
            [
                'label'       => __( 'Subject', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'New message from [Form Name]', 'fleexkit' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'email_from_name',
            [
                'label'       => __( 'From Name', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => get_bloginfo( 'name' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'email_from',
            [
                'label'       => __( 'From Email', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => get_option( 'admin_email' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'success_message',
            [
                'label'       => __( 'Success Message', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'Your message has been sent successfully!', 'fleexkit' ),
                'label_block' => true,
                'separator'   => 'before',
            ]
        );

        $this->add_control(
            'error_message',
            [
                'label'       => __( 'Error Message', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'Something went wrong. Please try again.', 'fleexkit' ),
                'label_block' => true,
            ]
        );

        $this->end_controls_section();

        // =============================================
        // CONTENT TAB — STEPS SETTINGS
        // =============================================
        $this->start_controls_section(
            'section_steps_settings',
            [ 'label' => __( 'Steps Settings', 'fleexkit' ) ]
        );

        $this->add_control(
            'enable_multistep',
            [
                'label'        => __( 'Enable Multi-Step Form', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'Yes', 'fleexkit' ),
                'label_off'    => __( 'No', 'fleexkit' ),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->add_control(
            'steps_layout',
            [
                'label'     => __( 'Steps Indicator Layout', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'numbers'  => __( 'Numbers', 'fleexkit' ),
                    'progress' => __( 'Progress Bar', 'fleexkit' ),
                    'dots'     => __( 'Dots', 'fleexkit' ),
                    'none'     => __( 'None', 'fleexkit' ),
                ],
                'default'   => 'numbers',
                'condition' => [ 'enable_multistep' => 'yes' ],
            ]
        );

        $this->add_control(
            'steps_next_label',
            [
                'label'     => __( 'Next Button Label', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => __( 'Next', 'fleexkit' ),
                'condition' => [ 'enable_multistep' => 'yes' ],
            ]
        );

        $this->add_control(
            'steps_prev_label',
            [
                'label'     => __( 'Previous Button Label', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => __( 'Previous', 'fleexkit' ),
                'condition' => [ 'enable_multistep' => 'yes' ],
            ]
        );

        $this->add_control(
            'step_divider_field',
            [
                'label'       => __( 'Step Break Field Name', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'description' => __( 'Add a field with type "Hidden" and set its label to "Step Break" to split fields between steps.', 'fleexkit' ),
                'condition'   => [ 'enable_multistep' => 'yes' ],
            ]
        );

        $this->end_controls_section();

        // =============================================
        // CONTENT TAB — ADDITIONAL OPTIONS
        // =============================================
        $this->start_controls_section(
            'section_additional_options',
            [ 'label' => __( 'Additional Options', 'fleexkit' ) ]
        );

        $this->add_control(
            'enable_honeypot',
            [
                'label'        => __( 'Honeypot Spam Protection', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'On', 'fleexkit' ),
                'label_off'    => __( 'Off', 'fleexkit' ),
                'return_value' => 'yes',
                'default'      => 'yes',
                'description'  => __( 'Adds a hidden field to catch spam bots automatically.', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'form_css_id',
            [
                'label'       => __( 'Form HTML ID', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'description' => __( 'Optional custom HTML ID for the <form> element.', 'fleexkit' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'form_css_class',
            [
                'label'       => __( 'Form CSS Class', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'description' => __( 'Add custom CSS classes to the form element.', 'fleexkit' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'disable_submit_on_error',
            [
                'label'        => __( 'Disable Submit Until Valid', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'Yes', 'fleexkit' ),
                'label_off'    => __( 'No', 'fleexkit' ),
                'return_value' => 'yes',
                'default'      => '',
                'separator'    => 'before',
            ]
        );

        $this->add_control(
            'reset_on_success',
            [
                'label'        => __( 'Reset Form After Success', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'Yes', 'fleexkit' ),
                'label_off'    => __( 'No', 'fleexkit' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->end_controls_section();
        $this->start_controls_section(
            'section_style_form',
            [
                'label' => __( 'Form', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'form_row_gap',
            [
                'label'      => __( 'Row Gap', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'default'    => [ 'unit' => 'px', 'size' => 20 ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-form-row' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'form_column_gap',
            [
                'label'      => __( 'Column Gap', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'default'    => [ 'unit' => 'px', 'size' => 15 ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-form-fields-wrap' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // =============================================
        // STYLE TAB — LABELS
        // =============================================
        $this->start_controls_section(
            'section_style_labels',
            [
                'label' => __( 'Label', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'label_typography',
                'selector' => '{{WRAPPER}} .fk-form-label',
            ]
        );

        $this->add_control(
            'label_color',
            [
                'label'     => __( 'Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#444444',
                'selectors' => [ '{{WRAPPER}} .fk-form-label' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_responsive_control(
            'label_spacing',
            [
                'label'     => __( 'Spacing', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'selectors' => [ '{{WRAPPER}} .fk-form-label' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
                'default'   => [ 'unit' => 'px', 'size' => 8 ],
            ]
        );

        $this->add_control(
            'required_mark_color',
            [
                'label'     => __( 'Required Mark Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#e74c3c',
                'selectors' => [ '{{WRAPPER}} .fk-required-mark' => 'color: {{VALUE}};' ],
            ]
        );

        $this->end_controls_section();

        // =============================================
        // STYLE TAB — FIELDS
        // =============================================
        $this->start_controls_section(
            'section_style_fields',
            [
                'label' => __( 'Field', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'field_typography',
                'selector' => '{{WRAPPER}} .fk-form-input, {{WRAPPER}} .fk-form-textarea, {{WRAPPER}} .fk-form-select',
            ]
        );

        $this->start_controls_tabs( 'tabs_field_states' );

        // Normal
        $this->start_controls_tab( 'tab_field_normal', [ 'label' => __( 'Normal', 'fleexkit' ) ] );
        $this->add_control(
            'field_text_color',
            [
                'label'     => __( 'Text Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fk-form-input, {{WRAPPER}} .fk-form-textarea, {{WRAPPER}} .fk-form-select' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'field_background_color',
            [
                'label'     => __( 'Background Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .fk-form-input, {{WRAPPER}} .fk-form-textarea, {{WRAPPER}} .fk-form-select' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'field_placeholder_color',
            [
                'label'     => __( 'Placeholder Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fk-form-input::placeholder, {{WRAPPER}} .fk-form-textarea::placeholder' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_tab();

        // Focus
        $this->start_controls_tab( 'tab_field_focus', [ 'label' => __( 'Focus', 'fleexkit' ) ] );
        $this->add_control(
            'field_focus_background',
            [
                'label'     => __( 'Background Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fk-form-input:focus, {{WRAPPER}} .fk-form-textarea:focus, {{WRAPPER}} .fk-form-select:focus' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'field_focus_border_color',
            [
                'label'     => __( 'Border Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fk-form-input:focus, {{WRAPPER}} .fk-form-textarea:focus, {{WRAPPER}} .fk-form-select:focus' => 'border-color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'      => 'field_border',
                'selector'  => '{{WRAPPER}} .fk-form-input, {{WRAPPER}} .fk-form-textarea, {{WRAPPER}} .fk-form-select',
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'field_border_radius',
            [
                'label'      => __( 'Border Radius', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors'  => [
                    '{{WRAPPER}} .fk-form-input, {{WRAPPER}} .fk-form-textarea, {{WRAPPER}} .fk-form-select' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'field_padding',
            [
                'label'     => __( 'Padding', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .fk-form-input, {{WRAPPER}} .fk-form-textarea, {{WRAPPER}} .fk-form-select' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'field_box_shadow',
                'selector' => '{{WRAPPER}} .fk-form-input, {{WRAPPER}} .fk-form-textarea, {{WRAPPER}} .fk-form-select',
            ]
        );

        $this->end_controls_section();

        // =============================================
        // STYLE TAB — BUTTON
        // =============================================
        $this->start_controls_section(
            'section_style_button',
            [
                'label' => __( 'Buttons', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'button_typography',
                'selector' => '{{WRAPPER}} .fk-form-submit-btn',
            ]
        );

        $this->add_responsive_control(
            'button_padding',
            [
                'label'     => __( 'Padding', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .fk-form-submit-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'button_border_radius',
            [
                'label'     => __( 'Border Radius', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .fk-form-submit-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'tabs_button_states' );

        $this->start_controls_tab( 'tab_btn_normal', [ 'label' => __( 'Normal', 'fleexkit' ) ] );
        $this->add_control(
            'button_text_color',
            [
                'label'     => __( 'Text Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [ '{{WRAPPER}} .fk-form-submit-btn' => 'color: {{VALUE}};' ],
            ]
        );
        $this->add_control(
            'button_bg_color',
            [
                'label'     => __( 'Background', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#6A3DE8',
                'selectors' => [ '{{WRAPPER}} .fk-form-submit-btn' => 'background-color: {{VALUE}};' ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'button_border',
                'selector' => '{{WRAPPER}} .fk-form-submit-btn',
            ]
        );
        $this->end_controls_tab();

        $this->start_controls_tab( 'tab_btn_hover', [ 'label' => __( 'Hover', 'fleexkit' ) ] );
        $this->add_control(
            'button_text_color_hover',
            [
                'label'     => __( 'Text Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-form-submit-btn:hover' => 'color: {{VALUE}};' ],
            ]
        );
        $this->add_control(
            'button_bg_color_hover',
            [
                'label'     => __( 'Background', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-form-submit-btn:hover' => 'background-color: {{VALUE}};' ],
            ]
        );
        $this->add_control(
            'button_border_color_hover',
            [
                'label'     => __( 'Border Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .fk-form-submit-btn:hover' => 'border-color: {{VALUE}};' ],
            ]
        );
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        // =============================================
        // STYLE TAB — MESSAGES
        // =============================================
        $this->start_controls_section(
            'section_style_messages',
            [
                'label' => __( 'Messages', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'message_typography',
                'selector' => '{{WRAPPER}} .fk-form-message',
            ]
        );

        $this->add_control(
            'success_message_color',
            [
                'label'     => __( 'Success Text Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#27ae60',
                'selectors' => [ '{{WRAPPER}} .fk-form-message.fk-success' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'success_message_bg',
            [
                'label'     => __( 'Success Background', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#eafaf1',
                'selectors' => [ '{{WRAPPER}} .fk-form-message.fk-success' => 'background-color: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'error_message_color',
            [
                'label'     => __( 'Error Text Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#e74c3c',
                'selectors' => [ '{{WRAPPER}} .fk-form-message.fk-error' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'error_message_bg',
            [
                'label'     => __( 'Error Background', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#fdecea',
                'selectors' => [ '{{WRAPPER}} .fk-form-message.fk-error' => 'background-color: {{VALUE}};' ],
            ]
        );

        $this->add_responsive_control(
            'message_padding',
            [
                'label'     => __( 'Padding', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .fk-form-message' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'message_border_radius',
            [
                'label'     => __( 'Border Radius', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .fk-form-message' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings  = $this->get_settings_for_display();
        $widget_id = $this->get_id();
        $size_map  = [
            'xs' => '8px 12px',
            'sm' => '10px 15px',
            'md' => '13px 20px',
            'lg' => '16px 24px',
            'xl' => '20px 30px',
        ];
        $input_padding = $size_map[ $settings['input_size'] ] ?? '10px 15px';
        $form_id = 'fk-form-' . $widget_id;
        ?>
        <div class="fk-form-wrapper" id="<?php echo esc_attr( $form_id . '-wrap' ); ?>">
            <form class="fk-form" id="<?php echo esc_attr( $form_id ); ?>"
                  data-form-name="<?php echo esc_attr( $settings['form_name'] ); ?>"
                  novalidate>
                <?php wp_nonce_field( 'fk_form_nonce_' . $widget_id, 'fk_nonce' ); ?>
                <input type="hidden" name="fk_widget_id" value="<?php echo esc_attr( $widget_id ); ?>">

                <div class="fk-form-fields-wrap" style="--input-padding: <?php echo esc_attr( $input_padding ); ?>;">
                    <?php foreach ( $settings['form_fields'] as $field ) :
                        $type        = $field['field_type'];
                        $label       = $field['field_label'];
                        $placeholder = $field['field_placeholder'] ?? '';
                        $required    = $field['field_required'] === 'yes';
                        $width       = $field['field_width'];
                        $field_id    = ! empty( $field['field_id'] ) ? $field['field_id'] : sanitize_title( $label ) . '-' . $widget_id;
                        $name        = sanitize_title( $label );

                        if ( $type === 'hidden' ) : ?>
                            <input type="hidden" name="<?php echo esc_attr( $name ); ?>"
                                   value="<?php echo esc_attr( $field['field_default_value'] ?? '' ); ?>">
                        <?php else : ?>
                        <div class="fk-form-row" style="width: <?php echo esc_attr( $width ); ?>%;">

                            <?php if ( $settings['show_labels'] === 'yes' && $type !== 'hidden' ) : ?>
                                <label class="fk-form-label" for="<?php echo esc_attr( $field_id ); ?>">
                                    <?php echo esc_html( $label ); ?>
                                    <?php if ( $required && $settings['show_required_mark'] === 'yes' ) : ?>
                                        <span class="fk-required-mark" aria-hidden="true">*</span>
                                    <?php endif; ?>
                                </label>
                            <?php endif; ?>

                            <?php if ( $type === 'textarea' ) : ?>
                                <textarea
                                    class="fk-form-textarea fk-form-input"
                                    id="<?php echo esc_attr( $field_id ); ?>"
                                    name="<?php echo esc_attr( $name ); ?>"
                                    placeholder="<?php echo esc_attr( $placeholder ); ?>"
                                    rows="<?php echo esc_attr( $field['textarea_rows'] ?? 5 ); ?>"
                                    <?php echo $required ? 'required' : ''; ?>
                                ><?php echo esc_html( $field['field_default_value'] ?? '' ); ?></textarea>

                            <?php elseif ( $type === 'select' ) : ?>
                                <select class="fk-form-select fk-form-input"
                                        id="<?php echo esc_attr( $field_id ); ?>"
                                        name="<?php echo esc_attr( $name ); ?>"
                                        <?php echo $required ? 'required' : ''; ?>>
                                    <option value=""><?php esc_html_e( '— Select —', 'fleexkit' ); ?></option>
                                    <?php
                                    $options = array_map( 'trim', explode( "\n", $field['field_options'] ?? '' ) );
                                    foreach ( $options as $opt ) {
                                        if ( strpos( $opt, '|' ) !== false ) {
                                            list( $val, $lbl ) = explode( '|', $opt, 2 );
                                        } else {
                                            $val = $lbl = $opt;
                                        }
                                        printf( '<option value="%s">%s</option>', esc_attr( trim( $val ) ), esc_html( trim( $lbl ) ) );
                                    }
                                    ?>
                                </select>

                            <?php elseif ( $type === 'checkbox' || $type === 'radio' ) : ?>
                                <div class="fk-form-check-group">
                                    <?php
                                    $options = array_map( 'trim', explode( "\n", $field['field_options'] ?? '' ) );
                                    foreach ( $options as $i => $opt ) {
                                        if ( strpos( $opt, '|' ) !== false ) {
                                            list( $val, $lbl ) = explode( '|', $opt, 2 );
                                        } else {
                                            $val = $lbl = $opt;
                                        }
                                        $cid = $field_id . '-' . $i;
                                        $nm  = ( $type === 'checkbox' ) ? $name . '[]' : $name;
                                        printf(
                                            '<label class="fk-form-check"><input type="%s" id="%s" name="%s" value="%s" class="fk-form-check-input"> %s</label>',
                                            esc_attr( $type ),
                                            esc_attr( $cid ),
                                            esc_attr( $nm ),
                                            esc_attr( trim( $val ) ),
                                            esc_html( trim( $lbl ) )
                                        );
                                    }
                                    ?>
                                </div>

                            <?php else : ?>
                                <input
                                    type="<?php echo esc_attr( $type ); ?>"
                                    class="fk-form-input"
                                    id="<?php echo esc_attr( $field_id ); ?>"
                                    name="<?php echo esc_attr( $name ); ?>"
                                    placeholder="<?php echo esc_attr( $placeholder ); ?>"
                                    value="<?php echo esc_attr( $field['field_default_value'] ?? '' ); ?>"
                                    <?php echo $required ? 'required' : ''; ?>>
                            <?php endif; ?>

                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <div class="fk-form-submit-wrap">
                    <button type="submit" class="fk-form-submit-btn">
                        <?php
                        $icon     = $settings['button_icon'] ?? [];
                        $icon_pos = $settings['button_icon_position'] ?? 'after';
                        $icon_html = '';
                        if ( ! empty( $icon['value'] ) ) {
                            ob_start();
                            \Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] );
                            $icon_html = '<span class="fk-btn-icon">' . ob_get_clean() . '</span>';
                        }
                        if ( $icon_pos === 'before' ) echo $icon_html;
                        echo '<span>' . esc_html( $settings['button_text'] ) . '</span>';
                        if ( $icon_pos === 'after' ) echo $icon_html;
                        ?>
                    </button>
                </div>

                <div class="fk-form-message" style="display:none;"></div>
            </form>
        </div>

        <style>
            .fk-form-wrapper { width: 100%; }
            .fk-form-fields-wrap {
                display: flex;
                flex-wrap: wrap;
                gap: 20px;
                margin-bottom: 20px;
            }
            .fk-form-row { box-sizing: border-box; }
            .fk-form-label {
                display: block;
                margin-bottom: 8px;
                font-weight: 500;
            }
            .fk-required-mark { margin-left: 4px; }
            .fk-form-input,
            .fk-form-textarea,
            .fk-form-select {
                width: 100%;
                box-sizing: border-box;
                padding: var(--input-padding, 10px 15px);
                border: 1px solid #ddd;
                border-radius: 6px;
                font-family: inherit;
                font-size: inherit;
                transition: border-color 0.25s, box-shadow 0.25s;
                outline: none;
                appearance: none;
                -webkit-appearance: none;
            }
            .fk-form-input:focus,
            .fk-form-textarea:focus,
            .fk-form-select:focus {
                border-color: #6A3DE8;
                box-shadow: 0 0 0 3px rgba(106,61,232,0.1);
            }
            .fk-form-check-group { display: flex; flex-wrap: wrap; gap: 10px; }
            .fk-form-check { display: flex; align-items: center; gap: 6px; cursor: pointer; }
            .fk-form-check-input { width: auto; }
            .fk-form-submit-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                border: none;
                cursor: pointer;
                transition: all 0.3s;
                font-family: inherit;
                padding: 12px 28px;
                border-radius: 6px;
                font-size: 15px;
                font-weight: 600;
            }
            .fk-form-message {
                margin-top: 15px;
                padding: 12px 18px;
                border-radius: 6px;
                font-size: 14px;
            }
            .fk-form-message.fk-success { background-color: #eafaf1; color: #27ae60; }
            .fk-form-message.fk-error   { background-color: #fdecea; color: #e74c3c; }

            /* Loading state */
            .fk-form-submit-btn.fk-loading { opacity: 0.7; pointer-events: none; cursor: not-allowed; }
            .fk-form-submit-btn.fk-loading::after {
                content: '';
                width: 14px; height: 14px;
                border: 2px solid rgba(255,255,255,0.4);
                border-top-color: #fff;
                border-radius: 50%;
                animation: fk-spin 0.8s linear infinite;
                margin-left: 8px;
                display: inline-block;
            }
            @keyframes fk-spin { to { transform: rotate(360deg); } }
        </style>

        <script>
        (function() {
            var form = document.getElementById('<?php echo esc_js( $form_id ); ?>');
            if (!form) return;

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                var btn = form.querySelector('.fk-form-submit-btn');
                var msg = form.querySelector('.fk-form-message');

                // Client-side validation
                var valids = true;
                form.querySelectorAll('[required]').forEach(function(inp) {
                    inp.style.borderColor = '';
                    if (!inp.value.trim()) {
                        inp.style.borderColor = '#e74c3c';
                        valids = false;
                    }
                });
                if (!valids) {
                    msg.style.display = 'block';
                    msg.className = 'fk-form-message fk-error';
                    msg.textContent = '<?php echo esc_js( __( 'Please fill in all required fields.', 'fleexkit' ) ); ?>';
                    return;
                }

                btn.classList.add('fk-loading');
                msg.style.display = 'none';

                var data = new FormData(form);
                data.append('action', 'fk_form_submit');

                fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', {
                    method: 'POST',
                    body: data,
                    credentials: 'same-origin'
                })
                .then(function(r){ return r.json(); })
                .then(function(res) {
                    btn.classList.remove('fk-loading');
                    msg.style.display = 'block';
                    if (res.success) {
                        msg.className = 'fk-form-message fk-success';
                        msg.textContent = res.data.message || '<?php echo esc_js( $settings['success_message'] ); ?>';
                        form.reset();
                    } else {
                        msg.className = 'fk-form-message fk-error';
                        msg.textContent = res.data.message || '<?php echo esc_js( $settings['error_message'] ); ?>';
                    }
                })
                .catch(function() {
                    btn.classList.remove('fk-loading');
                    msg.style.display = 'block';
                    msg.className = 'fk-form-message fk-error';
                    msg.textContent = '<?php echo esc_js( $settings['error_message'] ); ?>';
                });
            });
        })();
        </script>

        <?php
    }
}

// =============================================
// AJAX HANDLER — EMAIL SUBMISSION
// =============================================
add_action( 'wp_ajax_fk_form_submit',        'fk_handle_form_submit' );
add_action( 'wp_ajax_nopriv_fk_form_submit', 'fk_handle_form_submit' );

function fk_handle_form_submit() {
    $widget_id = sanitize_text_field( $_POST['fk_widget_id'] ?? '' );

    if ( ! wp_verify_nonce( $_POST['fk_nonce'] ?? '', 'fk_form_nonce_' . $widget_id ) ) {
        wp_send_json_error( [ 'message' => __( 'Security check failed.', 'fleexkit' ) ] );
    }

    // ── Retrieve widget email settings from the post's Elementor data ──────────
    $referer   = wp_get_referer();
    $post_id   = 0;
    if ( ! empty( $referer ) ) {
        $post_id = url_to_postid( $referer );
    }
    if ( ! $post_id && ! empty( $_SERVER['HTTP_REFERER'] ) ) {
        $post_id = url_to_postid( esc_url_raw( $_SERVER['HTTP_REFERER'] ) );
    }

    $email_to      = get_option( 'admin_email' ); // fallback
    $email_subject = sprintf( __( 'New Form Submission — %s', 'fleexkit' ), get_bloginfo( 'name' ) );
    $from_name     = get_bloginfo( 'name' );
    $from_email    = get_option( 'admin_email' );

    if ( $post_id ) {
        $elementor_data = get_post_meta( $post_id, '_elementor_data', true );
        if ( ! empty( $elementor_data ) ) {
            if ( is_string( $elementor_data ) ) {
                $elementor_data = json_decode( $elementor_data, true );
            }
            $widget_settings = fk_find_widget_settings( $elementor_data, $widget_id );
            if ( $widget_settings ) {
                if ( ! empty( $widget_settings['email_to'] ) ) {
                    $email_to = sanitize_email( $widget_settings['email_to'] );
                }
                if ( ! empty( $widget_settings['email_subject'] ) ) {
                    $email_subject = sanitize_text_field( $widget_settings['email_subject'] );
                }
                if ( ! empty( $widget_settings['email_from_name'] ) ) {
                    $from_name = sanitize_text_field( $widget_settings['email_from_name'] );
                }
                if ( ! empty( $widget_settings['email_from'] ) ) {
                    $from_email = sanitize_email( $widget_settings['email_from'] );
                }
            }
        }
    }

    // ── Build email body ───────────────────────────────────────────────────────
    $exclude = [ 'fk_widget_id', 'fk_nonce', '_wp_http_referer', 'action' ];
    $body    = '';
    foreach ( $_POST as $key => $value ) {
        if ( in_array( $key, $exclude, true ) ) continue;
        $label = ucwords( str_replace( [ '-', '_' ], ' ', $key ) );
        if ( is_array( $value ) ) {
            $value = implode( ', ', array_map( 'sanitize_text_field', $value ) );
        } else {
            $value = sanitize_textarea_field( $value );
        }
        $body .= $label . ': ' . $value . "\n";
    }

    // ── Send ───────────────────────────────────────────────────────────────────
    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        sprintf( 'From: %s <%s>', $from_name, $from_email ),
    ];

    // Capture the real PHPMailer error if wp_mail fails
    $mail_error = '';
    $mail_error_handler = function( $error ) use ( &$mail_error ) {
        $mail_error = $error->get_error_message();
    };
    add_action( 'wp_mail_failed', $mail_error_handler );

    $sent = wp_mail( $email_to, $email_subject, $body, $headers );

    remove_action( 'wp_mail_failed', $mail_error_handler );

    // ── Always save submission to DB as a backup log ───────────────────────────
    $submissions   = get_option( 'fk_form_submissions', [] );
    $submissions[] = [
        'time'    => current_time( 'mysql' ),
        'to'      => $email_to,
        'subject' => $email_subject,
        'body'    => $body,
        'sent'    => $sent,
        'error'   => $mail_error,
    ];
    // Keep only last 100 submissions
    if ( count( $submissions ) > 100 ) {
        $submissions = array_slice( $submissions, -100 );
    }
    update_option( 'fk_form_submissions', $submissions, false );

    if ( $sent ) {
        wp_send_json_success( [ 'message' => __( 'Your message has been sent successfully!', 'fleexkit' ) ] );
    } else {
        // Return the real error so it is visible in browser console / network tab
        $debug_msg = $mail_error
            ? sprintf( __( 'Mail error: %s', 'fleexkit' ), $mail_error )
            : __( 'wp_mail() returned false. Check your server SMTP settings or install WP Mail SMTP plugin.', 'fleexkit' );

        wp_send_json_error( [ 'message' => __( 'Something went wrong. Please try again.', 'fleexkit' ), 'debug' => $debug_msg ] );
    }
}

/**
 * Recursively search Elementor data tree for a widget by ID and return its settings.
 */
function fk_find_widget_settings( $elements, $widget_id ) {
    if ( ! is_array( $elements ) ) return null;
    foreach ( $elements as $element ) {
        if ( isset( $element['id'] ) && $element['id'] === $widget_id && isset( $element['settings'] ) ) {
            return $element['settings'];
        }
        if ( ! empty( $element['elements'] ) ) {
            $found = fk_find_widget_settings( $element['elements'], $widget_id );
            if ( $found ) return $found;
        }
    }
    return null;
}
