<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\InsuranceType;
use App\Nodifi\Lixi\Enum\Insurer;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance\CommissionPayable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance\Premium;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Insurance extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $insuredAmount;

    public ?CommissionPayable $commissionPayable;

    public ?DateTimeImmutable $effectiveDate;

    public ?DateTimeImmutable $expiryDate;

    public ?InsuranceType $insuranceType;

    public ?Insurer $insurer;

    public ?Premium $premium;

    public ?string $description;

    public ?string $otherInsurerName;

    public ?string $policyNumber;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance\AssociatedLoanAccount[]|null */
    public ?array $associatedLoanAccount;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance\InsuredParty[]|null */
    public ?array $insuredParty;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'effectiveDate' => $this->parseDate(data_get($parameters, 'effectiveDate')),
            'expiryDate' => $this->parseDate(data_get($parameters, 'expiryDate')),
            'insuranceType' => InsuranceType::tryFrom(data_get($parameters, 'insuranceType')),
            'insurer' => Insurer::tryFrom(data_get($parameters, 'insurer')),
        ]));
    }
}
