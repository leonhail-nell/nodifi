<?php

declare(strict_types=1);

namespace App\Data;

final class FileDownloadData extends Data
{
    public function __construct(
        public string $uri,
    ) {}

    public static function fromUri(string $uri): self
    {
        return new self(
            uri: $uri,
        );
    }
}
