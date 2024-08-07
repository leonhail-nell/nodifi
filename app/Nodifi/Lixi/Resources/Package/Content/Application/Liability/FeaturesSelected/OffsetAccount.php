<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\FeaturesSelected;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount;

class OffsetAccount extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?FinancialAccount $accountNumber;

    public ?YesNo $isExisting;

    public ?string $x_Account;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'isExisting' => YesNo::tryFrom(data_get($parameters, 'isExisting')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Account',
        ];
    }
}
