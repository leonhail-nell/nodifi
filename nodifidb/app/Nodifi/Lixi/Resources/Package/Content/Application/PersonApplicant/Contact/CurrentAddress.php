<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact;

use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\HousingStatus;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Contracts\FingerprintsResource;
use App\Nodifi\Lixi\Resources\Contracts\ResidentialAddress;
use App\Nodifi\Lixi\Resources\Types\Duration;
use Carbon\CarbonInterface;

class CurrentAddress extends LixiDataTransferObject implements FingerprintsResource, ResidentialAddress
{
    use ParsesDates;

    public ?Duration $duration;

    public ?HousingStatus $housingStatus;

    public ?string $otherHousingStatusDescription;

    public ?CarbonInterface $startDate;

    public ?string $x_Landlord;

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

    public function residentialAddressId(): string
    {
        return $this->x_ResidentialAddress;
    }

    public function fingerprint(): string
    {
        return sha1(vsprintf('%s.%s', [
            optional($this->startDate)->toDateString(),
            $this->x_ResidentialAddress,
        ]));
    }

    public function toNodifi(): array
    {
        return [
            'residential_situation' => optional($this->housingStatus)->toNodifi(),
            'occupancy_situation' => OccupancySituation::current()->value,
            'start_date' => optional($this->startDate)->toDateString(),
        ];
    }

    public function references(): array
    {
        return [
            'x_Landlord',
            'x_MailingAddress',
            'x_ResidentialAddress',
        ];
    }
}
