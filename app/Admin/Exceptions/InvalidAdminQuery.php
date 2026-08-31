<?php

declare(strict_types=1);

namespace App\Admin\Exceptions;

use Symfony\Component\HttpKernel\Exception\HttpException;

final class InvalidAdminQuery extends HttpException
{
    public function __construct(string $message = 'Invalid admin query.')
    {
        parent::__construct(422, $message);
    }
}
