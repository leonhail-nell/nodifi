<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class ProductPackage extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $code;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\CreditCard[]|null */
    public ?array $creditCard;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\DepositAccount[]|null */
    public ?array $depositAccount;

    public ?YesNo $existingPackage;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\Liability[]|null */
    public ?array $liability;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\LoanDetails[]|null */
    public ?array $loanDetails;

    public ?string $name;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'existingPackage' => YesNo::tryFrom(data_get($parameters, 'existingPackage')),
        ]));
    }
}
