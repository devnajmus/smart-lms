<?php 
/**
 * IC LMS Shortcodes
 */

class IC_LMS_Shortcodes {
    public function __construct() {
        add_shortcode('courses', [$this, 'filter_courses_by_level']);
    }

    public function filter_courses_by_level($atts) {
        $atts = shortcode_atts([
            'level' => '',
        ], $atts, 'courses');

        if (empty($atts['level'])) {
            return '<p>No level specified.</p>';
        }

        $level_term = get_term_by('name', ucfirst(strtolower($atts['level'])), 'level');
        if (!$level_term) {
            return '<p>Invalid level specified.</p>';
        }

        $query = new WP_Query([
            'post_type' => 'course',
            'posts_per_page' => -1,
            'tax_query' => [
                [
                    'taxonomy' => 'level',
                    'field' => 'term_id',
                    'terms' => $level_term->term_id,
                ],
            ],
        ]);

        if (!$query->have_posts()) {
            return '<p>No courses found for this level.</p>';
        }

        $output = '<ul class="ic-lms-course-list">';
        while ($query->have_posts()) {
            $query->the_post();
            $output .= '<li><a href="' . get_permalink() . '">' . get_the_title() . '</a></li>';
        }
        wp_reset_postdata();
        $output .= '</ul>';
        return $output;
    }
}

// Initialize shortcodes
new IC_LMS_Shortcodes();
