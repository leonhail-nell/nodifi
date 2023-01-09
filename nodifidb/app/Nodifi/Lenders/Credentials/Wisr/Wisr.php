<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\Credentials\Wisr;

use App\Nodifi\Lenders\Credentials\Credentials;
use Illuminate\Support\Arr;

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

    public static function default(): Credentials
    {
        $credentials = config('services.wisr');

        return static::make([
            'subscription-key' => Arr::get($credentials, 'subscription-key'),
            'partner-company-id' => Arr::get($credentials, 'partner-company-id'),
            'partner-id' => Arr::get($credentials, 'partner-id'),
        ]);
    }

    public static function rules(): array
    {
        return [
            'subscription-key' => ['required'],
            'partner-company-id' => ['required'],
            'partner-id' => ['required'],
        ];
    }

    public function toArray()
    {
        return [
            'subscription-key' => $this->subscriptionKey,
            'partner-company-id' => $this->partnerCompanyId,
            'partner-id' => $this->partnerId,
        ];
    }
}
