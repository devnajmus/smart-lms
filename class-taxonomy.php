<?php
class IC_LMS_Taxonomy {
    function __construct() {
        add_action('init', [$this, 'register_taxonomies']);
    }

    function register_taxonomies() {
        register_taxonomy('level', 'course', [
            'labels' => [
                'name' => __('Levels', 'ic-lms'),
                'singular_name' => __('Level', 'ic-lms'),
                'search_items' => __('Search Levels', 'ic-lms'),
                'all_items' => __('All Levels', 'ic-lms'),
                'parent_item' => __('Parent Level', 'ic-lms'),
                'parent_item_colon' => __('Parent Level:', 'ic-lms'),
                'edit_item' => __('Edit Level', 'ic-lms'),
                'update_item' => __('Update Level', 'ic-lms'),
                'add_new_item' => __('Add New Level', 'ic-lms'),
                'new_item_name' => __('New Level Name', 'ic-lms'),
                'menu_name' => __('Level', 'ic-lms'),
            ],
            'hierarchical' => true,
            'show_ui' => true,
            'show_admin_column' => true,
            'show_in_rest' => true,
            'rewrite' => ['slug' => 'level'],
        ]);

        register_taxonomy('topic', 'course', [
            'labels' => [
                'name' => __('Topics', 'ic-lms'),
                'singular_name' => __('Topic', 'ic-lms'),
                'search_items' => __('Search Topics', 'ic-lms'),
                'popular_items' => __('Popular Topics', 'ic-lms'),
                'all_items' => __('All Topics', 'ic-lms'),
                'edit_item' => __('Edit Topic', 'ic-lms'),
                'update_item' => __('Update Topic', 'ic-lms'),
                'add_new_item' => __('Add New Topic', 'ic-lms'),
                'new_item_name' => __('New Topic Name', 'ic-lms'),
                'menu_name' => __('Topic', 'ic-lms'),
            ],
            'hierarchical' => false,
            'show_ui' => true,
            'show_admin_column' => true,
            'show_in_rest' => true,
            'rewrite' => ['slug' => 'topic'],
        ]);

        // $levels = ['beginner', 'medium', 'advanced',];
        // $existing_terms = get_terms([
        //     'taxonomy' => 'level',
        //     'hide_empty' => false,
        // ]);
        // if (empty($existing_terms) || is_wp_error($existing_terms)) {
        //     foreach ($levels as $level) {
        //         wp_insert_term($level, 'level');
        //     }
        // }
    }
}

new IC_LMS_Taxonomy();