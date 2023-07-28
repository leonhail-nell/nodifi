<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Credentials;

use App\Lenders\Credentials\Credentials;

/**
 * @property-read  string  $partnerCompanyId
 * @property-read  string  $partnerId
 */
class Wisr extends Credentials
{
    protected string $partnerCompanyId;

    protected string $partnerId;

    public function __construct(array $credentials = [])
    {
        parent::__construct([
            'partner-id' => data_get($credentials, 'partner-id'),
            'partner-company-id' => data_get($credentials, 'partner-company-id') ?: config('services.wisr.partner-company-id'),
        ]);
    }

    public static function attributes(): array
    {
        return [
            'partner-id' => 'partner ID',
            'partner-company-id' => 'partner company ID',
        ];
    }

    public static function default(): Credentials
    {
        return static::make([
            'partner-id' => config('services.wisr.partner-id'),
            'partner-company-id' => config('services.wisr.partner-company-id'),
        ]);
    }

    public static function rules(): array
    {
        return [
            'partner-id' => ['required'],
            'partner-company-id' => ['required'],
        ];
    }

    public function toArray()
    {
        return [
            'partner-id' => $this->partnerId,
            'partner-company-id' => $this->partnerCompanyId,
        ];
    }
}
