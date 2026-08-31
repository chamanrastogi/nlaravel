<?php

declare(strict_types=1);

namespace App\Admin\Support;

use Illuminate\Support\Str;

/**
 * Resolves the most likely Eloquent model class for a given table name,
 * without assuming any model exists.
 */
final class ModelMetadataResolver
{
    /**
     * @var array<int, string>|null
     */
    private ?array $preparedModels = null;

    public function resolve(string $table): ?string
    {
        $candidates = [
            Str::studly(Str::singular($table)),
            Str::studly($table),
        ];

        foreach ($candidates as $candidate) {
            $class = 'App\\Models\\'.$candidate;
            if (class_exists($class)) {
                return $class;
            }
        }

        // Fall back to a namespaced default that may not exist yet; the CRUD engine
        // can generate an anonymous model if needed.
        $base = 'App\\Models\\'.Str::studly(Str::singular($table));

        return $base;
    }

    /**
     * Whether a real model class already exists for the table.
     */
    public function exists(string $table): bool
    {
        return $this->resolve($table) !== null && class_exists($this->resolve($table));
    }

    public function resolveByClass(string $class): ?string
    {
        if (! class_exists($class)) {
            return null;
        }

        $model = new $class;

        return $model->getTable();
    }

    /**
     * @return array<int, string>
     */
    public function allModelClasses(): array
    {
        if ($this->preparedModels !== null) {
            return $this->preparedModels;
        }

        $dir = app_path('Models');
        $models = [];

        if (is_dir($dir)) {
            foreach (glob($dir.'/*.php') ?: [] as $file) {
                $class = 'App\\Models\\'.pathinfo($file, PATHINFO_FILENAME);
                if (class_exists($class)) {
                    $models[] = $class;
                }
            }
        }

        return $this->preparedModels = $models;
    }
}
