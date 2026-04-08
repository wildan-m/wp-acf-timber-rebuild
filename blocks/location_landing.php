<?php
/**
 * Location / suburb landing block.
 */

$heading = get_sub_field('heading');
$suburb  = get_sub_field('suburb');
$state   = get_sub_field('state');
$body    = get_sub_field('body');
?>
<section class="section location-landing">
    <div class="container">
        <?php if ($heading): ?><h1><?php echo esc_html($heading); ?></h1><?php endif; ?>
        <?php if ($suburb): ?>
            <p class="location-landing__suburb"><?php echo esc_html(trim($suburb . ', ' . $state, ', ')); ?></p>
        <?php endif; ?>
        <?php echo wp_kses_post($body); ?>
    </div>
</section>
