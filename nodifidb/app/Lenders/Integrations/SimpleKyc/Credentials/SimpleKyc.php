<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\Credentials\SimpleKYC;

use App\Nodifi\Lenders\Credentials\Credentials;
use Illuminate\Support\Arr;

class SimpleKYC extends Credentials
{
    protected string $username;

    protected string $password;

    protected string $subscriptionKey;

    public static function rules(): array
    {
        return [
            'username' => [
                'required',
                'filled',
            ],
            'password' => [
                'required',
                'filled',
            ],
            'subscription-key' => [
                'required',
                'filled',
            ],
        ];
    }

    public static function default(): Credentials
    {
        $credentials = config('services.simple-kyc');

        return static::make([
            'username' => Arr::get($credentials, 'api.username'),
            'password' => Arr::get($credentials, 'api.password'),
            'subscription-key' => Arr::get($credentials, 'ocp_apim_subscription_key'),
        ]);
    }
}
