<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * FleexKit Share Icon Widget
 * 
 * Displays social share buttons for the current post/page.
 */
class FleexKit_Share_Icon_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'fleexkit-share-icon'; }
    public function get_title()      { return __( 'FleexKit Share Icon', 'fleexkit' ); }
    public function get_icon()       { return 'eicon-share'; }
    public function get_categories() { return [ 'fleexkit' ]; }

    protected function register_controls() {

        // --- Content Tab ---
        $this->start_controls_section(
            'section_share_buttons',
            [
                'label' => __( 'Share Buttons', 'fleexkit' ),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'network',
            [
                'label'   => __( 'Network', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'facebook',
                'options' => [
                    'facebook'  => __( 'Facebook', 'fleexkit' ),
                    'twitter'   => __( 'Twitter / X', 'fleexkit' ),
                    'linkedin'  => __( 'LinkedIn', 'fleexkit' ),
                    'pinterest' => __( 'Pinterest', 'fleexkit' ),
                    'whatsapp'  => __( 'WhatsApp', 'fleexkit' ),
                    'email'     => __( 'Email', 'fleexkit' ),
                ],
            ]
        );

        $repeater->add_control(
            'custom_label',
            [
                'label'       => __( 'Custom Label', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'placeholder' => __( 'Share', 'fleexkit' ),
            ]
        );

        $this->add_control(
            'share_list',
            [
                'label'       => __( 'Share Buttons', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [ 'network' => 'facebook' ],
                    [ 'network' => 'twitter' ],
                    [ 'network' => 'linkedin' ],
                ],
                'title_field' => '{{{ network.charAt(0).toUpperCase() + network.slice(1) }}}',
            ]
        );
        
        $this->add_control(
            'view',
            [
                'label'   => __( 'View', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'icon-text',
                'options' => [
                    'icon-text' => __( 'Icon & Text', 'fleexkit' ),
                    'icon'      => __( 'Icon', 'fleexkit' ),
                    'text'      => __( 'Text', 'fleexkit' ),
                ],
                'separator' => 'before',
            ]
        );
        
        $this->add_control(
            'shape',
            [
                'label'   => __( 'Shape', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'rounded',
                'options' => [
                    'square'  => __( 'Square', 'fleexkit' ),
                    'rounded' => __( 'Rounded', 'fleexkit' ),
                    'circle'  => __( 'Circle', 'fleexkit' ),
                ],
                'prefix_class' => 'fk-share-shape-',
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
                'prefix_class' => 'elementor%s-align-',
            ]
        );

        $this->end_controls_section();

        // --- Style Tab ---
        $this->start_controls_section(
            'section_style_buttons',
            [
                'label' => __( 'Buttons', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        
        $this->add_control(
            'color_type',
            [
                'label'   => __( 'Color', 'fleexkit' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'official',
                'options' => [
                    'official' => __( 'Official Color', 'fleexkit' ),
                    'custom'   => __( 'Custom Color', 'fleexkit' ),
                ],
            ]
        );

        $this->start_controls_tabs( 'tabs_button_style', [ 'condition' => [ 'color_type' => 'custom' ] ] );

        $this->start_controls_tab( 'tab_button_normal', [ 'label' => __( 'Normal', 'fleexkit' ) ] );

        $this->add_control(
            'primary_color',
            [
                'label'     => __( 'Primary Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fk-share-btn' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'secondary_color',
            [
                'label'     => __( 'Secondary Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fk-share-btn' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab( 'tab_button_hover', [ 'label' => __( 'Hover', 'fleexkit' ) ] );

        $this->add_control(
            'primary_color_hover',
            [
                'label'     => __( 'Primary Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fk-share-btn:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'secondary_color_hover',
            [
                'label'     => __( 'Secondary Color', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .fk-share-btn:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'      => 'typography',
                'selector'  => '{{WRAPPER}} .fk-share-text',
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'button_size',
            [
                'label'      => __( 'Button Size', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'range'      => [ 'px' => [ 'min' => 0.5, 'max' => 3, 'step' => 0.1 ] ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-share-btn' => 'font-size: calc({{SIZE}} * 16px); padding: calc(0.5em * {{SIZE}}) calc(1em * {{SIZE}});',
                ],
            ]
        );
        
        $this->add_responsive_control(
            'icon_size',
            [
                'label'      => __( 'Icon Size', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'range'      => [ 'px' => [ 'min' => 10, 'max' => 100 ] ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-share-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .fk-share-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'gap',
            [
                'label'      => __( 'Columns Gap', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'selectors'  => [
                    '{{WRAPPER}} .fleexkit-share-buttons' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        
        $this->add_control(
            'button_border_radius',
            [
                'label'      => __( 'Border Radius', 'fleexkit' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .fk-share-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( empty( $settings['share_list'] ) ) {
            return;
        }

        $post_url   = urlencode( get_permalink() );
        $post_title = urlencode( get_the_title() );
        $post_desc  = urlencode( get_the_excerpt() );

        $networks = [
            'facebook' => [
                'url'  => 'https://www.facebook.com/sharer.php?u=' . $post_url,
                'icon' => 'fab fa-facebook-f',
                'text' => 'Facebook',
                'color'=> '#1877F2',
            ],
            'twitter' => [
                'url'  => 'https://twitter.com/intent/tweet?url=' . $post_url . '&text=' . $post_title,
                'icon' => 'fab fa-twitter',
                'text' => 'Twitter',
                'color'=> '#1DA1F2',
            ],
            'linkedin' => [
                'url'  => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $post_url,
                'icon' => 'fab fa-linkedin-in',
                'text' => 'LinkedIn',
                'color'=> '#0A66C2',
            ],
            'pinterest' => [
                'url'  => 'https://pinterest.com/pin/create/button/?url=' . $post_url . '&description=' . $post_title,
                'icon' => 'fab fa-pinterest-p',
                'text' => 'Pinterest',
                'color'=> '#E60023',
            ],
            'whatsapp' => [
                'url'  => 'https://wa.me/?text=' . $post_title . ' ' . $post_url,
                'icon' => 'fab fa-whatsapp',
                'text' => 'WhatsApp',
                'color'=> '#25D366',
            ],
            'email' => [
                'url'  => 'mailto:?subject=' . $post_title . '&body=' . $post_desc . ' ' . $post_url,
                'icon' => 'fas fa-envelope',
                'text' => 'Email',
                'color'=> '#333333',
            ],
        ];
        
        $show_icon = in_array( $settings['view'], [ 'icon-text', 'icon' ] );
        $show_text = in_array( $settings['view'], [ 'icon-text', 'text' ] );
        
        $wrapper_classes = [ 'fleexkit-share-buttons' ];
        if ( $settings['color_type'] === 'official' ) {
            $wrapper_classes[] = 'fk-share-colors-official';
        } else {
            $wrapper_classes[] = 'fk-share-colors-custom';
        }

        ?>
        <div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
            <?php foreach ( $settings['share_list'] as $item ) :
                if ( ! isset( $networks[ $item['network'] ] ) ) continue;
                
                $net_data = $networks[ $item['network'] ];
                $label = ! empty( $item['custom_label'] ) ? $item['custom_label'] : $net_data['text'];
                
                $style = '';
                if ( $settings['color_type'] === 'official' ) {
                    $style = 'background-color: ' . esc_attr( $net_data['color'] ) . ';';
                }
            ?>
                <a href="<?php echo esc_url( $net_data['url'] ); ?>" 
                   class="fk-share-btn fk-share-btn-<?php echo esc_attr( $item['network'] ); ?>" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   style="<?php echo esc_attr( $style ); ?>"
                   aria-label="<?php echo esc_attr( sprintf( __( 'Share on %s', 'fleexkit' ), $net_data['text'] ) ); ?>"
                >
                    <?php if ( $show_icon ) : ?>
                        <span class="fk-share-icon">
                            <i class="<?php echo esc_attr( $net_data['icon'] ); ?>"></i>
                        </span>
                    <?php endif; ?>
                    
                    <?php if ( $show_text ) : ?>
                        <span class="fk-share-text"><?php echo esc_html( $label ); ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>

        <style>
            .fleexkit-share-buttons {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
            }
            .elementor-align-center .fleexkit-share-buttons { justify-content: center; }
            .elementor-align-right .fleexkit-share-buttons { justify-content: flex-end; }
            .elementor-align-justify .fleexkit-share-buttons .fk-share-btn { flex-grow: 1; justify-content: center; }
            
            .fk-share-btn {
                display: inline-flex;
                align-items: center;
                text-decoration: none;
                color: #fff;
                padding: 10px 20px;
                transition: all 0.3s ease;
                border: none;
                cursor: pointer;
            }
            
            .fk-share-colors-official .fk-share-btn:hover {
                filter: brightness(0.9);
                color: #fff;
            }
            
            .fk-share-icon {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            
            .fk-share-icon + .fk-share-text {
                margin-left: 8px;
            }
            
            /* Shapes */
            .fk-share-shape-square .fk-share-btn { border-radius: 0; }
            .fk-share-shape-rounded .fk-share-btn { border-radius: 5px; }
            .fk-share-shape-circle .fk-share-btn { border-radius: 50px; }
        </style>
        
        <script>
            jQuery(document).ready(function($){
                $('.fk-share-btn').on('click', function(e){
                    var href = $(this).attr('href');
                    if(href.indexOf('mailto:') !== 0) {
                        e.preventDefault();
                        window.open(href, 'fleexkit_share', 'width=600,height=500,left=100,top=100');
                    }
                });
            });
        </script>
        <?php
    }
}
