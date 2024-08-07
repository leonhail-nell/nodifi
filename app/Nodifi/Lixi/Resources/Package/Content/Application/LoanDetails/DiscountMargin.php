<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\DurationUnits;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class DiscountMargin extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?YesNo $discountApproved;

    /** @var float|int|null */
    public $discountedAmount;

    public ?string $discountID;

    /** @var float|int|null */
    public $discountRate;

    public ?string $discountReason;

    public ?int $duration;

    public ?DurationUnits $durationUnits;

    public ?CarbonInterface $expiryDate;

    /** @var float|int|null */
    public $maxLVR;

    /** @var float|int|null */
    public $minLVR;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'discountApproved' => YesNo::tryFrom(data_get($parameters, 'discountApproved')),
            'durationUnits' => DurationUnits::tryFrom(data_get($parameters, 'durationUnits')),
            'expiryDate' => $this->parseDate(data_get($parameters, 'expiryDate')),
        ]));
    }
}
