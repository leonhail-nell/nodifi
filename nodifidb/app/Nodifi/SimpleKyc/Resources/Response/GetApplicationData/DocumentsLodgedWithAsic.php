<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use DateTime;
use Spatie\DataTransferObject\DataTransferObject;

class DocumentsLodgedWithAsic extends DataTransferObject
{
    use ParsesDates;

    public string $documentNumber;

    public ?DateTime $dateReceived;

    public string $formCode;

    public string $description;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\DetailDescription[] */
    public array $detailDescription;

    public function __construct(array $parameters)
    {
        $parameters['dateReceived'] = $this->parseDate(data_get($parameters, 'dateReceived'), 'd M Y');

        parent::__construct($parameters);
    }
}
