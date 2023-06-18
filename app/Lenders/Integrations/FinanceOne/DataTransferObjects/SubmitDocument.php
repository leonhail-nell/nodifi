<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects;

use App\Models\Application\Application;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\DataTransferObject\DataTransferObject;

final class SubmitDocument extends DataTransferObject
{
    public static function fromApplication(Application $application): array
    {
        return collect(Storage::allFiles("files/{$application->guid}"))
            ->filter(fn ($file) => Str::startsWith(basename($file), 'finance-one'))
            ->map(function (string $path) {
                return [
                    'name' => basename($path),
                    'filename' => basename($path),
                    'contents' => Storage::get($path),
                ];
            })->toArray();
    }
}
