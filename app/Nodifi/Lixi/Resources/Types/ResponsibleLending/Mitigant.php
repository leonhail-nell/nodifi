<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types\ResponsibleLending;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\MitigantFactor;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\ResponsibleLending\Mitigant\SaleOfAssets;
use App\Nodifi\Lixi\Resources\Types\ResponsibleLending\Mitigant\SavingsOrSuperannuation;

class Mitigant extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $description;

    public ?MitigantFactor $factor;

    public ?SaleOfAssets $saleOfAssets;

    public ?SavingsOrSuperannuation $savingsOrSuperannuation;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'factor' => MitigantFactor::tryFrom(data_get($parameters, 'factor')),
        ]));
    }
}
