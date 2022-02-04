<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use Spatie\DataTransferObject\DataTransferObject;

class GetApplicationTreeServiceResponse extends DataTransferObject
{
    public bool $response;

    public string $status;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationTreeService\Data[] */
    public array $data;
}
