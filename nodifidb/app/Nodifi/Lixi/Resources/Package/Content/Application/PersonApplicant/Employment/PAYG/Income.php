<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG;

use App\Nodifi\Lixi\Enum\FrequencyShort;
use App\Nodifi\Lixi\Enum\ProofCodePAYG;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Income extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $bonusAmount;

    /** @var float|int|null */
    public $carAllowanceAmount;

    /** @var float|int|null */
    public $commissionAmount;

    /** @var float|int|null */
    public $grossRegularOvertimeAmount;

    /** @var float|int|null */
    public $grossSalaryAmount;

    /** @var float|int|null */
    public $netBonusAmount;

    /** @var float|int|null */
    public $netCarAllowanceAmount;

    /** @var float|int|null */
    public $netCommissionAmount;

    /** @var float|int|null */
    public $netRegularOvertimeAmount;

    /** @var float|int|null */
    public $netSalaryAmount;

    /** @var float|int|null */
    public $netWorkAllowanceAmount;

    /** @var float|int|null */
    public $netWorkersCompensationAmount;

    /** @var float|int|null */
    public $otherFringeBenefitAmount;

    /** @var float|int|null */
    public $permanentAllowanceAmount;

    /** @var float|int|null */
    public $workAllowanceAmount;

    /** @var float|int|null */
    public $workersCompensationAmount;

    public ?FrequencyShort $bonusFrequency;

    public ?FrequencyShort $carAllowanceFrequency;

    public ?FrequencyShort $commissionFrequency;

    public ?FrequencyShort $grossRegularOvertimeFrequency;

    public ?FrequencyShort $grossSalaryFrequency;

    public ?FrequencyShort $netBonusFrequency;

    public ?FrequencyShort $netCarAllowanceFrequency;

    public ?FrequencyShort $netCommissionFrequency;

    public ?FrequencyShort $netRegularOvertimeFrequency;

    public ?FrequencyShort $netSalaryFrequency;

    public ?FrequencyShort $netWorkAllowanceFrequency;

    public ?FrequencyShort $netWorkersCompensationFrequency;

    public ?FrequencyShort $otherFringeBenefitFrequency;

    public ?FrequencyShort $permanentAllowanceFrequency;

    public ?FrequencyShort $workAllowanceFrequency;

    public ?FrequencyShort $workersCompensationFrequency;

    public ?ProofCodePAYG $proofCode;

    public ?YesNo $grossRegularOvertimeAmountConditionOfEmployment;

    public ?YesNo $proofSighted;

    public ?YesNo $workAllowanceAmountConditionOfEmployment;

    public function __construct(array $parameters = [])
    {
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
