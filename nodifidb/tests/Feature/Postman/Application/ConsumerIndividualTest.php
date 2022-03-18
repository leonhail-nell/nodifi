<?php

namespace Tests\Feature\Postman\Application;

use Tests\AssertApplication;
use Tests\Feature\Postman\Application\Resources\CreditCard;
use Tests\Feature\Postman\Application\Resources\Investment;
use Tests\Feature\Postman\Application\Resources\Savings;

class ConsumerIndividualTest extends ApplicationTest
{
    protected CreditCard $creditCard;

    protected Investment $investment;

    protected Savings $savings;

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'ParentChildParts',
            'PersonAddress',
            'PersonOccupancy',
            'PersonIncome',
            'Purchase',
            'InvestmentExpense',
            'InvestmentLiability',
            'InvestmentIncome',
            'InvestmentAsset',
            'InvestmentAddress',
            'CreditCardExpense',
            'CreditCardLiability',
            'SavingsAsset',
            'RentExpense',
            'References',
        ];
    }

    public function type(): string
    {
        return 'consumer-individual';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->creditCard = new CreditCard;
        $this->investment = new Investment;
        $this->savings = new Savings;
    }

    protected function makePurchase()
    {
        $this
            ->withResourceType('purchases')
            ->doCreate($this->payload('purchase', [
                'applicationId' => $this->application->id,
                'personId' => $this->person->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201);
    }

    protected function makeInvestmentExpense()
    {
        $this->investment->expense->id = (int) $this
            ->withResourceType('expenses')
            ->doCreate($this->payload('investment-expense', [
                'applicationId' => $this->application->id,
                'personId' => $this->person->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201)
            ->json('data.id');
    }

    protected function makeInvestmentLiability()
    {
        $this->investment->liability->id = (int) $this
            ->withResourceType('liabilities')
            ->doCreate($this->payload('investment-liability', [
                'applicationId' => $this->application->id,
                'expenseId' => $this->investment->expense->id,
                'personId' => $this->person->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201)
            ->json('data.id');
    }

    protected function makeInvestmentIncome()
    {
        $this->investment->income->id = (int) $this
            ->withResourceType('incomes')
            ->doCreate($this->payload('investment-income', [
                'applicationId' => $this->application->id,
                'personId' => $this->person->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201)
            ->json('data.id');
    }

    protected function makeInvestmentAsset()
    {
        $this->investment->asset->id = (int) $this
            ->withResourceType('assets')
            ->doCreate($this->payload('investment-asset', [
                'applicationId' => $this->application->id,
                'expenseId' => $this->investment->expense->id,
                'liabilityId' => $this->investment->liability->id,
                'incomeId' => $this->investment->income->id,
                'personId' => $this->person->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201)
            ->json('data.id');
    }

    protected function makeInvestmentAddress()
    {
        $this
            ->withResourceType('addresses')
            ->doCreate($this->payload('investment-address', [
                'applicationId' => $this->application->id,
                'incomeId' => $this->investment->income->id,
                'assetId' => $this->investment->asset->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201);
    }

    protected function makeCreditCardExpense()
    {
        $this->creditCard->expense->id = (int) $this
            ->withResourceType('expenses')
            ->doCreate($this->payload('credit-card-expense', [
                'applicationId' => $this->application->id,
                'personId' => $this->person->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201)
            ->json('data.id');
    }

    protected function makeCreditCardLiability()
    {
        $this
            ->withResourceType('liabilities')
            ->doCreate($this->payload('credit-card-liability', [
                'applicationId' => $this->application->id,
                'expenseId' => $this->creditCard->expense->id,
                'personId' => $this->person->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201);
    }

    protected function makeSavingsAsset()
    {
        $this->savings->asset->id = (int) $this
            ->withResourceType('assets')
            ->doCreate($this->payload('savings-asset', [
                'applicationId' => $this->application->id,
                'personId' => $this->person->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201)
            ->json('data.id');
    }

    protected function makeRentExpense()
    {
        $this
            ->withResourceType('expenses')
            ->doCreate($this->payload('rent-expense', [
                'applicationId' => $this->application->id,
                'personId' => $this->person->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201);
    }

    protected function makeReferences()
    {
        $this->makeReferencePart($this->makeReference($this->makeAddress()));
        $this->makeReferencePart($this->makeReference($this->makeAddress()));
        $this->makeReferencePart($this->makeReference($this->makeAddress(), 'Landlord - Private'));
    }

    protected function makeReferencePart(int $referenceId)
    {
        $this
            ->withResourceType('parts')
            ->doCreate($this->payload('reference-part', [
                'applicationId' => $this->application->id,
                'loanId' => $this->loan->id,
                'referenceId' => $referenceId,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201);

        $this->flushRequest();
    }

    public function validateApplication(): void
    {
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
