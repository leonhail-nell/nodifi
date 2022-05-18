<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Settlement extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?string $x_SettlementBookingAddress;

    /** @var float|int|null */
    public $payoutFigure;

    public ?DateTimeImmutable $settlementBookingDateTime;

    public ?string $settlementReferenceNumber;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Settlement\Security[]|null */
    public ?array $security;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'settlementBookingDateTime' => $this->parseDate(data_get($parameters, 'settlementBookingDateTime')),
        ]));
    }
}
