<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Credentials;

use App\Lenders\Credentials\Credentials;

/**
 * @property-read  string  $subscriptionKey
 * @property-read  string  $partnerCompanyId
 * @property-read  string  $partnerId
 */
abstract class Wisr extends Credentials
{
    protected string $subscriptionKey;

    protected string $partnerCompanyId;

    protected string $partnerId;

    public function __construct(array $credentials = [])
    {
        parent::__construct([
            'subscription-key' => config('services.wisr.subscription-key'),
            'partner-company-id' => config('services.wisr.partner-company-id'),
            'partner-id' => $credentials['partner-id'] ?? null,
        ]);
    }

    public static function default(): Credentials
    {
        return static::make([
            'partner-id' => config('services.wisr.partner-id'),
        ]);
    }

    public static function rules(): array
    {
        return [
            'partner-id' => ['required'],
        ];
    }

    public function toArray()
    {
        return [
            'partner-id' => $this->partnerId,
        ];
    }
}
