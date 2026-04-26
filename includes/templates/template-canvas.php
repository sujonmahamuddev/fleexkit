<?php
/**
 * FleexKit Canvas Template
 *
 * Used when a single/archive Elementor template is matched via conditions.
 * Renders a bare HTML page with Header, Matched Content, and Footer.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// Determine which template to render as main content
$main_tpl_id = 0;
if ( is_singular() ) {
    $main_tpl_id = FleexKit_Conditions::get_matched_id( is_singular( 'product' ) ? 'product_single' : 'single' );
} elseif ( is_archive() || is_home() || is_search() ) {
    $main_tpl_id = FleexKit_Conditions::get_matched_id( is_post_type_archive( 'product' ) || is_tax( 'product_cat' ) || is_tax( 'product_tag' ) ? 'product_archive' : 'archive' );
}

// Fallback to theme if no main template matched (should not happen if override_template fired)
if ( ! $main_tpl_id ) {
    include get_template_directory() . '/index.php';
    return;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'fleexkit-canvas-page' ); ?>>
<?php wp_body_open(); ?>

<div id="fleexkit-page-wrapper">

    <!-- FleexKit Header -->
    <header id="fleexkit-header">
        <?php FleexKit_Conditions::do_location( 'header' ); ?>
    </header>

    <!-- Main Content Area -->
    <main id="fleexkit-main-content">
        <?php
            echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $main_tpl_id, true );
        ?>
    </main>

    <!-- FleexKit Footer -->
    <footer id="fleexkit-footer">
        <?php FleexKit_Conditions::do_location( 'footer' ); ?>
    </footer>

</div>

<?php wp_footer(); ?>
</body>
</html>
