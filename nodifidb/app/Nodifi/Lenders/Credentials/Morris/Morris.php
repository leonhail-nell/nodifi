<?php

namespace App\Nodifi\Lenders\Credentials\Morris;

use App\Nodifi\Lenders\Credentials\Credentials;

/**
 * @property-read  string  $brokerName
 * @property-read  string  $brokerEmail
 * @property-read  string  $brokerPhone
 */
abstract class Morris extends Credentials
{
    protected string $brokerName;

    protected string $brokerEmail;

    protected string $brokerPhone;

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
