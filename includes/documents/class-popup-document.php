<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * FleexKit Popup Document
 *
 * Registers 'fleexkit_popup' CPT as a proper Elementor document.
 */
class FleexKit_Popup_Document extends \Elementor\Core\Base\Document {

    public static function get_properties() {
        $properties = parent::get_properties();

        $properties['cpt']                       = [ 'fleexkit_popup' ];
        $properties['support_kit']               = true;
        $properties['support_page_layout']       = true;
        $properties['support_wp_page_templates'] = false;

        return $properties;
    }

    public function get_name() {
        return 'fleexkit-popup';
    }

    public static function get_title() {
        return __( 'FleexKit Popup', 'fleexkit' );
    }

    protected function register_controls() {
        parent::register_controls();
        $this->remove_control( 'post_title' );
    }
}
