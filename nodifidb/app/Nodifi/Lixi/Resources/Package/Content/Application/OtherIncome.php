<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\Enum\CurrencyCode;
use App\Nodifi\Lixi\Enum\FrequencyShort;
use App\Nodifi\Lixi\Enum\GovernmentBenefitsType;
use App\Nodifi\Lixi\Enum\IncomeStatusOnOrBeforeSettlement;
use App\Nodifi\Lixi\Enum\IncomeVerification;
use App\Nodifi\Lixi\Enum\OtherIncomeType;
use App\Nodifi\Lixi\Enum\ProofCodeOther;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class OtherIncome extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Asset;

    /** @var float|int|null */
    public $GSTAmount;

    /** @var float|int|null */
    public $amount;

    /** @var float|int|null */
    public $netAmount;

    /** @var float|int|null */
    public $previousYearAmount;

    public ?CountryCode $country;

    public ?CurrencyCode $primaryForeignCurrency;

    public ?DateTimeImmutable $endDate;

    public ?DateTimeImmutable $startDate;

    public ?FrequencyShort $frequency;

    public ?FrequencyShort $netAmountFrequency;

    public ?GovernmentBenefitsType $governmentBenefitsType;

    public ?IncomeStatusOnOrBeforeSettlement $incomeStatusOnOrBeforeSettlement;

    public ?IncomeVerification $incomeVerification;

    public ?OtherIncomeType $type;

    public ?PercentOwned $percentOwned;

    public ?ProofCodeOther $proofCode;

    public ?YesNo $isTaxable;

    public ?YesNo $proofSighted;

    public ?YesNo $taxed;

    public ?int $numberOfRepeats;

    public ?string $benefitsDescription;

    public ?string $description;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'country' => CountryCode::tryFrom(data_get($parameters, 'country')),
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'frequency' => FrequencyShort::tryFrom(data_get($parameters, 'frequency')),
            'governmentBenefitsType' => GovernmentBenefitsType::tryFrom(data_get($parameters, 'governmentBenefitsType')),
            'incomeStatusOnOrBeforeSettlement' => IncomeStatusOnOrBeforeSettlement::tryFrom(data_get($parameters, 'incomeStatusOnOrBeforeSettlement')),
            'incomeVerification' => IncomeVerification::tryFrom(data_get($parameters, 'incomeVerification')),
            'isTaxable' => YesNo::tryFrom(data_get($parameters, 'isTaxable')),
            'netAmountFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'netAmountFrequency')),
            'primaryForeignCurrency' => CurrencyCode::tryFrom(data_get($parameters, 'primaryForeignCurrency')),
            'proofCode' => ProofCodeOther::tryFrom(data_get($parameters, 'proofCode')),
            'proofSighted' => YesNo::tryFrom(data_get($parameters, 'proofSighted')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'taxed' => YesNo::tryFrom(data_get($parameters, 'taxed')),
            'type' => OtherIncomeType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
