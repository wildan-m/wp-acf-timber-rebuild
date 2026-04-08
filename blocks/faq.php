<?php
/**
 * FAQ accordion block. Uses native <details> for progressive enhancement.
 */

$heading = get_sub_field('heading');
if (!have_rows('items')) {
    return;
}
?>
<section class="section">
    <div class="container">
        <?php if ($heading): ?><h2><?php echo esc_html($heading); ?></h2><?php endif; ?>
        <div class="faq">
            <?php while (have_rows('items')) : the_row(); ?>
                <details class="faq__item">
                    <summary class="faq__question"><?php echo esc_html(get_sub_field('question')); ?></summary>
                    <div class="faq__answer"><?php echo wp_kses_post(get_sub_field('answer')); ?></div>
                </details>
            <?php endwhile; ?>
        </div>
    </div>
</section>
