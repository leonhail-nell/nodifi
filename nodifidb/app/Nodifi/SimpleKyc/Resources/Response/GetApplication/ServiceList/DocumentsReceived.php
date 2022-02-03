<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\DataTransferObject;

class DocumentsReceived extends DataTransferObject
{
    /** @var null|\App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\PreASICDocument[] */
    public $PreASICDocument;
}
