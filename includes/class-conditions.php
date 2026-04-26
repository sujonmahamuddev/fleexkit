<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * FleexKit_Conditions
 *
 * Implementation with Lazy-Matching and Timing Fixes.
 */
class FleexKit_Conditions {

    /** @var array<string,int>   location => post_id */
    private static $matched_ids = [];

    /** @var bool Flag to prevent redundant matching */
    private static $did_match = false;

    // ── Boot ──────────────────────────────────────────────────────────────────

    public static function init() {
        // Step 1 — Standard matching hook
        add_action( 'wp', [ __CLASS__, 'match_templates' ], 5 );

        // Step 2 — Late match fallback right before rendering starts
        add_action( 'template_redirect', [ __CLASS__, 'match_templates' ], 0 );

        // Step 3 — Register debug overlay
        add_action( 'wp_footer', [ __CLASS__, 'debug_info' ], 999 );
    }

    // ── Step 1 : Match conditions ─────────────────────────────────────────────

    public static function match_templates() {
        if ( is_admin() || self::$did_match ) return;
        self::$did_match = true;

        $ids = get_posts( [
            'post_type'      => [ 'fleexkit_theme', 'fleexkit_popup' ],
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'meta_query'     => [
                [ 'key' => '_fleexkit_template_type', 'compare' => 'EXISTS' ],
            ],
        ] );

        if ( empty( $ids ) ) return;

        foreach ( $ids as $id ) {
            $location   = get_post_meta( $id, '_fleexkit_template_type', true );
            $conditions = get_post_meta( $id, '_fleexkit_conditions',    true );

            if ( ! $location ) continue;
            // Only match first valid template per location (Header, Footer, Single, Archive)
            if ( isset( self::$matched_ids[ $location ] ) ) continue;

            // Default: show everywhere if no conditions saved
            if ( ! is_array( $conditions ) || empty( $conditions ) ) {
                $conditions = [ [ 'rule' => 'entire_site' ] ];
            }

            foreach ( $conditions as $cond ) {
                if ( self::evaluate( $cond ) ) {
                    self::$matched_ids[ $location ] = (int) $id;
                    break;
                }
            }
        }

        if ( empty( self::$matched_ids ) ) return;

        // ── Hook rendering asset setup ────────────────────────────────────────
        add_action( 'wp_enqueue_scripts', [ __CLASS__, 'enqueue_elementor_assets' ], 999 );

        // Single / Archive content override
        add_filter( 'template_include', [ __CLASS__, 'override_template' ], 99 );
    }

    // ── Asset Enqueuing ───────────────────────────────────────────────────────

    public static function enqueue_elementor_assets() {
        if ( is_admin() || empty( self::$matched_ids ) || ! class_exists( '\Elementor\Plugin' ) ) return;

        $frontend = \Elementor\Plugin::instance()->frontend;
        $frontend->enqueue_styles();
        $frontend->enqueue_scripts();

        foreach ( self::$matched_ids as $loc => $post_id ) {
            if ( class_exists( '\Elementor\Core\Files\CSS\Post' ) ) {
                $css_file = \Elementor\Core\Files\CSS\Post::create( $post_id );
                $css_file->enqueue();
            }
            // Fire post render check to trigger any necessary asset registrations
            do_action( 'elementor/post/render', $post_id );
        }
    }

    // ── The location renderer (called by themes via shim) ───────────────────────

    public static function do_location( $location ) {
        if ( ! self::$did_match ) {
            self::match_templates();
        }

        if ( empty( self::$matched_ids[ $location ] ) ) {
            return false;
        }

        $post_id = self::$matched_ids[ $location ];

        if ( ! class_exists( '\Elementor\Plugin' ) ) {
            return false;
        }

        $content = \Elementor\Plugin::instance()
            ->frontend
            ->get_builder_content_for_display( $post_id, true );

        if ( empty( $content ) ) {
            return false;
        }

        echo $content;
        return true;
    }

    // ── Condition Evaluator ───────────────────────────────────────────────────

    private static function evaluate( $cond ) {
        $rule = $cond['rule']      ?? '';
        $val  = $cond['sub_value'] ?? '';

        switch ( $rule ) {
            case 'entire_site':   return true;
            case 'front_page':    return is_front_page();
            case 'blog_page':     return is_home();
            case '404':           return is_404();
            case 'search':        return is_search();

            case 'all_posts':      return is_singular( 'post' );
            case 'specific_post':  return is_single( $val );
            case 'all_pages':      return is_page();
            case 'specific_page':  return is_page( (int) $val );

            case 'archive_all':    return is_archive() || is_home();
            case 'archive_cat':    return is_category( $val ?: null );
            case 'archive_tag':    return is_tag( $val ?: null );
            case 'archive_type':   return is_post_type_archive( $val );

            // --- Backward Compatibility ---
            case 'single':
                if ( $val ) return is_singular( $val );
                return is_singular();
            case 'page':
                if ( $val ) return is_page( (int) $val );
                return is_page();
            case 'archive':
                if ( $val ) {
                    return is_post_type_archive( $val ) || is_tax( $val ) || is_category( $val ) || is_tag( $val );
                }
                return is_archive() || is_home();
            // ------------------------------

            case 'woo_shop':
                return function_exists( 'is_shop' ) && is_shop();
            case 'woo_product':
                if ( $val ) return function_exists( 'is_product' ) && is_product() && (int) get_queried_object_id() === (int) $val;
                return function_exists( 'is_product' ) && is_product();
            case 'woo_product_cat':
                return function_exists( 'is_product_category' ) && is_product_category( $val ?: null );
            case 'woo_cart':
                return function_exists( 'is_cart' ) && is_cart();
            case 'woo_checkout':
                return function_exists( 'is_checkout' ) && is_checkout();
            case 'woo_my_account':
                return function_exists( 'is_account_page' ) && is_account_page();
        }

        return false;
    }

    // ── Single / Archive template override ────────────────────────────────────

    public static function override_template( $template ) {
        if ( is_admin() ) return $template;

        $canvas = FLEEXKIT_DIR . 'includes/templates/template-canvas.php';
        if ( ! file_exists( $canvas ) ) return $template;

        // Determine if we should override with a fleexkit canvas
        $should_override = false;

        // If matched a Single template and we are on a singular view
        if ( is_singular() && ( isset( self::$matched_ids['single'] ) || isset( self::$matched_ids['product_single'] ) ) ) {
            $should_override = true;
        }

        // If matched an Archive template and we are on an archive or blog index
        if ( ( is_archive() || is_home() || is_search() ) && ( isset( self::$matched_ids['archive'] ) || isset( self::$matched_ids['product_archive'] ) ) ) {
            $should_override = true;
        }

        if ( $should_override ) {
            return $canvas;
        }

        return $template;
    }

    public static function get_matched_id( $location ) {
        return self::$matched_ids[ $location ] ?? 0;
    }

    // ── Public API ────────────────────────────────────────────────────────────

    public static function has_active_templates() {
        return ! empty( self::$matched_ids );
    }

    public static function get_matched() {
        return self::$matched_ids;
    }

    // ── Debug ─────────────────────────────────────────────────────────────────

    public static function debug_info() {
        if ( ! isset( $_GET['fleexkit_debug'] ) || ! current_user_can( 'manage_options' ) ) return;

        echo '<div style="position:fixed;bottom:10px;right:10px;background:#6A42F4;color:#fff;'
           . 'padding:14px 20px;border-radius:12px;font:13px/1.6 system-ui, -apple-system, sans-serif;'
           . 'z-index:999999;max-width:380px;box-shadow:0 8px 32px rgba(0,0,0,0.5);border:1px solid rgba(255,255,255,0.2);backdrop-filter:blur(10px);">';
        echo '<strong style="font-size:15px;display:block;margin-bottom:8px;border-bottom:1px solid rgba(255,255,255,0.2);padding-bottom:8px;">🚀 FleexKit Debug</strong>';

        if ( empty( self::$matched_ids ) ) {
            echo '<span style="color:#ffaeae">⚠ No templates matched.</span><br>';
        } else {
            foreach ( self::$matched_ids as $loc => $id ) {
                $title = get_the_title( $id );
                echo "<div style='margin-bottom:4px;'>✅ <strong style='color:#fff'>{$loc}</strong>: {$title} (#{$id})</div>";
            }
        }
        echo '</div>';
    }
}

/**
 * elementor_theme_do_location() shim
 */
if ( ! function_exists( 'elementor_theme_do_location' ) ) {
    function elementor_theme_do_location( $location ) {
        return FleexKit_Conditions::do_location( $location );
    }
}
