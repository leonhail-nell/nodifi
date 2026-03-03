<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake;

use App\Gateways\Contracts\MockResponseInterface;
use App\Gateways\Contracts\ResponseRegistryInterface;
use Faker\Generator;
use Saloon\Enums\Method;
use Saloon\Http\PendingRequest;

class SalesforceResponseRegistry implements ResponseRegistryInterface
{
    /** @var array<class-string<\App\Gateways\Contracts\MockResponseInterface>> */
    private array $responses = [
        // Auth responses (highest priority for specific cases)
        Responses\AuthExpiredResponse::class,
        Responses\AuthInvalidResponse::class,
        Responses\AuthSuccessResponse::class,

        // Query responses
        Responses\ContactMultipleResponse::class,
        Responses\ContactSingleResponse::class,
        Responses\AccountMultipleResponse::class,
        Responses\AccountSingleResponse::class,
        Responses\LeadSingleResponse::class,
        Responses\UserSingleResponse::class,
        Responses\EmptyResultsResponse::class,

        // CRUD responses
        Responses\CreateErrorResponse::class,
        Responses\CreateSuccessResponse::class,
        Responses\UpdateErrorResponse::class,
        Responses\UpdateSuccessResponse::class,

        // Error responses
        Responses\InternalServerErrorResponse::class,
        Responses\UnknownErrorResponse::class,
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
            ->sortBy(fn (MockResponseInterface $response) => $response->priority())
            ->first->shouldHandle();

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
