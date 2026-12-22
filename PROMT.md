Convert this static HTML website into a complete custom WordPress theme.
Source: PASTE YOUR GITHUB HTML LINK/ATTACHED YOUR HTML
Only read from GitHub. Do not push or change anything there.
If you cannot access the source, stop and tell me. Do not guess its content.

ALREADY ACTIVE: ACF PRO, Classic Editor, Contact Form 7.

For theme inspiration(for output theme structure[read only, don't push anything here or get any design inspiration from it, just theme required skeleton]): https://github.com/iamshimantadas/Custom-WordPress-Theme-Claude-Ref

1. ANALYZE
Read all HTML pages fully, shared header/footer once. Do not read minified,
vendor or image files, only copy them. Decide pages, sections, fields, post
types, common sections and relations. Show a short summary, then continue.

2. THEME STRUCTURE
- assets/     : CSS, JS, fonts and design files used on the live site
- inc/        : small permanent PHP files
- demo-import/: acf-json/, original HTML, content images, content data and
                ALL importer code. Deleted after import.
- No acf-json/ folder in the theme root.

3. ACF STORED IN THE DATABASE
- Define field groups, post types, taxonomies and options pages as ACF JSON
  files in demo-import/acf-json/.
- The importer must import each one into the database with ACF's import
  functions, not just load it from JSON. All must be editable in ACF admin.
- Do NOT use register_post_type, register_taxonomy, acf_add_options_page,
  acf_add_local_field_group or any acf-json load/save path filter.
- Verify every item exists in the database before reporting setup complete.
  If anything fails, show an admin notice saying do not delete demo-import/.

4. TEMPLATES
- Keep design, classes and responsiveness unchanged.
- Every section uses get_field, and have_rows for repeated items. Empty or
  missing values must never cause a PHP error.
- One ACF Tab per section, in page order.
- Common sections and header/footer on ACF Options pages.
- Post Object for related content where suitable.
- Simple wp_nav_menu, no complex mega menu code.
- Do not convert forms; add a Contact Form 7 shortcode field instead.

5. AUTO SETUP on activation
Import ACF first, then create pages, assign templates, set home page and
permalinks, create posts, entries and menus, import content images to the
Media Library, and fill all fields. Running again must not duplicate content
or overwrite my edits.

6. SAFE TO DELETE
No require, include, file path or image URL outside demo-import/ may depend on
it. Load the importer only if the file exists.

7. DELIVER
Check PHP, JSON and field names. If possible, test on a clean WordPress, delete
demo-import/, then test every page, post type, options page and ACF edit screen
again. Give me one installable theme zip and state what was and was not tested.

