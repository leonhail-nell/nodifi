<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\AbsLendingPurposeCode;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LendingPurpose extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?AbsLendingPurposeCode $ABSLendingPurposeCode;

    public ?string $ABSLendingPurpose;

    public ?string $description;

    public ?string $lenderCode;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'ABSLendingPurposeCode' => AbsLendingPurposeCode::tryFrom(data_get($parameters, 'ABSLendingPurposeCode')),
        ]));
    }
}
