<?php

declare(strict_types=1);

namespace App\Concerns;

use Illuminate\Support\Facades\Log;

trait GeneratesTokens
{
    public const string INERTIA_REACT_WRAPPER_TOKEN_NAME = 'react-wrapper';

    public function generateStatelessTokenForInertia(): array
    {
        Log::info('Generating stateless token for `<ReactWrapper />` in Inertia.', [
            'user' => ($user = request()->user())->email,
        ]);

        return [
            'token' => $user->createToken(static::INERTIA_REACT_WRAPPER_TOKEN_NAME)->accessToken,
        ];
    }
}
