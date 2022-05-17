<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\DepositAccount;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Overdraft extends FlexibleDataTransferObject
{
    public ?YesNo $considerLowerOverdraftLimitIfNotEligible;

    public ?YesNo $isOverdraftUsedForTemporaryExpenses;

    public ?YesNo $overdraftRequested;

    public ?float $limit;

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
