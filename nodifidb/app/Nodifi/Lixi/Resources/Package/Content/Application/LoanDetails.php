<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Borrowers;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\LoanPurpose;
use App\Nodifi\Lixi\Resources\Package\Term;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LoanDetails extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public ?string $originatorReferenceID;

    public ?string $loanType;

    public ?string $taxDeductible;

    public ?string $productName;

    public ?string $estimatedSettlementDate;

    public ?float $amountRequested;

    public ?float $balloonRepaymentAmount;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\DiscountMargin[]|null */
    public $discountMargin;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\LendingPurpose[]|null */
    public $lendingPurpose;

    public ?LoanPurpose $loanPurpose;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment|null */
    public $proposedRepayment;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\RateComposition[]|null */
    public $rateComposition;

    public Term $term;

    public ?Borrowers $borrowers;

    /** @var \App\Nodifi\Lixi\Resources\Security[]|null */
    public ?array $security;
}
