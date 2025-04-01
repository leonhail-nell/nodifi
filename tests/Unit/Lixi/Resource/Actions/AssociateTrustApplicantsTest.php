<?php

declare(strict_types=1);

use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Lixi\Actions\AssociateTrustApplicants;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Illuminate\Support\Arr;
use Tests\Concerns\InvokesActions;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
    MocksSnowflakes::class,
)->group('Lixi', 'Lixi-Action');

describe(AssociateTrustApplicants::class, function () {
    it('associates trust applicants', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->has(Loan::factory([
                'kind_id' => Kinds\Loan::individual()->value,
                'finance_for_business_purposes' => YesNo::No->value,
            ]))->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/engagement-4996-asset-finance')));

        $this->invokeAction(AssociateTrustApplicants::class, $traveler);

        expect($application->primaryBusiness())
            ->not->toBeNull()
            ->toBeInstanceOf(Business::class)
            ->business_legal_name->toBe('AXXXXXXXXXXXXXXXXXXt')
            ->kind_id->toBe(Kinds\Business::trust()->value);

        expect($application->loan)
            ->kind_id->toBe(Kinds\Loan::trust()->value)
            ->finance_for_business_purposes->toBe(YesNo::Yes->value);
    });

    it('does not add trust applicants if none present', function () {
        $fixture = $this->fixture('lixi/package/engagement-4996-asset-finance');
        Arr::forget($fixture, 'Package.Content.Application.TrustApplicant');

        $package = LixiPackage::make($fixture);

        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->has(Loan::factory([
                'kind_id' => Kinds\Loan::individual()->value,
                'finance_for_business_purposes' => YesNo::No->value,
            ]))->create()
        )->setLixiPackage($package);

        $this->invokeAction(AssociateTrustApplicants::class, $traveler);

        expect($application->primaryBusiness())->toBeNull();

        expect($application->loan)
            ->kind_id->not->toBe(Kinds\Loan::trust()->value)
            ->finance_for_business_purposes->toBe(YesNo::No->value);
    });

    it('triggers the creation of a financial scorecard when creating a Trust applicant', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->has(Loan::factory([
                'kind_id' => Kinds\Loan::individual()->value,
                'finance_for_business_purposes' => YesNo::No->value,
            ]))->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/engagement-4996-asset-finance')));

        $this->invokeAction(AssociateTrustApplicants::class, $traveler);

        expect($trust = $application->primaryBusiness())
            ->not->toBeNull()
            ->toBeInstanceOf(Business::class)
            ->business_legal_name->toBe('AXXXXXXXXXXXXXXXXXXt')
            ->kind_id->toBe(Kinds\Business::trust()->value);

        expect($application->loan)
            ->kind_id->toBe(Kinds\Loan::trust()->value)
            ->finance_for_business_purposes->toBe(YesNo::Yes->value);

        expect($trust
            ->calculators()
            ->forApplication($application)
            ->financialScorecards()
            ->first()
        )->not()->toBeNull();
    });
});
