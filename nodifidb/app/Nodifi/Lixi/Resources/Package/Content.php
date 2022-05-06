<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\Resources\Package\Content\Application;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Content extends FlexibleDataTransferObject
{
    public Application $application;
}
