<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\InsuranceType;
use App\Nodifi\Lixi\Enum\Insurer;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance\CommissionPayable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance\Premium;
use Carbon\CarbonInterface;

class Insurance extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance\AssociatedLoanAccount[]|null */
    public ?array $associatedLoanAccount;

    public ?CommissionPayable $commissionPayable;

    public ?string $description;

    public ?CarbonInterface $effectiveDate;

    public ?CarbonInterface $expiryDate;

    public ?InsuranceType $insuranceType;

    /** @var float|int|null */
    public $insuredAmount;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance\InsuredParty[]|null */
    public ?array $insuredParty;

    public ?Insurer $insurer;

    public ?string $otherInsurerName;

    public ?string $policyNumber;

    public ?Premium $premium;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'effectiveDate' => $this->parseDate(data_get($parameters, 'effectiveDate')),
            'expiryDate' => $this->parseDate(data_get($parameters, 'expiryDate')),
            'insuranceType' => InsuranceType::tryFrom(data_get($parameters, 'insuranceType')),
            'insurer' => Insurer::tryFrom(data_get($parameters, 'insurer')),
        ]));
    }
}
