<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ProductPackage extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $code;

    public ?string $name;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProductPackage\DepositAccount[]|null */
    public ?array $depositAccount;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProductPackage\LoanDetails[]|null */
    public ?array $loanDetails;
}
