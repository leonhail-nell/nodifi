<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\AdministrativeAdviceType;
use App\Nodifi\Lixi\Enum\NotationStatus;
use App\Nodifi\Lixi\Enum\NotationType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class Notation extends LixiDataTransferObject
{
    use ParsesDates;

    public ?AdministrativeAdviceType $administrativeAdviceType;

    public ?CarbonInterface $date;

    public ?string $dealingNumber;

    public ?string $description;

    public ?CarbonInterface $expiryDate;

    public ?NotationType $notationType;

    public ?string $priorityNoticeID;

    public ?string $recentActivityDescription;

    public ?NotationStatus $status;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'administrativeAdviceType' => AdministrativeAdviceType::tryFrom(data_get($parameters, 'administrativeAdviceType')),
            'date' => $this->parseDate(data_get($parameters, 'date')),
            'expiryDate' => $this->parseDate(data_get($parameters, 'expiryDate')),
            'notationType' => NotationType::tryFrom(data_get($parameters, 'notationType')),
            'status' => NotationStatus::tryFrom(data_get($parameters, 'status')),
        ]));
    }
}
