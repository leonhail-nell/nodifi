<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Enum\MmMonth;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ExistingCustomer extends FlexibleDataTransferObject
{
    public ?MmMonth $customerSinceMonth;

    public ?string $customerNumber;

    public ?string $customerSince;

    /** @var \App\Nodifi\Lixi\Resources\Types\FinancialAccount[]|null */
    public ?array $accountNumber;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'customerSinceMonth' => MmMonth::tryFrom(data_get($parameters, 'customerSinceMonth')),
        ]));
    }
}
