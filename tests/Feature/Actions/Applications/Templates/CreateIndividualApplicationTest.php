<?php

declare(strict_types=1);

use App\Actions\Applications\Templates\CreateIndividualApplication;
use App\Enums\Applications\ProductType;
use App\Enums\YesNo;
use App\Events\Application\Created as ApplicationCreated;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Loan;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\AssertsApplications;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AssertsApplications::class
)->group('Applications', 'Templates');

describe(CreateIndividualApplication::class, function () {
    it('creates a consumer individual application', function (ProductType $productType) {
        Event::fake([
            ApplicationCreated::class,
        ]);

        $actor = $this->resolveActor('admin');

        $application = app(CreateIndividualApplication::class)
            ->__invoke($actor->groups->first()->id, $actor->id, $productType);

        $application = Application::firstOrFail();

        expect($application->loan)
            ->kind_id->toBe(Loan::individual()->value)
            ->loan_type->toBe($productType->toLoanType()->value)
            ->product_type->toBe($productType)
            ->finance_for_business_purposes->toBe(YesNo::No->value);

        Event::assertDispatched(ApplicationCreated::class);
    })->with([
        'Consumer Loan' => ProductType::ConsumerLoan,
        'Personal Loan' => ProductType::PersonalLoan,
    ]);

    it('creates a sole trader individual application', function (ProductType $productType) {
        Event::fake([
            ApplicationCreated::class,
        ]);

        $actor = $this->resolveActor('admin');

        $application = app(CreateIndividualApplication::class)
            ->__invoke($actor->groups->first()->id, $actor->id, $productType);

        $application = Application::firstOrFail();

        expect($application->loan)
            ->kind_id->toBe(Loan::soleTrader()->value)
            ->loan_type->toBe($productType->toLoanType()->value)
            ->product_type->toBe($productType)
            ->finance_for_business_purposes->toBe(YesNo::Yes->value);

        Event::assertDispatched(ApplicationCreated::class);
    })->with([
        'Chattel Mortgage SSA' => ProductType::ChattelMortgageSSA,
        'Rental Operating Lease' => ProductType::RentalOperatingLease,
        'Business Funding' => ProductType::BusinessFunding,
        'Insurance Premium Funding' => ProductType::InsurancePremiumFunding,
        'Lease Novated Lease' => ProductType::LeaseNovatedLease,
    ]);
});
