<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects;

use Illuminate\Support\Facades\Storage;
use Spatie\DataTransferObject\DataTransferObject;

final class FileDocument extends DataTransferObject
{
    public string $contents;

    public ?string $filename;

    public string $name;

    public static function fromModel(string $path): self
    {
        return new self([
            'name' => 'file',
            'filename' => basename($path),
            'contents' => Storage::get($path),
        ]);
    }
}
