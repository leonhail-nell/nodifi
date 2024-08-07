<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\PPSR\Registration;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\RegistrationEventType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class RegistrationEvent extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?CarbonInterface $changeDateTime;

    public ?string $changeNumber;

    public ?string $PPSRTransactionID;

    public ?RegistrationEventType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'changeDateTime' => $this->parseDate(data_get($parameters, 'changeDateTime')),
            'type' => RegistrationEventType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
