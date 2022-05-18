<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\Enum\OtherCommitmentCategory;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class OtherCommitment extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $amount;

    public ?DateTimeImmutable $endDate;

    public ?DateTimeImmutable $startDate;

    public ?FrequencyFull $frequency;

    public ?OtherCommitmentCategory $category;

    public ?PercentOwned $percentResponsible;

    public ?string $description;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'category' => OtherCommitmentCategory::tryFrom(data_get($parameters, 'category')),
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'frequency' => FrequencyFull::tryFrom(data_get($parameters, 'frequency')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }
}
