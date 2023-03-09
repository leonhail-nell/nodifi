<?php

namespace App\Nodifi\MakeFile\pdf\Concerns;

use Illuminate\Support\Facades\Storage;
use League\Flysystem\AwsS3V3\AwsS3V3Adapter;

trait GeneratesPdfUrl
{
    public static function fileUrl(string $path, int $expirationMinutes = 5): string
    {
        if (Storage::disk()->getAdapter() instanceof AwsS3V3Adapter) {
            return Storage::temporaryUrl($path, now()->addMinutes($expirationMinutes), [
                'ResponseContentType' => 'application/pdf',
            ]);
        }

        // asset() will return a full URL routed via a controller provided by Tenancy for Laravel,
        // that will handle routing to the correct file location, scoped to the current tenant.
        return asset($path);
    }
}
