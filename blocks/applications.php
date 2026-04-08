<?php
/**
 * Applications / use cases block. Shows selected application posts as cards.
 */

$heading = get_sub_field('heading');
$items   = get_sub_field('items');

if (empty($items)) {
    $items = get_posts([
        'post_type'      => 'application',
        'posts_per_page' => 8,
        'post_status'    => 'publish',
    ]);
    $items = wp_list_pluck($items, 'ID');
}

if (empty($items)) {
    return;
}
?>
<section class="section">
    <div class="container">
        <?php if ($heading): ?><h2><?php echo esc_html($heading); ?></h2><?php endif; ?>
        <div class="product-grid">
            <?php foreach ($items as $item_id): ?>
                <a class="product-card" href="<?php echo esc_url(get_permalink($item_id)); ?>">
                    <?php if (has_post_thumbnail($item_id)): ?>
                        <?php echo get_the_post_thumbnail($item_id, 'bw-card', ['loading' => 'lazy']); ?>
                    <?php endif; ?>
                    <h3 class="product-card__title"><?php echo esc_html(get_the_title($item_id)); ?></h3>
                    <p><?php echo esc_html(get_the_excerpt($item_id)); ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
