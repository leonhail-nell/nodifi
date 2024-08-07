<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions;

class Applicant extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?int $ageAtEndOfLoan;

    public ?YesNo $imminentlyRetiring;

    public ?int $intendedRetirementAge;

    public ?string $intendedRetirementAgeDetails;

    public ?string $name;

    public ?string $number;

    public ?RepaymentOptions $repaymentOptions;

    public ?YesNo $understandsImpactOnRetirementPlans;

    public ?string $x_Applicant;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'imminentlyRetiring' => YesNo::tryFrom(data_get($parameters, 'imminentlyRetiring')),
            'understandsImpactOnRetirementPlans' => YesNo::tryFrom(data_get($parameters, 'understandsImpactOnRetirementPlans')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Applicant',
        ];
    }
}
