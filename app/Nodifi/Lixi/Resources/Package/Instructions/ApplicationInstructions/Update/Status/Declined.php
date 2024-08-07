<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions\Update\Status;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\CreditReportingBody;
use App\Nodifi\Lixi\Enum\DeclinedReasonApplicationInstructions;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Declined extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?CreditReportingBody $creditReportingBody;

    public ?string $details;

    public ?DeclinedReasonApplicationInstructions $reason;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'creditReportingBody' => CreditReportingBody::tryFrom(data_get($parameters, 'creditReportingBody')),
            'reason' => DeclinedReasonApplicationInstructions::tryFrom(data_get($parameters, 'reason')),
        ]));
    }
}
