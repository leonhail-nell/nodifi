<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Enum\SalesChannelType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Aggregator;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Company;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Introducer;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\LoanWriter;

class SalesChannel extends LixiDataTransferObject
{
    public ?Aggregator $aggregator;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Commission[]|null */
    public ?array $commission;

    public ?Company $company;

    public ?Introducer $introducer;

    public ?LoanWriter $loanWriter;

    public ?SalesChannelType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => SalesChannelType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
