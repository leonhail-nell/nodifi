<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Enum\MmMonth;
use App\Nodifi\Lixi\LixiDataTransferObject;

class ExistingCustomer extends LixiDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Types\FinancialAccount[]|null */
    public ?array $accountNumber;

    public ?string $customerNumber;

    public ?string $customerSince;

    public ?MmMonth $customerSinceMonth;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'customerSinceMonth' => MmMonth::tryFrom(data_get($parameters, 'customerSinceMonth')),
        ]));
    }
}
