<?php

namespace Tests\Feature\Postman\Application;

use Tests\AssertApplication;
use Tests\Feature\Postman\Application\Resources\CreditCard;
use Tests\Feature\Postman\Application\Resources\Investment;
use Tests\Feature\Postman\Application\Resources\Person;
use Tests\Feature\Postman\Application\Resources\Savings;

/**
 * @group Postman
 * @group Consumer
 * @group Consumer-Individual
 */
class ConsumerIndividualTest extends ApplicationTest
{
    protected CreditCard $creditCard;

    protected Investment $investment;

    protected Savings $savings;

    protected function setUp(): void
    {
        parent::setUp();

        $this->creditCard = new CreditCard;
        $this->investment = new Investment;
        $this->savings = new Savings;
    }

    public function makeApplicant(): void
    {
        $applicant = new Person;
        $applicant->id = $this->makeResource('people', 'person', [
            'kindId' => '4-2',
        ]);

        $applicant->address->id = $this->makeResource('addresses', 'address', []);
        $applicant->incomes->id = $this->makeResource('incomes', 'income', [
            'kindId' => '12-28',
            'people' => [$applicant->id],
        ]);

        $this->applicants->push($applicant);
    }

    public function arrange(): void
    {
        $this
            ->arrangeApplication()
            ->arrangeInvestmentProperty()
            ->arrangeCreditCard()
            ->arrangeSavings()
            ->arrangeRent()
            ->arrangeReferences();
    }

    protected function arrangeApplication(): self
    {
        $this->loan->id = $this->makeResource('loans', 'loan', [
            'kindId' => '2-5',
        ]);

        $this->makeResource('parts', 'part', [
            'priority' => 1,
            'kindId' => '3-2',
            'parentType' => 'loans',
            'parentId' => $this->loan->id,
            'childType' => 'people',
            'childId' => $this->applicants->first()->id,
        ]);

        $this->makeResource('occupancies', 'occupancy', [
            'addressId' => $this->applicants->first()->address->id,
            'personId' => $this->applicants->first()->id,
        ]);

        $this->makeResource('purchases', 'purchase', [
            'kindId' => '9-2',
            'personId' => $this->applicants->first()->id,
        ]);

        return $this;
    }

    protected function arrangeInvestmentProperty(): self
    {
        $this->investment->expense->id = $this->makeResource('expenses', 'expense', [
            'kindId' => '11-30',
            'people' => [$this->applicants->first()->id],
        ]);

        $this->investment->liability->id = $this->makeResource('liabilities', 'liability', [
            'kindId' => '13-20',
            'expenses' => [$this->investment->expense->id],
            'people' => [$this->applicants->first()->id],
        ]);

        $this->investment->income->id = $this->makeResource('incomes', 'income', [
            'kindId' => '12-21',
            'people' => [$this->applicants->first()->id],
        ]);

        $this->investment->asset->id = $this->makeResource('assets', 'asset', [
            'kindId' => '10-14',
            'expenses' => [$this->investment->expense->id],
            'liabilities' => [$this->investment->liability->id],
            'incomes' => [$this->investment->income->id],
            'people' => [$this->applicants->first()->id],
        ]);

        $this->investment->address->id = $this->makeResource('addresses', 'address', [
            'incomeId' => $this->investment->income->id,
            'assetId' => $this->investment->asset->id,
        ]);

        return $this;
    }

    protected function arrangeCreditCard(): self
    {
        $this->creditCard->expense->id = $this->makeResource('expenses', 'expense', [
            'kindId' => '11-11',
            'people' => [$this->applicants->first()->id],
        ]);

        $this->creditCard->liability->id = $this->makeResource('liabilities', 'liability', [
            'kindId' => '13-3',
            'expenses' => [$this->creditCard->expense->id],
            'people' => [$this->applicants->first()->id],
        ]);

        return $this;
    }

    protected function arrangeSavings(): self
    {
        $this->savings->asset->id = $this->makeResource('assets', 'asset', [
            'kindId' => '10-4',
            'people' => [$this->applicants->first()->id],
        ]);

        return $this;
    }

    protected function arrangeRent(): self
    {
        $this->makeResource('expenses', 'expense', [
            'kindId' => '11-8',
            'people' => [$this->applicants->first()->id],
        ]);

        return $this;
    }

    protected function arrangeReferences(): self
    {
        foreach ([
            ['6-5', '3-12', 'Friend'],
            ['6-5', '3-12', 'Friend'],
            ['6-4', '3-11', 'Landlord - Private'],
        ] as $template) {
            [$referenceKindId, $partKindId, $relationship] = $template;

            $addressId = $this->makeResource('addresses', 'address', []);
            $referenceId = $this->makeResource('references', 'reference', [
                'kindId' => $referenceKindId,
                'addressId' => $addressId,
                'relationship' => $relationship,
            ]);
            $this->makeResource('parts', 'part', [
                'kindId' => $partKindId,
                'parentType' => 'loans',
                'parentId' => $this->loan->id,
                'childType' => 'references',
                'childId' => $referenceId,
            ]);
        }

        return $this;
    }

    public function validateApplication(AssertApplication $application): void
    {
        $application->hasRelatedCount(5, 'addresses');
        $application->hasRelatedCount(2, 'assets');
        $application->hasRelatedCount(3, 'expenses');
        $application->hasRelatedCount(2, 'incomes');
        $application->hasRelatedCount(2, 'liabilities');
        $application->hasRelatedCount(1, 'occupancies');
        $application->hasRelatedCount(1, 'people');
        $application->hasRelatedCount(1, 'purchases');
        $application->hasRelatedCount(3, 'references');
        $application->hasRelatedCount(4, 'parts');

        $application->relationIs($this->actor->getKey(), 'owner');
        $application->relationIs($this->loan->id, 'loan');

        $application->hasRelation('calculation');

        $application->hasRelated([$this->investment->asset->id, $this->savings->asset->id], 'assets');
    }
}
