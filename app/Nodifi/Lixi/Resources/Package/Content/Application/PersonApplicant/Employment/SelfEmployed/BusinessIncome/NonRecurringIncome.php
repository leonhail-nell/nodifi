<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\NonRecurringIncomeType;
use App\Nodifi\Lixi\LixiDataTransferObject;

class NonRecurringIncome extends LixiDataTransferObject
{
    use Sequenced;

    /** @var float|int|null */
    public $amount;

    public ?string $description;

    public ?NonRecurringIncomeType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => NonRecurringIncomeType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
