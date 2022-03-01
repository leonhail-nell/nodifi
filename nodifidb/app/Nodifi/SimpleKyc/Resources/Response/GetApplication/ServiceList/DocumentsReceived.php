<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DocumentsReceived extends FlexibleDataTransferObject
{
    /** @var null|\App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\PreASICDocument[] */
    public $PreASICDocument;
}
