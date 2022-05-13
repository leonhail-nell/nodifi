<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Registration extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?string $givingOfNoticeIdentifier;

    public ?Polar $purchaseMoneySecurityInterest;

    public ?DateTimeImmutable $registrationEndDateTime;

    public ?string $registrationNumber;

    public ?DateTimeImmutable $registrationStartDateTime;

    public ?string $registrationToken;

    public ?string $securedPartyGroupNumber;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Registration\RegistrationEvent[]|null */
    public ?array $registrationEvent;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'purchaseMoneySecurityInterest' => Polar::tryFrom(data_get($parameters, 'purchaseMoneySecurityInterest')),
            'registrationEndDateTime' => $this->parseDate(data_get($parameters, 'registrationEndDateTime')),
            'registrationStartDateTime' => $this->parseDate(data_get($parameters, 'registrationStartDateTime')),
        ]));
    }
}
