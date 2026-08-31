<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Routing
    |--------------------------------------------------------------------------
    */
    'route_prefix' => env('ADMIN_ROUTE_PREFIX', 'admin'),

    'api_prefix' => env('ADMIN_API_PREFIX', 'api/admin'),

    'enable_routes' => env('ADMIN_ENABLE_ROUTES', true),

    'middleware' => [
        'api',
        'auth:sanctum',
    ],

    'guard' => env('ADMIN_GUARD', 'sanctum'),

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */
    'pagination' => [
        'default' => 20,
        'max' => 100,
    ],

    /*
    |--------------------------------------------------------------------------
    | Resources
    |--------------------------------------------------------------------------
    |
    | Explicitly declared admin resources. Each entry is a fully-qualified
    | AdminResource definition class or an array. When empty, resources are
    | auto-detected from the database.
    |
    */
    'resources' => [],

    /*
    |--------------------------------------------------------------------------
    | Resource Overrides
    |--------------------------------------------------------------------------
    |
    | Manually override auto-detected resource metadata. Keys are table names.
    | Each entry can set label, searchable, sortable, filterable, per_page,
    | hidden fields, and more. These are merged over detected definitions and
    | preserved by `admin:sync`.
    |
    */
    'resource_overrides' => [],

    /*
    |--------------------------------------------------------------------------
    | Excluded Tables
    |--------------------------------------------------------------------------
    |
    | Infrastructure tables that should never become admin resources.
    |
    */
    'excluded_tables' => [
        'migrations',
        'jobs',
        'job_batches',
        'failed_jobs',
        'cache',
        'cache_locks',
        'sessions',
        'password_reset_tokens',
        'personal_access_tokens',
        'model_has_permissions',
        'model_has_roles',
        'role_has_permissions',
        'admin_modules',
        'admin_menu_items',
        'admin_activity_logs',
    ],

    /*
    |--------------------------------------------------------------------------
    | Permissions
    |--------------------------------------------------------------------------
    */
    'permissions' => [
        'auto_generate' => true,
        'enforce_rbac' => env('ADMIN_ENFORCE_RBAC', true),
        'super_admin_role' => env('ADMIN_SUPER_ADMIN_ROLE', 'Super Admin'),
        'guard_name' => 'sanctum',
        'use_spatie' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Activity Logging
    |--------------------------------------------------------------------------
    */
    'activity_log' => [
        'enabled' => true,
        'track' => [
            'login', 'logout', 'create', 'update', 'delete', 'restore', 'force_delete',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Media
    |--------------------------------------------------------------------------
    */
    'media' => [
        'disk' => env('ADMIN_MEDIA_DISK', 'local'),
        'max_file_size' => env('ADMIN_MEDIA_MAX_SIZE', 2048),
        'allowed_mimes' => [
            'image/jpeg', 'image/png', 'image/webp', 'image/gif',
            'application/pdf', 'text/plain', 'application/zip',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Field Type Mappings
    |--------------------------------------------------------------------------
    |
    | Maps database column types to admin field types.
    |
    */
    'field_types' => [
        'string' => 'text',
        'text' => 'textarea',
        'longText' => 'textarea',
        'mediumText' => 'textarea',
        'integer' => 'number',
        'bigInteger' => 'number',
        'smallInteger' => 'number',
        'tinyInteger' => 'number',
        'unsignedBigInteger' => 'number',
        'boolean' => 'boolean',
        'date' => 'date',
        'dateTime' => 'datetime',
        'dateTimeTz' => 'datetime',
        'timestamp' => 'datetime',
        'time' => 'time',
        'decimal' => 'decimal',
        'float' => 'decimal',
        'double' => 'decimal',
        'json' => 'json',
        'jsonb' => 'json',
        'enum' => 'select',
        'foreignId' => 'relation',
    ],

    /*
    |--------------------------------------------------------------------------
    | Soft Deletes
    |--------------------------------------------------------------------------
    */
    'soft_delete_column' => 'deleted_at',
    'timestamps' => ['created_at', 'updated_at'],
];
