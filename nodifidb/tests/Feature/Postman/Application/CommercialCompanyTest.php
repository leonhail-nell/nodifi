<?php

namespace Tests\Featuer\Postman\Application;

use Tests\AssertApplication;
use Tests\Feature\Postman\Application\ApplicationTest;
use Tests\Feature\Postman\Application\Resources\Business;
use Tests\Feature\Postman\Application\Resources\Purchase;

/**
 * @group Postman
 * @group Commercial
 * @group Commercial-Company
 */
class CommercialCompanyTest extends ApplicationTest
{
    public function arrange(): void
    {
        $this
            ->arrangeApplication()
            ->arrangeRoles()
            ->arrangeReferences();
    }

    public function makeApplicant(): void
    {
        $applicant = new Business;
        $applicant->id = $this->makeResource('businesses', 'business', [
            'kindId' => '5-2',
        ]);

        $income = $this->makeResource('incomes', 'income', [
            'kindId' => '12-30',
        ]);

        $applicant->incomes->push($income);

        $this->applicants->push($applicant);
    }

    protected function arrangeApplication(): self
    {
        foreach ([
            ['9-17', 29000, 1000, 19000, '2020', 'Titanium', 'T5', 'X29'],
            ['9-17', 29000, 1000, 19000, '2020', 'Titanium', 'T5', 'X29'],
        ] as $template) {
            $this->purchases->push(tap(new Purchase, function (Purchase $purchase) use ($template) {
                $purchase->id = $this->makePurchase(array_combine(
                    ['kindId', 'purchasePrice', 'cashDeposit', 'requiredLoanAmount', 'yearOfManufacture', 'make', 'model', 'variant'],
                    ...$template
                ));
            }));
        }

        $this->loan->id = $this->makeResource('loans', 'loan', [
            'kindId' => '2-2',
            'leadLoanAmount' => '26500',
        ]);

        $this->makeResource('parts', 'part', [
            'priority' => 1,
            'kindId' => '3-2',
            'parentType' => 'loans',
            'parentId' => $this->loan->id,
            'childType' => 'businesses',
            'childId' => $this->applicants->first()->id,
        ]);

        return $this;
    }

    protected function arrangeRoles(): self
    {
        $applicant = $this->applicants->first();

        foreach ([
            [$applicant, '4-2', '3-4', '12-26'],
            [$applicant, '4-2', '3-4', '12-26'],
            [$applicant, '4-2', '3-3', null],
            [$applicant, '4-2', '3-5', null],
        ] as $template) {
            $this->makeRole(...$template);
        }

        return $this;
    }

    protected function arrangeReferences(): self
    {
        $applicant = $this->applicants->first();

        foreach ([
            [$applicant, '6-2', '3-9', 'Accountant'],
            [$applicant, '6-3', '3-10', 'Trade'],
            [$applicant, '6-3', '3-10', 'Trade'],
        ] as $template) {
            $this->makeReference(...$template);
        }

        return $this;
    }

    public function validateApplication(AssertApplication $application): void
    {
        $application->hasRelatedCount(7, 'addresses');
        $application->hasRelatedCount(0, 'assets');
        $application->hasRelatedCount(0, 'expenses');
        $application->hasRelatedCount(5, 'incomes');
        $application->hasRelatedCount(0, 'liabilities');
        $application->hasRelatedCount(4, 'occupancies');
        $application->hasRelatedCount(4, 'people');
        $application->hasRelatedCount(2, 'purchases');
        $application->hasRelatedCount(3, 'references');
        $application->hasRelatedCount(8, 'parts');

        $application->relationIs($this->actor->getKey(), 'owner');
        $application->relationIs($this->loan->id, 'loan');

        $application->hasRelation('calculation');

        $application->hasRelated($this->purchases->pluck('id')->all(), 'purchases');
    }
}
