<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails;

use App\Nodifi\Lixi\Enum\DepositMaturityInstructionType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\Duration;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount;

class MaturityInstructions extends LixiDataTransferObject
{
    public ?Duration $gracePeriod;

    public ?DepositMaturityInstructionType $maturityInstructionType;

    public ?FinancialAccount $payableTo;

    /** @var float|int|null */
    public $payOutAmount;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'maturityInstructionType' => DepositMaturityInstructionType::tryFrom(data_get($parameters, 'maturityInstructionType')),
        ]));
    }
}
