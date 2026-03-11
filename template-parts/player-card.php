<?php
$post_id = $args['post_id'] ?? get_the_ID();
$num = get_field('number', $post_id);
$pos = get_field('position', $post_id);
?>
<a href ="<?php echo esc_url(get_permalink($post_id)); ?>" class="oms-card">
    <div class="oms-card-thumb">
        <?php echo get_the_post_thumbnail($post_id, 'card_thumb'); ?>
    </div>
    <div class="oms-card-inner">
        <div>
            <h3><?php echo esc_html(get_the_title($post_id)); ?></h3>
            <?php if($num) echo '<span class="oms-chip">#'.esc_html($num).'</span>'; ?>
        </div>
        <?php if($pos) echo '<div class="oms-meta">'.esc_html($pos).'</div>'; ?>
    </div>
</a>