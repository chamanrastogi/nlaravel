# Admin Engine — Reusable Admin API

A **backend-only** generic Admin engine that automatically turns your database into a configurable Admin API. Point it at a Laravel project, run two commands, and you get:

- **Auto-discovered resources** — every table becomes a CRUD resource with typed fields, search, filter, sort, and pagination.
- **Metadata endpoints** — serve field/relationship/permission/menu definitions so any frontend can build tables, forms, filters, and navigation without touching backend code.
- **RBAC** — roles, permissions, and user-role assignment backed by Spatie.
- **Activity logging** — auditable create/update/delete/login/logout events.

All source lives in `app/Admin/`. No frontend is shipped — the engine exposes APIs only.

## Architecture

- **`app/Admin/Actions/`** — orchestrates write operations (CRUD, login, RBAC assignment). Controllers stay thin; business logic lives here.
- **`app/Admin/Http/Requests/`** — Form Request classes for login, roles, permissions, role/permission assignment, media uploads, and user status.
- **`app/Admin/Services/`** — domain services (CRUD, query, module, menu, permission, relationship, activity, media, dashboard, authorization).
- **`app/Admin/Support/`** — schema analysis, field-type mapping, resource registry/DTOs.
- **`app/Admin/Http/Controllers/`** — thin HTTP controllers; generic CRUD is permission-gated by `AuthorizeAdminResource`.

---

## 1. Requirements & setup

| Requirement | Notes |
|---|---|
| PHP | 8.2+ (project tested on 8.4) |
| Laravel | 10+ (project uses 12) |
| laravel/sanctum | token authentication |
| spatie/laravel-permission | RBAC |
| Pest / PHPUnit | optional, for the included tests |

Host application changes the engine expects:

1. **`config/auth.php`** — a `sanctum` guard defined for the `sanctum` driver.
2. **`App\Models\User`** — uses the `HasApiTokens` trait.
3. **Provider registered** — `App\Admin\AdminServiceProvider::class` in `bootstrap/providers.php`.
4. Rebuild the autoloader after adding the package: `composer dump-autoload`.

---

## 2. Installation workflow

### 2.1 Install

```bash
php artisan admin:install
```

This is idempotent. It:

- publishes `config/admin.php` (skipped if it already exists),
- runs the engine migration (`admin_modules`, `admin_menu_items`, `admin_activity_logs`),
- creates the default roles/permissions,
- registers the `App\Admin\AdminServiceProvider` if missing.

If you use anonymous/detected resources, **run `php artisan migrate` first** so the engine can see your tables.

### 2.2 Analyze

```bash
php artisan admin:analyze
```

Scans the live database and prints the detected resources, column counts, and relationships. Tables listed in `config('admin.excluded_tables')` (Laravel infrastructure, Spatie pivot tables, and the engine's own tables) are marked `EXCLUDED`.

### 2.3 Sync

```bash
php artisan admin:sync
```

The command you run after schema changes. It re-analyzes the database, **upserts** each module in `admin_modules` (manually edited overrides are preserved), and backfills any missing `<resource>.<action>` permissions.

---

## 3. Configuration — `config/admin.php`

| Key | Default | Purpose |
|---|---|---|
| `route_prefix` | `admin` | web route prefix |
| `api_prefix` | `api/admin` | API URL prefix |
| `enable_routes` | `true` | master switch for route registration |
| `middleware` | `api`, `auth:sanctum` | API route middleware |
| `guard` | `sanctum` | auth guard |
| `pagination.default` | `20` | default rows per page |
| `pagination.max` | `100` | hard cap on `per_page` |
| `resources` | `[]` | explicit resource declarations / overrides |
| `excluded_tables` | see file | tables never exposed as resources |
| `permissions.auto_generate` | `true` | auto-create missing permissions on sync |
| `permissions.enforce_rbac` | `true` | enforce `<resource>.<action>` on all CRUD routes |
| `permissions.super_admin_role` | `Super Admin` | role that bypasses permission checks |
| `permissions.guard_name` | `sanctum` | Spatie permission guard |
| `permissions.use_spatie` | `true` | use Spatie RBAC backend |
| `resource_overrides` | `[]` | partial per-resource metadata overrides (label, filterable, …) |
| `activity_log.enabled` | `true` | enable activity logging |
| `activity_log.track` | list | which events are recorded |
| `media.disk` | `local` | upload disk |
| `media.max_file_size` | `2048` | max KB |
| `media.allowed_mimes` | list | allowlisted MIME types |
| `field_types` | map | DB column type → admin field type |
| `soft_delete_column` | `deleted_at` | soft-delete detection column |
| `timestamps` | list | `created_at`, `updated_at` |

### Customizing resources

Use `config('admin.resources')` to explicitly declare or override resources. You can either reference a class implementing `App\Admin\Contracts\AdminResource` or provide an array definition, e.g.:

```php
'resources' => [
    'users' => [
        'label'     => 'Users',
        'model'     => App\Models\User::class,
        'searchable' => ['name', 'email'],
        'sortable'   => ['id', 'name', 'created_at'],
        'filterable' => ['role', 'active'],
        'per_page'   => 25,
    ],
],
```

When `resources` is empty, everything is auto-detected from the database; the engine reuses existing Eloquent models when a matching class exists, otherwise it builds an anonymous model bound to the table.

**Partial overrides** are supported via `config('admin.resource_overrides')`, keyed by table name. Any subset of metadata is merged over the detected definition, e.g. to make a resource filterable without redefining it:

```php
'resource_overrides' => [
    'site_settings' => [
        'filterable' => ['id', 'site_title', 'email'],
        'per_page'   => 50,
    ],
],
```

---

## 4. Admin API reference

All routes are prefixed with `api/admin` and protected by `auth:sanctum`. Authentication is described in §4.1.

### 4.1 Authentication

| Method | URI | Purpose |
|---|---|---|
| `POST` | `/auth/login` | issue a Sanctum token |
| `POST` | `/auth/logout` | revoke the current token |

Login example:

```bash
curl -X POST http://localhost/api/admin/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"secret"}'
```

```json
{
  "success": true,
  "message": "Logout successful.",
  "data": { "token": "1|abc...", "user": { "id": 1, "name": "Admin" } }
}
```

Use the returned token on every other call:

```bash
curl http://localhost/api/admin/modules \
  -H "Authorization: Bearer 1|abc..."
```

### 4.2 Metadata

| Method | URI | Purpose |
|---|---|---|
| `GET` | `/config` | engine global config (pagination, media, field types, etc.) |
| `GET` | `/dashboard` | dashboard summary (per-resource counts, totals, recent activity) |
| `GET` | `/modules` | all active modules |
| `GET` | `/modules/{module}` | a single module definition |
| `GET` | `/modules/{module}/fields` | field definitions for a module |
| `GET` | `/modules/{module}/relationships` | relationship definitions for a module |
| `GET` | `/modules/{module}/permissions` | permissions for a module |
| `GET` | `/permissions` | all permissions |
| `GET` | `/menu` | menu structure |
| `GET` | `/activity-logs` | recent activity history |

### 4.3 Generic CRUD

| Method | URI | Purpose |
|---|---|---|
| `GET` | `/{resource}` | list (with query params, §4.4) |
| `POST` | `/{resource}` | create |
| `GET` | `/{resource}/{id}` | show one |
| `PUT` / `PATCH` | `/{resource}/{id}` | update |
| `DELETE` | `/{resource}/{id}` | soft delete (if the table supports it) |
| `POST` | `/{resource}/{id}/restore` | restore a soft-deleted record |
| `POST` | `/{resource}/{id}/force-delete` | permanent delete |
| `GET` | `/{resource}/export` | stream a CSV export (`resource.export`) |
| `POST` | `/{resource}/bulk-delete` | delete many (`ids` array) |
| `POST` | `/{resource}/bulk-restore` | restore many (`ids` array) |
| `POST` | `/{resource}/bulk-update` | update many (`ids` + payload) |

`{resource}` is the **table name** (e.g. `users`, `site_settings`).

### 4.4 Query parameters (list endpoint)

Only fields whitelisted for the module are ever honored — unknown columns/models are rejected.

| Param | Example | Purpose |
|---|---|---|
| `search` | `?search=jane` | full-text-style search across searchable fields |
| `sort` | `?sort=created_at` | sort field |
| `direction` | `?direction=desc` | `asc` / `desc` |
| `per_page` | `?per_page=50` | pagination (capped at `pagination.max`) |
| `include` | `?include=author,tags` | eager-load only the given relations (comma-separated) |
| `filter[...]` | `?filter[status]=active` | exact filter (scalar) |
| `filter[f][]` | `?filter[id][]=1&filter[id][]=3` | `whereIn` |
| `filter[f][op]` | `?filter[price][gte]=10` | operator filters: `eq`, `ne`, `gt`, `gte`, `lt`, `lte`, `like`, `starts_with`, `ends_with`, `in`, `notin`, `between`, `null` |
| `trashed` | `?trashed=only` | `only` / `with` for soft-deleted records |

Only fields whitelisted in the module's `filterable`/`sortable`/`searchable` metadata are honored; unknown columns, operators, and relationships are ignored.

### 4.5 RBAC

| Method | URI | Purpose |
|---|---|---|
| `GET` | `/roles` | list roles |
| `POST` | `/roles` | create role |
| `PUT` | `/roles/{id}` | update role |
| `DELETE` | `/roles/{id}` | delete role |
| `POST` | `/roles/{id}/permissions` | assign permissions to a role |
| `GET` | `/users` | list users |
| `GET` | `/users/{id}` | show user |
| `POST` | `/users/{id}/roles` | assign roles to a user (e.g. `["roles": ["Admin"]]`) |
| `PUT` | `/users/{id}/roles` | update a user's role |
| `POST` | `/users/{id}/permissions` | grant direct permissions to a user |
| `PUT` | `/users/{id}/status` | activate / deactivate a user |
| `GET` | `/permissions` | list all permissions |
| `POST` | `/permissions` | create a permission |

### 4.6 Media

| Method | URI | Purpose |
|---|---|---|
| `POST` | `/media` | generic upload (validated against `media.allowed_mimes`) |
| `POST` | `/media/image` | image-specific upload |

---

## 5. Response envelope

### Success

```json
{
  "success": true,
  "message": "Request successful.",
  "data": { }
}
```

### Collection

```json
{
  "success": true,
  "message": "Request successful.",
  "data": [ ],
  "meta": { "page": 1, "per_page": 20, "total": 120, "last_page": 6 }
}
```

### Error / validation

```json
{
  "success": false,
  "message": "Validation failed.",
  "errors": { "email": ["The email field is required."] }
}
```

---

## 6. Authorization & security

### RBAC enforcement (enabled by default)

Every generic CRUD route is gated against a Spatie permission: `GET`/`show` → `view`, `POST` → `create`, `PUT`/`PATCH` → `update`, `DELETE` → `delete`, `export` → `export`. `restore`/`force-delete`/`bulk-*` map to `delete`/`update`. A user missing the permission receives `403` (see `<resource>.<action>`).

- Toggle enforcement with `admin.permissions.enforce_rbac`.
- A user holding the `admin.permissions.super_admin_role` (default `Super Admin`) bypasses all checks.
- Permissions are auto-generated by `admin:sync` (e.g. `users.view`, `users.create`, …).
- Role/permission/status changes are recorded in the activity log (`role_changes`, `permission_changes`, `status_change`, `login`, `logout`).

### Rate limiting

`auth/login` is throttled to `5/min`. All other admin routes are throttled to `60/min`. Each resource route additionally runs the `admin.authorize` middleware.

### Other security controls

- Only modules registered in the engine are routable; unknown resource names return `404`.
- Client-supplied column, model, and relationship names are never used blindly — search/filter/sort are resolved against the module's whitelisted metadata; attempts to inject unauthorized fields/operators are rejected.
- Every request is authenticated via `auth:sanctum`.
- File uploads are size- and MIME-limited by `config('admin.media')`.
- Infrastructure, pivot, and engine tables are excluded by default.

---

## 7. Working with a fresh database

1. `php artisan migrate` — create your application tables.
2. `php artisan admin:install` — publish config, migrate engine tables, seed roles.
3. `php artisan admin:sync` — detect modules and generate permissions.
4. `php artisan admin:analyze` — review what was detected.

Because the engine reads the live schema, adding a table and re-running `admin:sync` exposes it automatically.

---

## 8. Testing

The engine ships with a Pest feature suite at `tests/Feature/`:

```bash
php artisan test tests/Feature
```

Coverage includes authentication, metadata endpoints, generic CRUD, search/filter/sort/pagination (including operator filters and `?include=`), RBAC enforcement (allow/deny/super-admin bypass), CSV export, dashboard, and activity logging. Tests run on an in-memory SQLite database (see `phpunit.xml`).

Code style:

```bash
php vendor/bin/pint app/Admin
```

### Coverage

`php artisan test --coverage --min=85` requires a coverage driver (Xdebug or PCOV) installed in PHP. This project's CI/scripts assume one is available:

```bash
composer test:coverage
```

Lint + test:

```bash
composer test:lint
```

---

## 9. Troubleshooting

| Symptom | Fix |
|---|---|
| `401` on every request | Send the `Authorization: Bearer <token>` header from login |
| `Route [resource] not found` | The table isn't a registered module; check `admin:analyze` output |
| "Permissions ensured … 0 created" on install | Roles/permissions were already seeded — run again after `php artisan db:seed` if you expect initial data |
| Wrong database analysed | Engine reads the app's default DB connection; point `.env` `DB_DATABASE` at the target schema |
| Empty analysis on SQLite | The engine falls back to unscoped `Schema::getTables()` automatically |
| `Field 'group_name'` has no default | Permission records default `group_name` to the resource name automatically |

---

## 10. Smoke test (quick verify)

```bash
# 1. login
TOKEN=$(curl -s -X POST http://localhost/api/admin/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"secret"}' | jq -r .data.token)

# 2. list detected modules
curl -s http://localhost/api/admin/modules -H "Authorization: Bearer $TOKEN"

# 3. list records of a resource
curl -s "http://localhost/api/admin/users?per_page=10" -H "Authorization: Bearer $TOKEN"
```
