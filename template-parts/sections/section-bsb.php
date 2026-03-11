<?php
get_template_part(
    'template-parts/sections/section-compact',
    null,
    [
        'section_title'  => __('Baseball', 'oms-child'),
        'section_slug'   => 'bsb',
        'section_class'  => 'oms-section--bsb',
        'posts_per_page' => 3,
        'grid_class'     => 'oms-compact-grid--list',
        'show_view_more' => true,
        'show_header_link'=> false,
        'view_more_label'=> __('View all Baseball stories', 'oms-child'),
        'sport_slug'     => 'bsb',
    ]
);
