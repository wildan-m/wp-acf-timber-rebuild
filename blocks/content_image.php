<?php
/**
 * Content + image split block.
 */

$heading = get_sub_field('heading');
$body    = get_sub_field('body');
$image   = get_sub_field('image');
$side    = get_sub_field('image_side') ?: 'right';
?>
<section class="section content-image content-image--<?php echo esc_attr($side); ?>">
    <div class="container content-image__grid">
        <div class="content-image__text">
            <?php if ($heading): ?><h2><?php echo esc_html($heading); ?></h2><?php endif; ?>
            <?php echo wp_kses_post($body); ?>
        </div>
        <?php if ($image): ?>
            <div class="content-image__media">
                <?php echo wp_get_attachment_image($image, 'bw-card', false, ['loading' => 'lazy']); ?>
            </div>
        <?php endif; ?>
    </div>
</section>
