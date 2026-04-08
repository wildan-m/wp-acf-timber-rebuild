<?php
/**
 * Register ACF field groups for flexible content page building.
 *
 * All marketing pages use a single template (page-flexible.php) that iterates
 * this flexible content field and includes the matching block partial from
 * blocks/. New blocks are added by registering a layout here and creating
 * blocks/<layout-name>.php.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key'      => 'group_page_flexible',
        'title'    => 'Page Content',
        'location' => [
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'page',
                ],
            ],
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'product_family',
                ],
            ],
        ],
        'position' => 'normal',
        'style'    => 'default',
        'fields'   => [
            [
                'key'          => 'field_page_blocks',
                'label'        => 'Content Blocks',
                'name'         => 'page_blocks',
                'type'         => 'flexible_content',
                'instructions' => 'Build the page by adding blocks in order. Blocks render top to bottom.',
                'button_label' => 'Add block',
                'layouts'      => blackwood_flexible_layouts(),
            ],
        ],
    ]);

    acf_add_local_field_group([
        'key'      => 'group_seo_meta',
        'title'    => 'SEO',
        'location' => [
            [
                ['param' => 'post_type', 'operator' => '==', 'value' => 'page'],
            ],
            [
                ['param' => 'post_type', 'operator' => '==', 'value' => 'product'],
            ],
            [
                ['param' => 'post_type', 'operator' => '==', 'value' => 'product_family'],
            ],
        ],
        'position' => 'side',
        'fields'   => [
            [
                'key'   => 'field_seo_title',
                'label' => 'Meta title',
                'name'  => 'seo_title',
                'type'  => 'text',
                'instructions' => 'Leave blank to use the page title.',
            ],
            [
                'key'   => 'field_seo_description',
                'label' => 'Meta description',
                'name'  => 'seo_description',
                'type'  => 'textarea',
                'rows'  => 3,
                'maxlength' => 160,
            ],
            [
                'key'   => 'field_seo_canonical',
                'label' => 'Canonical URL',
                'name'  => 'seo_canonical',
                'type'  => 'url',
            ],
            [
                'key'   => 'field_seo_noindex',
                'label' => 'Hide from search engines',
                'name'  => 'seo_noindex',
                'type'  => 'true_false',
                'ui'    => 1,
            ],
        ],
    ]);
});

/**
 * Layout definitions for the page flexible content field.
 *
 * Each layout maps 1:1 with a partial in blocks/<layout-name>.php.
 */
function blackwood_flexible_layouts(): array
{
    return [
        'hero'             => blackwood_layout_hero(),
        'product_grid'     => blackwood_layout_product_grid(),
        'spec_table'       => blackwood_layout_spec_table(),
        'applications'     => blackwood_layout_applications(),
        'quote_form'       => blackwood_layout_quote_form(),
        'faq'              => blackwood_layout_faq(),
        'testimonials'     => blackwood_layout_testimonials(),
        'gallery'          => blackwood_layout_gallery(),
        'content_image'    => blackwood_layout_content_image(),
        'location_landing' => blackwood_layout_location_landing(),
    ];
}

function blackwood_layout_hero(): array
{
    return [
        'key'        => 'layout_hero',
        'name'       => 'hero',
        'label'      => 'Hero',
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'   => 'field_hero_eyebrow',
                'label' => 'Eyebrow',
                'name'  => 'eyebrow',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_hero_heading',
                'label' => 'Heading',
                'name'  => 'heading',
                'type'  => 'text',
                'required' => 1,
            ],
            [
                'key'   => 'field_hero_lead',
                'label' => 'Lead text',
                'name'  => 'lead',
                'type'  => 'textarea',
                'rows'  => 3,
            ],
            [
                'key'   => 'field_hero_image',
                'label' => 'Background image',
                'name'  => 'image',
                'type'  => 'image',
                'return_format' => 'id',
                'preview_size'  => 'medium',
            ],
            [
                'key'   => 'field_hero_cta',
                'label' => 'Call to action',
                'name'  => 'cta',
                'type'  => 'link',
                'return_format' => 'array',
            ],
        ],
    ];
}

function blackwood_layout_product_grid(): array
{
    return [
        'key'        => 'layout_product_grid',
        'name'       => 'product_grid',
        'label'      => 'Product family grid',
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'   => 'field_pg_heading',
                'label' => 'Section heading',
                'name'  => 'heading',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_pg_intro',
                'label' => 'Intro',
                'name'  => 'intro',
                'type'  => 'textarea',
                'rows'  => 3,
            ],
            [
                'key'           => 'field_pg_families',
                'label'         => 'Families to show',
                'name'          => 'families',
                'type'          => 'relationship',
                'post_type'     => ['product_family'],
                'return_format' => 'id',
                'instructions'  => 'Leave empty to show all published product families.',
            ],
        ],
    ];
}

function blackwood_layout_spec_table(): array
{
    return [
        'key'        => 'layout_spec_table',
        'name'       => 'spec_table',
        'label'      => 'Specification table',
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'   => 'field_spec_heading',
                'label' => 'Heading',
                'name'  => 'heading',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_spec_rows',
                'label' => 'Rows',
                'name'  => 'rows',
                'type'  => 'repeater',
                'sub_fields' => [
                    ['key' => 'field_spec_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text'],
                    ['key' => 'field_spec_value', 'label' => 'Value', 'name' => 'value', 'type' => 'text'],
                ],
            ],
        ],
    ];
}

function blackwood_layout_applications(): array
{
    return [
        'key'        => 'layout_applications',
        'name'       => 'applications',
        'label'      => 'Applications',
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'   => 'field_app_heading',
                'label' => 'Heading',
                'name'  => 'heading',
                'type'  => 'text',
            ],
            [
                'key'           => 'field_app_items',
                'label'         => 'Applications',
                'name'          => 'items',
                'type'          => 'relationship',
                'post_type'     => ['application'],
                'return_format' => 'id',
            ],
        ],
    ];
}

function blackwood_layout_quote_form(): array
{
    return [
        'key'        => 'layout_quote_form',
        'name'       => 'quote_form',
        'label'      => 'Quote request form',
        'display'    => 'block',
        'sub_fields' => [
            ['key' => 'field_qf_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'text'],
            ['key' => 'field_qf_intro', 'label' => 'Intro', 'name' => 'intro', 'type' => 'textarea', 'rows' => 2],
            [
                'key'           => 'field_qf_form_id',
                'label'         => 'Contact form 7 ID',
                'name'          => 'form_id',
                'type'          => 'number',
                'instructions'  => 'ID of the Contact Form 7 form that receives submissions.',
            ],
        ],
    ];
}

function blackwood_layout_faq(): array
{
    return [
        'key'        => 'layout_faq',
        'name'       => 'faq',
        'label'      => 'FAQ accordion',
        'display'    => 'block',
        'sub_fields' => [
            ['key' => 'field_faq_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'text'],
            [
                'key'        => 'field_faq_items',
                'label'      => 'Questions',
                'name'       => 'items',
                'type'       => 'repeater',
                'sub_fields' => [
                    ['key' => 'field_faq_q', 'label' => 'Question', 'name' => 'question', 'type' => 'text'],
                    ['key' => 'field_faq_a', 'label' => 'Answer', 'name' => 'answer', 'type' => 'wysiwyg', 'toolbar' => 'basic', 'media_upload' => 0],
                ],
            ],
        ],
    ];
}

function blackwood_layout_testimonials(): array
{
    return [
        'key'        => 'layout_testimonials',
        'name'       => 'testimonials',
        'label'      => 'Testimonials',
        'display'    => 'block',
        'sub_fields' => [
            ['key' => 'field_ts_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'text'],
            [
                'key'        => 'field_ts_items',
                'label'      => 'Testimonials',
                'name'       => 'items',
                'type'       => 'repeater',
                'sub_fields' => [
                    ['key' => 'field_ts_quote', 'label' => 'Quote', 'name' => 'quote', 'type' => 'textarea', 'rows' => 4],
                    ['key' => 'field_ts_author', 'label' => 'Author', 'name' => 'author', 'type' => 'text'],
                    ['key' => 'field_ts_role', 'label' => 'Role', 'name' => 'role', 'type' => 'text'],
                ],
            ],
        ],
    ];
}

function blackwood_layout_gallery(): array
{
    return [
        'key'        => 'layout_gallery',
        'name'       => 'gallery',
        'label'      => 'Gallery',
        'display'    => 'block',
        'sub_fields' => [
            ['key' => 'field_gl_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'text'],
            [
                'key'           => 'field_gl_images',
                'label'         => 'Images',
                'name'          => 'images',
                'type'          => 'gallery',
                'return_format' => 'id',
            ],
        ],
    ];
}

function blackwood_layout_content_image(): array
{
    return [
        'key'        => 'layout_content_image',
        'name'       => 'content_image',
        'label'      => 'Content + Image',
        'display'    => 'block',
        'sub_fields' => [
            ['key' => 'field_ci_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'text'],
            ['key' => 'field_ci_body', 'label' => 'Body', 'name' => 'body', 'type' => 'wysiwyg', 'toolbar' => 'basic'],
            ['key' => 'field_ci_image', 'label' => 'Image', 'name' => 'image', 'type' => 'image', 'return_format' => 'id'],
            [
                'key'     => 'field_ci_image_side',
                'label'   => 'Image side',
                'name'    => 'image_side',
                'type'    => 'select',
                'choices' => ['left' => 'Left', 'right' => 'Right'],
                'default_value' => 'right',
            ],
        ],
    ];
}

function blackwood_layout_location_landing(): array
{
    return [
        'key'        => 'layout_location_landing',
        'name'       => 'location_landing',
        'label'      => 'Location landing',
        'display'    => 'block',
        'sub_fields' => [
            ['key' => 'field_ll_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'text'],
            ['key' => 'field_ll_suburb', 'label' => 'Suburb', 'name' => 'suburb', 'type' => 'text'],
            ['key' => 'field_ll_state', 'label' => 'State', 'name' => 'state', 'type' => 'text'],
            ['key' => 'field_ll_body', 'label' => 'Body', 'name' => 'body', 'type' => 'wysiwyg'],
        ],
    ];
}
