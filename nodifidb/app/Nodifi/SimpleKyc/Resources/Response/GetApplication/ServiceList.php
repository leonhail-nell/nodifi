<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ServiceList extends FlexibleDataTransferObject
{
    public string $entity;

    public string $name;

    public int $depth;

    public string $business_number;

    public string $company_number;

    public string $service;

    /** @var null|string|\App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\Data */
    public $data;

    public string $status;
}
