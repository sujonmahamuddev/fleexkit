<?php
if (!defined('ABSPATH'))
    exit;

/**
 * FleexKit Widgets Manager
 *
 * Handles the list of available widgets and their active states.
 */
class FleexKit_Widgets_Manager
{

    /**
     * Get all available widgets provided by FleexKit.
     *
     * @return array
     */
    public static function get_available_widgets()
    {
        return [
            'nav-menu' => [
                'name' => __('FleexKit Nav', 'fleexkit'),
                'class' => 'FleexKit_Nav_Widget',
                'file' => FLEEXKIT_DIR . 'widgets/nav-menu.php',
            ],
            'site-logo' => [
                'name' => __('FleexKit Site Logo', 'fleexkit'),
                'class' => 'FleexKit_Site_Logo_Widget',
                'file' => FLEEXKIT_DIR . 'widgets/site-logo.php',
            ],
            'post-content' => [
                'name' => __('FleexKit Post Content', 'fleexkit'),
                'class' => 'FleexKit_Post_Content_Widget',
                'file' => FLEEXKIT_DIR . 'widgets/post-content.php',
            ],
            'featured-image' => [
                'name' => __('FleexKit Featured Image', 'fleexkit'),
                'class' => 'FleexKit_Featured_Image_Widget',
                'file' => FLEEXKIT_DIR . 'widgets/featured-image.php',
            ],
            'post-title' => [
                'name' => __('FleexKit Post Title', 'fleexkit'),
                'class' => 'FleexKit_Post_Title_Widget',
                'file' => FLEEXKIT_DIR . 'widgets/post-title.php',
            ],
            'author-box' => [
                'name' => __('FleexKit Author Box', 'fleexkit'),
                'class' => 'FleexKit_Author_Box_Widget',
                'file' => FLEEXKIT_DIR . 'widgets/author-box.php',
            ],
            'share-icon' => [
                'name' => __('FleexKit Share Icon', 'fleexkit'),
                'class' => 'FleexKit_Share_Icon_Widget',
                'file' => FLEEXKIT_DIR . 'widgets/share-icon.php',
            ],
            'posts' => [
                'name' => __('FleexKit Posts', 'fleexkit'),
                'class' => 'FleexKit_Posts_Widget',
                'file' => FLEEXKIT_DIR . 'widgets/posts.php',
            ],
            'template' => [
                'name' => __('FleexKit Template', 'fleexkit'),
                'class' => 'FleexKit_Template_Widget',
                'file' => FLEEXKIT_DIR . 'widgets/template.php',
            ],
            'search' => [
                'name' => __('FleexKit Search', 'fleexkit'),
                'class' => 'FleexKit_Search_Widget',
                'file' => FLEEXKIT_DIR . 'widgets/search.php',
            ],

            'animated-headline' => [
                'name' => __('FleexKit Animated Headline', 'fleexkit'),
                'class' => 'FleexKit_Animated_Headline_Widget',
                'file' => FLEEXKIT_DIR . 'widgets/animated-headline.php',
            ],
            'gallery' => [
                'name' => __('FleexKit Gallery', 'fleexkit'),
                'class' => 'FleexKit_Gallery_Widget',
                'file' => FLEEXKIT_DIR . 'widgets/gallery.php',
            ],
            'mega-menu' => [
                'name' => __('FleexKit Mega Menu', 'fleexkit'),
                'class' => 'FleexKit_Mega_Menu_Widget',
                'file' => FLEEXKIT_DIR . 'widgets/mega-menu.php',
            ],
            'pricing-plans' => [
                'name' => __('FleexKit Pricing Plans', 'fleexkit'),
                'class' => 'FleexKit_Pricing_Plans_Widget',
                'file' => FLEEXKIT_DIR . 'widgets/pricing-plans.php',
            ],
            'form' => [
                'name' => __('FleexKit Form', 'fleexkit'),
                'class' => 'FleexKit_Form_Widget',
                'file' => FLEEXKIT_DIR . 'widgets/form.php',
            ],
            'reviews' => [
                'name' => __('FleexKit Reviews', 'fleexkit'),
                'class' => 'FleexKit_Reviews_Widget',
                'file' => FLEEXKIT_DIR . 'widgets/reviews.php',
            ],
            'buttons' => [
                'name' => __('FleexKit Buttons', 'fleexkit'),
                'class' => 'FleexKit_Buttons_Widget',
                'file' => FLEEXKIT_DIR . 'widgets/buttons.php',
            ],
        ];
    }

    /**
     * Get current active widgets from DB.
     * Defaults to all widgets active on first install.
     *
     * @return array
     */
    public static function get_active_widgets()
    {
        $active = get_option('fleexkit_active_widgets');

        if (false === $active) {
            // First time: all are active
            $available = self::get_available_widgets();
            $active = array_keys($available);
            update_option('fleexkit_active_widgets', $active);
        }

        return (array) $active;
    }

    /**
     * Hook into Elementor to register active widgets.
     */
    public static function register_widgets($widgets_manager)
    {
        $available = self::get_available_widgets();
        $active = self::get_active_widgets();

        foreach ($active as $slug) {
            if (isset($available[$slug]) && !empty($available[$slug]['file'])) {
                if (file_exists($available[$slug]['file'])) {
                    require_once $available[$slug]['file'];
                    $class = '\\' . $available[$slug]['class'];
                    if (class_exists($class)) {
                        $widgets_manager->register(new $class());
                    }
                }
            }
        }
    }
}
