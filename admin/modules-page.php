<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Render the Modules management admin page.
 */
function fleexkit_modules_page() {
    $available_modules = FleexKit_Modules_Manager::get_available_modules();
    $active_modules    = FleexKit_Modules_Manager::get_active_modules();
    $all_active        = ! empty( $available_modules ) && ( count( $available_modules ) === count( $active_modules ) );
    ?>
    <div class="fleexkit-admin-wrap fleexkit-has-sidebar">
        <!-- Sidebar -->
        <?php fleexkit_render_admin_sidebar( 'modules' ); ?>

        <!-- Main Content -->
        <div class="fleexkit-admin-main">
            <div class="fleexkit-main-header">
                <div>
                    <h1>Modules</h1>
                    <p>Enable or disable modules to optimize your site performance.</p>
                </div>
                
                <div class="fleexkit-header-actions">
                    <div class="fk-bulk-actions">
                        <span>Disable All</span>
                        <label class="fk-switch fk-bulk-toggle">
                            <input type="checkbox" id="fleexkit-bulk-toggle" <?php checked( $all_active ); ?>>
                            <span class="fk-slider fk-round"></span>
                        </label>
                        <span>Enable All</span>
                    </div>
                    
                    <button id="fleexkit-save-modules" class="fleexkit-btn-create">Save Changes</button>
                    <span id="fleexkit-save-spinner" class="spinner"></span>
                </div>
            </div>
            
            <div id="fk-modules-notice" class="fk-notice"></div>

            <div class="fleexkit-widget-grid">
                <?php foreach ( $available_modules as $slug => $data ) : 
                    $is_active = in_array( $slug, $active_modules, true );
                ?>
                    <div class="fk-widget-card fleexkit-widget-card">
                        <div class="fk-widget-info">
                            <h3><?php echo esc_html( $data['name'] ); ?></h3>
                            <span class="fk-widget-status fleexkit-status-badge <?php echo $is_active ? 'on' : 'off'; ?>">
                                <?php echo $is_active ? 'ON' : 'OFF'; ?>
                            </span>
                        </div>
                        <div class="fk-widget-toggle">
                            <label class="fk-switch">
                                <input type="checkbox" 
                                       class="fleexkit-module-item-toggle" 
                                       id="module-<?php echo esc_attr( $slug ); ?>" 
                                       value="<?php echo esc_attr( $slug ); ?>"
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
