<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\ABSLendingPurposeCode;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LendingPurpose extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $ABSLendingPurpose;

    public ?ABSLendingPurposeCode $ABSLendingPurposeCode;

    public ?string $description;

    public ?string $lenderCode;

    public ?float $purposeAmount;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'ABSLendingPurposeCode' => ABSLendingPurposeCode::tryFrom(data_get($parameters, 'ABSLendingPurposeCode')),
        ]));
    }
}
