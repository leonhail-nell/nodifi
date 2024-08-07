<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions\Update\Status;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PreApproved extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?float $establishmentAndGovernmentFees;

    public ?float $estimatedBorrowingPower;

    public ?float $estimatedRepaymentAmount;
}
