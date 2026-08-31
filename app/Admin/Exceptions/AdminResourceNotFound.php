<?php

declare(strict_types=1);

namespace App\Admin\Exceptions;

use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class AdminResourceNotFound extends NotFoundHttpException
{
    public function __construct(string $resource)
    {
        parent::__construct("Admin resource [{$resource}] is not registered.");
    }
}
