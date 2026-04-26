<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * FleexKit Theme Document
 *
 * Registers 'fleexkit_theme' CPT as a proper Elementor document that:
 *  - always opens in Elementor Canvas mode (no theme header/footer while editing)
 *  - supports all standard Elementor controls
 */
class FleexKit_Theme_Document extends \Elementor\Core\Base\Document {

    public static function get_properties() {
        $properties = parent::get_properties();

        $properties['cpt']                       = [ 'fleexkit_theme' ];
        $properties['support_kit']               = true;
        $properties['support_page_layout']       = true;
        $properties['support_wp_page_templates'] = false;

        return $properties;
    }

    public function get_name() {
        return 'fleexkit-theme';
    }

    public static function get_title() {
        return __( 'FleexKit Theme Template', 'fleexkit' );
    }

    /**
     * Force Elementor Canvas as the page template so the editor
     * preview loads without any theme header/footer chrome.
     */
    protected function get_have_a_template() {
        return false;
    }

    public function get_css_wrapper_selector() {
        return '.elementor-' . $this->get_main_id();
    }

    /**
     * Override the page template to always use Elementor Canvas.
     * This ensures the preview iframe loads cleanly.
     */
    protected function register_controls() {
        parent::register_controls();

        // Force page template to canvas
        $this->update_control( 'template', [
            'default' => 'elementor_canvas',
        ] );
    }
}
