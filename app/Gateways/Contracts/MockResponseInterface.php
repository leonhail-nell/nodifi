<?php

declare(strict_types=1);

namespace App\Gateways\Contracts;

interface MockResponseInterface
{
    public function data(): array;

    /**
     * @return array<array-key, string>
     */
    public function headers(): array;

    /**
     * Get the priority for this response handler.
     *
     * Higher numbers = higher priority (checked first).
     * Used to resolve conflicts when multiple handlers can handle the same request.
     */
    public function priority(): int;

    /**
     * Set the seed to restore after data() generation completes.
     *
     * Called by the registry after seeding for the response, so that responses
     * which do their own internal re-seeding can restore the registry seed once
     * done, preventing global mt_rand() state pollution between responses.
     */
    public function setRestoreSeed(int $seed): static;

    public function shouldHandle(): bool;

    public function status(): int;
}
