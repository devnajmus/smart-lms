<?php
class IC_LMS_Assets {
    function __construct() {
        add_action('wp_enqueue_scripts', [$this, 'load_assets'],9999);
        if (!is_admin()) {
            add_filter('show_admin_bar', '__return_false');
        }
    }

    function load_assets() {
        if (is_singular('course')) {
            add_filter('hello_elementor_enqueue_style', '__return_false');
            add_filter('hello_elementor_enqueue_theme_style', '__return_false');
            add_filter('hello_elementor_header_footer', '__return_false');

            wp_enqueue_script(
                'ic-lms-tailwind',
                '//cdn.tailwindcss.com?plugins=typography',
                [],
                null,
                false // in head
            );

            // Google Fonts: Inter
            wp_enqueue_style(
                'ic-lms-inter-font',
                '//fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
                [],
                null
            );

            // Font Awesome
            wp_enqueue_style(
                'ic-lms-fontawesome',
                'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
                [],
                '6.4.0'
            );

            // Highlight.js CSS
            wp_enqueue_style(
                'ic-lms-highlight-css',
                '//cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css',
                [],
                '11.9.0'
            );

            // Highlight.js JS
            wp_enqueue_script(
                'ic-lms-highlight-js',
                'https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js',
                [],
                '11.9.0',
                true
            );

            wp_enqueue_style(
                'ic-lms-style',
                plugins_url('assets/css/style.css', __FILE__),
                [],
                // filemtime(plugin_dir_path(__FILE__) . 'assets/css/style.css')
                time()
            );

            // Marked.js for Markdown parsing
            wp_enqueue_script(
                'ic-lms-marked',
                'https://cdn.jsdelivr.net/npm/marked/marked.min.js',
                [],
                '4.3.0',
                true
            );

            // Local JS
            wp_enqueue_script(
                'ic-lms-script',
                plugins_url('assets/js/script.js', __FILE__),
                ['ic-lms-marked','ic-lms-highlight-js'],
                // filemtime(plugin_dir_path(__FILE__) . 'assets/js/script.js'),
                time(),
                true
            );



            $nonce = wp_create_nonce('wp_rest');
            wp_localize_script('ic-lms-script', 'icLmsRest', [
                'nonce' => $nonce,
                'apiUrl' => esc_url(rest_url('ic-lms/v1/')),
                // 'siteUrl' => esc_url(home_url('/')),
                // 'ajaxUrl' => esc_url(admin_url('admin-ajax.php')),
                'courseId' => get_the_ID(),
                'storageKeyPrefix' => 'icLms:lastWatched',
                'userEmail' => is_user_logged_in() ? base64_encode(wp_get_current_user()->user_email) : '',

            ]);
        }
    }
}

new IC_LMS_Assets();