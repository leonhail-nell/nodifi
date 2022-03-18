<?php

namespace Tests\Feature\Postman\Application;

use App\Models\Application\Group;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\FlushesJsonApiRequests;
use Tests\Feature\Postman\Application\Resources\Application;
use Tests\Feature\Postman\Application\Resources\Loan;
use Tests\Feature\Postman\Application\Resources\Person;
use Tests\TenantedTestCase;

abstract class ApplicationTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;
    use FlushesJsonApiRequests;

    protected Application $application;

    protected Loan $loan;

    protected Person $person;

    /**
     * Actions that ought to be be completed to fulfil this application scenario.
     * Each action must map to a method in the form of make<Action> and run in
     * the order that the actions are defined in the array of actions here.
     *
     * @var string[]
     */
    abstract public function actions(): array;

    /**
     * The application type being created, which maps to fixture payloads.
     */
    abstract public function type(): string;

    abstract public function validateApplication(): void;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actor = $this->resolveActor('user');

        tap(FactoryHelpers::factory('groups')->state('can-own-applications')->create(), function (Group $group) {
            $group->users()->attach($this->actor);
        });

        $this->application = new Application;
        $this->loan = new Loan;
        $this->person = new Person;
    }

    /**
     * Override the payload method so we can add the necessary prefix without typing it every time.
     */
    public function payload(string $fixture, array $replacements = [])
    {
        $fixture = "application/{$this->type()}/{$fixture}";

        return parent::payload($fixture, $replacements);
    }

    /**
     * This test is designed to replace an end to end application process that is
     * otherwise run as a Postman collection. By creating an application test,
     * we ensure that changes don't inadvertently break critical app paths.
     *
     * @test
     */
    public function it_can_create_a_complete_application()
    {
        $this->scaffoldApplication();

        foreach ($this->actions() as $action) {
            $this->makeResource($action);
        }

        $this->calculate();

        $this->validateApplication();
    }

    protected function makeResource($action): ?int
    {
        $method = "make{$action}";

        if (! method_exists($this, $method)) {
            return null;
        }
        dump("calling {$action}");

        return tap($this->{$method}(), function () {
            $this->flushRequest();
        });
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

    protected function makePersonOccupancy(): int
    {
        $id = (int) $this
            ->withResourceType('occupancies')
            ->doCreate($this->payload('occupancy', [
                'applicationId' => $this->application->id,
                'personAddressId' => $this->person->address->id,
                'personId' => $this->person->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201)
            ->json('data.id');

        $this->flushRequest();

        return $id;
    }

    protected function makeAddress(): int
    {
        $id = (int) $this
            ->withResourceType('addresses')
            ->doCreate($this->payload('address', [
                'applicationId' => $this->application->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201)
            ->json('data.id');

        $this->flushRequest();

        return $id;
    }

    protected function makePersonAddress()
    {
        $this->person->address->id = $this->makeResource('Address');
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

    protected function makeReference(int $addressId, string $relationship = 'Friend', bool $business = false): int
    {
        $id = (int) $this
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

        return $id;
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

    private function scaffoldApplication()
    {
        $this->makeResource('Application');

        $this->makeResource('Loan');

        $this->makeResource('Person');

        $this->makeResource('PersonAddress');

        $this->makeResource('PersonOccupancy');

        $this->makeResource('PersonIncome');

        $this->makeResource('ParentChildParts');
    }
}
