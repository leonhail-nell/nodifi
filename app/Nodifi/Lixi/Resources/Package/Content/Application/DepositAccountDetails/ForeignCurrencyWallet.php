<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\CurrencyCode;
use App\Nodifi\Lixi\LixiDataTransferObject;

class ForeignCurrencyWallet extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?CurrencyCode $currency;

    /** @var float|int|null */
    public $initialForeignCurrencyDepositAmount;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'currency' => CurrencyCode::tryFrom(data_get($parameters, 'currency')),
        ]));
    }
}
