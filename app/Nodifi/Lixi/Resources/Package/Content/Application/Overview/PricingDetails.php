<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Overview;

use App\Nodifi\Lixi\Enum\DiscountReason;
use App\Nodifi\Lixi\Enum\FinancialInstitution;
use App\Nodifi\Lixi\LixiDataTransferObject;

class PricingDetails extends LixiDataTransferObject
{
    public ?string $description;

    public ?DiscountReason $discountReason;

    public ?FinancialInstitution $financialInstitution;

    /** @var float|int|null */
    public $financialInstitutionDiscount;

    public ?string $otherFIName;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'discountReason' => DiscountReason::tryFrom(data_get($parameters, 'discountReason')),
            'financialInstitution' => FinancialInstitution::tryFrom(data_get($parameters, 'financialInstitution')),
        ]));
    }
}
