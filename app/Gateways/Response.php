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

    private ?int $restoreSeed = null;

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

    public function setRestoreSeed(int $seed): static
    {
        $this->restoreSeed = $seed;

        return $this;
    }

    public function status(): int
    {
        return $this->status;
    }

    /**
     * Restore the faker seed to the value set by the registry, if one was provided.
     *
     * Call this at the end of data() in responses that perform their own internal
     * re-seeding, to prevent mt_rand() state pollution for subsequent responses
     * in the same test execution cycle.
     */
    protected function restoreSeed(): void
    {
        if ($this->restoreSeed !== null) {
            $this->faker->seed($this->restoreSeed);
        }
    }
}
