<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class BuilderLicence extends LixiDataTransferObject
{
    use ParsesDates;

    public ?CarbonInterface $expiryDate;

    public ?string $licenceNumber;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'expiryDate' => $this->parseDate(data_get($parameters, 'expiryDate')),
        ]));
    }
}
