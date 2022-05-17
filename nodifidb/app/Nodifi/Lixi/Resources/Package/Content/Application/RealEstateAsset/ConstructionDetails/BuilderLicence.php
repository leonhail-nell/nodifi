<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BuilderLicence extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?DateTimeImmutable $expiryDate;

    public ?string $licenceNumber;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'expiryDate' => $this->parseDate(data_get($parameters, 'expiryDate')),
        ]));
    }
}
