# Oakter Studio AC Homepage Handoff

This package contains only the Studio AC homepage updates.

Included files:

- `resources/views/website/index.blade.php`
- `resources/views/website/partials/header.blade.php`
- `resources/views/website/partials/footer.blade.php`
- `resources/css/website.css`
- `resources/js/app.js`

Integration:

1. Copy the files into the matching paths in the Laravel project.
2. Reconcile any newer website changes before replacing a file.
3. Run `npm run build`.
4. Run `php artisan optimize:clear`.

This package intentionally excludes Retail Outlets, dealer data, and route changes.
