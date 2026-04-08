<?php
/**
 * Fallback template. Most page content is driven by templates/page-flexible.php
 * via the Template Name, but this file is required by WordPress.
 */

get_header();
?>
<section class="section">
    <div class="container">
        <?php if (have_posts()): ?>
            <?php while (have_posts()): the_post(); ?>
                <article>
                    <h1><?php the_title(); ?></h1>
                    <?php the_content(); ?>
                </article>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</section>
<?php get_footer(); ?>
