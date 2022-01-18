<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class ReportSummary extends DataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\Sources[] */
    public array $sources;

    public string $name;

    public string $dateOfBirth;

    public string $address;

    public string $placeOfBirth;

    public string $birthStateCountry;

    public $nameScreening;

    public $mediaCheck;
}
