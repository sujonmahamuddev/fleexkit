<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class FleexKit_Animated_Headline_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'fleexkit-animated-headline'; }
    public function get_title()      { return __( 'Animated Headline', 'fleexkit' ); }
    public function get_icon()       { return 'eicon-animated-headline'; }
    public function get_categories() { return [ 'fleexkit' ]; }
    public function get_keywords()   { return [ 'headline', 'heading', 'animated', 'title' ]; }

    protected function register_controls() {

        $this->start_controls_section(
            'section_content',
            [
                'label' => __( 'Headline Text', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'animation_type',
            [
                'label'   => __( 'Animation Style', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'typing',
                'options' => [
                    'typing'     => __( 'Typing', 'fleexkit' ),
                    'flip'       => __( 'Flip', 'fleexkit' ),
                    'fade'       => __( 'Fade', 'fleexkit' ),
                    'slide-down' => __( 'Slide Down', 'fleexkit' ),
                    'slide-up'   => __( 'Slide Up', 'fleexkit' ),
                    'zoom'       => __( 'Zoom In', 'fleexkit' ),
                ],
            ]
        );

        $this->add_control(
            'before_text',
            [
                'label'       => __( 'Before Text', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'This is', 'fleexkit' ),
                'placeholder' => __( 'Enter text before', 'fleexkit' ),
                'dynamic'     => [ 'active' => true ],
            ]
        );

        $this->add_control(
            'animated_text',
            [
                'label'       => __( 'Animated Text (Comma Separated)', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => __( 'Awesome, Incredible, Fantastic', 'fleexkit' ),
                'description' => __( 'Enter the words you want to animate, separated by commas.', 'fleexkit' ),
                'dynamic'     => [ 'active' => true ],
            ]
        );

        $this->add_control(
            'after_text',
            [
                'label'       => __( 'After Text', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'Feature', 'fleexkit' ),
                'placeholder' => __( 'Enter text after', 'fleexkit' ),
                'dynamic'     => [ 'active' => true ],
            ]
        );

        $this->add_control(
            'html_tag',
            [
                'label'   => __( 'HTML Tag', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'h1'   => 'H1',
                    'h2'   => 'H2',
                    'h3'   => 'H3',
                    'h4'   => 'H4',
                    'h5'   => 'H5',
                    'h6'   => 'H6',
                    'div'  => 'div',
                    'span' => 'span',
                    'p'    => 'p',
                ],
                'default' => 'h2',
            ]
        );

        $this->add_responsive_control(
            'alignment',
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
                    '{{WRAPPER}} .fk-animated-headline' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Tab: Normal Text
        $this->start_controls_section(
            'section_style_normal_text',
            [
                'label' => __( 'Normal Text', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'normal_text_color',
            [
                'label'     => __( 'Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fk-ah-before, {{WRAPPER}} .fk-ah-after' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'normal_typography',
                'selector' => '{{WRAPPER}} .fk-ah-before, {{WRAPPER}} .fk-ah-after',
            ]
        );
        $this->end_controls_section();

        // Style Tab: Animated Text
        $this->start_controls_section(
            'section_style_animated_text',
            [
                'label' => __( 'Animated Text', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'animated_text_color',
            [
                'label'     => __( 'Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fk-ah-dynamic-wrapper' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'animated_typography',
                'selector' => '{{WRAPPER}} .fk-ah-dynamic-wrapper',
            ]
        );
        
        $this->add_control(
            'animated_bg_color',
            [
                'label'     => __( 'Background Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fk-ah-dynamic-wrapper' => 'background-color: {{VALUE}}; padding: 0 5px;',
                ],
            ]
        );
        
        $this->add_control(
            'cursor_color',
            [
                'label'     => __( 'Cursor Color (Typing)', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => [
                    'animation_type' => 'typing',
                ],
                'selectors' => [
                    '{{WRAPPER}} .fk-ah-cursor' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $tag           = \Elementor\Utils::validate_html_tag( $settings['html_tag'] );
        $before_text   = $settings['before_text'];
        $after_text    = $settings['after_text'];
        $animated_text = $settings['animated_text'];
        $anim_type     = $settings['animation_type'];
        
        // Parse words
        $words = array_map( 'trim', explode( ',', $animated_text ) );
        if ( empty( $words ) ) {
            $words = [ '' ];
        }
        
        $words_json = wp_json_encode( $words );
        $widget_id  = $this->get_id();
        
        ?>
        <<?php echo esc_attr( $tag ); ?> class="fk-animated-headline fk-ah-<?php echo esc_attr( $anim_type ); ?>">
            <?php if ( ! empty( $before_text ) ) : ?>
                <span class="fk-ah-before"><?php echo esc_html( $before_text ); ?>&nbsp;</span>
            <?php endif; ?>
            
            <span class="fk-ah-dynamic-wrapper" id="fk-ah-<?php echo esc_attr( $widget_id ); ?>" data-words='<?php echo esc_attr( $words_json ); ?>' data-type="<?php echo esc_attr( $anim_type ); ?>">
                <span class="fk-ah-dynamic-text fk-ah-anim-wrapper"><?php echo esc_html( $words[0] ); ?></span>
                <?php if ( $anim_type === 'typing' ) : ?>
                    <span class="fk-ah-cursor">|</span>
                <?php endif; ?>
            </span>
            
            <?php if ( ! empty( $after_text ) ) : ?>
                <span class="fk-ah-after">&nbsp;<?php echo esc_html( $after_text ); ?></span>
            <?php endif; ?>
        </<?php echo esc_attr( $tag ); ?>>

        <style>
            .fk-animated-headline {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
            }
            .fk-ah-center { justify-content: center; }
            .fk-ah-right { justify-content: flex-end; }
            .fk-ah-dynamic-wrapper {
                position: relative;
                display: inline-flex;
                align-items: center;
                white-space: nowrap;
                overflow: hidden;
            }
            .fk-ah-anim-wrapper {
                display: inline-block;
                transform-origin: center;
            }
            .fk-ah-cursor {
                animation: fk-blink 1s infinite;
                font-weight: 300;
                margin-left: 2px;
            }
            @keyframes fk-blink {
                0%, 100% { opacity: 1; }
                50% { opacity: 0; }
            }
            
            /* Flip Animation */
            .fk-ah-flip .fk-ah-dynamic-wrapper { perspective: 400px; overflow: visible; }
            .fk-anim-flip-in { animation: fk-flip-in 0.5s forwards; }
            .fk-anim-flip-out { animation: fk-flip-out 0.5s forwards; }
            @keyframes fk-flip-in { 0% { transform: rotateX(-90deg); opacity: 0; } 100% { transform: rotateX(0deg); opacity: 1; } }
            @keyframes fk-flip-out { 0% { transform: rotateX(0deg); opacity: 1; } 100% { transform: rotateX(90deg); opacity: 0; } }
            
            /* Fade Animation */
            .fk-anim-fade-in { animation: fk-fade-in 0.5s forwards; }
            .fk-anim-fade-out { animation: fk-fade-out 0.5s forwards; }
            @keyframes fk-fade-in { 0% { opacity: 0; } 100% { opacity: 1; } }
            @keyframes fk-fade-out { 0% { opacity: 1; } 100% { opacity: 0; } }
            
            /* Slide Down Animation */
            .fk-anim-slide-down-in { animation: fk-slide-down-in 0.5s forwards; }
            .fk-anim-slide-down-out { animation: fk-slide-down-out 0.5s forwards; }
            @keyframes fk-slide-down-in { 0% { transform: translateY(-100%); opacity: 0; } 100% { transform: translateY(0); opacity: 1; } }
            @keyframes fk-slide-down-out { 0% { transform: translateY(0); opacity: 1; } 100% { transform: translateY(100%); opacity: 0; } }

            /* Slide Up Animation */
            .fk-anim-slide-up-in { animation: fk-slide-up-in 0.5s forwards; }
            .fk-anim-slide-up-out { animation: fk-slide-up-out 0.5s forwards; }
            @keyframes fk-slide-up-in { 0% { transform: translateY(100%); opacity: 0; } 100% { transform: translateY(0); opacity: 1; } }
            @keyframes fk-slide-up-out { 0% { transform: translateY(0); opacity: 1; } 100% { transform: translateY(-100%); opacity: 0; } }

            /* Zoom Animation */
            .fk-anim-zoom-in { animation: fk-zoom-in 0.5s forwards; }
            .fk-anim-zoom-out { animation: fk-zoom-out 0.5s forwards; }
            @keyframes fk-zoom-in { 0% { transform: scale(0.5); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }
            @keyframes fk-zoom-out { 0% { transform: scale(1); opacity: 1; } 100% { transform: scale(1.5); opacity: 0; } }
        </style>

        <script>
        (function() {
            var wrapper = document.getElementById('fk-ah-<?php echo esc_attr( $widget_id ); ?>');
            if (!wrapper) return;
            
            // Cleanup existing intervals if any (Handles Elementor editor re-render)
            if (window['fkAhInterval_<?php echo esc_attr( $widget_id ); ?>']) {
                clearInterval(window['fkAhInterval_<?php echo esc_attr( $widget_id ); ?>']);
            }
            if (window['fkAhTimeout_<?php echo esc_attr( $widget_id ); ?>']) {
                clearTimeout(window['fkAhTimeout_<?php echo esc_attr( $widget_id ); ?>']);
            }
            
            const type = wrapper.getAttribute('data-type');
            const words = JSON.parse(wrapper.getAttribute('data-words') || '[]');
            
            if (words.length === 0) return;
            
            const textEl = wrapper.querySelector('.fk-ah-dynamic-text');
            
            if (type === 'typing') {
                let wordIdx = 0;
                let charIdx = 0;
                let isDeleting = false;
                
                function typeWriter() {
                    if (!document.getElementById('fk-ah-<?php echo esc_attr( $widget_id ); ?>')) return; // Exit if DOM changed
                    
                    const currentWord = words[wordIdx] || '';
                    if (isDeleting) {
                        textEl.textContent = currentWord.substring(0, charIdx - 1);
                        charIdx--;
                    } else {
                        textEl.textContent = currentWord.substring(0, charIdx + 1);
                        charIdx++;
                    }
                    
                    let speed = isDeleting ? 50 : 100;
                    
                    if (!isDeleting && charIdx === currentWord.length) {
                        speed = 2000; // Pause at end
                        isDeleting = true;
                    } else if (isDeleting && charIdx === 0) {
                        isDeleting = false;
                        wordIdx = (wordIdx + 1) % words.length;
                        speed = 500; // Pause before new word
                    }
                    
                    window['fkAhTimeout_<?php echo esc_attr( $widget_id ); ?>'] = setTimeout(typeWriter, speed);
                }
                
                window['fkAhTimeout_<?php echo esc_attr( $widget_id ); ?>'] = setTimeout(typeWriter, 1000);
            } else if (words.length > 1) {
                let wordIdx = 0;
                window['fkAhInterval_<?php echo esc_attr( $widget_id ); ?>'] = setInterval(() => {
                    if (!document.getElementById('fk-ah-<?php echo esc_attr( $widget_id ); ?>')) {
                        clearInterval(window['fkAhInterval_<?php echo esc_attr( $widget_id ); ?>']);
                        return;
                    }
                    
                    // Out Animation
                    textEl.classList.remove('fk-anim-' + type + '-in');
                    textEl.classList.add('fk-anim-' + type + '-out');
                    
                    window['fkAhTimeout_<?php echo esc_attr( $widget_id ); ?>'] = setTimeout(() => {
                        wordIdx = (wordIdx + 1) % words.length;
                        textEl.textContent = words[wordIdx];
                        
                        // In Animation
                        textEl.classList.remove('fk-anim-' + type + '-out');
                        textEl.classList.add('fk-anim-' + type + '-in');
                    }, 500); // Wait for out animation to finish (0.5s limit in CSS)
                }, 3000); // Swap word every 3 seconds
            }
        })();
        </script>
        <?php
    }
}
