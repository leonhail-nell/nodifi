<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\HousingStatus;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class PostSettlementAddress extends LixiDataTransferObject
{
    use ParsesDates;

    public ?HousingStatus $housingStatus;

    public ?CarbonInterface $startDate;

    public ?string $x_MailingAddress;

    public ?string $x_ResidentialAddress;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'housingStatus' => HousingStatus::tryFrom(data_get($parameters, 'housingStatus')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_MailingAddress',
            'x_ResidentialAddress',
        ];
    }
}
