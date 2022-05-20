<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AbsLendingPurposeCode;
use App\Nodifi\Lixi\Enum\PrincipalRefinancingReason;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;

class LendingPurpose extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $ABSLendingPurpose;

    public ?AbsLendingPurposeCode $ABSLendingPurposeCode;

    public ?string $description;

    public ?YesNo $includesRefinancing;

    public ?string $lenderCode;

    public ?YesNo $payoutQuoteObtained;

    public ?PercentOwned $percentBenefit;

    /** @var float|int|null */
    public $purposeAmount;

    public ?PrincipalRefinancingReason $refinancingReason;

    public ?YesNo $securityForMarginLoan;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'ABSLendingPurposeCode' => AbsLendingPurposeCode::tryFrom(data_get($parameters, 'ABSLendingPurposeCode')),
            'includesRefinancing' => YesNo::tryFrom(data_get($parameters, 'includesRefinancing')),
            'payoutQuoteObtained' => YesNo::tryFrom(data_get($parameters, 'payoutQuoteObtained')),
            'refinancingReason' => PrincipalRefinancingReason::tryFrom(data_get($parameters, 'refinancingReason')),
            'securityForMarginLoan' => YesNo::tryFrom(data_get($parameters, 'securityForMarginLoan')),
        ]));
    }
}
