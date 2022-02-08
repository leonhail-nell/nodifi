<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults\Request;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults\Response;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ABRPayloadSearchResults extends FlexibleDataTransferObject
{
    public Request $request;

    public Response $response;
}
