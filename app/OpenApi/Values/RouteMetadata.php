<?php

declare(strict_types=1);

namespace App\OpenApi\Values;

use App\OpenApi\Attributes\Authentication;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Routing\Route;
use Illuminate\Support\Collection;
use ReflectionClass;
use ReflectionMethod;

/**
 * @property \Illuminate\Support\Collection<array-key, \App\OpenApi\Attributes\Request> $requests
 * @property \Illuminate\Support\Collection<array-key, \App\OpenApi\Attributes\Response> $responses
 */
readonly class RouteMetadata
{
    public function __construct(
        public Route $route,
        public ReflectionClass $class,
        public ReflectionMethod $method,
        public Operation $operation,
        public Collection $requests,
        public Collection $responses,
        public ?Tag $tag = null,
        public ?Authentication $authentication = null,
    ) {
    }

    public static function fromRoute(Route $route)
    {
        [$class, $method] = explode('@', $route->action['uses']);

        $reflectionClass = new ReflectionClass($class);
        $reflectionMethod = $reflectionClass->getMethod($method);

        $reflectionOperationAttribute = $reflectionMethod->getAttributes(Operation::class)[0];
        $operationAttribute = $reflectionOperationAttribute->newInstance();

        $reflectionTagAttributes = $reflectionMethod->getAttributes(Tag::class);
        $tagAttribute = count($reflectionTagAttributes) ? $reflectionTagAttributes[0]->newInstance() : null;

        $reflectionAuthenticationAttributes = $reflectionMethod->getAttributes(Authentication::class);
        $authenticationAttribute = count($reflectionAuthenticationAttributes) ? $reflectionAuthenticationAttributes[0]->newInstance() : null;

        $reflectionRepsonseAttributes = $reflectionMethod->getAttributes(Response::class);
        $responseAttributes = collect($reflectionRepsonseAttributes)->map(fn ($attribute) => $attribute->newInstance());

        $reflectionRequestAttributes = $reflectionMethod->getAttributes(Request::class);
        $requestAttributes = collect($reflectionRequestAttributes)->map(fn ($attribute) => $attribute->newInstance());

        return new static(
            $route,
            $reflectionClass,
            $reflectionMethod,
            $operationAttribute,
            $requestAttributes,
            $responseAttributes,
            $tagAttribute,
            $authenticationAttribute
        );
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\OpenApi\Attributes\Request|\App\OpenApi\Attributes\Response>
     */
    public function requestsAndResponses(): Collection
    {
        return $this->requests->concat($this->responses);
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\OpenApi\Values\Schema>
     */
    public function schemas(): Collection
    {
        return $this
            ->requestsAndResponses()
            ->flatMap(fn ($attribute) => $attribute->schemas());
    }
}
