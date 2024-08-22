<?php

declare(strict_types=1);

namespace App\Concerns;

use Illuminate\Support\Facades\Log;

trait GeneratesTokens
{
    public const string INERTIA_REACT_WRAPPER_TOKEN_NAME = 'react-wrapper';

    public const string INERTIA_IFRAME_EMBED_TOKEN_NAME = 'embed';

    public function generateStatelessTokenForInertia(): array
    {
        Log::info('Generating stateless token for `<ReactWrapper />` in Inertia.', [
            'user' => ($user = request()->user())->email,
        ]);

        return [
            'token' => $user->createToken(static::INERTIA_REACT_WRAPPER_TOKEN_NAME)->accessToken,
        ];
    }

    public function generateStatelessTokenForIFrameEmbed(): array
    {
        Log::info('Generating stateless token for iframe embed in Inertia.', [
            'user' => ($user = request()->user())->email,
        ]);

        return [
            'nodifiCloudAccessToken' => $user->createToken(static::INERTIA_IFRAME_EMBED_TOKEN_NAME)->accessToken,
        ];
    }
}
