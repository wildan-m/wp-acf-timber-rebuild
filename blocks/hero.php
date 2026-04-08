<?php
/**
 * Hero block partial.
 */

$eyebrow = get_sub_field('eyebrow');
$heading = get_sub_field('heading');
$lead    = get_sub_field('lead');
$image   = get_sub_field('image');
$cta     = get_sub_field('cta');
?>
<section class="hero">
    <div class="container">
        <?php if ($eyebrow): ?>
            <p class="hero__eyebrow"><?php echo esc_html($eyebrow); ?></p>
        <?php endif; ?>
        <h1><?php echo esc_html($heading); ?></h1>
        <?php if ($lead): ?>
            <p class="hero__lead"><?php echo esc_html($lead); ?></p>
        <?php endif; ?>
        <?php if (!empty($cta['url'])): ?>
            <a class="button" href="<?php echo esc_url($cta['url']); ?>" <?php echo !empty($cta['target']) ? 'target="_blank" rel="noopener"' : ''; ?>>
                <?php echo esc_html($cta['title']); ?>
            </a>
        <?php endif; ?>
    </div>
    <?php if ($image): ?>
        <?php echo wp_get_attachment_image($image, 'bw-hero', false, ['class' => 'hero__image', 'loading' => 'eager']); ?>
    <?php endif; ?>
</section>
