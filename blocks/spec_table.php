<?php
/**
 * Specification table block.
 */

$heading = get_sub_field('heading');
if (!have_rows('rows')) {
    return;
}
?>
<section class="section section--tight">
    <div class="container">
        <?php if ($heading): ?><h2><?php echo esc_html($heading); ?></h2><?php endif; ?>
        <table class="spec-table">
            <tbody>
            <?php while (have_rows('rows')) : the_row(); ?>
                <tr>
                    <th><?php echo esc_html(get_sub_field('label')); ?></th>
                    <td><?php echo esc_html(get_sub_field('value')); ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
