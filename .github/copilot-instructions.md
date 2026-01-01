# Copilot Instructions — pos-by-atif

Purpose: give AI coding agents immediate, actionable knowledge to work productively in this Laravel-based POS codebase.

Quick orientation
- Framework: Laravel (lightweight custom skeleton). Major app code lives under `app/Http/Controllers`, models in `app/Models`, views in `resources/views`, routes in `routes/web.php`.
- Database: Migrations are in `database/migrations`. Models often rely on mass assignment (`$fillable`) rather than guarded attributes.
- Frontend: Blade templates using Tailwind (via CDN in templates). Minimal JS added inline in views (no build step required currently).

Architecture & important files
- `routes/web.php` — primary route declarations. Uses `Route::resource` for controllers (e.g., `products`, `sales`). Adding a resource route expects the controller to implement typical resource methods (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`).
- `app/Http/Controllers/*Controller.php` — controllers follow Laravel convention; controller methods sometimes return JSON for AJAX when `wantsJson()` or `ajax()` detected.
  - Example: `app/Http/Controllers/ProductController.php` supports both full-page redirects and JSON responses for create/update/delete.
- `app/Models/*` — Eloquent models; ensure `$fillable` is present for mass-assignment used in controllers.
- `resources/views/layouts/app.blade.php` — main layout; includes `components.sidebar` so most views should `@extends('layouts.app')` to get consistent sidebar/navigation.
- `resources/views/components/*` — Blade components used across views (e.g., `sidebar.blade.php`, `sidebar-link.blade.php`).

Project-specific conventions
- Views: Prefer `@extends('layouts.app')` and place page content inside `@section('content')` so the sidebar and layout chrome are consistent.
- Routes: Resourceful controllers are used; if you add a new `Route::resource(...)`, implement the full set of resource methods (or return 404 for unneeded ones). The project expects `index` to exist if a resource route is declared.
- AJAX behavior: Controllers often check `if ($request->wantsJson() || $request->ajax())` and return JSON; client code uses `fetch` with CSRF token included via `<meta name="csrf-token">` present in the layout. Use these patterns for new endpoints.
- Inline JS: Small behaviors (add/edit/delete) are implemented via vanilla JS in Blade files — keep dependencies minimal and avoid introducing a build step unless necessary.

Developer workflows & commands
- Basic checks and local dev (assumes PHP/Composer/Artisan available):
  - `composer install` — install PHP dependencies
  - `php artisan migrate` — run migrations (create DB before running)
  - `php artisan serve` — run local dev server
  - `php -l <file>` — quick PHP lint check for edited files
  - `php artisan route:list` — verify routes
- Tests: repository includes `phpunit.xml`; run `vendor/bin/phpunit` if tests are present.

Patterns to follow when editing/adding code
- Controllers: Keep JSON and full-page (redirect) flows consistent. If supporting AJAX endpoints, return JSON on `wantsJson()` and maintain redirect on normal requests.
- Views: When adding pages, extend `layouts.app` rather than duplicating sidebar or layout markup.
- Models: Define `$fillable` for fields used in `Model::create($data)` or `$model->update($data)`.
- CSRF: All AJAX calls must include `X-CSRF-TOKEN` header using the layout meta tag.

Files to review when making changes
- `routes/web.php` — ensure named routes used by `x-sidebar-link` exist or update component usage
- `resources/views/layouts/app.blade.php` — layout chrome and `csrf-token` meta
- `resources/views/components/sidebar-link.blade.php` — component used by many views; changing it affects navigation everywhere
- `app/Http/Controllers/*Controller.php` and `app/Models/*` — ensure consistency between controller validations and model fillables

Examples (copy-paste patterns)
- Return JSON from controller when request is AJAX:

    if ($request->wantsJson() || $request->ajax()) {
        return response()->json($model, 201);
    }

- Client-side fetch with CSRF header in Blade:

    const resp = await fetch(url, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      body: formData
    });

When to open a PR vs commit directly
- Prefer small, focused PRs for changes affecting routes, controllers, models, or shared components (sidebar, layout). Local changes to a single page for experimentation can be committed directly.

Missing pieces and unknowns (ask before proceeding)
- Database connection details and environment setup (DB name/driver) are not present in the repo; confirm `.env` values before running migrations.
- No JS bundler or NPM build currently enforced — if you introduce frontend tooling, update `package.json` and `vite.config.js` accordingly.

If anything in this document is unclear or you want me to expand examples (e.g., create a modal-based edit UI, add API docs, or generate missing migrations), tell me which area to expand and I will update the instructions.