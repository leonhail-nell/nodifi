<?php

declare(strict_types=1);

use App\Actions\Applications\CreateApplication;
use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ProductType;
use App\Enums\YesNo;
use App\Events\Application\Created as ApplicationCreated;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Values\ApplicationType;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\AssertsApplications;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AssertsApplications::class
)->group('Applications');

describe(CreateApplication::class, function () {
    beforeEach(function () {
        $this->action = app(CreateApplication::class);
        $this->user = $this->resolveActor('admin');
        $this->group = $this->user->groups->first();
    });

    it('creates an individual consumer application', function (ProductType $productType) {
        Event::fake([
            ApplicationCreated::class,
        ]);

        $application = $this->action->__invoke(
            ApplicationFormType::Individual,
            $this->group,
            $this->user,
            $productType
        );

        expect($application)
            ->toBeInstanceOf(Application::class)
            ->application_form_type->toBe(ApplicationFormType::Individual);

        expect($application->loan)
            ->kind_id->toBe(Loan::individual()->value)
            ->loan_type->toBe($productType->toLoanType()->value)
            ->product_type->toBe($productType)
            ->finance_for_business_purposes->toBe(YesNo::No->value);

        Event::assertDispatched(ApplicationCreated::class);
    })->with('consumerProductTypes');

    it('creates an individual business application', function (ProductType $productType) {
        Event::fake([
            ApplicationCreated::class,
        ]);

        $application = $this->action->__invoke(
            ApplicationFormType::Individual,
            $this->group,
            $this->user,
            $productType
        );

        expect($application)
            ->toBeInstanceOf(Application::class)
            ->application_form_type->toBe(ApplicationFormType::Individual);

        expect($application->loan)
            ->kind_id->toBe(Loan::soleTrader()->value)
            ->loan_type->toBe($productType->toLoanType()->value)
            ->product_type->toBe($productType)
            ->finance_for_business_purposes->toBe(YesNo::Yes->value);

        Event::assertDispatched(ApplicationCreated::class);
    })->with('businessProductTypes');

    it('creates a business application', function (ProductType $productType) {
        Event::fake([
            ApplicationCreated::class,
        ]);

        $application = $this->action->__invoke(
            ApplicationFormType::Business,
            $this->group,
            $this->user,
            $productType
        );

        expect($application)
            ->toBeInstanceOf(Application::class)
            ->application_form_type->toBe(ApplicationFormType::Business);

        expect($application->loan)
            ->kind_id->toBe(Loan::company()->value)
            ->loan_type->toBe($productType->toLoanType()->value)
            ->product_type->toBe($productType)
            ->finance_for_business_purposes->toBe(YesNo::Yes->value);

        Event::assertDispatched(ApplicationCreated::class);
    })->with('businessProductTypes');

    it('creates a commercial lending application without product type', function () {
        Event::fake([
            ApplicationCreated::class,
        ]);

        $application = $this->action->__invoke(
            ApplicationFormType::Commercial,
            $this->group,
            $this->user,
            null
        );

        expect($application)
            ->toBeInstanceOf(Application::class)
            ->type->toBe(ApplicationType::commercialLending())
            ->application_form_type->toBe(ApplicationFormType::Commercial);

        expect($application->loan)
            ->kind_id->toBe(Loan::company()->value)
            ->finance_for_business_purposes->toBe(YesNo::Yes->value);

        Event::assertDispatched(ApplicationCreated::class);
    });

    it('throws exception for unsupported combination for business applications', function (ProductType $productType) {
        expect(fn () => $this->action->__invoke(
            ApplicationFormType::Business,
            $this->group,
            $this->user,
            $productType
        ))->toThrow(InvalidArgumentException::class, 'Product type provided is invalid for Business applications.');
    })->with('consumerProductTypes');

    it('throws exception if no product type provided for individual applications', function () {
        expect(fn () => $this->action->__invoke(
            ApplicationFormType::Individual,
            $this->group,
            $this->user,
            null
        ))->toThrow(InvalidArgumentException::class, 'Product type is required for Individual applications.');
    });

    dataset('consumerProductTypes', fn () => [
        'Consumer Loan' => ProductType::ConsumerLoan,
        'Personal Loan' => ProductType::PersonalLoan,
    ]);

    dataset('businessProductTypes', fn () => [
        'Chattel Mortgage SSA' => ProductType::ChattelMortgageSSA,
        'Rental Operating Lease' => ProductType::RentalOperatingLease,
        'Business Funding' => ProductType::BusinessFunding,
        'Insurance Premium Funding' => ProductType::InsurancePremiumFunding,
        'Lease Novated Lease' => ProductType::LeaseNovatedLease,
    ]);
});
