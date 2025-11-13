<?php

declare(strict_types=1);

namespace App\Crm\Http\Middleware;

use App\Models\Crm\Collection;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthorizeCrmEntity
{
    /**
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  class-string<\App\Models\Crm\Individual|\App\Models\Crm\Organisation|\App\Models\Crm\Collection>  $entityClass
     */
    public function handle(Request $request, Closure $next, string $entityClass): Response
    {
        $user = $request->authenticatedUser();

        $entity = $request->route($this->mapEntityClassToRouteParameter($entityClass));

        throw_unless(
            condition: $this->isAuthorized($request, $user, $entityClass, $entity),
            exception: new AuthorizationException(),
        );

        return $next($request);
    }

    private function isAuthorized(
        Request $request,
        User $user,
        string $entityClass,
        Individual|Organisation|Collection|null $entity,
    ): bool {
        return match (true) {
            is_null($entity) && $request->getMethod() === Request::METHOD_GET => $user->can('viewAny', $entityClass),
            is_null($entity) => $user->can('create', $entityClass),
            filled($entity) && $request->getMethod() === Request::METHOD_GET => $user->can('view', $entity),
            default => $user->can('update', $entity),
        };
    }

    private function mapEntityClassToRouteParameter(string $entityClass): ?string
    {
        return match ($entityClass) {
            Individual::class => 'individual',
            Organisation::class => 'organisation',
            Collection::class => 'collection',
            default => null,
        };
    }
}
