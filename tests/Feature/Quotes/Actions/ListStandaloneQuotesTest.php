<?php

declare(strict_types=1);

use App\Enums\Applications\ProductType;
use App\Enums\QuoteSourceType;
use App\Models\Application\Calculator;
use App\Models\Application\QuoteSetting;
use App\Quotes\Actions\ListStandaloneQuotes;
use App\User;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Quotes');

beforeEach(function () {
    $this->user = $this->resolveActor('user');
});

describe(ListStandaloneQuotes::class, function () {
    it('maps the standalone quote correctly', function () {
        Date::setTestNow('2025-04-30');

        QuoteSetting::factory()
            ->secured()
            ->forJetski()
            ->create([
                'user_id' => $this->user->id,
            ]);

        Date::setTestNow('2025-04-29');

        Calculator::factory()
            ->amortisation()
            ->for($this->user)
            ->create([
                'application_id' => null,
            ]);

        Date::setTestNow('2025-04-30');

        expect($result = app(ListStandaloneQuotes::class)->__invoke($this->user))
            ->toHaveCount(2)
            ->and($result[0])
            ->name->toBe("Gary's quote for a Jetski.")
            ->productType->toBe(ProductType::ConsumerLoan)
            ->loanAmount->toDecimal()->toBe('4000.00')
            ->balloon->toDecimal()->toBe('200.00')
            ->term->toBe('24 Months')
            ->createdAt->toDateString()->toBe('2025-04-30')
            ->source->toBe(QuoteSourceType::LenderComparison)
            ->and($result[1])
            ->name->toBe('Amortisation Calculator')
            ->productType->toBe(ProductType::ChattelMortgageSSA)
            ->loanAmount->toDecimal()->toBe('67000.00')
            ->balloon->toDecimal()->toBe('10000.00')
            ->term->toBe('60 Months')
            ->createdAt->toDateString()->toBe('2025-04-29')
            ->source->toBe(QuoteSourceType::LoanCalculator);
    });

    it('returns standalone calculator only', function () {
        Calculator::factory()
            ->for($this->user)
            ->amortisation()
            ->create([
                'application_id' => null,
            ]);

        $calculator = Calculator::factory()
            ->for(User::factory()->create())
            ->create();

        expect($calculator->application)->not->toBenull();

        expect(app(ListStandaloneQuotes::class)->__invoke($this->user))
            ->toHaveCount(1);
    });

    it('sorts the data to descending order', function () {
        Date::setTestNow('2025-02-01');

        Calculator::factory()
            ->amortisation()
            ->for($this->user)
            ->create([
                'application_id' => null,
                'created_at' => Date::now()->subDays(31),
            ]);

        Calculator::factory()
            ->amortisation()
            ->for($this->user)
            ->create([
                'application_id' => null,
                'created_at' => Date::now()->subDays(10),
            ]);

        QuoteSetting::factory()->secured()->create([
            'created_at' => Date::now()->subDays(5),
            'user_id' => $this->user->id,
        ]);

        QuoteSetting::factory()->secured()->create([
            'created_at' => Date::now()->subDays(20),
            'user_id' => $this->user->id,
        ]);

        expect($response = app(ListStandaloneQuotes::class)->__invoke($this->user))
            ->toHaveCount(4)
            ->and($response[0])
            ->createdAt->toDateString()->toBe('2025-01-27')
            ->and($response[1])
            ->createdAt->toDateString()->toBe('2025-01-22')
            ->and($response[2])
            ->createdAt->toDateString()->toBe('2025-01-12')
            ->and($response[3])
            ->createdAt->toDateString()->toBe('2025-01-01');
    });

    it('returns data accessible to user', function () {
        Date::setTestNow('2025-04-30');

        $quote = QuoteSetting::factory()
            ->secured()
            ->create([
                'user_id' => $this->user->id,
                'created_at' => Date::now(),
            ]);

        QuoteSetting::factory()
            ->unsecured()
            ->create([
                'user_id' => User::factory()->active()->create()->id,
                'created_at' => Date::now()->subDays(1),
            ]);

        Date::setTestNow('2025-04-29');

        $calc = Calculator::factory()
            ->amortisation()
            ->for($this->user)
            ->create([
                'application_id' => null,
                'created_at' => Date::now()->subDays(2),
            ]);

        Date::setTestNow('2025-04-30');

        Calculator::factory()
            ->amortisation()
            ->for(User::factory()->active()->create())
            ->create([
                'application_id' => null,
                'created_at' => Date::now()->subDays(3),
            ]);

        expect(app(ListStandaloneQuotes::class)->__invoke($this->user))
            ->toHaveCount(2)
            ->first()->id->toBe($quote->id)
            ->last()->id->toBe($calc->id);
    });

    it('can filter the result by name', function () {
        Calculator::factory()
            ->for($this->user)
            ->amortisation()
            ->create([
                'application_id' => null,
            ]);

        QuoteSetting::factory()
            ->unsecured()
            ->create([
                'user_id' => $this->user->id,
            ]);

        expect(app(ListStandaloneQuotes::class)->__invoke(user: $this->user, filter: 'amortisation'))
            ->toHaveCount(1)
            ->first()->name->toBe('Amortisation Calculator');
    });

    it('returns amortisation calculator only', function () {
        Calculator::factory()
            ->for($this->user)
            ->propertyDevelopmentFundingWorksheet()
            ->create([
                'application_id' => null,
            ]);

        $calc = Calculator::factory()
            ->for($this->user)
            ->amortisation()
            ->create([
                'application_id' => null,
            ]);

        expect(app(ListStandaloneQuotes::class)->__invoke($this->user))
            ->toHaveCount(1)
            ->first()->id->toBe($calc->id);
    });

    it('paginated quotes', function () {
        Date::setTestNow('2025-04-30');

        QuoteSetting::factory()
            ->times(6)
            ->secured()
            ->forJetski()
            ->create([
                'user_id' => $this->user->id,
            ]);

        Date::setTestNow('2025-04-29');

        Calculator::factory()
            ->times(6)
            ->amortisation()
            ->create([
                'user_id' => $this->user->id,
                'application_id' => null,
            ]);

        Date::setTestNow('2025-04-30');

        expect(app(ListStandaloneQuotes::class)->__invoke($this->user))
            ->toHaveCount(10)
            ->total()->toBe(12)
            ->perPage()->toBe(10)
            ->currentPage()->toBe(1);

        expect(app(ListStandaloneQuotes::class)->__invoke($this->user, page: 2))
            ->toHaveCount(2)
            ->total()->toBe(12)
            ->perPage()->toBe(10)
            ->currentPage()->toBe(2);
    });
});
