<?php

declare(strict_types=1);

namespace App\Admin\Contracts;

/**
 * Analyses database/migrations and returns a normalized schema description.
 */
interface SchemaAnalyzer
{
    /**
     * @return array<int, array<string, mixed>> list of table descriptions
     */
    public function tables(): array;
}
