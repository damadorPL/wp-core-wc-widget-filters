# Changelog

## Version 1.3.4

- Fixed fatal `TypeError` in `get_current_term_slug()` when `get_queried_object()` returns `null` or a non-term object on taxonomy queries.
- Safely verify `\WP_Term` instances and handle `WP_Error` in `get_current_page_url()`, `print_category_filter()`, and `print_attributes_filter()`.

## Version 1.3.3

- Fixed promotion filter giving zero results for variable products: `wc_product_meta_lookup.onsale` only reflects a variable product's own sale fields, not its variations', so the filter now uses `wc_get_product_ids_on_sale()` (which correctly resolves variable parents with an on-sale variation) instead of the raw lookup column.
- Added the per-option product count to the availability filter, which the template requires now that it actually renders (see 1.3.2).

## Version 1.3.2

- Fixed the promotion filter not actually filtering products (`filter_promotion` was never wired into the product query).
- Fixed a PHP warning in the availability filter template caused by a data-shape mismatch with `print_availability_filter()`.

## Version 1.3.1

- Added support for the Woo product visibility field.

## Version 1.3

- Implemented price filter independent of jquery-ui
- Fixed warning with defer script loading

## Version 1.2.3

- Claude.md and agents support
- Fixed the attribute filter for nested categories.

## Version 1.2.2

- Added filter for the parent object in the category filter

## Version 1.2.1

- Added availability filter query modification

## Version 1.2

- Added support for a new alternate category function from Module

## Version 1.1.2

- Added WCAG support
- Added js actions to filters

## Version 1.1.1

- Fix for promotion and category filter

## Version 1.1

- Added templates and styles for filters.

## Version 1.0.1

- Dependencies versioning

## Version 1.0

- Added filters widget
- Added settings page