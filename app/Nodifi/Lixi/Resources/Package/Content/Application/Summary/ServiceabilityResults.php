<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\RepaymentFrequency;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\NetDisposableIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalGrossIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalNetIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalSystemCalculatedExpenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalSystemCalculatedLivingExpenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalUserStatedLivingExpenses;

class ServiceabilityResults extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\Applicant[]|null */
    public ?array $applicant;

    /** @var float|int|null */
    public $DSR;

    /** @var float|int|null */
    public $DTI;

    public ?string $groupIdentifier;

    public ?string $groupName;

    /** @var float|int|null */
    public $LTI;

    /** @var float|int|null */
    public $maximumLoanAmount;

    /** @var float|int|null */
    public $maximumRepaymentAmount;

    public ?RepaymentFrequency $maximumRepaymentFrequency;

    /** @var float|int|null */
    public $MRIM;

    public ?NetDisposableIncome $netDisposableIncome;

    /** @var float|int|null */
    public $NSR;

    public ?YesNo $serviceable;

    public ?TotalGrossIncome $totalGrossIncome;

    public ?TotalNetIncome $totalNetIncome;

    public ?TotalSystemCalculatedExpenses $totalSystemCalculatedExpenses;

    public ?TotalSystemCalculatedLivingExpenses $totalSystemCalculatedLivingExpenses;

    public ?TotalUserStatedLivingExpenses $totalUserStatedLivingExpenses;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'maximumRepaymentFrequency' => RepaymentFrequency::tryFrom(data_get($parameters, 'maximumRepaymentFrequency')),
            'serviceable' => YesNo::tryFrom(data_get($parameters, 'serviceable')),
        ]));
    }
}
