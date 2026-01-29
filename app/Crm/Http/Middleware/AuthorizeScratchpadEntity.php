<?php

declare(strict_types=1);

namespace App\Crm\Http\Middleware;

use App\Crm\Enums\ScratchpadEntityType;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Pipeline\Pipeline;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class AuthorizeScratchpadEntity
{
    public function __construct(
        private readonly Pipeline $pipeline,
    ) {}

    /**
     * Handle an incoming request.
     *
     * Resolves the entity from route parameters, sets it on the route for
     * existing middleware, then runs the appropriate middleware stack via Pipeline.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (is_null($route = $request->route())) {
            return $next($request);
        }

        $entityType = $this->resolveEntityType($route->parameter('scratchpadEntity'));

        throw_if(
            ! is_string($entityId = $route->parameter('id')),
            new NotFoundHttpException('Scratchpad entity id not resolvable from route.')
        );

        $entity = $entityType->resolve($entityId);
        // Set entity on route parameters so existing middleware can find it
        $route->setParameter($entityType->routeParam(), $entity);

        // Run the appropriate middleware stack via Pipeline
        return $this->pipeline
            ->send($request)
            ->through($entityType->middleware())
            ->then(function (Request $request) use ($next, $entity, $route, $entityType) {
                $route->forgetParameter($entityType->routeParam());
                $route->forgetParameter('id');
                $route->forgetParameter('scratchpadEntity');
                // Set resolved entity for controllers in group
                $route->setParameter('entity', $entity);

                return $next($request);
            });
    }

    private function resolveEntityType(string|object|null $scratchpadEntity): ScratchpadEntityType
    {
        throw_unless(is_string($scratchpadEntity), new NotFoundHttpException(
            'Scratchpad entity type not resolvable from route.'
        ));

        return ScratchpadEntityType::tryFrom($scratchpadEntity)
            ?? throw new NotFoundHttpException('Invalid scratchpad entity type.');
    }
}
