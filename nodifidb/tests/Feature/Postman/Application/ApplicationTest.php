<?php

namespace Tests\Feature\Postman\Application;

use App\Models\Application\Group;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\FlushesJsonApiRequests;
use Tests\Concerns\HasPayloads;
use Tests\Feature\Postman\Application\Resources\Application;
use Tests\Feature\Postman\Application\Resources\Loan;
use Tests\Feature\Postman\Application\Resources\Person;
use Tests\TenantedTestCase;

abstract class ApplicationTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use HasPayloads {
        payload as basePayload;
    }
    use MakesJsonApiRequests;
    use FlushesJsonApiRequests;

    protected Application $application;

    protected Loan $loan;

    protected Person $person;

    /**
     * Actions that ought to be be completed to fulfil this application scenario.
     * Each action must map to a method in the form of make<Action> and run in
     * the order that the actions are defined in the array of actions here.
     */
    abstract public function arrange(): void;

    abstract public function makeApplicant(): void;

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
     * This test is designed to replace an end to end application process that is
     * otherwise run as a Postman collection. By creating an application test,
     * we ensure that changes don't inadvertently break critical app paths.
     *
     * @test
     */
    public function it_can_create_a_complete_application()
    {
        $this->scaffoldApplication();

        $this->arrange();

        $this->calculate();

        $this->validateApplication();
    }

    /**
     * Make the given application resource.
     *
     * When two arguments are passed, we expect the second to be a prepared JSON payload.
     * When three arguments are passed, we expect the second to be a payload fixture name, and the third an array of replacements.
     *
     * The current application ID will be merged with the replacement array.
     *
     * @param  string  $resource
     * @param  string|array<string, mixed>  $fixture
     * @param  array<string, mixed>  $replacements
     */
    public function makeResource(): ?int
    {
        // When two arguments are passed, the second is a prepared payload
        if (func_num_args() === 2) {
            [$resource, $payload] = func_get_args();
        }

        // When three arguments are passed, we need to prepare the payload and merge the application ID.
        if (func_num_args() == 3) {
            [$resource, $fixture, $replacements] = func_get_args();

            $payload = $this->payload($fixture, array_merge([
                'applicationId' => $this->application->id,
            ], $replacements));
        }

        $id = (int) $this
            ->withoutExceptionHandling()
            ->withResourceType($resource)
            ->doCreate($payload, [], $this->authenticateAsActor())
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

    public function payload(string $fixture, array $replacements = [])
    {
        $fixture = "application/{$fixture}";

        return $this->basePayload($fixture, $replacements);
    }

    private function scaffoldApplication()
    {
        $this->application->id = $this->makeResource('applications', $this->payload('application', [
            'group' => $this->actor->groups->first()->getKey(),
        ]));

        $this->makeApplicant();
    }
}
