<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Enum\SalesChannelType;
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

    public ?LoanWriter $loanWriter;

    public ?SalesChannelType $type;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Commission[]|null */
    public ?array $commission;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => SalesChannelType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
