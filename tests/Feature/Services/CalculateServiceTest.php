<?php

namespace Tests\Feature\Services;

use App\Events\Calculation\Calculate;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculation;
use App\Models\Application\Kind;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Enum\Kinds\Loan as LoanKind;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use Closure;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Event;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

class CalculateServiceTest extends TenantedTestCase
{
    private Application $application;

    protected function setUp(): void
    {
        parent::setUp();

        Service::$routeName = 'calculate';

        $this->application = Application::factory()->commercialIndividual()->withLoan()->create();
    }

    /** @test */
    public function should_be_able_to_accept_application_instance_on_application_id_field(): void
    {
        $service = (new CalculateService([
            'data' => [
                'application-id' => $this->application,
            ],
        ], false))->run();

        $this->assertTrue($service);
    }

    /** @test */
    public function should_be_able_to_accept_id_on_application_id_field(): void
    {
        $service = (new CalculateService([
            'data' => [
                'application-id' => $this->application->getKey(),
            ],
        ], false))->run();

        $this->assertTrue($service);
    }

    /** @test */
    public function should_be_able_to_dispatch_calculate_event_when_calculate_service_is_ran(): void
    {
        Event::fake();

        $this
            ->postJson(route('run-service', 'calculate'), [
                'data' => [
                    'application-id' => $this->application->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        Event::assertDispatched(Calculate::class, function (Calculate $event) {
            return $event->application->is($this->application);
        });
    }

    /** @test */
    public function should_validate_data_attribute_in_payload(): void
    {
        $this
            ->postJson(route('run-service', 'calculate'), [], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonStructure([
                'message',
            ])
            ->assertStatus(Response::HTTP_BAD_REQUEST);
    }

    /** @test */
    public function should_validate_data_application_id_in_payload(): void
    {
        $this
            ->postJson(route('run-service', 'calculate'), [
                'data' => [
                    'application-id' => null,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonStructure([
                'message',
            ])
            ->assertStatus(Response::HTTP_BAD_REQUEST);
    }

    /** @test */
    public function should_validate_existing_application(): void
    {
        $this
            ->postJson(route('run-service', 'calculate'), [
                'data' => [
                    'application-id' => 999999999,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonStructure([
                'message',
            ])
            ->assertStatus(Response::HTTP_BAD_REQUEST);
    }

    /** @test */
    public function should_able_to_delete_existing_calculation(): void
    {
        $calculationId = null;

        tap($this->application, function (Application $application) use (&$calculationId) {
            $calculationId = $application->calculation->getKey();
            $this->assertTrue($application->calculation()->exists());
        });

        $this
            ->postJson(route('run-service', 'calculate'), [
                'data' => [
                    'application-id' => $this->application->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        tap($this->application->fresh(), function (Application $application) use ($calculationId) {
            $this->assertNotEquals($calculationId, $application->calculation->getKey());
            $this->assertTrue($application->calculation()->exists());
        });
    }

    /**
     * @test
     *
     * @dataProvider calculateApplicationTypeProvider
     */
    public function should_able_to_create_calculation_with_related_application_type(
        Closure $arrange,
        string $applicationType
    ): void {
        $application = $arrange();

        $this
            ->postJson(route('run-service', 'calculate'), [
                'data' => [
                    'application-id' => $application->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        tap($application->fresh()->calculation, function (Calculation $calculation) use ($applicationType) {
            EnumAssertions::assertSameEnum(ApplicationType::from($applicationType), $calculation->application_type);
        });
    }

    /**
     * @test
     *
     * @dataProvider calculateApplicationLoanTypeProvider
     */
    public function should_able_to_create_calculation_with_related_commercial_application_loan_type(
        string $loanType,
        string $expectedCommercialAppLoanType
    ): void {
        $application = Application::factory()->commercialEntity()->withLoan()->create();
        $application->loan()->update(['loan_type' => $loanType]);

        $this
            ->postJson(route('run-service', 'calculate'), [
                'data' => [
                    'application-id' => $application->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        tap($application->fresh()->calculation, function (Calculation $calculation) use ($expectedCommercialAppLoanType) {
            EnumAssertions::assertSameEnumValue($calculation->app_loan_type, $expectedCommercialAppLoanType);
        });
    }

    /**
     * @test
     *
     * @dataProvider calculateApplicationLoanTypeProvider
     */
    public function should_able_to_create_calculation_with_related_non_commercial_application_loan_type(
        string $loanType,
        string $expectedCommercialAppLoanType,
        string $expectedConsumerAppLoanType
    ): void {
        $application = Application::factory()->consumerIndividual()->withLoan()->create();
        $application->loan()->update(['loan_type' => $loanType]);

        $this
            ->postJson(route('run-service', 'calculate'), [
                'data' => [
                    'application-id' => $application->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        tap($application->fresh()->calculation, function (Calculation $calculation) use ($expectedConsumerAppLoanType) {
            EnumAssertions::assertSameEnumValue($calculation->app_loan_type, $expectedConsumerAppLoanType);
        });
    }

    public function calculateApplicationTypeProvider(): iterable
    {
        yield 'Commercial - Sole Trader' => [function () {
            $application = Application::factory()->commercialIndividual()->withLoan()->create();

            return $application;
        }, 'Commercial - Sole Trader'];

        yield 'Commercial - Company' => [function () {
            $application = Application::factory()->commercialEntity()->withLoan()->create();

            $application->loan->first()->kind()->associate(Kind::make()->forceFill([
                'id' => LoanKind::company(),
            ]))->save();

            return $application;
        }, 'Commercial - Company'];

        yield 'Commercial - Partnership' => [function () {
            $application = Application::factory()->commercialEntity()->create();

            $application->loan()->delete();
            $application->loan()->save(Loan::factory()->commercialEntity()->create(['kind_id' => '2-3']));

            return $application->fresh();
        }, 'Commercial - Partnership'];

        yield 'Commercial - Trust - Individual Trustee' => [function () {
            $application = Application::factory()->commercialEntity()->create();

            $application->loan()->delete();
            $application->loan()->save(Loan::factory()->commercialEntity()->create(['kind_id' => '2-4']));

            return $application->fresh();
        }, 'Commercial - Trust - Individual Trustee'];

        yield 'Commercial - Trust - Company Trustee' => [function () {
            $application = Application::factory()->commercialEntity()->create();

            $application->loan()->delete();
            $application->loan()->save(Loan::factory()->commercialEntity()->create(['kind_id' => '2-4']));

            $business = Business::factory()->create(['kind_id' => (string) BusinessKind::company()]);

            $applicationBusinessFirstChild = $application->primaryBusiness()->childParts()->first();
            $applicationBusinessFirstChild->child()->associate($business);
            $applicationBusinessFirstChild->save();

            return $application->fresh();
        }, 'Commercial - Trust - Company Trustee'];

        yield 'Commercial - PAYG Chattel Mortgage' => [function () {
            $application = Application::factory()->commercialEntity()->create();

            $application->loan()->delete();
            $application->loan()->save(Loan::factory()->commercialEntity()->create([
                'kind_id' => (string) LoanKind::individual(),
            ]));

            return $application->fresh();
        }, 'Commercial - PAYG Chattel Mortgage'];

        yield 'Consumer - Individual - Non Borrowing Spouse' => [function () {
            $application = Application::factory()->consumerIndividual()->create();

            $spouse = Person::factory()->primaryPerson()->create();
            $part = $spouse->parentParts()->create();
            $part->kind()->associate(Kind::make()->forceFill(['id' => (string) Part::nonBorrowingSpouse()]));
            $part->save();

            $application->people()->save($spouse);

            return $application->fresh();
        }, 'Consumer - Individual - Non Borrowing Spouse'];

        yield 'Consumer - Joint' => [function () {
            $application = Application::factory()->consumerJoint()->create();

            return $application->fresh();
        }, 'Consumer - Joint'];

        yield 'Consumer - Individual' => [function () {
            $application = Application::factory()->consumerIndividual()->create();

            return $application->fresh();
        }, 'Consumer - Individual'];
    }

    public function calculateApplicationLoanTypeProvider(): iterable
    {
        yield 'Asset Finance' => ['Asset Finance', 'Commercial Asset', 'Consumer Asset'];
        yield 'Novated Lease' => ['Novated Lease', 'Commercial Asset', 'Consumer Asset'];
        yield 'Property Finance' => ['Property Finance', 'Commercial Asset', 'Consumer Asset'];
        yield 'Unsecured' => ['Unsecured', 'Business Funding', 'Personal Loan'];
    }
}
