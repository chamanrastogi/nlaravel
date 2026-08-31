<?php

declare(strict_types=1);

namespace App\Admin\Http\Middleware;

use App\Admin\Services\Permission\AdminAuthorizationService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class AuthorizeAdminResource
{
    public function __construct(
        private readonly AdminAuthorizationService $authorizer,
    ) {}

    /**
     * @param  string  $action  e.g. index, show, store, update, destroy,
     *                          restore, force-delete, bulk-delete, export
     */
    public function handle(Request $request, Closure $next, string $action): Response
    {
        $resource = (string) $request->route('resource');

        $this->authorizer->authorize($request->user(), $resource, $action);

        return $next($request);
    }
}
