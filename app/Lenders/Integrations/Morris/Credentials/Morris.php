<?php

namespace App\Lenders\Integrations\Morris\Credentials;

use App\Lenders\Credentials\Credentials;
use App\Rules\AustralianPhone;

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
            'broker-phone' => 'Mobile',
            'broker-name' => 'Full Name',
            'broker-email' => 'Email',
        ];
    }

    public static function default(): Credentials
    {
        return static::make([]);
    }

    public static function rules(): array
    {
        return [
            'broker-name' => ['required'],
            'broker-email' => ['required', 'email'],
            'broker-phone' => ['required', new AustralianPhone()],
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
