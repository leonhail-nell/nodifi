<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\AbsLendingPurposeCode;
use App\Nodifi\Lixi\LixiDataTransferObject;

class LendingPurpose extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $ABSLendingPurpose;

    public ?AbsLendingPurposeCode $ABSLendingPurposeCode;

    public ?string $description;

    public ?string $lenderCode;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'ABSLendingPurposeCode' => AbsLendingPurposeCode::tryFrom(data_get($parameters, 'ABSLendingPurposeCode')),
        ]));
    }
}
