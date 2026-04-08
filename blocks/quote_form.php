<?php
/**
 * Quote request form block. Wraps a Contact Form 7 shortcode.
 */

$heading = get_sub_field('heading');
$intro   = get_sub_field('intro');
$form_id = (int) get_sub_field('form_id');
?>
<section class="section" id="quote">
    <div class="container">
        <?php if ($heading): ?><h2><?php echo esc_html($heading); ?></h2><?php endif; ?>
        <?php if ($intro): ?><p><?php echo esc_html($intro); ?></p><?php endif; ?>
        <?php if ($form_id): ?>
            <?php echo do_shortcode(sprintf('[contact-form-7 id="%d"]', $form_id)); ?>
        <?php endif; ?>
    </div>
</section>
