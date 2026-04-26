<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Render the Theme Builder admin page.
 */
function fleexkit_theme_builder_page() {
    $tabs = [
        'header'          => 'Header',
        'footer'          => 'Footer',
        'archive'         => 'Archive',
        'single'          => 'Single',
        'product_archive' => 'Product Archive',
        'product_single'  => 'Product Single',
        'saved'           => 'Saved Templates',
    ];
    fleexkit_render_builder_page( 'theme', 'Theme Builder', $tabs );
}

/**
 * Render the Popup Builder admin page.
 */
function fleexkit_popup_builder_page() {
    $tabs = [
        'popup'          => 'All Popups',
        'popup_banner'   => 'Banner',
        'popup_sticky'   => 'Sticky Bar',
        'popup_fullscreen' => 'Fullscreen',
        'popup_slide'    => 'Slide-In',
    ];
    fleexkit_render_builder_page( 'popup', 'Popup Builder', $tabs );
}

/**
 * Generic builder page renderer.
 *
 * @param string $builder_type 'theme' or 'popup'
 * @param string $title        Page heading
 * @param array  $tabs         [ slug => Label ]
 */
function fleexkit_render_builder_page( $builder_type, $title, $tabs ) {
    $post_type   = ( $builder_type === 'popup' ) ? 'fleexkit_popup' : 'fleexkit_theme';
    $first_tab   = array_key_first( $tabs );
    $doc_links   = [
        'theme' => 'https://elementor.com/help/theme-builder/',
        'popup' => 'https://elementor.com/help/popup-builder/',
    ];
    ?>
    <div class="fleexkit-admin-wrap">

        <?php fleexkit_render_modals( $builder_type, $tabs ); ?>

        <!-- Page Header -->
        <div class="fleexkit-page-header">
            <div class="fleexkit-page-header-left">
                <button class="fleexkit-btn-create fk-open-create-modal"
                        data-builder-type="<?php echo esc_attr( $builder_type ); ?>">
                    <span class="fk-plus">+</span>
                    <?php echo $builder_type === 'popup' ? 'Create Popup' : 'Create Template'; ?>
                </button>
            </div>
            <div class="fleexkit-page-header-right">
                <a class="fleexkit-btn-outline"
                   href="<?php echo esc_url( $doc_links[ $builder_type ] ); ?>"
                   target="_blank">
                    ▶ <?php echo esc_html( $title ); ?> Tutorial
                </a>
            </div>
        </div>

        <!-- Tabs Navigation -->
        <div class="fleexkit-tabs-nav">
            <?php foreach ( $tabs as $slug => $label ) : ?>
                <button class="fleexkit-tab-btn <?php echo $slug === $first_tab ? 'active' : ''; ?>"
                        data-tab="<?php echo esc_attr( $slug ); ?>">
                    <?php echo esc_html( $label ); ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Tab Content -->
        <?php foreach ( $tabs as $slug => $label ) :
            $templates = get_posts( [
                'post_type'      => $post_type,
                'posts_per_page' => -1,
                'post_status'    => 'publish',
                'meta_key'       => '_fleexkit_template_type',
                'meta_value'     => $slug,
            ] );
        ?>
            <div id="fk-tab-<?php echo esc_attr( $slug ); ?>"
                 class="fleexkit-tab-content <?php echo $slug === $first_tab ? 'active' : ''; ?>">

                <?php if ( empty( $templates ) ) : ?>

                    <div class="fleexkit-empty">
                        <svg width="56" height="56" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 5h16M4 10h16M4 15h10" stroke="#6A42F4" stroke-width="1.8"
                                  stroke-linecap="round"/>
                        </svg>
                        <p>No <?php echo esc_html( strtolower( $label ) ); ?> templates yet.
                           Click <strong>Create Template</strong> to get started.</p>
                    </div>

                <?php else : ?>

                    <div class="fleexkit-template-list">
                        <?php foreach ( $templates as $tpl ) :
                            $edit_url = fleexkit_get_elementor_edit_url( $tpl->ID );
                        ?>
                            <div class="fleexkit-template-item" data-type="<?php echo esc_attr( $slug ); ?>">
                                <div class="fleexkit-template-name">
                                    <?php echo esc_html( $tpl->post_title ); ?>
                                    <?php if ( $slug === 'saved' ) : ?>
                                        <div style="font-size: 11px; margin-top: 4px; color: #888;">
                                            Shortcode: <code>[fleexkit_template id="<?php echo esc_attr( $tpl->ID ); ?>"]</code>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="fleexkit-template-actions">
                                    <?php if ( $slug !== 'saved' ) : ?>
                                        <button class="fk-btn-conditions"
                                                data-id="<?php echo esc_attr( $tpl->ID ); ?>"
                                                data-name="<?php echo esc_attr( $tpl->post_title ); ?>">
                                            Manage Conditions
                                        </button>
                                    <?php endif; ?>
                                    <a class="fk-btn-edit"
                                       href="<?php echo esc_url( $edit_url ); ?>"
                                       target="_blank">
                                        Edit Template
                                    </a>
                                    <button class="fk-btn-delete"
                                            data-id="<?php echo esc_attr( $tpl->ID ); ?>">
                                        ×
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <?php
}

/**
 * Render shared modals (Create Template + Manage Conditions).
 */
function fleexkit_render_modals( $builder_type, $tabs ) {
    ?>
    <!-- Create Template Modal -->
    <div id="fk-create-modal" class="fk-modal-overlay" data-builder-type="<?php echo esc_attr( $builder_type ); ?>">
        <div class="fk-modal">
            <button class="fk-modal-close fk-btn-cancel">×</button>
            <h2 id="fk-modal-title">Create New Template</h2>
            <div id="fk-create-notice" class="fk-notice"></div>

            <div class="fk-field">
                <label for="fk-template-name">Template Name</label>
                <input type="text" id="fk-template-name" placeholder="e.g. Header 01" />
            </div>

            <div class="fk-field">
                <label for="fk-template-type">Template Type</label>
                <select id="fk-template-type">
                    <?php foreach ( $tabs as $slug => $label ) : ?>
                        <option value="<?php echo esc_attr( $slug ); ?>">
                            <?php echo esc_html( $label ); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="fk-modal-footer">
                <button type="button" class="fk-btn-cancel">Cancel</button>
                <button type="button" id="fk-submit-create" class="fk-btn-submit">
                    Create Template
                </button>
            </div>
        </div>
    </div>

    <!-- Manage Conditions Modal -->
    <div id="fk-conditions-modal" class="fk-modal-overlay">
        <div class="fk-modal">
            <button class="fk-modal-close fk-btn-cancel">×</button>
            <h2 id="fk-conditions-title">Manage Conditions</h2>
            <input type="hidden" id="fk-conditions-post-id" value="" />
            <div id="fk-conditions-body"></div>
            <div class="fk-modal-footer">
                <button type="button" class="fk-btn-cancel">Cancel</button>
                <button type="button" id="fk-save-conditions" class="fk-btn-submit">
                    Save Conditions
                </button>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Helper: get Elementor editor URL for a post.
 */
function fleexkit_get_elementor_edit_url( $post_id ) {
    return add_query_arg(
        [ 'post' => $post_id, 'action' => 'elementor' ],
        admin_url( 'post.php' )
    );
}
