<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class AbrHistoricalDetails extends DataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\EntityName[] */
    public array $entityName;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\AbnStatus[] */
    public array $abnStatus;

    public string $entityType;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\Gst[] */
    public array $gst;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\MainBusinessLocation[] */
    public array $mainBusinessLocation;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\BusinessName[] */
    public array $businessName;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\TradingName[] */
    public array $tradingName;
}
