<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class ServiceList extends DataTransferObject
{
    public string $entity;

    public string $name;

    public int $depth;

    public string $business_number;

    public string $company_number;

    public string $service;

    public $data;

    public string $status;
}
