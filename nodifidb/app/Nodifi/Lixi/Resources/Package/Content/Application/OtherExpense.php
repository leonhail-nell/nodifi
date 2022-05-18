<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\FrequencyShort;
use App\Nodifi\Lixi\Enum\OtherExpenseCategory;
use App\Nodifi\Lixi\Enum\OtherExpenseType;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\OtherExpense\Arrears;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class OtherExpense extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $amount;

    public ?Arrears $arrears;

    public ?DateTimeImmutable $endDate;

    public ?DateTimeImmutable $startDate;

    public ?FrequencyShort $frequency;

    public ?OtherExpenseCategory $category;

    public ?OtherExpenseType $type;

    public ?PercentOwned $percentOwned;

    public ?YesNo $hasArrears;

    public ?string $description;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'category' => OtherExpenseCategory::tryFrom(data_get($parameters, 'category')),
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'frequency' => FrequencyShort::tryFrom(data_get($parameters, 'frequency')),
            'hasArrears' => YesNo::tryFrom(data_get($parameters, 'hasArrears')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'type' => OtherExpenseType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
