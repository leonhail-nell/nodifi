<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\CreditCard;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Features extends FlexibleDataTransferObject
{
    public ?string $x_PrimaryCardholder;

    /** @var float|int|null */
    public $limit;

    public ?YesNo $cardUpgrade;

    public ?string $loyaltyProgramNumber;

    public ?string $productCategory;

    public ?string $productName;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\CreditCard\Features\SupplementaryCardholder[]|null */
    public ?array $supplementaryCardholder;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'cardUpgrade' => YesNo::tryFrom(data_get($parameters, 'cardUpgrade')),
        ]));
    }
}
