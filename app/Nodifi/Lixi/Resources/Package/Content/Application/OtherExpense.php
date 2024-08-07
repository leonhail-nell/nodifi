<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\FrequencyShort;
use App\Nodifi\Lixi\Enum\OtherExpenseCategory;
use App\Nodifi\Lixi\Enum\OtherExpenseType;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\HasOwners;
use App\Nodifi\Lixi\Resources\Contracts\IdentifiesOwnership;
use App\Nodifi\Lixi\Resources\Package\Content\Application\OtherExpense\Arrears;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;
use Carbon\CarbonInterface;

class OtherExpense extends LixiDataTransferObject implements IdentifiesOwnership
{
    use HasOwners;
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $amount;

    public ?Arrears $arrears;

    public ?OtherExpenseCategory $category;

    public ?string $description;

    public ?CarbonInterface $endDate;

    public ?FrequencyShort $frequency;

    public ?YesNo $hasArrears;

    public ?PercentOwned $percentOwned;

    public ?CarbonInterface $startDate;

    public ?OtherExpenseType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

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
