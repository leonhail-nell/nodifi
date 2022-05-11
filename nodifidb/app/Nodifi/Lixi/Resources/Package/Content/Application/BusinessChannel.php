<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BusinessChannel extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\RelationshipManager[] */
    public array $relationshipManager;
}
