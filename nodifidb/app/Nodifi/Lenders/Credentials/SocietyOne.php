<?php

namespace App\Nodifi\Lenders\Credentials;

class SocietyOne extends Credentials
{
    public ?string $aggregatorId;

    public ?string $brokerId;

    public ?string $apiKey;

    protected function __construct(array $credentials)
    {
        parent::__construct($credentials);

        $this->aggregatorId = data_get($credentials, 'aggregator-id');
        $this->brokerId = data_get($credentials, 'broker-id');
        $this->apiKey = data_get($credentials, 'api-key');
    }

    public function rules(): array
    {
        return [
            'aggregator-id' => ['required'],
            'broker-id' => ['required'],
            'api-key' => ['required'],
        ];
    }
}
