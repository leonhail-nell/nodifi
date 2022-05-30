<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\Enum\LivingExpenseCategory;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\IdentifiesOwnership;
use App\Nodifi\Lixi\Resources\Concerns\NormalisesPaymentFrequency;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class LivingExpense extends LixiDataTransferObject
{
    use IdentifiesOwnership {
        ownership as baseOwnership;
    }
    use NormalisesPaymentFrequency {
        toMonthly as baseToMonthly;
    }
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $amount;

    public ?LivingExpenseCategory $category;

    public ?string $description;

    public ?CarbonImmutable $endDate;

    public ?FrequencyFull $frequency;

    public ?PercentOwned $percentResponsible;

    public ?CarbonImmutable $startDate;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'category' => LivingExpenseCategory::tryFrom(data_get($parameters, 'category')),
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'frequency' => FrequencyFull::tryFrom(data_get($parameters, 'frequency')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }

    public function ownership(): Collection
    {
        return $this->baseOwnership(optional($this->percentResponsible)->owner ?? []);
    }

    public function toMonthly(): float
    {
        return $this->baseToMonthly($this->frequency, $this->amount);
    }

    public function toNodifi(): array
    {
        return [
            $this->category->toNodifi() => $this->toMonthly(),
        ];
    }
}
