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

    public function shouldHandle(): bool;

    public function status(): int;
}
