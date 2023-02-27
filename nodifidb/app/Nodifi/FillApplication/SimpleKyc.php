<?php

declare(strict_types=1);

namespace App\Nodifi\FillApplication;

class SimpleKyc extends FillApplicationStrategy
{
    protected function strategy(): void
    {
        // ...populate here.
        // Create credentials object.

        // Make SKYC request using credentials.

        // Log the SKYC request.

        // Use data to populate the application somehow lol.
    }

    protected function rules(): array
    {
        return [
            'abn' => [
                'required_without:acn',
                'abn',
            ],
            'acn' => [
                'required_without:abn',
                'acn',
            ],
        ];
    }
}
