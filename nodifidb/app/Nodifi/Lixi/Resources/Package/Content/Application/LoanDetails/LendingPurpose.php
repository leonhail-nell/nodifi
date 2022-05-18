<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AbsLendingPurposeCode;
use App\Nodifi\Lixi\Enum\PrincipalRefinancingReason;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LendingPurpose extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $purposeAmount;

    public ?AbsLendingPurposeCode $ABSLendingPurposeCode;

    public ?PercentOwned $percentBenefit;

    public ?PrincipalRefinancingReason $refinancingReason;

    public ?YesNo $includesRefinancing;

    public ?YesNo $payoutQuoteObtained;

    public ?YesNo $securityForMarginLoan;

    public ?string $ABSLendingPurpose;

    public ?string $description;

    public ?string $lenderCode;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'ABSLendingPurposeCode' => AbsLendingPurposeCode::tryFrom(data_get($parameters, 'ABSLendingPurposeCode')),
            'includesRefinancing' => YesNo::tryFrom(data_get($parameters, 'includesRefinancing')),
            'payoutQuoteObtained' => YesNo::tryFrom(data_get($parameters, 'payoutQuoteObtained')),
            'refinancingReason' => PrincipalRefinancingReason::tryFrom(data_get($parameters, 'refinancingReason')),
            'securityForMarginLoan' => YesNo::tryFrom(data_get($parameters, 'securityForMarginLoan')),
        ]));
    }
}
