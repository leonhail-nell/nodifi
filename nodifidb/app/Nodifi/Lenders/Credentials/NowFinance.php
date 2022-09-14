<?php

namespace App\Nodifi\Lenders\Credentials;

class NowFinance extends Credentials
{
    public string $tokenKey;

    protected function __construct(array $credentials = [])
    {
        parent::__construct($credentials);

        $this->tokenKey = data_get($credentials, 'token-key');
    }

    public function rules(): array
    {
        return [
            'token-key' => ['required'],
        ];
    }
}
