<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\Resources\Package\Content\Application;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Content extends FlexibleDataTransferObject
{
    public ?Application $application;

    public ?NeedsAnalysis $needsAnalysis;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\RealEstateValuation[]|null */
    public ?array $realEstateValuation;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\StatementOfPosition[]|null */
    public ?array $statementOfPosition;
}
