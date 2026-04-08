<?php
/**
 * Single product template.
 */

get_header();

if (have_posts()) :
    while (have_posts()) : the_post(); ?>
        <section class="section">
            <div class="container">
                <article class="product-single">
                    <header>
                        <h1><?php the_title(); ?></h1>
                    </header>
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('bw-hero', ['loading' => 'eager']); ?>
                    <?php endif; ?>
                    <div class="product-single__body">
                        <?php the_content(); ?>
                    </div>
                </article>
            </div>
        </section>
        <?php
        if (have_rows('page_blocks')) :
            while (have_rows('page_blocks')) : the_row();
                $layout  = get_row_layout();
                $partial = BLACKWOOD_THEME_DIR . 'blocks/' . $layout . '.php';
                if (file_exists($partial)) {
                    include $partial;
                }
            endwhile;
        endif;
    endwhile;
endif;

get_footer();
