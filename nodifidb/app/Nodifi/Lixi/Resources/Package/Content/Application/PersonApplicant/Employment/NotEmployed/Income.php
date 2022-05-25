<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\NotEmployed;

use App\Nodifi\Enum\Kinds\Income as KindsIncome;
use App\Nodifi\Lixi\Enum\FrequencyShort;
use App\Nodifi\Lixi\Enum\ProofCodeNotEmployed;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\NormalisesPaymentFrequency;

class Income extends LixiDataTransferObject
{
    use NormalisesPaymentFrequency {
        toMonthly as baseToMonthly;
        toAnnual as baseToAnnual;
    }

    /** @var float|int|null */
    public $governmentBenefitsAmount;

    public ?FrequencyShort $governmentBenefitsFrequency;

    /** @var float|int|null */
    public $netGovernmentBenefitsAmount;

    public ?FrequencyShort $netGovernmentBenefitsFrequency;

    /** @var float|int|null */
    public $netNewstartAllowanceAmount;

    public ?FrequencyShort $netNewstartAllowanceFrequency;

    /** @var float|int|null */
    public $netOtherIncomeAmount;

    public ?FrequencyShort $netOtherIncomeFrequency;

    /** @var float|int|null */
    public $netPrivatePensionAmount;

    public ?FrequencyShort $netPrivatePensionFrequency;

    /** @var float|int|null */
    public $netSuperannuationAmount;

    public ?FrequencyShort $netSuperannuationFrequency;

    /** @var float|int|null */
    public $newstartAllowanceAmount;

    public ?FrequencyShort $newstartAllowanceFrequency;

    /** @var float|int|null */
    public $otherIncomeAmount;

    public ?string $otherIncomeDescription;

    public ?FrequencyShort $otherIncomeFrequency;

    /** @var float|int|null */
    public $privatePensionAmount;

    public ?FrequencyShort $privatePensionFrequency;

    public ?ProofCodeNotEmployed $proofCode;

    public ?YesNo $proofSighted;

    public ?YesNo $SMSF;

    /** @var float|int|null */
    public $superannuationAmount;

    public ?FrequencyShort $superannuationFrequency;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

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

    public function toNodifi(): array
    {
        $income = $this->resolveIncome();

        return [
            'kind_id' => $income['kind'] ?? null,
            'net_monthly_amount' => $this->toMonthly(),
        ];
    }

    public function resolveIncome()
    {
        return collect([
            [
                'kind' => KindsIncome::centrelink()->value,
                'amount' => $this->netGovernmentBenefitsAmount,
                'frequency' => $this->netGovernmentBenefitsFrequency,
            ],
            [
                'kind' => KindsIncome::newstart()->value,
                'amount' => $this->netNewstartAllowanceAmount,
                'frequency' => $this->netNewstartAllowanceFrequency,
            ],
            [
                'kind' => KindsIncome::otherBenefits()->value,
                'amount' => $this->netOtherIncomeAmount,
                'frequency' => $this->netOtherIncomeFrequency,
            ],
            [
                'kind' => KindsIncome::privatePension()->value,
                'amount' => $this->netPrivatePensionAmount,
                'frequency' => $this->netPrivatePensionFrequency,
            ],
            [
                'kind' => KindsIncome::superannuation()->value,
                'amount' => $this->netSuperannuationAmount,
                'frequency' => $this->netSuperannuationFrequency,
            ],
        ])->first(fn ($income) => $income['amount'] > 0);
    }

    public function toMonthly(): float
    {
        if (! $income = $this->resolveIncome()) {
            return 0.00;
        }

        return $this->baseToMonthly($income['frequency'], $income['amount']);
    }

    public function toAnnual(): float
    {
        if (! $income = $this->resolveIncome()) {
            return 0.00;
        }

        return $this->baseToAnnual($income['frequency'], $income['amount']);
    }
}
