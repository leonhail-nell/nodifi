<?php

namespace App\Http\Helpers\Boxapi;

class FakeBoxAppUser
{
    public function get_token()
    {
        return 'boxtoken';
    }

    public function createFolder(): string
    {
        return json_encode([
            'type' => 'success',
            'code' => 'pass',
            'id' => mt_rand(0, PHP_INT_MAX),
        ], JSON_FORCE_OBJECT);
    }

    public function getFolderItems(): array
    {
        return [
            'entries' => [],
        ];
    }

    public function uploadMultipleFile(): void
    {
        // Do nothing.
    }
}
