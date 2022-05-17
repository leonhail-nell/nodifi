<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Declarations\BrokerDeclarations;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Declarations extends FlexibleDataTransferObject
{
    public ?BrokerDeclarations $brokerDeclarations;
}
