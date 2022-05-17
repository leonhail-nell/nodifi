<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Business extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?DateTimeImmutable $startDate;

    public ?YesNo $isAFranchise;

    public ?YesNo $ownPremises;

    public ?int $numberOfEmployees;

    public ?int $numberOfLocations;

    public ?string $GICSCode;

    public ?string $australianBIC;

    public ?string $customIndustryCode;

    public ?string $industry;

    public ?string $industryCode;

    public ?string $mainBusinessActivity;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'isAFranchise' => YesNo::tryFrom(data_get($parameters, 'isAFranchise')),
            'ownPremises' => YesNo::tryFrom(data_get($parameters, 'ownPremises')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }
}
