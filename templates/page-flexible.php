<?php
/**
 * Template Name: Flexible Page
 *
 * Iterates the ACF flexible content field and includes the matching block
 * partial from blocks/.
 */

get_header();

if (have_posts()) :
    while (have_posts()) : the_post();
        if (have_rows('page_blocks')) :
            while (have_rows('page_blocks')) : the_row();
                $layout = get_row_layout();
                $partial = BLACKWOOD_THEME_DIR . 'blocks/' . $layout . '.php';
                if (file_exists($partial)) {
                    include $partial;
                }
            endwhile;
        else :
            echo '<section class="section"><div class="container">';
            the_content();
            echo '</div></section>';
        endif;
    endwhile;
endif;

get_footer();
