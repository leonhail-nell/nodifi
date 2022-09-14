<?php

namespace App\Nodifi\Lenders\Credentials\Plenti;

use App\Nodifi\Lenders\Credentials\Credentials;

abstract class Plenti extends Credentials
{
    public string $partnerId;

    protected function __construct(array $credentials)
    {
        parent::__construct($credentials);

        $this->partnerId = data_get($credentials, 'partner-id');
    }

    abstract public function experience(): string;

    public function rules(): array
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
