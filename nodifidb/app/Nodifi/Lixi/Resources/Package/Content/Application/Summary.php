<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\LoanToValuationRatio;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\RolledUpAmounts;
use App\Nodifi\Lixi\Resources\Types\DocumentationInstructions;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Summary extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?DateTimeImmutable $feesDisclosureDate;

    public ?DocumentationInstructions $documentationInstructions;

    public ?LoanToValuationRatio $loanToValuationRatio;

    public ?RolledUpAmounts $rolledUpAmounts;

    public ?YesNo $accountsPreventedFromOverdraw;

    public ?YesNo $allPartiesAgreeToElectronicSignature;

    public ?YesNo $holdsAConcessionCard;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\Fee[]|null */
    public ?array $fee;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults[]|null */
    public ?array $serviceabilityResults;

    /** @var \App\Nodifi\Lixi\Resources\Types\Signature[]|null */
    public ?array $signature;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'accountsPreventedFromOverdraw' => YesNo::tryFrom(data_get($parameters, 'accountsPreventedFromOverdraw')),
            'allPartiesAgreeToElectronicSignature' => YesNo::tryFrom(data_get($parameters, 'allPartiesAgreeToElectronicSignature')),
            'feesDisclosureDate' => $this->parseDate(data_get($parameters, 'feesDisclosureDate')),
            'holdsAConcessionCard' => YesNo::tryFrom(data_get($parameters, 'holdsAConcessionCard')),
        ]));
    }
}
