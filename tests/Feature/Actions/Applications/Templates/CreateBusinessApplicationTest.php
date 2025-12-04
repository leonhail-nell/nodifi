<?php

declare(strict_types=1);

use App\Actions\Applications\Templates\CreateBusinessApplication;
use App\Enums\Applications\ProductType;
use App\Enums\YesNo;
use App\Events\Application\Created as ApplicationCreated;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Kinds\Part;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\AssertsApplications;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AssertsApplications::class
)->group('Applications', 'Templates');

describe(CreateBusinessApplication::class, function () {
    it('creates the application', function () {
        Event::fake([
            ApplicationCreated::class,
        ]);

        $actor = $this->resolveActor('admin');

        $application = app(CreateBusinessApplication::class)
            ->__invoke($actor->groups->first()->id, $actor->id);

        /** @var Application $application */
        $application = Application::first();

        $partOne = $application->parts->get(0);

        expect($application->loan)
            ->kind_id->toBe(Loan::company()->value)
            ->loan_type->toBe(ProductType::ChattelMortgageSSA->toLoanType()->value)
            ->product_type->toBe(ProductType::ChattelMortgageSSA)
            ->finance_for_business_purposes->toBe(YesNo::Yes->value);

        expect($application->parts)->toHaveCount(1);
        $this->assertPart(
            $application,
            $partOne,
            'loans',
            $application->loan->id,
            'businesses',
            $application->businesses->get(0)->id,
            Part::applicant(),
            1
        );

        Event::assertDispatched(ApplicationCreated::class);
    });

    it('creates the application with a valid product type', function (ProductType $productType) {
        Event::fake([
            ApplicationCreated::class,
        ]);

        $actor = $this->resolveActor('user');

        $application = app(CreateBusinessApplication::class)
            ->__invoke($actor->groups->first()->id, $actor->id, productType: $productType);

        /** @var Application $application */
        $application = Application::first();

        $partOne = $application->parts->get(0);

        expect($application->loan)
            ->kind_id->toBe(Loan::company()->value)
            ->loan_type->toBe($productType->toLoanType()->value)
            ->product_type->toBe($productType)
            ->finance_for_business_purposes->toBe(YesNo::Yes->value);

        expect($application->parts)->toHaveCount(1);
        $this->assertPart(
            $application,
            $partOne,
            'loans',
            $application->loan->id,
            'businesses',
            $application->businesses->get(0)->id,
            Part::applicant(),
            1
        );

        Event::assertDispatched(ApplicationCreated::class);
    })->with([
        'ChattelMortgageSSA' => [ProductType::ChattelMortgageSSA],
        'RentalOperatingLease' => [ProductType::RentalOperatingLease],
        'BusinessFunding' => [ProductType::BusinessFunding],
        'InsurancePremiumFunding' => [ProductType::InsurancePremiumFunding],
        'LeaseNovatedLease' => [ProductType::LeaseNovatedLease],
    ]);

    it('throws an runtime exception when an invalid product type is provided', function (ProductType $productType) {
        Event::fake([
            ApplicationCreated::class,
        ]);

        $actor = $this->resolveActor('user');

        $application = app(CreateBusinessApplication::class)
            ->__invoke($actor->groups->first()->id, $actor->id, productType: $productType);
    })->with([
        'ConsumerLoan' => [ProductType::ConsumerLoan],
        'PersonalLoan' => [ProductType::PersonalLoan],
    ])->throws(RuntimeException::class, 'Unsupported product type for commercial company application.');

    it('creates the a financial scorecard with the new created business', function () {
        Event::fake([
            ApplicationCreated::class,
        ]);

        $actor = $this->resolveActor('admin');

        $application = app(CreateBusinessApplication::class)
            ->__invoke($actor->groups->first()->id, $actor->id);

        /** @var Application $application */
        $application = Application::first();

        expect($application
            ->calculators()
            ->financialScorecards()
            ->first()->input
        )->not->toBeNull();

        Event::assertDispatched(ApplicationCreated::class);
    });
});
