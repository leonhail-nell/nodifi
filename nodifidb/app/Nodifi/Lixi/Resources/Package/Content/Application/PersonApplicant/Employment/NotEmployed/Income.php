<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\NotEmployed;

use App\Nodifi\Lixi\Enum\FrequencyShort;
use App\Nodifi\Lixi\Enum\ProofCodeNotEmployed;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Income extends FlexibleDataTransferObject
{
    public ?FrequencyShort $governmentBenefitsFrequency;

    public ?FrequencyShort $netGovernmentBenefitsFrequency;

    public ?FrequencyShort $netNewstartAllowanceFrequency;

    public ?FrequencyShort $netOtherIncomeFrequency;

    public ?FrequencyShort $netPrivatePensionFrequency;

    public ?FrequencyShort $netSuperannuationFrequency;

    public ?FrequencyShort $newstartAllowanceFrequency;

    public ?FrequencyShort $otherIncomeFrequency;

    public ?FrequencyShort $privatePensionFrequency;

    public ?FrequencyShort $superannuationFrequency;

    public ?ProofCodeNotEmployed $proofCode;

    public ?YesNo $SMSF;

    public ?YesNo $proofSighted;

    public ?float $governmentBenefitsAmount;

    public ?float $netGovernmentBenefitsAmount;

    public ?float $netNewstartAllowanceAmount;

    public ?float $netOtherIncomeAmount;

    public ?float $netPrivatePensionAmount;

    public ?float $netSuperannuationAmount;

    public ?float $newstartAllowanceAmount;

    public ?float $otherIncomeAmount;

    public ?float $privatePensionAmount;

    public ?float $superannuationAmount;

    public ?string $otherIncomeDescription;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'SMSF' => YesNo::tryFrom(data_get($parameters, 'SMSF')),
            'governmentBenefitsFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'governmentBenefitsFrequency')),
            'netGovernmentBenefitsFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'netGovernmentBenefitsFrequency')),
            'netNewstartAllowanceFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'netNewstartAllowanceFrequency')),
            'netOtherIncomeFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'netOtherIncomeFrequency')),
            'netPrivatePensionFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'netPrivatePensionFrequency')),
            'netSuperannuationFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'netSuperannuationFrequency')),
            'newstartAllowanceFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'newstartAllowanceFrequency')),
            'otherIncomeFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'otherIncomeFrequency')),
            'privatePensionFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'privatePensionFrequency')),
            'proofCode' => ProofCodeNotEmployed::tryFrom(data_get($parameters, 'proofCode')),
            'proofSighted' => YesNo::tryFrom(data_get($parameters, 'proofSighted')),
            'superannuationFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'superannuationFrequency')),
        ]));
    }
}
