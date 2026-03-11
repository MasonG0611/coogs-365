<?php
get_template_part(
    'template-parts/sections/section-compact',
    null,
    [
        'section_title'  => __('Recruiting News', 'oms-child'),
        'section_slug'   => 'recruiting',
        'section_class'  => 'oms-section--recruiting',
        'posts_per_page' => 12,
        'grid_class'     => 'oms-compact-grid--three',
        'show_excerpt'   => true,
        'excerpt_length' => 18,
        'show_view_more' => true,
        'show_header_link'=> false,
        'view_more_label'=> __('View all Recruiting stories', 'oms-child'),
    ]
);
