<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * FleexKit Modules Manager
 *
 * Handles the list of available Elementor extensions/modules and their active states.
 */
class FleexKit_Modules_Manager {

    /**
     * Get all available modules provided by FleexKit.
     *
     * @return array
     */
    public static function get_available_modules() {
        return [
            'parallax-effects' => [
                'name'  => __( 'Parallax Effects', 'fleexkit' ),
                'class' => 'FleexKit_Module_Parallax',
                'file'  => FLEEXKIT_DIR . 'modules/parallax-effects/module.php',
            ],
            'cross-domain-copy' => [
                'name'  => __( 'Cross-Domain Copy Paste', 'fleexkit' ),
                'class' => 'FleexKit_Module_Cross_Domain',
                'file'  => FLEEXKIT_DIR . 'modules/cross-domain-copy-paste/module.php',
            ],
            'image-masking' => [
                'name'  => __( 'Image Masking', 'fleexkit' ),
                'class' => 'FleexKit_Module_Masking',
                'file'  => FLEEXKIT_DIR . 'modules/image-masking/module.php',
            ],
            'mouse-cursor' => [
                'name'  => __( 'Mouse Cursor', 'fleexkit' ),
                'class' => 'FleexKit_Module_Cursor',
                'file'  => FLEEXKIT_DIR . 'modules/mouse-cursor/module.php',
            ],
            'motion-effects' => [
                'name'  => __( 'Motion Effects', 'fleexkit' ),
                'class' => 'FleexKit_Module_Motion_Effects',
                'file'  => FLEEXKIT_DIR . 'modules/motion-effects/module.php',
            ],
        ];
    }

    /**
     * Get current active modules from DB.
     * Defaults to all modules active on first install, or whatever is specified.
     *
     * @return array
     */
    public static function get_active_modules() {
        $active = get_option( 'fleexkit_active_modules' );

        // If it's completely empty (never saved before), we could default to empty 
        // to match User's image where many were "OFF" by default, or default to all.
        // Let's default to empty for performance, unless they explicitly enable.
        if ( false === $active ) {
            $active = [];
            update_option( 'fleexkit_active_modules', $active );
        }

        return (array) $active;
    }

    /**
     * Initialize active modules
     */
    public static function init_modules() {
        $available = self::get_available_modules();
        $active    = self::get_active_modules();

        foreach ( $active as $slug ) {
            if ( isset( $available[ $slug ] ) && ! empty( $available[ $slug ]['file'] ) ) {
                if ( file_exists( $available[ $slug ]['file'] ) ) {
                    require_once $available[ $slug ]['file'];
                    $class = '\\' . $available[ $slug ]['class'];
                    if ( class_exists( $class ) ) {
                        // Modules are instantiated globally once per request to attach their Elementor hooks
                        new $class();
                    }
                }
            }
        }
    }
}
