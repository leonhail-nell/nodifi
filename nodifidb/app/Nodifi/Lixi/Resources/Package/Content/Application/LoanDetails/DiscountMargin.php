<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\DurationUnits;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DiscountMargin extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?DurationUnits $durationUnits;

    public ?float $discountRate;

    public ?float $discountedAmount;

    public ?int $duration;

    public ?string $discountReason;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'durationUnits' => DurationUnits::tryFrom(data_get($parameters, 'durationUnits')),
        ]));
    }
}
