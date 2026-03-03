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
use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use Illuminate\Support\Facades\Event;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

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

    $service = new CalculateService([
        'data' => [
            'application-id' => $this->application->getKey(),
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);

    Event::assertDispatched(Calculate::class, function (Calculate $event) {
        return $event->application->is($this->application);
    });
});

test('dispatches only the Calculate event and no others', function () {
    Event::fake([Calculate::class]);

    $service = new CalculateService([
        'data' => [
            'application-id' => $this->application->getKey(),
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);

    Event::assertDispatched(Calculate::class, fn (Calculate $event) => $event->application->is($this->application));
    Event::assertDispatchedTimes(Calculate::class, 1);
});

test('should validate data attribute in payload', function () {
    $service = new CalculateService([], false);
    $service->run();

    $this->assertSame(400, $service->responseStatus);
    $this->assertArrayHasKey('message', $service->responseData);
});

test('should validate data application id in payload', function () {
    $service = new CalculateService([
        'data' => [
            'application-id' => null,
        ],
    ], false);
    $service->run();

    $this->assertSame(400, $service->responseStatus);
    $this->assertArrayHasKey('message', $service->responseData);
});

test('should validate existing application', function () {
    $service = new CalculateService([
        'data' => [
            'application-id' => 999999999,
        ],
    ], false);
    $service->run();

    $this->assertSame(400, $service->responseStatus);
    $this->assertArrayHasKey('message', $service->responseData);
});

test('should able to delete existing calculation', function () {
    $calculationId = null;

    tap($this->application, function (Application $application) use (&$calculationId) {
        $calculationId = $application->calculation->getKey();
        expect($application->calculation()->exists())->toBeTrue();
    });

    $service = new CalculateService([
        'data' => [
            'application-id' => $this->application->getKey(),
        ],
    ], false);
    $service->run();

    $this->assertSame(200, $service->responseStatus);

    tap($this->application->fresh(), function (Application $application) use ($calculationId) {
        $this->assertNotEquals($calculationId, $application->calculation->getKey());
        expect($application->calculation()->exists())->toBeTrue();
    });
});

test('should able to create calculation with related application type', function (Closure $arrange, string $applicationType) {
    $application = $arrange();

    $service = new CalculateService([
        'data' => [
            'application-id' => $application->getKey(),
        ],
    ], false);
    $service->run();

    $this->assertSame(200, $service->responseStatus);

    tap($application->fresh()->calculation, function (Calculation $calculation) use ($applicationType) {
        EnumAssertions::assertSameEnum(ApplicationType::from($applicationType), $calculation->application_type);
    });
})->with('calculateApplicationTypeProvider');

test('should able to create calculation with related commercial application loan type', function (string $loanType, string $expectedCommercialAppLoanType) {
    $application = Application::factory()->commercialEntity()->withLoan()->create();
    $application->loan()->update(['loan_type' => $loanType]);

    $service = new CalculateService([
        'data' => [
            'application-id' => $application->getKey(),
        ],
    ], false);
    $service->run();

    $this->assertSame(200, $service->responseStatus);

    tap($application->fresh()->calculation, function (Calculation $calculation) use ($expectedCommercialAppLoanType) {
        EnumAssertions::assertSameEnumValue($calculation->app_loan_type, $expectedCommercialAppLoanType);
    });
})->with('calculateApplicationLoanTypeProvider');

test('should able to create calculation with related non commercial application loan type', function (string $loanType, string $expectedCommercialAppLoanType, string $expectedConsumerAppLoanType) {
    $application = Application::factory()->consumerIndividual()->withLoan()->create();
    $application->loan()->update(['loan_type' => $loanType]);

    $service = new CalculateService([
        'data' => [
            'application-id' => $application->getKey(),
        ],
    ], false);
    $service->run();

    $this->assertSame(200, $service->responseStatus);

    tap($application->fresh()->calculation, function (Calculation $calculation) use ($expectedConsumerAppLoanType) {
        EnumAssertions::assertSameEnumValue($calculation->app_loan_type, $expectedConsumerAppLoanType);
    });
})->with('calculateApplicationLoanTypeProvider');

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
