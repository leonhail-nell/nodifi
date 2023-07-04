<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\Credentials;

use App\Lenders\Credentials\Credentials;
use RuntimeException;

/**
 * @property-read  string  $brokerEmail
 * @property-read  string  $partnerId
 */
abstract class Plenti extends Credentials
{
    protected string $brokerEmail;

    protected string $partnerId;

    protected string $experience;

    public static function attributes(): array
    {
        return [
            'partner-id' => 'partner ID',
            'broker-email' => 'broker email',
        ];
    }

    public function experience(): string
    {
        throw_unless(
            isset($this->experience),
            new RuntimeException('The $experience property must be set for Plenti credentials.')
        );

        return $this->experience;
    }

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
