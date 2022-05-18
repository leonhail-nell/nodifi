<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\CreditHistoryIssue;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CreditHistory extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $details;

    public ?YesNo $isCurrent;

    public ?CreditHistoryIssue $issue;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'isCurrent' => YesNo::tryFrom(data_get($parameters, 'isCurrent')),
            'issue' => CreditHistoryIssue::tryFrom(data_get($parameters, 'issue')),
        ]));
    }
}
