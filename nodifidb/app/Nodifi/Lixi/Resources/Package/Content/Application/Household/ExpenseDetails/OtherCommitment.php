<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails;

use App\Nodifi\Enum\Values\ExpenseGroup;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\Enum\OtherCommitmentCategory;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\IdentifiesOwnership;
use App\Nodifi\Lixi\Resources\Concerns\NormalisesPaymentFrequency;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class OtherCommitment extends LixiDataTransferObject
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

    public ?OtherCommitmentCategory $category;

    public ?string $description;

    public ?CarbonImmutable $endDate;

    public ?FrequencyFull $frequency;

    public ?PercentOwned $percentResponsible;

    public ?CarbonImmutable $startDate;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'category' => OtherCommitmentCategory::tryFrom(data_get($parameters, 'category')),
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'frequency' => FrequencyFull::tryFrom(data_get($parameters, 'frequency')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }

    public function toNodifi(): array
    {
        return [
            'kind_id' => optional($this->category)->expenseKind(),
            'expense_group' => ExpenseGroup::otherExpense(),
            'payment_amount' => $this->toMonthly(),
            'payment_frequency' => Frequency::monthly(),
            'ownership' => $this->ownership()->toArray(),
        ];
    }

    public function toMonthly(): float
    {
        return $this->baseToMonthly($this->frequency, $this->amount);
    }

    public function ownership(): Collection
    {
        return $this->baseOwnership($this->percentResponsible->owner ?? []);
    }
}
