<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Enum\FrequencyShort;
use App\Nodifi\Lixi\Enum\ProofCodePAYG;
use App\Nodifi\Lixi\Enum\YesNo;

class Income extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $bonusAmount;

    public ?FrequencyShort $bonusFrequency;

    /** @var float|int|null */
    public $carAllowanceAmount;

    public ?FrequencyShort $carAllowanceFrequency;

    /** @var float|int|null */
    public $commissionAmount;

    public ?FrequencyShort $commissionFrequency;

    /** @var float|int|null */
    public $grossRegularOvertimeAmount;

    public ?YesNo $grossRegularOvertimeAmountConditionOfEmployment;

    public ?FrequencyShort $grossRegularOvertimeFrequency;

    /** @var float|int|null */
    public $grossSalaryAmount;

    public ?FrequencyShort $grossSalaryFrequency;

    /** @var float|int|null */
    public $netBonusAmount;

    public ?FrequencyShort $netBonusFrequency;

    /** @var float|int|null */
    public $netCarAllowanceAmount;

    public ?FrequencyShort $netCarAllowanceFrequency;

    /** @var float|int|null */
    public $netCommissionAmount;

    public ?FrequencyShort $netCommissionFrequency;

    /** @var float|int|null */
    public $netRegularOvertimeAmount;

    public ?FrequencyShort $netRegularOvertimeFrequency;

    /** @var float|int|null */
    public $netSalaryAmount;

    public ?FrequencyShort $netSalaryFrequency;

    /** @var float|int|null */
    public $netWorkAllowanceAmount;

    public ?FrequencyShort $netWorkAllowanceFrequency;

    /** @var float|int|null */
    public $netWorkersCompensationAmount;

    public ?FrequencyShort $netWorkersCompensationFrequency;

    /** @var float|int|null */
    public $otherFringeBenefitAmount;

    public ?FrequencyShort $otherFringeBenefitFrequency;

    /** @var float|int|null */
    public $permanentAllowanceAmount;

    public ?FrequencyShort $permanentAllowanceFrequency;

    public ?ProofCodePAYG $proofCode;

    public ?YesNo $proofSighted;

    /** @var float|int|null */
    public $workAllowanceAmount;

    public ?YesNo $workAllowanceAmountConditionOfEmployment;

    public ?FrequencyShort $workAllowanceFrequency;

    /** @var float|int|null */
    public $workersCompensationAmount;

    public ?FrequencyShort $workersCompensationFrequency;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'bonusFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'bonusFrequency')),
            'carAllowanceFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'carAllowanceFrequency')),
            'commissionFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'commissionFrequency')),
            'grossRegularOvertimeAmountConditionOfEmployment' => YesNo::tryFrom(data_get($parameters, 'grossRegularOvertimeAmountConditionOfEmployment')),
            'grossRegularOvertimeFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'grossRegularOvertimeFrequency')),
            'grossSalaryFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'grossSalaryFrequency')),
            'netBonusFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'netBonusFrequency')),
            'netCarAllowanceFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'netCarAllowanceFrequency')),
            'netCommissionFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'netCommissionFrequency')),
            'netRegularOvertimeFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'netRegularOvertimeFrequency')),
            'netSalaryFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'netSalaryFrequency')),
            'netWorkAllowanceFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'netWorkAllowanceFrequency')),
            'netWorkersCompensationFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'netWorkersCompensationFrequency')),
            'otherFringeBenefitFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'otherFringeBenefitFrequency')),
            'permanentAllowanceFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'permanentAllowanceFrequency')),
            'proofCode' => ProofCodePAYG::tryFrom(data_get($parameters, 'proofCode')),
            'proofSighted' => YesNo::tryFrom(data_get($parameters, 'proofSighted')),
            'workAllowanceAmountConditionOfEmployment' => YesNo::tryFrom(data_get($parameters, 'workAllowanceAmountConditionOfEmployment')),
            'workAllowanceFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'workAllowanceFrequency')),
            'workersCompensationFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'workersCompensationFrequency')),
        ]));
    }
}
