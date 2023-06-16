<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\DataTransferObject\DataTransferObject;

final class SubmitDocument extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Money3\DataTransferObjects\FileDocument[] */
    public array $files;

    public static function fromFiles(string $path): self
    {
        return new self([
            'files' => [FileDocument::fromModel($path)],
        ]);
    }

    private static function collectFiles(string $appGuid): array
    {
        return collect(Storage::allFiles("files/{$appGuid}"))
            ->filter(fn ($file) => Str::startsWith(basename($file), 'money-3'))
            ->map(fn (string $path) => FileDocument::fromModel($path))
            ->toArray();
    }

    public function withLoanId(string $loanId)
    {
        $this->files = array_merge($this->files, [
            [
                'name' => 'loanId',
                'contents' => $loanId,
            ],
        ]);

        return $this;
    }
}
