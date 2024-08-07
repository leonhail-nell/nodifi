<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\LendingGuaranteeType;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class LendingGuarantee extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee\AssociatedLoanAccount[]|null */
    public ?array $associatedLoanAccount;

    public ?YesNo $crossGuarantee;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee\Guarantor[]|null */
    public ?array $guarantor;

    /** @var float|int|null */
    public $limit;

    public ?YesNo $limited;

    public ?YesNo $limitedToFacilityAmount;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee\Security[]|null */
    public ?array $security;

    public ?LendingGuaranteeType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'crossGuarantee' => YesNo::tryFrom(data_get($parameters, 'crossGuarantee')),
            'limited' => YesNo::tryFrom(data_get($parameters, 'limited')),
            'limitedToFacilityAmount' => YesNo::tryFrom(data_get($parameters, 'limitedToFacilityAmount')),
            'type' => LendingGuaranteeType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
