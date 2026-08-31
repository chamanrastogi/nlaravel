<?php

declare(strict_types=1);

namespace App\Admin\Contracts;

use App\Admin\DTOs\ResourceDefinition;

interface AdminResource
{
    /**
     * Return the full, resolved definition of this admin resource.
     */
    public function definition(): ResourceDefinition;

    /**
     * The fully-qualified model class this resource manages.
     */
    public function model(): string;
}
