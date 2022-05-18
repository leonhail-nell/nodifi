<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\PPSR;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\YesNo;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Registration extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?string $givingOfNoticeIdentifier;

    public ?YesNo $purchaseMoneySecurityInterest;

    public ?DateTimeImmutable $registrationEndDateTime;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\PPSR\Registration\RegistrationEvent[]|null */
    public ?array $registrationEvent;

    public ?string $registrationNumber;

    public ?DateTimeImmutable $registrationStartDateTime;

    public ?string $registrationToken;

    public ?string $securedPartyGroupNumber;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'purchaseMoneySecurityInterest' => YesNo::tryFrom(data_get($parameters, 'purchaseMoneySecurityInterest')),
            'registrationEndDateTime' => $this->parseDate(data_get($parameters, 'registrationEndDateTime')),
            'registrationStartDateTime' => $this->parseDate(data_get($parameters, 'registrationStartDateTime')),
        ]));
    }
}
