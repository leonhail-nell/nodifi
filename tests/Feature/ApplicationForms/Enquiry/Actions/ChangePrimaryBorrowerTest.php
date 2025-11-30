<?php

declare(strict_types=1);

use App\ApplicationForms\Enquiry\Actions\ChangePrimaryBorrower;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->action = app(ChangePrimaryBorrower::class);
});

describe(ChangePrimaryBorrower::class, function () {
    it('throws an exception if the application is not commercial and the new primary borrower is an individual', function () {
        $application = Application::factory()->withLoan()->create();

        $person = $application->people()->save(
            Person::factory()->create()
        );

        $this->action->__invoke($application, $person);
    })->throws(RuntimeException::class, 'Individual primary borrowers are only supported on a commercial applications.');

    it('throws an exception if the new primary borrower is an individual but not a special purpose vehicle (root entity)', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create();

        $person = $application->people()->save(
            Person::factory()->create()
        );

        $this->action->__invoke($application, $person);
    })->throws(RuntimeException::class, 'Individual borrowers must be a SPV to be assigned as primary borrower.');

    it('correctly changes the primary borrower to another commercial entity', function () {
        $application = Application::factory()->withLoan()->create();

        $application->businesses()->save(
            $originalPrimary = Business::factory()->primaryCompanyBusiness()->create()
        );

        $application->businesses()->save(
            $newPrimary = Business::factory()->create()
        );

        $result = $this->action->__invoke($application->refresh(), $newPrimary);

        expect($result)
            ->toBeInstanceOf(Business::class)
            ->id->toBe($newPrimary->id);

        expect($application->refresh()->primaryBusiness()->id)->toBe($newPrimary->id);

        expect($originalPrimary->refresh()->parentParts->count())->toBe(0);
    });

    it('correctly changes the primary borrower to a sole trader individual', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create();

        $application->businesses()->save(
            $originalPrimary = Business::factory()->primaryCompanyBusiness()->create()
        );

        $application->people()->save(
            $soleTrader = Person::factory()->soleTrader()->withPrimaryBusinessAddress()->create()
        );

        AddApplicationPart::make($application)
            ->add($soleTrader)
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        expect($this->action->__invoke($application->refresh(), $soleTrader))
            ->toBeInstanceOf(Person::class)
            ->id->toBe($soleTrader->id);

        expect($application->refresh()->primaryBusiness())->toBeNull();
        expect($application->primaryApplicant()->id)->toBe($soleTrader->id);
        expect($originalPrimary->refresh()->parentParts->count())->toBe(0);
    });

    it('removes the previous primary borrower when existing applicant is an individual', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create();

        $application->people()->save(
            $originalPrimary = Person::factory()->soleTrader()->primaryPerson()->applicant()->withPrimaryBusinessAddress()->create()
        );

        $application->businesses()->save(
            $newPrimary = Business::factory()->create()
        );

        expect($this->action->__invoke($application->refresh(), $newPrimary))
            ->toBeInstanceOf(Business::class)
            ->id->toBe($newPrimary->id);

        expect($application->refresh()->primaryApplicant())->toBeNull();
        expect($application->refresh()->primaryBusiness()->id)->toBe($newPrimary->id);
        expect($originalPrimary->refresh()->parentParts->count())->toBe(0);
    });
});
