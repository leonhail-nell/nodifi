<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AbrHistoricalDetails extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Resources\EffectivityMeta[] */
    public array $entityName;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\AbnStatus[] */
    public array $abnStatus;

    public string $entityType;

    /** @var \App\Nodifi\SimpleKyc\Resources\EffectivityMeta[] */
    public array $gst;

    /** @var \App\Nodifi\SimpleKyc\Resources\EffectivityMeta[] */
    public array $mainBusinessLocation;

    /** @var \App\Nodifi\SimpleKyc\Resources\EffectivityMeta[] */
    public array $businessName;

    /** @var \App\Nodifi\SimpleKyc\Resources\EffectivityMeta[] */
    public array $tradingName;
}
