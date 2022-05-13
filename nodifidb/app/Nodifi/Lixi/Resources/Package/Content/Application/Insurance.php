<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\Enum\InsuranceType;
use App\Nodifi\Lixi\Enum\Insurer;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance\Premium;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Insurance extends FlexibleDataTransferObject
{
    public ?string $description;

    public ?DateTimeImmutable $effectiveDate;

    public ?DateTimeImmutable $expiryDate;

    public ?float $fixedPremiumAmount;

    public ?InsuranceType $insuranceType;

    public ?float $insuredAmount;

    public ?FrequencyFull $insuredFrequency;

    public ?Insurer $insurer;

    public ?string $otherInsurerName;

    public ?string $policyNumber;

    public ?float $thresholdLvr;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance\AssociatedLoanAccount[]|null */
    public ?array $associatedLoanAccount;

    public ?Premium $premium;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'insuredFrequency' => FrequencyFull::tryFrom(data_get($parameters, 'insuredFrequency')),
            'insuranceType' => InsuranceType::tryFrom(data_get($parameters, 'insuranceType')),
            'insurer' => Insurer::tryFrom(data_get($parameters, 'insurer')),
        ]));
    }
}
