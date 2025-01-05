<?php

namespace Tests\Feature\Postman\Application;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application as ApplicationModel;
use App\Models\Application\Group;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Bus;
use Laravel\Passport\Passport;
use Tests\AssertApplication;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FlushesJsonApiRequests;
use Tests\Concerns\HasPayloads;
use Tests\Feature\Postman\Application\Contracts\Applicant;
use Tests\Feature\Postman\Application\Resources\Application as PostmanApplication;
use Tests\Feature\Postman\Application\Resources\Loan;
use Tests\TenantedTestCase;

abstract class Application extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use FlushesJsonApiRequests;
    use HasPayloads {
        payload as basePayload;
    }
    use MakesJsonApiRequests;

    /** @var Collection<int, Applicant> */
    protected Collection $applicants;

    protected PostmanApplication $application;

    protected Loan $loan;

    /** @var Collection<int, Purchase> */
    protected Collection $purchases;

    protected function setUp(): void
    {
        parent::setUp();

        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        Passport::actingAs(
            $this->actor = $this->resolveActor('user')
        );

        tap(Group::factory()->canOwnApplications()->create(), function (Group $group) {
            $group->users()->attach($this->actor);
        });

        $this->applicants = new Collection();
        $this->application = new PostmanApplication();
        $this->loan = new Loan();
        $this->purchases = new Collection();
    }

    /**
     * The arrange method is used to setup the application scenario to be tested.
     * Carry out any requests to the API or use factory methods to prepare the
     * application to make assertions against, in order to verify behaviour.
     */
    abstract public function arrange(): void;

    /**
     * Applicants vary depending on application scenerios under test, so you have
     * flexbility to scaffold the applicant however necessary for the scenario.
     */
    abstract public function makeApplicant(): void;

    abstract public function validateApplication(AssertApplication $application): void;

    /**
     * This test is designed to replace an end to end application process that is
     * otherwise run as a Postman collection. By creating an application test,
     * we ensure that changes don't inadvertently break critical app paths.
     *
     * @test
     */
    public function it_can_create_a_complete_application(): void
    {
        // Initialise the application, and set the resource instance on the test case
        $this->scaffoldApplication();

        // Child classes use this method in order to set up the application scenario
        $this->arrange();

        // Calculate values in the application
        $this->calculate();

        // Child classes define this method in order to make assertions against the scenario
        $this->validateApplication(
            $this->fetchApplication()
        );
    }

    /**
     * Make the given application resource.
     *
     * When two arguments are passed, the second must be a prepared JSON payload.
     * When three arguments are passed, the second must be a payload fixture name, and the third an array of replacements.
     *
     * The current application ID will be merged with the replacement array.
     *
     * @param  string  $resource
     * @param  string|array<string, mixed>  $fixture
     * @param  array<string, mixed>  $replacements
     */
    public function makeResource(): int
    {
        $resource = $fixture = null;
        $payload = [];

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
            ->withResourceType($resource)
            ->doCreate($payload)
            ->assertStatus(201)
            ->json('data.id');

        $this->flushRequest();

        return $id;
    }

    public function makeReference(string $referenceKindId, string $partKindId, string $relationship): void
    {
        $referenceId = $this->makeResource('references', 'reference', [
            'kindId' => $referenceKindId,
            'addressId' => $this->makeResource('addresses', 'address', []),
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

    public function fetchApplication(): AssertApplication
    {
        $this->application->guid = ApplicationModel::where('id', $this->application->id)->value('guid');

        return new AssertApplication(
            $this
                ->getJson(route('api:v1:applications.read', [
                    'record' => $this->application->id,
                    'include' => '*',
                    'key' => [
                        'guid' => $this->application->guid,
                    ],
                ]))
                ->assertOk()
                ->json()
        );
    }

    public function payload(string $fixture, array $replacements = [])
    {
        $fixture = "application/{$fixture}";

        return $this->basePayload($fixture, $replacements);
    }

    protected function scaffoldApplication()
    {
        $this->application->id = $this->makeResource('applications', $this->payload('application', [
            'group' => $this->actor->groups->first()->getKey(),
        ]));

        $this->makeApplicant();
    }

    protected function makePurchase(array $data): int
    {
        return $this->makeResource('purchases', 'purchase', $data);
    }

    protected function makeRole(
        Applicant $applicant,
        string $peopleKindId = '4-2',
        string $partKindId = '3-4',
        ?string $incomeKindId = '12-26',
    ): void {
        if ($incomeKindId) {
            $incomeId = $this->makeResource('incomes', 'income', [
                'kindId' => $incomeKindId,
            ]);
        }

        $personId = $this->makeResource('people', 'person', array_filter([
            'kindId' => $peopleKindId,
            'incomes' => isset($incomeId) ? [$incomeId] : [],
        ]));

        $this->makeResource('parts', 'part', [
            'kindId' => $partKindId,
            'parentType' => 'businesses',
            'parentId' => $applicant->id(),
            'childType' => 'people',
            'childId' => $personId,
        ]);

        $this->makeResource('occupancies', 'occupancy', [
            'addressId' => $this->makeResource('addresses', 'address', []),
            'personId' => $personId,
        ]);
    }

    protected function calculate()
    {
        $this
            ->postJson(url('/api/v1/run/calculate'), [
                'data' => [
                    'application-id' => $this->application->id,
                ],
            ])
            ->assertOk();
    }
}
