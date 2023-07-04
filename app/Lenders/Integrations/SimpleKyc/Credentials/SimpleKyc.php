<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SimpleKyc\Credentials;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Credentials\Testers\CredentialsTester;
use Illuminate\Support\Arr;

class SimpleKyc extends Credentials
{
    protected string $username;

    protected string $password;

    protected string $subscriptionKey;

    public static function attributes(): array
    {
        return [
            'subscription-key' => 'subscription key',
        ];
    }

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
        $credentials = config('services.simplekyc');

        return static::make([
            'username' => Arr::get($credentials, 'verify_api.username'),
            'password' => Arr::get($credentials, 'verify_api.password'),
            'subscription-key' => Arr::get($credentials, 'verify_api.subscription_key'),
        ]);
    }

    public function makeTester(): CredentialsTester
    {
        return new SimpleKycCredentialsTester($this);
    }
}
