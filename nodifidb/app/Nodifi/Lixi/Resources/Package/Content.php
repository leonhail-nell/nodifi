<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

class Content extends LixiDataTransferObject
{
    public ?Application $application;

    public ?NeedsAnalysis $needsAnalysis;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\RealEstateValuation[]|null */
    public ?array $realEstateValuation;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\StatementOfPosition[]|null */
    public ?array $statementOfPosition;
}
