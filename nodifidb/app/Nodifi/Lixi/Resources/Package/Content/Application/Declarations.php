<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Declarations\BrokerDeclarations;

class Declarations extends LixiDataTransferObject
{
    public ?BrokerDeclarations $brokerDeclarations;
}
