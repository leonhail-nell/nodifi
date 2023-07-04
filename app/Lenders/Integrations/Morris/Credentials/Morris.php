<?php

namespace App\Lenders\Integrations\Morris\Credentials;

use App\Lenders\Credentials\Credentials;
use Illuminate\Support\Arr;

/**
 * @property-read  string  $brokerName
 * @property-read  string  $brokerEmail
 * @property-read  string  $brokerPhone
 */
class Morris extends Credentials
{
    public const LENDER_QUOTE_ALGORITHM = 'nod-asset-morris';

    protected string $brokerName;

    protected string $brokerEmail;

    protected string $brokerPhone;

    public static function attributes(): array
    {
        return [
            'broker-phone' => 'broker phone',
            'broker-name' => 'broker name',
            'broker-email' => 'broker email',
        ];
    }

    public static function default(): Credentials
    {
        return static::make(Arr::only(config('services.morris'), [
            'broker-name',
            'broker-email',
            'broker-phone',
        ]));
    }

    public static function rules(): array
    {
        return [
            'broker-name' => ['required'],
            'broker-email' => ['required'],
            'broker-phone' => ['required'],
        ];
    }

    public function toArray()
    {
        return [
            'broker-name' => $this->brokerName,
            'broker-email' => $this->brokerEmail,
            'broker-phone' => $this->brokerPhone,
        ];
    }
}
