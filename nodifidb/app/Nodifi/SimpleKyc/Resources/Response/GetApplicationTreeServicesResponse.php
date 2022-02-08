<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class GetApplicationTreeServicesResponse extends FlexibleDataTransferObject
{
    public bool $response;

    public string $status;

    /** @param string[] */
    public array $services;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'response' => data_get($parameters, 'response'),
            'status' => data_get($parameters, 'status'),
            'services' => data_get($parameters, 'data'),
        ]);
    }
}
