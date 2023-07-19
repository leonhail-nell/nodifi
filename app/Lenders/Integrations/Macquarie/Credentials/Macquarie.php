<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Credentials;

use App\Lenders\Credentials\Credentials;
use Illuminate\Support\Arr;

/**
 * @property-read  string  $accessToken
 */
class Macquarie extends Credentials
{
    protected string $accessToken;

    public function __construct(array $credentials = [])
    {
        parent::__construct([
            'access-token' => Arr::get($credentials, 'access-token'),
        ]);
    }

    public static function default(): self
    {
        return static::make(Arr::only(config('services.macquarie'), [
            'access-token',
        ]));
    }

    public function makeTester(): CredentialsTester
    {
        return new CredentialsTester($this);
    }

    public static function rules(): array
    {
        return [
            'access-token' => ['required'],
        ];
    }

    public function toArray()
    {
        return [
            'access_token' => $this->accessToken,
        ];
    }
}
