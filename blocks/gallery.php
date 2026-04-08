<?php
/**
 * Gallery block.
 */

$heading = get_sub_field('heading');
$images  = get_sub_field('images');

if (empty($images)) {
    return;
}
?>
<section class="section">
    <div class="container">
        <?php if ($heading): ?><h2><?php echo esc_html($heading); ?></h2><?php endif; ?>
        <div class="gallery-grid">
            <?php foreach ($images as $id): ?>
                <figure class="gallery-grid__item">
                    <?php echo wp_get_attachment_image($id, 'bw-gallery-thumb', false, ['loading' => 'lazy']); ?>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
