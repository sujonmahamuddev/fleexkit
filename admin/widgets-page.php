<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Render the Widgets Management page.
 */
function fleexkit_widgets_page() {
    $available = FleexKit_Widgets_Manager::get_available_widgets();
    $active    = FleexKit_Widgets_Manager::get_active_widgets();
    $all_active = ! empty( $available ) && ( count( $available ) === count( $active ) );
    ?>
    <div class="fleexkit-admin-wrap fleexkit-has-sidebar">

        <?php fleexkit_render_admin_sidebar( 'widgets' ); ?>

        <div class="fleexkit-admin-main">
            <div class="fleexkit-main-header">
                <div>
                    <h1>Widgets</h1>
                    <p>Enable or disable widgets to optimize your site performance.</p>
                </div>
                <div class="fleexkit-header-actions">
                    <div class="fk-bulk-actions">
                        <span>Disable All</span>
                        <label class="fk-switch fk-bulk-toggle">
                            <input type="checkbox" id="fk-widgets-bulk-toggle" <?php checked( $all_active ); ?>>
                            <span class="fk-slider fk-round"></span>
                        </label>
                        <span>Enable All</span>
                    </div>
                    <button class="fleexkit-btn-create" id="fk-save-widgets">
                        Save Changes
                    </button>
                </div>
            </div>

            <div id="fk-widgets-notice" class="fk-notice"></div>

            <div class="fleexkit-widget-grid">
                <?php foreach ( $available as $slug => $data ) :
                    $is_active = in_array( $slug, $active, true );
                ?>
                    <div class="fk-widget-card">
                        <div class="fk-widget-info">
                            <h3><?php echo esc_html( $data['name'] ); ?></h3>
                            <span class="fk-widget-status <?php echo $is_active ? 'on' : 'off'; ?>">
                                <?php echo $is_active ? 'Active' : 'Inactive'; ?>
                            </span>
                        </div>
                        <div class="fk-widget-toggle">
                            <label class="fk-switch">
                                <input type="checkbox"
                                       class="fk-widget-checkbox"
                                       data-slug="<?php echo esc_attr( $slug ); ?>"
                                       <?php checked( $is_active ); ?>>
                                <span class="fk-slider fk-round"></span>
                            </label>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render the global admin sidebar.
 */
function fleexkit_render_admin_sidebar( $active_tab ) {
    $menu_items = [
        'dashboard' => [
            'label' => 'Dashboard',
            'desc'  => 'General Info',
            'icon'  => 'dashicons-dashboard',
            'link'  => admin_url( 'admin.php?page=fleexkit' ),
        ],
        'theme' => [
            'label' => 'Theme Builder',
            'desc'  => 'Header, Footer & more',
            'icon'  => 'dashicons-layout',
            'link'  => admin_url( 'admin.php?page=fleexkit-theme-builder' ),
        ],
        'popup' => [
            'label' => 'Popup Builder',
            'desc'  => 'Dynamic Popups',
            'icon'  => 'dashicons-external',
            'link'  => admin_url( 'admin.php?page=fleexkit-popup-builder' ),
        ],
        'widgets' => [
            'label' => 'Widgets',
            'desc'  => 'Enable/Disable Widgets',
            'icon'  => 'dashicons-admin-plugins',
            'link'  => admin_url( 'admin.php?page=fleexkit-widgets' ),
        ],
        'modules' => [
            'label' => 'Modules',
            'desc'  => 'Enable/Disable Modules',
            'icon'  => 'dashicons-admin-tools',
            'link'  => admin_url( 'admin.php?page=fleexkit-modules' ),
        ],
    ];
    ?>
    <div class="fleexkit-sidebar">
        <div class="fk-sidebar-logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M2 17L12 22L22 17" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M2 12L12 17L22 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>FleexKit</span>
        </div>
        <nav class="fk-sidebar-nav">
            <?php foreach ( $menu_items as $id => $item ) : ?>
                <a href="<?php echo esc_url( $item['link'] ); ?>"
                   class="fk-nav-item <?php echo $id === $active_tab ? 'active' : ''; ?>">
                    <span class="dashicons <?php echo esc_attr( $item['icon'] ); ?>"></span>
                    <div class="fk-nav-text">
                        <strong><?php echo esc_html( $item['label'] ); ?></strong>
                        <small><?php echo esc_html( $item['desc'] ); ?></small>
                    </div>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="fk-sidebar-footer">
            <p>v<?php echo FLEEXKIT_VER; ?></p>
        </div>
    </div>
    <?php
}
