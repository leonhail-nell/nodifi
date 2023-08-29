<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Credentials;

use App\Lenders\Credentials\Credentials;

/**
 * @property-read string $clientId
 * @property-read string $clientPassword
 * @property-read string $userId clientId and userId are the same, but we ask separately in case that ever changes.
 */
class Westpac extends Credentials
{
    protected string $clientId;

    protected string $clientPassword;

    protected string $userId;

    public function __construct(array $credentials = [])
    {
        parent::__construct([
            'client-id' => data_get($credentials, 'client-id'),
            'client-password' => data_get($credentials, 'client-password'),
            'user-id' => data_get($credentials, 'client-id'),
        ]);
    }

    public static function default(): Credentials
    {
        return static::make([
            'client-id' => config('services.westpac.client_id'),
            'client-password' => config('services.westpac.client_password'),
            'user-id' => config('services.westpac.client_id'),
        ]);
    }

    public static function rules(): array
    {
        return [
            'client-id' => ['required'],
            'client-password' => ['required'],
            'user-id' => ['required'],
        ];
    }

    public function toArray()
    {
        return [
            'client-id' => $this->clientId,
            'client-password' => $this->clientPassword,
            'user-id' => $this->userId,
        ];
    }
}
