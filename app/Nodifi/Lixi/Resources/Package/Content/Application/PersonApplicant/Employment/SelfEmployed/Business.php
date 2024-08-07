<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class Business extends LixiDataTransferObject
{
    use ParsesDates;

    public ?string $australianBIC;

    public ?string $customIndustryCode;

    public ?string $GICSCode;

    public ?string $industry;

    public ?string $industryCode;

    public ?YesNo $isAFranchise;

    public ?string $mainBusinessActivity;

    public ?int $numberOfEmployees;

    public ?int $numberOfLocations;

    public ?YesNo $ownPremises;

    public ?CarbonInterface $startDate;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'isAFranchise' => YesNo::tryFrom(data_get($parameters, 'isAFranchise')),
            'ownPremises' => YesNo::tryFrom(data_get($parameters, 'ownPremises')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }
}
