<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ProductPackage extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?YesNo $existingPackage;

    public ?string $code;

    public ?string $name;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\CreditCard[]|null */
    public ?array $creditCard;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\DepositAccount[]|null */
    public ?array $depositAccount;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\Liability[]|null */
    public ?array $liability;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\LoanDetails[]|null */
    public ?array $loanDetails;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'existingPackage' => YesNo::tryFrom(data_get($parameters, 'existingPackage')),
        ]));
    }
}
