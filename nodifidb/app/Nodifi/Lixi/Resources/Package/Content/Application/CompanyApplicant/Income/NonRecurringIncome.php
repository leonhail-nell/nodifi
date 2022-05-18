<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\NonRecurringIncomeType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class NonRecurringIncome extends FlexibleDataTransferObject
{
    use Sequenced;

    /** @var float|int|null */
    public $amount;

    public ?string $description;

    public ?NonRecurringIncomeType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => NonRecurringIncomeType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
