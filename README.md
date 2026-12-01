# Intellea website (WordPress)

WordPress site for **Intellea**, the Work & Learn software training institute in Chennai.
The custom theme is in `wp-content/themes/intellea` (dark design with 3D WebGL scenes built on Three.js).

## What is not in this repository

| Left out | Why | How to get it |
|---|---|---|
| `wp-config.php` | Database password and secret keys | Copy `wp-config-sample.php` to `wp-config.php` and fill in your values |
| `wp-content/plugins/` | Third-party code | Install from the WordPress plugin directory or the vendor (the theme needs no plugins) |
| `wp-content/ai1wm-backups/` | Full backups, including the database | Keep backups outside Git |
| The database | Not stored in files | Export and import it with phpMyAdmin or WP-CLI |

## Set up locally (XAMPP)

1. Clone into `C:\xampp\htdocs\Auditing` (or any folder Apache serves).
2. Create a MySQL database and import a database export of the site.
3. Copy `wp-config-sample.php` to `wp-config.php` and set `DB_NAME`, `DB_USER`, `DB_PASSWORD`, `DB_HOST` and `$table_prefix` (the site uses `Au_`).
4. Open the site, then go to **Appearance → Themes** and activate **Intellea**.
5. Under **Settings → Permalinks**, use `/blog/%postname%`.

## Where things live in the theme

| Path | Contents |
|---|---|
| `templates/v2/` | Page templates: home, why, courses, course, placements, testimonials, contact, legal |
| `inc/v2/core.php`, `inc/v2/layout.php` | Shared components, header, footer, counselling modal |
| `assets/v2/site.css`, `site.js`, `scene.js` | Design system, behaviour and 3D scenes |
| `content/data/*.json` | Page content (one file per page; one per course in `courses/`) |
| `content/manifest.json` | Page routes and SEO titles and descriptions |
| `inc/leads.php` | Enquiry form handler (saved under **Dashboard → Enquiries**) and batch seats |
| `inc/settings.php` | **Settings → Intellea**: enquiry email, batch seats, popup, tracking |

Edit the JSON files in `content/data/` to change page text. Blog posts are edited normally in WordPress.
