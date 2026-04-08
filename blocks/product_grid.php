<?php
/**
 * Product family grid block.
 *
 * Pulls family IDs from the flexible content field. If empty, falls back to
 * every published family, ordered by menu_order.
 */

$heading  = get_sub_field('heading');
$intro    = get_sub_field('intro');
$selected = get_sub_field('families');

$args = [
    'post_type'      => 'product_family',
    'post_status'    => 'publish',
    'posts_per_page' => 24,
    'orderby'        => 'menu_order title',
    'order'          => 'ASC',
];
if (!empty($selected)) {
    $args['post__in'] = $selected;
    $args['orderby']  = 'post__in';
}

$families = get_posts($args);
if (empty($families)) {
    return;
}
?>
<section class="section">
    <div class="container">
        <?php if ($heading): ?><h2><?php echo esc_html($heading); ?></h2><?php endif; ?>
        <?php if ($intro): ?><p class="section__lead"><?php echo esc_html($intro); ?></p><?php endif; ?>
        <div class="product-grid">
            <?php foreach ($families as $family): ?>
                <a class="product-card" href="<?php echo esc_url(get_permalink($family)); ?>">
                    <?php if (has_post_thumbnail($family)): ?>
                        <?php echo get_the_post_thumbnail($family, 'bw-card', ['class' => 'product-card__image', 'loading' => 'lazy']); ?>
                    <?php endif; ?>
                    <h3 class="product-card__title"><?php echo esc_html(get_the_title($family)); ?></h3>
                    <p class="product-card__excerpt"><?php echo esc_html(get_the_excerpt($family)); ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
