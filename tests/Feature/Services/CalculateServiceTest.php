<?php

declare(strict_types=1);

use App\Actions\Applications\CalculateApplication;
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
use Illuminate\Support\Facades\Event;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

beforeEach(function () {
    $this->application = Application::factory()->commercialIndividual()->withLoan()->create();
});

test('should be able to calculate an application', function () {
    $result = app(CalculateApplication::class)->__invoke($this->application);

    expect($result)
        ->toBeInstanceOf(Application::class)
        ->id->toBe($this->application->id);
});

test('should be able to dispatch calculate event when calculate action is run', function () {
    Event::fake();

    app(CalculateApplication::class)->__invoke($this->application);

    Event::assertDispatched(Calculate::class, function (Calculate $event) {
        return $event->application->is($this->application);
    });
});

test('dispatches only the Calculate event and no others', function () {
    Event::fake([Calculate::class]);

    app(CalculateApplication::class)->__invoke($this->application);

    Event::assertDispatched(Calculate::class, fn (Calculate $event) => $event->application->is($this->application));
    Event::assertDispatchedTimes(Calculate::class, 1);
});

test('should able to delete existing calculation and create a new one', function () {
    $originalCalculationId = $this->application->calculation->getKey();

    expect($this->application->calculation()->exists())->toBeTrue();

    app(CalculateApplication::class)->__invoke($this->application);

    $fresh = $this->application->fresh();

    expect($fresh->calculation()->exists())->toBeTrue();
    expect($fresh->calculation->getKey())->not->toBe($originalCalculationId);
});

test('should able to create calculation with related application type', function (Closure $arrange, string $applicationType) {
    $application = $arrange();

    app(CalculateApplication::class)->__invoke($application);

    tap($application->fresh()->calculation, function (Calculation $calculation) use ($applicationType) {
        EnumAssertions::assertSameEnum(ApplicationType::from($applicationType), $calculation->application_type);
    });
})->with('calculateApplicationTypeProvider');

test('should able to create calculation with related commercial application loan type', function (string $loanType, string $expectedCommercialAppLoanType) {
    $application = Application::factory()->commercialEntity()->withLoan()->create();
    $application->loan()->update(['loan_type' => $loanType]);

    app(CalculateApplication::class)->__invoke($application);

    tap($application->fresh()->calculation, function (Calculation $calculation) use ($expectedCommercialAppLoanType) {
        EnumAssertions::assertSameEnumValue($calculation->app_loan_type, $expectedCommercialAppLoanType);
    });
})->with('calculateApplicationLoanTypeProvider');

test('should able to create calculation with related non commercial application loan type', function (string $loanType, string $expectedCommercialAppLoanType, string $expectedConsumerAppLoanType) {
    $application = Application::factory()->consumerIndividual()->withLoan()->create();
    $application->loan()->update(['loan_type' => $loanType]);

    app(CalculateApplication::class)->__invoke($application);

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
