<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class OwnershipDealing extends LixiDataTransferObject
{
    use ParsesDates;

    public ?string $dealingNumber;

    public ?string $documentType;

    public ?CarbonInterface $registrationDate;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'registrationDate' => $this->parseDate(data_get($parameters, 'registrationDate')),
        ]));
    }
}
