<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class Settlement extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    /** @var float|int|null */
    public $payoutFigure;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Settlement\Security[]|null */
    public ?array $security;

    public ?CarbonInterface $settlementBookingDateTime;

    public ?string $settlementReferenceNumber;

    public ?string $x_SettlementBookingAddress;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'settlementBookingDateTime' => $this->parseDate(data_get($parameters, 'settlementBookingDateTime')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_SettlementBookingAddress',
        ];
    }
}
