<?php
/**
 * Testimonial carousel block (CSS-only horizontal scroll).
 */

$heading = get_sub_field('heading');
if (!have_rows('items')) {
    return;
}
?>
<section class="section testimonials">
    <div class="container">
        <?php if ($heading): ?><h2><?php echo esc_html($heading); ?></h2><?php endif; ?>
        <div class="testimonials__track" role="list">
            <?php while (have_rows('items')) : the_row(); ?>
                <figure class="testimonial" role="listitem">
                    <blockquote><?php echo esc_html(get_sub_field('quote')); ?></blockquote>
                    <figcaption>
                        <strong><?php echo esc_html(get_sub_field('author')); ?></strong>
                        <span><?php echo esc_html(get_sub_field('role')); ?></span>
                    </figcaption>
                </figure>
            <?php endwhile; ?>
        </div>
    </div>
</section>
