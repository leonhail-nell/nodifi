<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Aggregator;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Company;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Introducer;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\LoanWriter;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SalesChannel extends FlexibleDataTransferObject
{
    public ?Aggregator $aggregator;

    public ?Company $company;

    public ?Introducer $introducer;

    public LoanWriter $loanWriter;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Commission[]|null */
    public ?array $commission;
}
