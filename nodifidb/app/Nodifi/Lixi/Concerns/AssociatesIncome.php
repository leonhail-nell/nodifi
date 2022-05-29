<?php

namespace App\Nodifi\Lixi\Concerns;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Lixi\LixiTraveler;
use Illuminate\Support\Arr;

trait AssociatesIncome
{
    protected LixiTraveler $traveler;

    protected function associateIncome(array $income): void
    {
        $incomeableType = $this->identifyFamResourceType($income);
        $incomeableId = $this->identifyFamResourceId($income, 'incomeable_id');
        $personId = $this->identifyFamResourceId($income, 'person_id');

        if ($addressId = $this->identifyFamResourceId($income, 'address_id')) {
            Arr::set($income, 'address_id', $addressId);
        }

        // Create the income record
        tap($this->traveler->getApplication()->incomes()->save(
            Resources::getModel('incomes')::make()->forceFill($income)
        ), function (Income $income) use ($incomeableType, $incomeableId, $personId) {
            if ($incomeableType && $incomeableId) {
                // Associate the income with the corresponding incomeable
                Resources::getModel($incomeableType)->forceFill([
                    'id' => $incomeableId,
                ])->incomes()->attach($income);
            }

            // Associate the income with the corresponding person record
            if ($person = Resources::getModel('people')->find($personId)) {
                $person->incomes()->attach($income);
            }
        });
    }

    /**
     * Identify the FAM resource type from the incomeable_type if set.
     * The `incomeable_type` will be unset from the `$income` parameter.
     *
     * @psalm-param-out  array  $income
     */
    private function identifyFamResourceType(array &$income): ?string
    {
        return Arr::pull($income, 'incomeable_type');
    }

    /**
     * Get the corresponding FAM resource ID for the given Lixi `$key`.
     * The `$key` index will be unset from the `$income` parameter.
     *
     * @psalm-param-out  array  $income
     */
    private function identifyFamResourceId(array &$income, string $key): ?int
    {
        if (blank($id = Arr::pull($income, $key))) {
            return null;
        }

        return $this->traveler->getFamResource($id);
    }
}
