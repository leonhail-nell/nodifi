<?php

declare(strict_types=1);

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
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Event;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;

uses(TenantedTestCase::class)
    ->group('Services');

beforeEach(function () {
    Service::$routeName = 'calculate';

    $this->application = Application::factory()->commercialIndividual()->withLoan()->create();
});

test('should be able to accept application instance on application id field', function () {
    $service = (new CalculateService([
        'data' => [
            'application-id' => $this->application,
        ],
    ], false))->run();

    expect($service)->toBeTrue();
});

test('should be able to accept id on application id field', function () {
    $service = (new CalculateService([
        'data' => [
            'application-id' => $this->application->getKey(),
        ],
    ], false))->run();

    expect($service)->toBeTrue();
});

test('should be able to dispatch calculate event when calculate service is ran', function () {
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
});

test('should validate data attribute in payload', function () {
    $this
        ->postJson(route('run-service', 'calculate'), [], $this->authenticateAs($this->resolveActor('admin')))
        ->assertJsonStructure([
            'message',
        ])
        ->assertStatus(Response::HTTP_BAD_REQUEST);
});

test('should validate data application id in payload', function () {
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
});

test('should validate existing application', function () {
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
});

test('should able to delete existing calculation', function () {
    $calculationId = null;

    tap($this->application, function (Application $application) use (&$calculationId) {
        $calculationId = $application->calculation->getKey();
        expect($application->calculation()->exists())->toBeTrue();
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
        expect($application->calculation()->exists())->toBeTrue();
    });
});

test('should able to create calculation with related application type', function (Closure $arrange, string $applicationType) {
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
})->with('calculateApplicationTypeProvider');

test('should able to create calculation with related commercial application loan type', function (string $loanType, string $expectedCommercialAppLoanType) {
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
})->with('calculateApplicationLoanTypeProvider');

test('should able to create calculation with related non commercial application loan type', function (string $loanType, string $expectedCommercialAppLoanType, string $expectedConsumerAppLoanType) {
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
})->with('calculateApplicationLoanTypeProvider');

test('should able to reset application type to recalculate an application', function () {
    $this->application->forceFill([
        'type' => ApplicationType::commercialSoleTrader(),
    ])->save();

    tap($this->application, function (Application $application) {
        expect($application->calculation()->exists())->toBeTrue();
        expect($application->type)->toBe(ApplicationType::commercialSoleTrader());
        expect($application->calculation->applicationType)->toBe(ApplicationType::commercialSoleTrader());
    });

    $this
        ->postJson(route('run-service', 'convert'), [
            'data' => [
                'application-type' => 'Consumer - Individual',
                'loan-type' => LoanType::assetFinance(),
                'application-id' => $this->application->id,
                'applicant-1-id' => $this->application->parts->first()->child_partable_id,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    tap($this->application->fresh(), function (Application $application) {
        expect($application->calculation()->exists())->toBeTrue();
        expect($application->getRawOriginal('type'))->toBe(ApplicationType::consumerIndividual()->value);
        expect($application->calculation->applicationType)->toBe(ApplicationType::consumerIndividual());
    });

    assertDatabaseHas(Application::class, [
        'id' => $this->application->id,
        'type' => ApplicationType::consumerIndividual()->__toString(),
    ]);
});

dataset('calculateApplicationTypeProvider', function () {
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
});

dataset('calculateApplicationLoanTypeProvider', function () {
    yield 'Asset Finance' => ['Asset Finance', 'Commercial Asset', 'Consumer Asset'];

    yield 'Novated Lease' => ['Novated Lease', 'Commercial Asset', 'Consumer Asset'];

    yield 'Property Finance' => ['Property Finance', 'Commercial Asset', 'Consumer Asset'];

    yield 'Unsecured' => ['Unsecured', 'Business Funding', 'Personal Loan'];
});
