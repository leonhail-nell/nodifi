<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Aggregator;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Company;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SalesChannel extends FlexibleDataTransferObject
{
    public ?Aggregator $aggregator;

    public Company $company;
}
