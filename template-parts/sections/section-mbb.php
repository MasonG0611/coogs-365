<?php
get_template_part(
    'template-parts/sections/section-compact',
    null,
    [
        'section_title'  => __("Men's Basketball", 'oms-child'),
        'section_slug'   => 'mbb',
        'section_class'  => 'oms-section--mbb',
        'posts_per_page' => 3,
        'grid_class'     => 'oms-compact-grid--list',
        'show_view_more' => true,
        'show_header_link'=> false,
        'view_more_label'=> __("View all Men's Basketball stories", 'oms-child'),
        'sport_slug'     => 'mbb',
    ]
);
