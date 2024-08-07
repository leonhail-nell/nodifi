<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\DocumentationDeliveryMethod;
use App\Nodifi\Lixi\Enum\GuarantorAccess;
use App\Nodifi\Lixi\Enum\IndependentAdviceTypeRequired;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee\Guarantor\Interview;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee\Guarantor\LoanWriterConfirmations;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee\Guarantor\SecurityGuarantee;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee\Guarantor\ServicingGuarantee;

class Guarantor extends LixiDataTransferObject
{
    use Sequenced;

    public ?GuarantorAccess $accessType;

    public ?YesNo $advisedToSeekIndependentAdvice;

    public ?YesNo $confirmNotUnderPressure;

    public ?YesNo $demonstratesReadingEnglish;

    public ?DocumentationDeliveryMethod $documentationDeliveryMethod;

    public ?IndependentAdviceTypeRequired $independentAdviceTypeRequired;

    public ?Interview $interview;

    public ?YesNo $isUnderPowerOfAttorney;

    public ?LoanWriterConfirmations $loanWriterConfirmations;

    public ?SecurityGuarantee $securityGuarantee;

    public ?ServicingGuarantee $servicingGuarantee;

    public ?YesNo $suspectDifficultyUnderstandingEnglish;

    public ?YesNo $suspectDifficultyUnderstandingObligations;

    public ?YesNo $suspectMisrepresentation;

    public ?YesNo $suspectUnderBorrowerInfluence;

    public ?YesNo $suspectUnderPressure;

    public ?YesNo $suspectUnfairConduct;

    public ?YesNo $understandsGuaranteeSigningPeriod;

    public ?YesNo $understandsGuarantorObligations;

    public ?string $x_Guarantor;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'accessType' => GuarantorAccess::tryFrom(data_get($parameters, 'accessType')),
            'advisedToSeekIndependentAdvice' => YesNo::tryFrom(data_get($parameters, 'advisedToSeekIndependentAdvice')),
            'confirmNotUnderPressure' => YesNo::tryFrom(data_get($parameters, 'confirmNotUnderPressure')),
            'demonstratesReadingEnglish' => YesNo::tryFrom(data_get($parameters, 'demonstratesReadingEnglish')),
            'documentationDeliveryMethod' => DocumentationDeliveryMethod::tryFrom(data_get($parameters, 'documentationDeliveryMethod')),
            'independentAdviceTypeRequired' => IndependentAdviceTypeRequired::tryFrom(data_get($parameters, 'independentAdviceTypeRequired')),
            'isUnderPowerOfAttorney' => YesNo::tryFrom(data_get($parameters, 'isUnderPowerOfAttorney')),
            'suspectDifficultyUnderstandingEnglish' => YesNo::tryFrom(data_get($parameters, 'suspectDifficultyUnderstandingEnglish')),
            'suspectDifficultyUnderstandingObligations' => YesNo::tryFrom(data_get($parameters, 'suspectDifficultyUnderstandingObligations')),
            'suspectMisrepresentation' => YesNo::tryFrom(data_get($parameters, 'suspectMisrepresentation')),
            'suspectUnderBorrowerInfluence' => YesNo::tryFrom(data_get($parameters, 'suspectUnderBorrowerInfluence')),
            'suspectUnderPressure' => YesNo::tryFrom(data_get($parameters, 'suspectUnderPressure')),
            'suspectUnfairConduct' => YesNo::tryFrom(data_get($parameters, 'suspectUnfairConduct')),
            'understandsGuaranteeSigningPeriod' => YesNo::tryFrom(data_get($parameters, 'understandsGuaranteeSigningPeriod')),
            'understandsGuarantorObligations' => YesNo::tryFrom(data_get($parameters, 'understandsGuarantorObligations')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Guarantor',
        ];
    }
}
