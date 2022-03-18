<?php

namespace Tests\Feature\Postman\Application;

use App\Models\Application\Group;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Faker\Generator;
use Tests\AssertApplication;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\FlushesJsonApiRequests;
use Tests\Feature\Postman\Application\Resources\Application;
use Tests\Feature\Postman\Application\Resources\CreditCard;
use Tests\Feature\Postman\Application\Resources\Investment;
use Tests\Feature\Postman\Application\Resources\Loan;
use Tests\Feature\Postman\Application\Resources\Person;
use Tests\Feature\Postman\Application\Resources\Savings;
use Tests\TenantedTestCase;

class ConsumerIndividualTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;
    use FlushesJsonApiRequests;

    /**
     * Actions that ought to be be completed to fulfil this application scenario.
     * Each action must map to a method in the form of make<Action> and run in
     * the order that the actions are defined in the array of actions here.
     *
     * @var string[]
     */
    protected $actions = [
        'Application',
        'Loan',
        'Person',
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

    protected Generator $faker;

    protected User $actor;

    protected Application $application;

    protected CreditCard $creditCard;

    protected Investment $investment;

    protected Loan $loan;

    protected Person $person;

    protected Savings $savings;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actor = $this->resolveActor('user');

        tap(FactoryHelpers::factory('groups')->state('can-own-applications')->create(), function (Group $group) {
            $group->users()->attach($this->actor);
        });

        $this->application = new Application;
        $this->creditCard = new CreditCard;
        $this->investment = new Investment;
        $this->loan = new Loan;
        $this->person = new Person;
        $this->savings = new Savings;
    }

    /**
     * This test is designed to replace a Consumer Individual application that is
     * otherwise run as a Postman collection. By creating an application test,
     * we ensure that changes don't inadvertently break critical app paths.
     *
     * @test
     */
    public function it_can_create_a_complete_consumer_individual_application()
    {
        foreach ($this->actions as $action) {
            $method = "make{$action}";

            if (! method_exists($this, $method)) {
                continue;
            }

            $this->{$method}();

            $this->flushRequest();
        }

        $this->calculate();

        $this->validateApplication();
    }

    /**
     * Override the payload method so we can add the necessary prefix without typing it every time.
     */
    public function payload(string $fixture, array $replacements = [])
    {
        $fixture = "application/consumer-individual/{$fixture}";

        return parent::payload($fixture, $replacements);
    }

    protected function makeApplication()
    {
        $response = $this
            ->withResourceType('applications')
            ->doCreate($this->payload('application', [
                'group' => $this->actor->groups->first()->getKey(),
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201);

        $this->application->id = $response->json('data.id');
        $this->application->guid = $response->json('data.attributes.guid');
    }

    protected function makeLoan()
    {
        $this->loan->id = (int) $this
            ->withResourceType('loans')
            ->doCreate($this->payload('loan', [
                'applicationId' => $this->application->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201)
            ->json('data.id');
    }

    protected function makePerson()
    {
        $this->person->id = (int) $this
            ->withResourceType('people')
            ->doCreate($this->payload('people', [
                'applicationId' => $this->application->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201)
            ->json('data.id');
    }

    protected function makeParentChildParts()
    {
        $this
            ->withResourceType('parts')
            ->doCreate($this->payload('parent-child-parts', [
                'applicationId' => $this->application->id,
                'personId' => $this->person->id,
                'loanId' => $this->loan->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201);
    }

    protected function makePersonAddress()
    {
        $this->person->address->id = $this->makeAddress();
    }

    protected function makePersonOccupancy()
    {
        $this
            ->withResourceType('occupancies')
            ->doCreate($this->payload('occupancy', [
                'applicationId' => $this->application->id,
                'personAddressId' => $this->person->address->id,
                'personId' => $this->person->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201);
    }

    protected function makePersonIncome()
    {
        $this
            ->withResourceType('incomes')
            ->doCreate($this->payload('income', [
                'applicationId' => $this->application->id,
                'personId' => $this->person->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201);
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

    protected function makeReference(int $addressId, string $relationship = 'Friend', bool $business = false): int
    {
        $referenceId = (int) $this
            ->withResourceType('references')
            ->doCreate($this->payload('reference', [
                'applicationId' => $this->application->id,
                'addressId' => $addressId,
                'isBusiness' => $business ? 'Yes' : 'No',
                'relationship' => $relationship,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201)
            ->json('data.id');

        $this->flushRequest();

        return $referenceId;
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

    protected function makeAddress(): int
    {
        $addressId = (int) $this
            ->withResourceType('addresses')
            ->doCreate($this->payload('address', [
                'applicationId' => $this->application->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201)
            ->json('data.id');

        $this->flushRequest();

        return $addressId;
    }

    protected function calculate()
    {
        $this
            ->postJson(url('/api/v1/run/calculate'), [
                'data' => [
                    'application-id' => $this->application->id,
                ],
            ], $this->authenticateAsActor())
            ->assertOk();
    }

    protected function validateApplication()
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
