<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Actions;

use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class DeleteOrphanEntity
{
    public function __invoke(Person|Business $entity): void
    {
        throw_unless(
            $entity->isOrphan(),
            ValidationException::withMessages([
                'entity' => "Entity `{$entity->id}` is not an orphan and cannot be deleted via this endpoint.",
            ])
        );

        $incomes = $entity->incomes()->get();
        $assets = $entity->assets()->get();
        $liabilities = $entity->liabilities()->get();
        $expenses = $entity->expenses()->get();

        $entity->incomes()->detach();
        $entity->assets()->detach();
        $entity->liabilities()->detach();
        $entity->expenses()->detach();

        $this->deleteOrphanedFinancialObjects($incomes);
        $this->deleteOrphanedFinancialObjects($assets);
        $this->deleteOrphanedFinancialObjects($liabilities);
        $this->deleteOrphanedFinancialObjects($expenses);

        $entity->delete();
    }

    /**
     * @template T of Income|Asset|Liability|Expense
     *
     * @param  Collection<int, T>  $financialObjects
     */
    private function deleteOrphanedFinancialObjects(Collection $financialObjects): void
    {
        $financialObjects->each(
            function (Income|Asset|Liability|Expense $financialObject) {
                $financialObject->refresh();

                if ($financialObject->people()->doesntExist() && $financialObject->businesses()->doesntExist()) {
                    $financialObject->delete();
                }
            }
        );
    }
}
