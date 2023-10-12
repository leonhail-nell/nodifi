<?php

declare(strict_types=1);

namespace App\Documents\Contracts;

interface Document
{
    /**
     * @return string A human-readable document name (without an extension).
     */
    public function name(): string;

    /**
     * @return array The mapped data that is required to render this document.
     */
    public function data(): array;
}
