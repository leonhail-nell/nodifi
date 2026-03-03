<?php

declare(strict_types=1);

namespace App\Autograb\Gateways\Fake;

use App\Gateways\Contracts\MockResponseInterface;
use App\Gateways\Contracts\ResponseRegistryInterface;
use Faker\Generator;
use Saloon\Enums\Method;
use Saloon\Http\PendingRequest;

class AutograbResponseRegistry implements ResponseRegistryInterface
{
    /** @var array<class-string<MockResponseInterface>> */
    private array $responses = [
        Responses\FacetsMakesResponse::class,
        Responses\FacetsModelsResponse::class,
        Responses\FacetsBadgesResponse::class,
        Responses\FacetsYearsResponse::class,
        Responses\FacetsGenericResponse::class,
        Responses\SearchVehiclesResponse::class,
        Responses\GetVehicleResponse::class,
        Responses\GetVehiclePhotosResponse::class,
    ];

    public function __construct(
        private Generator $faker,
    ) {}

    public function findResponse(PendingRequest $request): ?MockResponseInterface
    {
        $handler = collect($this->responses)
            ->map(fn (string $response) => app($response, [
                'faker' => $this->faker,
                'request' => $request,
            ]))
            ->sortByDesc(fn (MockResponseInterface $response) => $response->priority())
            ->first(fn (MockResponseInterface $response) => $response->shouldHandle());

        if ($handler === null) {
            return null;
        }

        $seed = crc32(sha1(json_encode(
            $request->getMethod() === Method::GET ? ($request->query()->all() ?: []) : ($request->body()?->all() ?: [])
        ) ?: ''));

        $this->faker->seed($seed);

        return $handler->setRestoreSeed($seed);
    }
}
