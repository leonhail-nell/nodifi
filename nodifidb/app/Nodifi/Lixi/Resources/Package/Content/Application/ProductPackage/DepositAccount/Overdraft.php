<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\DepositAccount;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Overdraft extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $limit;

    public ?YesNo $considerLowerOverdraftLimitIfNotEligible;

    public ?YesNo $isOverdraftUsedForTemporaryExpenses;

    public ?YesNo $overdraftRequested;

    public ?string $optionCode;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'considerLowerOverdraftLimitIfNotEligible' => YesNo::tryFrom(data_get($parameters, 'considerLowerOverdraftLimitIfNotEligible')),
            'isOverdraftUsedForTemporaryExpenses' => YesNo::tryFrom(data_get($parameters, 'isOverdraftUsedForTemporaryExpenses')),
            'overdraftRequested' => YesNo::tryFrom(data_get($parameters, 'overdraftRequested')),
        ]));
    }
}
