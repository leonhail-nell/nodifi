<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\IncomeSituation;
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
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\HasOwners;
use App\Nodifi\Lixi\Resources\Contracts\IdentifiesOwnership;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Carbon\CarbonInterface;

class OtherIncome extends LixiDataTransferObject implements IdentifiesOwnership
{
    use HasOwners;
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $amount;

    public ?string $benefitsDescription;

    public ?CountryCode $country;

    public ?string $description;

    public ?CarbonInterface $endDate;

    public ?FrequencyShort $frequency;

    public ?GovernmentBenefitsType $governmentBenefitsType;

    /** @var float|int|null */
    public $GSTAmount;

    public ?IncomeStatusOnOrBeforeSettlement $incomeStatusOnOrBeforeSettlement;

    public ?IncomeVerification $incomeVerification;

    public ?YesNo $isTaxable;

    /** @var float|int|null */
    public $netAmount;

    public ?FrequencyShort $netAmountFrequency;

    public ?int $numberOfRepeats;

    public ?PercentOwned $percentOwned;

    /** @var float|int|null */
    public $previousYearAmount;

    public ?CurrencyCode $primaryForeignCurrency;

    public ?ProofCodeOther $proofCode;

    public ?YesNo $proofSighted;

    public ?CarbonInterface $startDate;

    public ?YesNo $taxed;

    public ?OtherIncomeType $type;

    public ?string $x_Asset;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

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

    public function toNodifi(): array
    {
        $amount = match (true) {
            filled($this->netAmount) => $this->netAmount,
            default => $this->amount,
        };

        return [
            'kind_id' => $this->type?->incomeKind(),
            'additional_notes' => $this->benefitsDescription,
            'income_situation' => IncomeSituation::secondary()->value,
            'income_period' => $this->frequency?->toNodifi(),
            'employment_job_status' => EmploymentJobStatus::otherIncome()->value,
            'net_income' => $amount,
            'net_monthly_amount' => filled($amount) ? NormalisePaymentFrequency::make($this->frequency, $amount)->toMonthly() : null,
            'start_date' => $this->startDate?->toDateString(),
            'end_date' => $this->endDate?->toDateString(),
        ];
    }

    public function references(): array
    {
        return [
            'x_Asset',
        ];
    }
}
