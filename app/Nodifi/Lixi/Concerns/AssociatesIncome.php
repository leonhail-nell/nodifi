<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Concerns;

use App\Models\Application\Income;
use App\Models\Application\Person;
use Illuminate\Support\Arr;

trait AssociatesIncome
{
    /**
     * @param  class-string<\App\Models\Application\Person|\App\Models\Application\Business|\App\Models\Application\Asset>|null  $model
     */
    protected function associateIncome(array $income, ?string $model = Person::class): void
    {
        $model ??= Person::class;
        $incomeableType = $this->identifyFamResourceType($income);
        $incomeableId = $this->identifyFamResourceId($income, 'incomeable_id');
        $incomeableForeignId = $this->identifyFamResourceId($income, $model::make()->getForeignKey());

        if ($addressId = $this->identifyFamResourceId($income, 'address_id')) {
            Arr::set($income, 'address_id', $addressId);
        }

        // Create the income record
        $income = $this->traveler->getApplication()->incomes()->forceCreate($income);

        if ($incomeableType && $incomeableId) {
            /**
             * Associate the income with the corresponding incomeable.
             *
             * @var class-string<\App\Models\Application\Person|\App\Models\Application\Business|\App\Models\Application\Asset> */
            $modelClass = config("models.tenants.{$incomeableType}.class");

            (new $modelClass())->forceFill([
                'id' => $incomeableId,
            ])->incomes()->attach($income);
        }

        // Associate the income with the corresponding person record
        /** @var \App\Models\Application\Person|\App\Models\Application\Business|\App\Models\Application\Asset|null $related */
        $related = $model::find($incomeableForeignId);

        if (! is_null($related)) {
            $related->incomes()->attach($income);
        }
    }

    /**
     * Identify the FAM resource type from the incomeable_type if set.
     * The `incomeable_type` will be unset from the `$income` parameter.
     */
    private function identifyFamResourceType(array &$income): ?string
    {
        return Arr::pull($income, 'incomeable_type');
    }

    /**
     * Get the corresponding FAM resource ID for the given Lixi `$key`.
     * The `$key` index will be unset from the `$income` parameter.
     */
    private function identifyFamResourceId(array &$income, string $key): ?string
    {
        if (blank($id = Arr::pull($income, $key))) {
            return null;
        }

        return $this->getFamResource($id);
    }
}
