<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\HousingStatus;
use App\Nodifi\Lixi\Resources\Types\Duration;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PriorAddress extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?string $x_ResidentialAddress;

    public ?DateTimeImmutable $endDate;

    public ?DateTimeImmutable $startDate;

    public ?Duration $duration;

    public ?HousingStatus $housingStatus;

    public ?string $otherHousingStatusDescription;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'housingStatus' => HousingStatus::tryFrom(data_get($parameters, 'housingStatus')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }
}
