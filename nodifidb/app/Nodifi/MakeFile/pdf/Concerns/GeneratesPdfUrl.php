<?php

namespace App\Nodifi\MakeFile\pdf\Concerns;

use Illuminate\Support\Facades\Storage;
use League\Flysystem\AwsS3v3\AwsS3Adapter;

trait GeneratesPdfUrl
{
    public static function fileUrl(string $path, int $expirationMinutes = 5): string
    {
        if (Storage::disk()->getAdapter() instanceof AwsS3Adapter) {
            return Storage::temporaryUrl($path, now()->addMinutes($expirationMinutes), [
                'ResponseContentType' => 'application/pdf',
            ]);
        }

        // Storage::url returns a relative link, but as we need to access the url from NC, wrap in url() helper
        return url(Storage::url($path));
    }
}
