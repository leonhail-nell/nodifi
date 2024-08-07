<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\DurationUnits;
use App\Nodifi\Lixi\LixiDataTransferObject;

class DiscountMargin extends LixiDataTransferObject
{
    use Sequenced;

    /** @var float|int|null */
    public $discountedAmount;

    /** @var float|int|null */
    public $discountRate;

    public ?string $discountReason;

    public ?int $duration;

    public ?DurationUnits $durationUnits;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'durationUnits' => DurationUnits::tryFrom(data_get($parameters, 'durationUnits')),
        ]));
    }
}
