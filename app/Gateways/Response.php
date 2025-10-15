<?php

declare(strict_types=1);

namespace App\Gateways;

use App\Gateways\Contracts\MockResponseInterface;
use Faker\Generator;
use Saloon\Http\PendingRequest;

abstract class Response implements MockResponseInterface
{
    abstract protected array $headers { get; }

    abstract protected int $status { get; }

    abstract protected int $priority { get; }

    public function __construct(
        protected Generator $faker,
        protected ?PendingRequest $request = null,
    ) {}

    public function headers(): array
    {
        return $this->headers;
    }

    public function priority(): int
    {
        return $this->priority;
    }

    public function status(): int
    {
        return $this->status;
    }
}
