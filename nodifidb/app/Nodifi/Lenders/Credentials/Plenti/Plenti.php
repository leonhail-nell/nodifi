<?php

namespace App\Nodifi\Lenders\Credentials\Plenti;

use App\Nodifi\Lenders\Credentials\Credentials;

/**
 * @property-read  string  $brokerEmail
 * @property-read  string  $partnerId
 */
abstract class Plenti extends Credentials
{
    protected string $brokerEmail;

    protected string $partnerId;

    abstract public function experience(): string;

    public static function rules(): array
    {
        return [
            'partner-id' => ['required'],
            'broker-email' => ['required', 'email'],
        ];
    }

    public function toArray()
    {
        return [
            'partner_id' => $this->partnerId,
            'experience' => $this->experience(),
            'broker_email' => $this->brokerEmail,
        ];
    }
}
