<?php

declare(strict_types=1);

use App\Enums\Applications\ProductType;
use App\Enums\Crm;
use App\Exceptions\UserException;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\ApplicantType;
use App\PartnerPortal\Referrals\Actions\CreateCoPilot;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(CreateCoPilot::class, function () {
    beforeEach(function () {
        $this->action = app(CreateCoPilot::class);
    });

    it('will throw an exception if provided product type is not for business purposes', function () {
        $this->action->__invoke(ApplicantType::person(), ProductType::PersonalLoan, User::factory()->create());
    })->throws(RuntimeException::class, 'Unsupported product type for CoPilot application.');

    it('will throw an exception if referring user has no default group', function () {
        $this->action->__invoke(ApplicantType::person(), ProductType::BusinessFunding, User::factory()->create());
    })->throws(UserException::class);

    it('will throw an exception when trying to create a co-pilot application if no hub exists which supports co-pilots', function () {
        $this->action->__invoke(ApplicantType::person(), ProductType::BusinessFunding, User::factory()->withDefaultGroup()->create());
    })->throws(\RuntimeException::class, 'At least one hub must support CoPilot applications.');

    it('will throw an exception if trying to create a sole trader application without a last name', function () {
        ReferralHub::factory()
            ->for(User::factory()->withDefaultGroup()->groupAppManager()->create()->defaultGroup)
            ->supportsCoPilots()
            ->create([
                'trigger_assister_submission' => true,
            ]);

        $this->action->__invoke(ApplicantType::person(), ProductType::BusinessFunding, User::factory()->withDefaultGroup()->create(), 'John', null);
    })->throws(\RuntimeException::class, 'Unsupported applicant name or type provided.');

    it('will throw an exception if trying to create a corporate entity application without a legal entity name', function () {
        ReferralHub::factory()
            ->for(User::factory()->withDefaultGroup()->groupAppManager()->create()->defaultGroup)
            ->supportsCoPilots()
            ->create([
                'trigger_assister_submission' => true,
            ]);

        $this->action->__invoke(ApplicantType::business(), ProductType::BusinessFunding, User::factory()->withDefaultGroup()->create(), legalEntityName: null);
    })->throws(\RuntimeException::class, 'Unsupported applicant name or type provided.');

    it('will successfully create the correct application structure for a corporate entity co-pilot application to a LEVIN hub.', function (ProductType $productType) {
        $referralHub = ReferralHub::factory()
            ->for(User::factory()->withDefaultGroup()->groupAppManager()->create()->defaultGroup)
            ->supportsCoPilots()
            ->create([
                'trigger_assister_submission' => true,
            ]);

        $application = $this->action->__invoke(
            ApplicantType::business(),
            $productType,
            $referrer = User::factory()->withDefaultGroup()->create(),
            legalEntityName: 'Test Company'
        );

        expect($application)
            ->referred_to_id->toBe($referralHub->id)
            ->referred_by_id->toBe($referrer->id)
            ->group_id->toBe($referrer->default_group_id)
            ->owner_user_id->toBe($referrer->id);

        expect($application->loan)
            ->isCommercial()->toBeTrue()
            ->isSecured()->toBe($productType->toLoanType()->isAssetFinance())
            ->isUnsecured()->toBe($productType->toLoanType()->isUnsecured());

        expect($application->primaryBusiness())
            ->business_legal_name->toBe('Test Company');
    })->with('productTypeProvider');

    it('will successfully create the correct application structure for a sole trader co-pilot application to a LEVIN hub.', function (ProductType $productType) {
        $referralHub = ReferralHub::factory()
            ->for(User::factory()->withDefaultGroup()->groupAppManager()->create()->defaultGroup)
            ->supportsCoPilots()
            ->create([
                'trigger_assister_submission' => true,
            ]);

        $application = $this->action->__invoke(
            ApplicantType::person(),
            $productType,
            $referrer = User::factory()->withDefaultGroup()->create(),
            firstName: 'John',
            lastName: 'Doe'
        );

        expect($application)
            ->referred_to_id->toBe($referralHub->id)
            ->referred_by_id->toBe($referrer->id)
            ->group_id->toBe($referrer->default_group_id)
            ->owner_user_id->toBe($referrer->id)
            ->primaryApplicant()->isPrimaryApplicant()->toBeTrue();

        expect($application->loan)
            ->isCommercial()->toBeTrue()
            ->isSecured()->toBe($productType->toLoanType()->isAssetFinance())
            ->isUnsecured()->toBe($productType->toLoanType()->isUnsecured());

        expect($application->primaryApplicant())
            ->first_name->toBe('John')
            ->last_name->toBe('Doe');
    })->with('productTypeProvider');

    it('will successfully create the correct application structure for a corporate entity co-pilot application to a NodifiCRM hub.', function (ProductType $productType) {
        $referralHub = ReferralHub::factory()
            ->for(($gam = User::factory()->withDefaultGroup(['crm' => Crm::NodifiCRM])->groupAppManager()->create())->defaultGroup)
            ->supportsCoPilots()
            ->create();

        $application = $this->action->__invoke(
            ApplicantType::business(),
            $productType,
            $referrer = User::factory()->withDefaultGroup()->create(),
            legalEntityName: 'Test Company'
        );

        expect($application)
            ->referred_to_id->toBe($referralHub->id)
            ->referred_by_id->toBe($referrer->id)
            ->group_id->toBe($referralHub->group_id)
            ->owner_user_id->toBe($gam->id);

        expect($application->loan)
            ->isCommercial()->toBeTrue()
            ->isSecured()->toBe($productType->toLoanType()->isAssetFinance())
            ->isUnsecured()->toBe($productType->toLoanType()->isUnsecured());

        expect($application->primaryBusiness())
            ->business_legal_name->toBe('Test Company');
    })->with('productTypeProvider');

    it('will successfully create the correct application structure for a sole trader co-pilot application to a NodifiCRM hub.', function (ProductType $productType) {
        $referralHub = ReferralHub::factory()
            ->for(($gam = User::factory()->withDefaultGroup(['crm' => Crm::NodifiCRM])->groupAppManager()->create())->defaultGroup)
            ->supportsCoPilots()
            ->create();

        $application = $this->action->__invoke(
            ApplicantType::person(),
            $productType,
            $referrer = User::factory()->withDefaultGroup()->create(),
            firstName: 'John',
            lastName: 'Doe'
        );

        expect($application)
            ->referred_to_id->toBe($referralHub->id)
            ->referred_by_id->toBe($referrer->id)
            ->group_id->toBe($referralHub->group_id)
            ->owner_user_id->toBe($gam->id)
            ->primaryApplicant()->isPrimaryApplicant()->toBeTrue();

        expect($application->loan)
            ->isCommercial()->toBeTrue()
            ->isSecured()->toBe($productType->toLoanType()->isAssetFinance())
            ->isUnsecured()->toBe($productType->toLoanType()->isUnsecured());

        expect($application->primaryApplicant())
            ->first_name->toBe('John')
            ->last_name->toBe('Doe');
    })->with('productTypeProvider');
});

dataset('productTypeProvider', function () {
    yield 'Secured' => fn (): ProductType => ProductType::ChattelMortgageSSA;

    yield 'Unsecured' => fn (): ProductType => ProductType::BusinessFunding;
});
