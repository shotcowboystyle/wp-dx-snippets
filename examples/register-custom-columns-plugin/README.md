# Register Custom Columns Example Plugin

Example plugin showing how to use
[`shotcowboystyle/wp-register-columns`](../../packages/wp-register-columns) in your own
WordPress plugin, plus
[`shotcowboystyle/wp-edd-registrars`](../../packages/wp-edd-registrars) for Easy Digital
Downloads' own tables. Read `register-custom-columns-plugin.php` top to bottom;
it is the documentation.

## Installation

```bash
cd wp-content/plugins
git clone git@github.com:shotcowboystyle/register-custom-columns-plugin.git
cd register-custom-columns-plugin
composer install
```

## What it registers

| Screen                     | Example                                                                                                         |
| -------------------------- | --------------------------------------------------------------------------------------------------------------- |
| Posts / Pages              | `thumbnail` image column (featured image), sortable `review_date` meta column                                   |
| Posts                      | "Review overdue / upcoming" list filter, "Clear review date" bulk action, ajax "Feature / Unfeature" row action |
| Comments                   | `word_count`                                                                                                    |
| Categories / Tags          | `color` swatch, sortable `membership_level`                                                                     |
| Media                      | `file_size`, `file_type`                                                                                        |
| Users                      | sortable numeric `points`                                                                                       |
| EDD discounts (EDD active) | `earnings`                                                                                                      |
| EDD customers (EDD active) | `avg_order_value`                                                                                               |
| EDD orders (EDD active)    | `purchased` (top item, "+ N more", tooltip)                                                                     |

## Things worth copying

- A column with a `meta_key` hands `display_callback` `( $value, $object_id )`;
  one without hands it `( $object_id )`. EDD tables hand it the row object.
- `numeric => true` on a sortable number column, or 9 sorts after 10.
- Register on `init`, not at file load, so labels can be translated.

## License

GPL-2.0-or-later
