<?php

namespace Tests\Feature\Postman\Application;

use App\Http\Helpers\JsonApi\Resources;
use Tests\AssertApplication;
use Tests\Feature\Postman\Application\Resources\CreditCard;
use Tests\Feature\Postman\Application\Resources\Investment;
use Tests\Feature\Postman\Application\Resources\Savings;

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
        $this->person->id = $this->makeResource('people', 'person', [
            'kindId' => '4-2',
        ]);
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
        $this->loan->id = $this->makeResource('loans', 'loan', []);

        $this->makeResource('parts', 'part', [
            'priority' => 1,
            'kindId' => '3-2',
            'parentType' => 'loans',
            'parentId' => $this->loan->id,
            'childType' => 'people',
            'childId' => $this->person->id,
        ]);

        $this->person->address->id = $this->makeResource('addresses', 'address', []);

        $this->makeResource('occupancies', 'occupancy', [
            'addressId' => $this->person->address->id,
            'personId' => $this->person->id,
        ]);

        $this->person->income->id = $this->makeResource('incomes', 'income', [
            'kindId' => '12-28',
            'personId' => $this->person->id,
        ]);

        $this->makeResource('purchases', 'purchase', [
            'kindId' => '9-2',
            'personId' => $this->person->id,
        ]);

        return $this;
    }

    protected function arrangeInvestmentProperty(): self
    {
        $this->investment->expense->id = $this->makeResource('expenses', 'expense', [
            'kindId' => '11-30',
            'personId' => $this->person->id,
        ]);

        $this->investment->liability->id = $this->makeResource('liabilities', 'liability', [
            'kindId' => '13-20',
            'expenseId' => $this->investment->expense->id,
            'personId' => $this->person->id,
        ]);

        $this->investment->income->id = $this->makeResource('incomes', 'income', [
            'kindId' => '12-21',
            'personId' => $this->person->id,
        ]);

        $this->investment->asset->id = $this->makeResource('assets', 'asset', [
            'kindId' => '10-14',
            'expenseId' => $this->investment->expense->id,
            'liabilityId' => $this->investment->liability->id,
            'incomeId' => $this->investment->income->id,
            'personId' => $this->person->id,
        ]);

        $this->investment->address->id = $this->makeResource('addresses', 'asset-address', [
            'incomeId' => $this->investment->income->id,
            'assetId' => $this->investment->asset->id,
        ]);

        return $this;
    }

    protected function arrangeCreditCard(): self
    {
        $this->creditCard->expense->id = $this->makeResource('expenses', 'expense', [
            'kindId' => '11-11',
            'personId' => $this->person->id,
        ]);

        $this->creditCard->liability->id = $this->makeResource('liabilities', 'liability', [
            'kindId' => '13-3',
            'expenseId' => $this->creditCard->expense->id,
            'personId' => $this->person->id,
        ]);

        return $this;
    }

    protected function arrangeSavings(): self
    {
        $this->savings->asset->id = $this->makeResource('assets', 'asset-savings', [
            'kindId' => '10-4',
            'personId' => $this->person->id,
        ]);

        return $this;
    }

    protected function arrangeRent(): self
    {
        $this->makeResource('expenses', 'expense', [
            'kindId' => '11-8',
            'personId' => $this->person->id,
        ]);

        return $this;
    }

    protected function arrangeReferences(): self
    {
        $addressId = $this->makeResource('addresses', 'address', []);
        $referenceId = $this->makeResource('references', 'reference', [
            'kindId' => '6-5',
            'addressId' => $addressId,
            'relationship' => 'Friend',
        ]);
        $this->makeResource('parts', 'part', [
            'kindId' => '3-12',
            'parentType' => 'loans',
            'parentId' => $this->loan->id,
            'childType' => 'references',
            'childId' => $referenceId,
        ]);

        $addressId = $this->makeResource('addresses', 'address', []);
        $referenceId = $this->makeResource('references', 'reference', [
            'kindId' => '6-5',
            'addressId' => $addressId,
            'relationship' => 'Friend',
        ]);
        $this->makeResource('parts', 'part', [
            'kindId' => '3-12',
            'parentType' => 'loans',
            'parentId' => $this->loan->id,
            'childType' => 'references',
            'childId' => $referenceId,
        ]);

        $addressId = $this->makeResource('addresses', 'address', []);
        $referenceId = $this->makeResource('references', 'reference', [
            'kindId' => '6-4',
            'addressId' => $addressId,
            'relationship' => 'Landlord - Private',
        ]);
        $this->makeResource('parts', 'part', [
            'kindId' => '3-11',
            'parentType' => 'loans',
            'parentId' => $this->loan->id,
            'childType' => 'references',
            'childId' => $referenceId,
        ]);

        return $this;
    }

    public function validateApplication(): void
    {
        $this->application->guid = Resources::getModel('applications')::where('id', $this->application->id)->value('guid');

        $application = $this
            ->getJson(route('api:v1:applications.read', [
                'record' => $this->application->id,
                'include' => '*',
                'key' => [
                    'guid' => $this->application->guid,
                ],
            ]), $this->authenticateAsActor())
            ->assertOk()
            ->json();

        $this
            ->getJson(route('api:v1:kinds.index', [
                'page' => [
                    'size' => 500,
                    'number' => 1,
                ],
            ]), $this->authenticateAsActor())
            ->assertOk()
            ->assertJsonFragment([
                'guid' => $this->application->guid,
            ]);

        tap(new AssertApplication($application), function (AssertApplication $application) {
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

            $application->hasRelationship($this->investment->asset->id, 'assets');
            $application->hasRelationship($this->savings->asset->id, 'assets');
        });
    }
}
