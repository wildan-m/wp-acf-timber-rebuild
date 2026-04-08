# Blackwood Timber - Custom WordPress Theme

A custom WordPress theme built for Blackwood Timber, a specialty hardwood supplier.
The theme uses Advanced Custom Fields (ACF) flexible content to power a scalable
block-based editing experience so content editors can assemble pages from a
library of reusable sections without touching code.

## What's in here

- `style.css`, `functions.php` - theme bootstrap and ACF block registration
- `inc/acf-blocks.php` - programmatic ACF field group registration for layouts
- `inc/seo.php` - meta tags, canonical, JSON-LD Organization/Product schema
- `inc/redirects.php` - legacy URL 301 map loader
- `templates/` - page template parts wired to flexible content layouts
- `blocks/` - self-contained block partials (hero, product-grid, spec-table, etc.)
- `assets/` - compiled CSS and minimal JS

## Design goals

1. Every page on the marketing site is built by choosing and ordering flexible
   content blocks. No page should need bespoke templates except archives.
2. The editor experience must feel obvious. Block names, placeholder previews,
   and help text all speak in language a non-technical marketer would use.
3. Technical SEO foundations are baked in - clean URLs, canonical tags, sitemap,
   robots, structured data, and image compression handled by the theme itself.
4. Responsive layout judgement - spacing, typography, and mobile behaviour are
   handled by a single design-tokens file.

## Page building

Pages use a single template (`templates/page-flexible.php`) that iterates the
flexible content field and includes the matching block partial. New blocks are
added by dropping a partial into `blocks/` and declaring the layout in
`inc/acf-blocks.php`.

Current block library:

- Hero with CTA
- Product family grid (links to product family CPT)
- Specification table (pulls spec rows from the selected product)
- Application use cases
- Quote request form (form 7 wrapper)
- FAQ accordion
- Testimonial carousel
- Gallery
- Content + image split
- Location / suburb landing block

## Custom post types

- `product_family` - a category of timber (e.g. "Blackbutt", "Spotted Gum")
- `product` - individual SKUs under a family
- `application` - use cases / industries (flooring, joinery, decking)
- `location` - suburb landing pages for local SEO

## SEO

- Per-page editable `<title>`, meta description, and canonical
- JSON-LD Organization schema emitted site wide
- JSON-LD Product schema emitted on product singles
- XML sitemap generated on save via a transient-backed generator
- Robots.txt served from theme to keep hosting provider changes safe
- 301 redirect map loaded from `inc/redirects.php` (key-value array)

## Performance

- Images are delivered via `wp_get_attachment_image` with srcset and lazy loading
- CSS is compiled once and fingerprinted for cache busting
- No page builder runtime, no bloated plugin stack

## Local development

```bash
wp-env start
wp-env run cli wp plugin install advanced-custom-fields-pro --activate
wp-env run cli wp theme activate blackwood-timber
```

## Deployment

The theme is deployed via SFTP or git-to-server. No database in the repo; content
migration is handled with a WP-CLI export script in `bin/export-content.sh`.
