<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\LoanToValuationRatio;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\RolledUpAmounts;
use App\Nodifi\Lixi\Resources\Types\DocumentationInstructions;
use Carbon\CarbonInterface;

class Summary extends LixiDataTransferObject
{
    use ParsesDates;

    public ?YesNo $accountsPreventedFromOverdraw;

    public ?YesNo $allPartiesAgreeToElectronicSignature;

    public ?DocumentationInstructions $documentationInstructions;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\Fee[]|null */
    public ?array $fee;

    public ?CarbonInterface $feesDisclosureDate;

    public ?YesNo $holdsAConcessionCard;

    public ?LoanToValuationRatio $loanToValuationRatio;

    public ?RolledUpAmounts $rolledUpAmounts;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults[]|null */
    public ?array $serviceabilityResults;

    /** @var \App\Nodifi\Lixi\Resources\Types\Signature[]|null */
    public ?array $signature;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'accountsPreventedFromOverdraw' => YesNo::tryFrom(data_get($parameters, 'accountsPreventedFromOverdraw')),
            'allPartiesAgreeToElectronicSignature' => YesNo::tryFrom(data_get($parameters, 'allPartiesAgreeToElectronicSignature')),
            'feesDisclosureDate' => $this->parseDate(data_get($parameters, 'feesDisclosureDate')),
            'holdsAConcessionCard' => YesNo::tryFrom(data_get($parameters, 'holdsAConcessionCard')),
        ]));
    }
}
