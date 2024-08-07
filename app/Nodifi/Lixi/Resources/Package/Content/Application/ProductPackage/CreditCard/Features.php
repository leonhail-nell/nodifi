<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\CreditCard;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Features extends LixiDataTransferObject
{
    public ?YesNo $cardUpgrade;

    public ?YesNo $conflictExists;

    public ?YesNo $conflictExplained;

    /** @var float|int|null */
    public $limit;

    public ?string $loyaltyProgramNumber;

    public ?string $preferredFeature;

    public ?string $productCategory;

    public ?string $productName;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\CreditCard\Features\SupplementaryCardholder[]|null */
    public ?array $supplementaryCardholder;

    public ?string $x_PrimaryCardholder;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'cardUpgrade' => YesNo::tryFrom(data_get($parameters, 'cardUpgrade')),
            'conflictExists' => YesNo::tryFrom(data_get($parameters, 'conflictExists')),
            'conflictExplained' => YesNo::tryFrom(data_get($parameters, 'conflictExplained')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_PrimaryCardholder',
        ];
    }
}
