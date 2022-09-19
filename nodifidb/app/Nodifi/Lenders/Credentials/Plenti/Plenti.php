<?php

namespace App\Nodifi\Lenders\Credentials\Plenti;

use App\Nodifi\Lenders\Credentials\Credentials;

/**
 * @property-read  ?string  $partnerId
 */
abstract class Plenti extends Credentials
{
    protected ?string $partnerId;

    abstract public function experience(): string;

    public static function rules(): array
    {
        return [
            'partner-id' => ['required'],
        ];
    }

    public function toArray()
    {
        return [
            'partner_id' => $this->partnerId,
            'experience' => $this->experience(),
        ];
    }
}
