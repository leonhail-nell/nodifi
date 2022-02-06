<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ShareHoldingsDetails extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\Shareholder[] */
    public array $Shareholder;
}
