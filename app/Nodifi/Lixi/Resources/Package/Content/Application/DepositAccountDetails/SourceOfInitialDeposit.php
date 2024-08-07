<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\SourceOfFundsType;
use App\Nodifi\Lixi\LixiDataTransferObject;

class SourceOfInitialDeposit extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $details;

    /** @var float|int|null */
    public $percentage;

    public ?SourceOfFundsType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => SourceOfFundsType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
