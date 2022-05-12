<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\CreditHistoryIssue;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CreditHistory extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $details;

    public ?DateTimeImmutable $endDate;

    public ?Polar $isCurrent;

    public ?CreditHistoryIssue $issue;

    public ?DateTimeImmutable $startDate;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'isCurrent' => Polar::tryFrom(data_get($parameters, 'isCurrent')),
            'issue' => CreditHistoryIssue::tryFrom(data_get($parameters, 'issue')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }
}
