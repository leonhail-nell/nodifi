<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RecentDocument extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $documentNumber;

    public CarbonInterface $dateReceived;

    public string $formCode;

    public ?int $numberOfPages;

    public string $description;

    /** @var null|\App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\RecentDocument\AdditionalDescription[] */
    public ?array $additionalDescription;

    public function __construct(array $parameters)
    {
        $parameters['dateReceived'] = $this->parseDate(data_get($parameters, 'dateReceived'));

        parent::__construct($parameters);
    }
}
