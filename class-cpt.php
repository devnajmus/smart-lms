<?php

class IC_LMS_CPT {
    function __construct() {
        add_action('init', [$this, 'register_course_post_type']);
        add_action('init', [$this, 'register_chapter_post_type']);
        add_filter('single_template', [$this, 'load_single_course_template']);
    }

    public function register_course_post_type() {
        $labels = [
            'name' => __('Courses', 'ic-lms'),
            'singular_name' => __('Course', 'ic-lms'),
            'add_new' => __('Add New', 'ic-lms'),
            'add_new_item' => __('Add New Course', 'ic-lms'),
            'edit_item' => __('Edit Course', 'ic-lms'),
            'new_item' => __('New Course', 'ic-lms'),
            'view_item' => __('View Course', 'ic-lms'),
            'search_items' => __('Search Courses', 'ic-lms'),
            'not_found' => __('No courses found', 'ic-lms'),
            'not_found_in_trash' => __('No courses found in Trash', 'ic-lms'),
            'parent_item_colon' => '',
            'menu_name' => __('Courses', 'ic-lms'),
        ];

        $args = [
            'labels' => $labels,
            'public' => true,
            'has_archive' => true,
            'rewrite' => ['slug' => 'course'],
            'supports' => ['title', 'excerpt', 'thumbnail'],
            'show_in_rest' => true,
        ];

        register_post_type('course', $args);
    }

    public function register_chapter_post_type() {
        $labels = [
            'name' => __('Chapters', 'ic-lms'),
            'singular_name' => __('Chapter', 'ic-lms'),
            'add_new' => __('Add New', 'ic-lms'),
            'add_new_item' => __('Add New Chapter', 'ic-lms'),
            'edit_item' => __('Edit Chapter', 'ic-lms'),
            'new_item' => __('New Chapter', 'ic-lms'),
            'view_item' => __('View Chapter', 'ic-lms'),
            'search_items' => __('Search Chapters', 'ic-lms'),
            'not_found' => __('No chapters found', 'ic-lms'),
            'not_found_in_trash' => __('No chapters found in Trash', 'ic-lms'),
            'parent_item_colon' => '',
            'menu_name' => __('Chapters', 'ic-lms'),
        ];

        $args = [
            'labels' => $labels,
            'public' => false,
            'show_ui'=>true,
            'has_archive' => true,
            'supports' => ['title', 'excerpt'],
            'show_in_rest' => true,
        ];

        register_post_type('chapter', $args);
    }

    public function load_single_course_template($template) {
        global $post;
        if ($post->post_type == 'course') {
            $template = plugin_dir_path(__FILE__) . 'single-course.php';
            if (file_exists($template)) {
                return $template;
            }
        }
        return $template;
    }
}

new IC_LMS_CPT();