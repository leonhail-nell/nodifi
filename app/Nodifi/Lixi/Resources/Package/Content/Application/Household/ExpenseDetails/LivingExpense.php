<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\Enum\LivingExpenseCategory;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\HasOwners;
use App\Nodifi\Lixi\Resources\Contracts\IdentifiesOwnership;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Carbon\CarbonInterface;

class LivingExpense extends LixiDataTransferObject implements IdentifiesOwnership
{
    use HasOwners;
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $amount;

    public ?LivingExpenseCategory $category;

    public ?string $description;

    public ?CarbonInterface $endDate;

    public ?FrequencyFull $frequency;

    public ?PercentOwned $percentResponsible;

    public ?CarbonInterface $startDate;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        if (! ($category = LivingExpenseCategory::tryFrom(data_get($parameters, 'description')))) {
            $category = LivingExpenseCategory::tryFrom(data_get($parameters, 'category'));
        }

        parent::__construct(array_merge($parameters, [
            'category' => $category,
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'frequency' => FrequencyFull::tryFrom(data_get($parameters, 'frequency')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }

    public function toMonthly(): float
    {
        return NormalisePaymentFrequency::make($this->frequency, $this->amount)->toMonthly();
    }

    public function toNodifi(): array
    {
        return [
            ($this->category->toNodifi() ?? '') => $this->toMonthly(),
        ];
    }
}
