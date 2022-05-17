<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\HousingStatus;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PostSettlementAddress extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $x_MailingAddress;

    public ?string $x_ResidentialAddress;

    public ?DateTimeImmutable $startDate;

    public ?HousingStatus $housingStatus;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'housingStatus' => HousingStatus::tryFrom(data_get($parameters, 'housingStatus')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }
}
