<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class GetApplicationTreeServiceResponse extends FlexibleDataTransferObject
{
    public bool $response;

    public string $status;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationTreeService\Data[] */
    public array $data;
}
