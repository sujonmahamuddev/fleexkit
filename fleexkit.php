<?php
/**
 * Plugin Name: FleexKit
 * Description: FleexKit is a helper plugin for Elementor Page Builder, featuring Theme and Popup builders.
 * Author:      fleexstudio
 * Version:     1.0.1
 * Text Domain: fleexkit
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'FLEEXKIT_DIR', plugin_dir_path( __FILE__ ) );
define( 'FLEEXKIT_URL', plugin_dir_url( __FILE__ ) );
define( 'FLEEXKIT_VER', '1.0.4' );

// ─── Include Admin Files ──────────────────────────────────────────────────────
require_once FLEEXKIT_DIR . 'admin/builder-page.php';
require_once FLEEXKIT_DIR . 'admin/widgets-page.php';
require_once FLEEXKIT_DIR . 'admin/modules-page.php';
require_once FLEEXKIT_DIR . 'admin/ajax-handlers.php';

// ─── Include Core Classes ─────────────────────────────────────────────────────
require_once FLEEXKIT_DIR . 'includes/class-conditions.php';
require_once FLEEXKIT_DIR . 'includes/class-widgets-manager.php';
require_once FLEEXKIT_DIR . 'includes/class-modules-manager.php';

// ─── Activation Hook: flush rewrite rules once ────────────────────────────────
function fleexkit_activate() {
    fleexkit_register_cpt();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'fleexkit_activate' );

// ─── Deactivation Hook ────────────────────────────────────────────────────────
function fleexkit_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'fleexkit_deactivate' );

// ─── Register Custom Post Types ───────────────────────────────────────────────
function fleexkit_register_cpt() {

    // Theme Builder CPT
    register_post_type( 'fleexkit_theme', [
        'labels'              => [
            'name'          => __( 'Theme Templates', 'fleexkit' ),
            'singular_name' => __( 'Theme Template',  'fleexkit' ),
        ],
        'public'              => true,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
        'map_meta_cap'        => true,
        'supports'            => [ 'title', 'editor', 'thumbnail', 'author', 'excerpt' ],
        'rewrite'             => false,
        'query_var'           => false,
        'has_archive'         => false,
    ] );

    // Popup Builder CPT
    register_post_type( 'fleexkit_popup', [
        'labels'              => [
            'name'          => __( 'Popups',  'fleexkit' ),
            'singular_name' => __( 'Popup',   'fleexkit' ),
        ],
        'public'              => true,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
        'map_meta_cap'        => true,
        'supports'            => [ 'title', 'editor', 'thumbnail', 'author', 'excerpt' ],
        'rewrite'             => false,
        'query_var'           => false,
        'has_archive'         => false,
    ] );
}
add_action( 'init', 'fleexkit_register_cpt', 0 );

// ─── One-time rewrite flush after update ─────────────────────────────────────
// Runs once when plugin version changes (handles manual plugin updates)
function fleexkit_maybe_flush_rewrites() {
    if ( get_option( 'fleexkit_flushed_ver' ) !== FLEEXKIT_VER ) {
        flush_rewrite_rules();
        update_option( 'fleexkit_flushed_ver', FLEEXKIT_VER );
    }
}
add_action( 'init', 'fleexkit_maybe_flush_rewrites', 99 );

// ─── Elementor Integration ───────────────────────────────────────────────────
add_action( 'elementor/loaded', 'fleexkit_elementor_init' );

function fleexkit_elementor_init() {

    // 1. Register Document Types — fixes 404 preview error in editor
    add_action( 'elementor/documents/register', function( $documents_manager ) {
        require_once FLEEXKIT_DIR . 'includes/documents/class-theme-document.php';
        require_once FLEEXKIT_DIR . 'includes/documents/class-popup-document.php';

        $documents_manager->register_document_type( 'fleexkit-theme', FleexKit_Theme_Document::class );
        $documents_manager->register_document_type( 'fleexkit-popup', FleexKit_Popup_Document::class );
    } );

    // 2. Register Theme Locations (enables elementor_theme_do_location() on themes that support it)
    add_action( 'elementor/theme/register_locations', function( $theme_manager ) {
        $theme_manager->register_location( 'header' );
        $theme_manager->register_location( 'footer' );
        $theme_manager->register_location( 'single' );
        $theme_manager->register_location( 'archive' );
    } );
}

// ─── Direct Integration Hooks ────────────────────────────────────────────────
add_action( 'elementor/elements/categories_registered', function( $elements_manager ) {
    $elements_manager->add_category(
        'fleexkit',
        [
            'title' => __( 'FleexKit Widgets', 'fleexkit' ),
            'icon'  => 'eicon-font',
        ]
    );
} );

add_action( 'elementor/widgets/register', [ 'FleexKit_Widgets_Manager', 'register_widgets' ] );

// ─── Modules Init ────────────────────────────────────────────────────────────
add_action( 'elementor/init', [ 'FleexKit_Modules_Manager', 'init_modules' ] );

// ─── Shortcode for Saved Templates ───────────────────────────────────────────
add_shortcode( 'fleexkit_template', function( $atts ) {
    if ( empty( $atts['id'] ) || ! class_exists( '\Elementor\Plugin' ) ) return '';
    $post_id = (int) $atts['id'];
    $post = get_post( $post_id );
    if ( ! $post || ! in_array( $post->post_type, [ 'fleexkit_theme', 'fleexkit_popup' ], true ) ) return '';

    // If Elementor adds CSS, ensure it's registered
    if ( class_exists( '\Elementor\Core\Files\CSS\Post' ) ) {
        $css_file = \Elementor\Core\Files\CSS\Post::create( $post_id );
        $css_file->enqueue();
    }
    
    return \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $post_id, true );
} );

// ─── Direct Boot ─────────────────────────────────────────────────────────────
// We boot the conditions engine as soon as the class is loaded to ensure
// wp and template_redirect hooks are registered in time.
FleexKit_Conditions::init();

// ─── Late Fixes ──────────────────────────────────────────────────────────────
// Elementor often overwrites _elementor_template_type to 'wp-post'
// on every post save. We re-enforce ours at priority 100.
add_action( 'save_post', 'fleexkit_enforce_template_type', 100, 1 );

/**
 * Runs after Elementor's own save_post hook to restore the correct document type.
 * Without this, every time the template is edited Elementor resets it to 'wp-post'.
 */
function fleexkit_enforce_template_type( $post_id ) {
    $post_type = get_post_type( $post_id );
    if ( ! in_array( $post_type, [ 'fleexkit_theme', 'fleexkit_popup' ], true ) ) return;

    $correct = ( $post_type === 'fleexkit_popup' ) ? 'fleexkit-popup' : 'fleexkit-theme';
    $current = get_post_meta( $post_id, '_elementor_template_type', true );

    if ( $current !== $correct ) {
        update_post_meta( $post_id, '_elementor_template_type', $correct );
    }
    // Also ensure canvas template and edit mode are always correct
    update_post_meta( $post_id, '_elementor_edit_mode',  'builder' );
    update_post_meta( $post_id, '_wp_page_template',     'elementor_canvas' );
}

// ─── Auto-enable Elementor editor support for our CPTs ───────────────────────
function fleexkit_add_cpt_support() {
    $cpt_support = get_option( 'elementor_cpt_support', [ 'page', 'post' ] );
    $updated     = false;

    foreach ( [ 'fleexkit_theme', 'fleexkit_popup' ] as $cpt ) {
        if ( ! in_array( $cpt, $cpt_support, true ) ) {
            $cpt_support[] = $cpt;
            $updated       = true;
        }
    }

    if ( $updated ) {
        update_option( 'elementor_cpt_support', $cpt_support );
    }
}
add_action( 'admin_init', 'fleexkit_add_cpt_support' );

// ─── Admin Menu ───────────────────────────────────────────────────────────────
function fleexkit_admin_menu() {

    add_menu_page(
        __( 'FleexKit', 'fleexkit' ),
        __( 'FleexKit', 'fleexkit' ),
        'manage_options',
        'fleexkit',
        'fleexkit_dashboard_page',
        'dashicons-block-default',
        58
    );

    add_submenu_page(
        'fleexkit',
        __( 'Theme Builder', 'fleexkit' ),
        __( 'Theme Builder', 'fleexkit' ),
        'manage_options',
        'fleexkit-theme-builder',
        'fleexkit_theme_builder_page'
    );

    add_submenu_page(
        'fleexkit',
        __( 'Popup Builder', 'fleexkit' ),
        __( 'Popup Builder', 'fleexkit' ),
        'manage_options',
        'fleexkit-popup-builder',
        'fleexkit_popup_builder_page'
    );

    add_submenu_page(
        'fleexkit',
        __( 'Widgets', 'fleexkit' ),
        __( 'Widgets', 'fleexkit' ),
        'manage_options',
        'fleexkit-widgets',
        'fleexkit_widgets_page'
    );

    add_submenu_page(
        'fleexkit',
        __( 'Modules', 'fleexkit' ),
        __( 'Modules', 'fleexkit' ),
        'manage_options',
        'fleexkit-modules',
        'fleexkit_modules_page'
    );
}
add_action( 'admin_menu', 'fleexkit_admin_menu' );

// ─── Dashboard Page ───────────────────────────────────────────────────────────
function fleexkit_dashboard_page() {
    ?>
    <div class="fleexkit-admin-wrap fleexkit-has-sidebar">
        <?php fleexkit_render_admin_sidebar( 'dashboard' ); ?>

        <div class="fleexkit-admin-main">
            <div style="padding: 20px 0;">
                <h1 style="font-size:32px;font-weight:800;color:#1a1a2e;margin-bottom:8px;">
                    Welcome to FleexKit 👋
                </h1>
                <p style="color:#555;font-size:16px;max-width:640px;line-height:1.6;">
                    Building custom layouts shouldn't be hard. Use FleexKit to take full control
                    of your Elementor headers, footers, popups, and widgets.
                </p>

                <div class="fk-dashboard-grid" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));gap:24px;margin-top:40px;">
                    <div class="fk-card fk-welcome-card">
                        <h3>Theme Builder</h3>
                        <p>Create global headers, footers, and single post templates.</p>
                        <a href="<?php echo admin_url('admin.php?page=fleexkit-theme-builder'); ?>">Go to Theme Builder →</a>
                    </div>
                    <div class="fk-card fk-welcome-card" style="border-left-color:#e83b3b;">
                        <h3>Popup Builder</h3>
                        <p>Design stunning popups with advanced display conditions.</p>
                        <a href="<?php echo admin_url('admin.php?page=fleexkit-popup-builder'); ?>" style="color:#e83b3b;">Go to Popups →</a>
                    </div>
                    <div class="fk-card fk-welcome-card" style="border-left-color:#fbbf24;">
                        <h3>Widgets</h3>
                        <p>Enable only the widgets you need for optimal performance.</p>
                        <a href="<?php echo admin_url('admin.php?page=fleexkit-widgets'); ?>" style="color:#d97706;">Go to Widgets →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}

// ─── Enqueue Admin Assets ─────────────────────────────────────────────────────
function fleexkit_enqueue_admin_assets( $hook ) {
    $fleexkit_pages = [
        'toplevel_page_fleexkit',
        'fleexkit_page_fleexkit-theme-builder',
        'fleexkit_page_fleexkit-popup-builder',
        'fleexkit_page_fleexkit-widgets',
        'fleexkit_page_fleexkit-modules',
    ];

    if ( ! in_array( $hook, $fleexkit_pages, true ) ) {
        return;
    }

    wp_enqueue_style( 'select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css', [], '4.1.0' );
    wp_enqueue_script( 'select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', [ 'jquery' ], '4.1.0', true );

    wp_enqueue_style( 'fleexkit-admin', FLEEXKIT_URL . 'assets/css/admin.css', [], FLEEXKIT_VER );
    wp_enqueue_script( 'fleexkit-admin', FLEEXKIT_URL . 'assets/js/admin.js', [ 'jquery', 'select2' ], FLEEXKIT_VER, true );

    wp_localize_script( 'fleexkit-admin', 'fleexkitAdmin', [
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'fleexkit_admin_nonce' ),
    ] );
}
add_action( 'admin_enqueue_scripts', 'fleexkit_enqueue_admin_assets' );

// ─── Enqueue Frontend Assets ──────────────────────────────────────────────────
function fleexkit_enqueue_frontend_assets() {
    wp_register_style( 'fleexkit-nav', FLEEXKIT_URL . 'assets/css/nav-menu.css', [], FLEEXKIT_VER );
    wp_register_script( 'fleexkit-nav', FLEEXKIT_URL . 'assets/js/nav-menu.js', [], FLEEXKIT_VER, true );
}
add_action( 'wp_enqueue_scripts', 'fleexkit_enqueue_frontend_assets' );
