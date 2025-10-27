<?php
class IC_LMS_Metabox {


    function __construct() {
        add_action('cmb2_admin_init', [$this, 'register_course_metabox']);
        add_action('cmb2_admin_init', [$this, 'register_chapter_metabox']);
    }

    public function get_chapters() {
        $chapters = get_posts([
            'post_type' => 'chapter',
            'numberposts' => -1,
            'post_status' => 'publish',
            'orderby' => 'title',
            'order' => 'ASC',
        ]);
        $options = [];
        if ($chapters && is_array($chapters)) {
            foreach ($chapters as $chapter) {
                $options[$chapter->ID] = $chapter->post_title;
            }
        }
        return $options;
    }

    public function get_products() {
        $products = get_posts([
            'post_type' => 'product',
            'numberposts' => -1,
            'post_status' => 'publish',
            'orderby' => 'title',
            'order' => 'ASC',
        ]);
        $options = [
            0 => 'Select a Product'
        ];
        if ($products && is_array($products)) {
            foreach ($products as $product) {
                $options[$product->ID] = $product->post_title;
            }
        }
        return $options;
    }

    function register_course_metabox() {
        $cmb = new_cmb2_box([
            'id' => 'ic_lms_course_metabox',
            'title' => __('Course Details - CMB2', 'ic-lms'),
            'object_types' => ['course'],
            //add context and priority
            'context' => 'normal',
            'priority' => 'high',
        ]);

        $cmb->add_field([
            'name' => __('Product', 'ic-lms'),
            'id' => 'ic_lms_course_product',
            'type' => 'select',
            'options' => $this->get_products(),
            'description' => __('Select the product associated with this course', 'ic-lms'),
        ]);

        $group_field_id = $cmb->add_field([
            'id' => 'ic_lms_course_chapters',
            'type' => 'group',
            'description' => __('Add chapters to this course', 'ic-lms'),
            'options' => [
                'group_title' => __('Chapter {#}', 'ic-lms'),
                'add_button' => __('Add Chapter', 'ic-lms'),
                'remove_button' => __('Remove Chapter', 'ic-lms'),
                'sortable' => true,
            ],
        ]);

        $cmb->add_group_field($group_field_id, [
            'name' => __('Chapter', 'ic-lms'),
            'id' => 'chapter_id',
            'type' => 'select',
            'options_cb' => [$this, 'get_chapters'],
        ]);
    }

    function register_chapter_metabox() {
        // name, video type, video_source, length,  note_url, resoucre_url
        $cmb = new_cmb2_box([
            'id' => 'ic_lms_chapter_metabox',
            'title' => __('Chapter Episodes', 'ic-lms'),
            'object_types' => ['chapter'],
        ]);

        $group_field_id = $cmb->add_field([
            'id' => 'ic_lms_chapter_episodes',
            'type' => 'group',
            'description' => __('Add episodes for this chapter', 'ic-lms'),
            'options' => [
                'group_title' => __('Episode {#}', 'ic-lms'),
                'add_button' => __('Add Episode', 'ic-lms'),
                'remove_button' => __('Remove Episode', 'ic-lms'),
                'sortable' => true,
            ],
        ]);

        $cmb->add_group_field($group_field_id, [
            'name' => __('Episode Title', 'ic-lms'),
            'id' => 'title',
            'type' => 'text',
        ]);

        $cmb->add_group_field($group_field_id, [
            'name' => __('Video Type', 'ic-lms'),
            'id' => 'video_type',
            'type' => 'select',
            'options' => [
                'youtube' => __('YouTube', 'ic-lms'),
                'vimeo' => __('Vimeo', 'ic-lms'),
                'wistia' => __('Wistia', 'ic-lms'),
                'self_hosted' => __('Self-hosted', 'ic-lms'),
            ],
        ]);

        $cmb->add_group_field($group_field_id, [
            'name' => __('Video URL', 'ic-lms'),
            'id' => 'video_url',
            'type' => 'text_url',
        ]);

        $cmb->add_group_field($group_field_id, [
            'name' => __('Episode Length', 'ic-lms'),
            'id' => 'length',
            'type' => 'text',
        ]);

        $cmb->add_group_field($group_field_id, [
            'name' => __('Note Link', 'ic-lms'),
            'id' => 'note_link',
            'type' => 'text_url',
        ]);

        $cmb->add_group_field($group_field_id, [
            'name' => __('Resource Download Link', 'ic-lms'),
            'id' => 'resource_download',
            'type' => 'text_url',
        ]);

    }
}

new IC_LMS_Metabox();