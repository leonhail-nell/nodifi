<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\PPSR\Registration;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\RegistrationEventType;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RegistrationEvent extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?string $PPSRTransactionID;

    public ?DateTimeImmutable $changeDateTime;

    public ?string $changeNumber;

    public ?RegistrationEventType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'changeDateTime' => $this->parseDate(data_get($parameters, 'changeDateTime')),
            'type' => RegistrationEventType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
