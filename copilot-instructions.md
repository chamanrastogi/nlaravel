# Project Guidelines

This repository is a Laravel 12 application running on Laravel Herd with Livewire, Breeze, Sanctum, and Pest.
These guidelines are intended for project development, code style, and Boost integration.

## Installs
- Run `composer install` to install PHP dependencies.
- Run `npm install` to install frontend dependencies.
- Run `npm run build` or `composer run dev` when assets need to be rebuilt.
- Do not change dependency versions in `composer.json` or `package.json` without approval.

## Preferred workflow
- Use `php artisan list` or `mcp_laravel-boost_list-artisan-commands` to inspect available Artisan commands.
- Use `mcp_laravel-boost_search-docs` for Laravel, Livewire, Pest, and package-specific documentation.
- Use `mcp_laravel-boost_tinker` for safe debug queries, model checks, and quick application inspection.
- Use `vendor/bin/pint --format agent` to format PHP code before finalizing changes.
- Verify behavior with `php artisan test --compact` or targeted test files.

## Laravel conventions
- Follow the existing directory structure; do not create new top-level folders without approval.
- Use Eloquent models, relationships, and eager loading. Avoid raw `DB::` queries unless required.
- Validate request data in Form Request classes, not inline in controllers.
- Use constructor property promotion in PHP 8 where appropriate.
- Always use explicit parameter and return type declarations.
- Never use `env()` outside configuration files; use `config()` in application code.
- Prefer named routes and `route()` for URL generation.

## Authorization and security
- Use Laravel authorization gates, policies, or `authorize()` in Form Requests.
- Keep route protection and middleware configuration in `bootstrap/app.php` or the route files.
- Protect against mass assignment with `$fillable` or `$guarded` on models.

## Frontend and Livewire
- Livewire components should have a single root element.
- Use `wire:loading`, `wire:dirty`, and `wire:key` in loops for reliable behavior.
- If the UI does not reflect changes, run `npm run dev` or `npm run build`.

## Testing
- Write Pest tests for both happy paths and failure cases.
- Use model factories and avoid manual database setup when possible.
- Assert response behavior with expressive methods like `assertForbidden`, `assertNotFound`, and `assertSuccessful`.

## Boost configuration
- This file is referenced from `boost.json` under `guidelines`.
- Keep these rules project-specific and aligned with the existing Laravel application style.
