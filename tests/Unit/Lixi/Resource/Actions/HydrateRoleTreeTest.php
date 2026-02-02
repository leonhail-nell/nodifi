<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\Trust;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Lixi\Actions\HydrateRoleTree;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Tests\Concerns\InvokesActions;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
    MocksSnowflakes::class,
)->group('Lixi', 'Lixi-Action');

describe(HydrateRoleTree::class, function () {
    it('correctly hydrates trust applicant role tree', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->has(Loan::factory()->trust()->commercial())->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/engagement-4996-asset-finance')));

        /** @var \App\Models\Application\Trust $trust */
        $traveler->setFamResource(
            'Family_372548',
            ($trust = $application->trusts()->save(Trust::factory()->make()))->getKey()
        );

        // Add the applicant to the loan here, which is otherwise done by AssociateTrustApplicants
        AddApplicationPart::make($application)->add($trust)->toLoan()->asPrimaryApplicant()->save();

        // Family_372548 beneficiaries
        $traveler->setFamResource(
            'Family_9446750',
            $application->people()->save(Person::factory()->make())->getKey()
        );

        $traveler->setFamResource(
            'Family_370232',
            ($beneficiary1 = $application->businesses()->save(Business::factory()->make()))->getKey()
        );

        //   Family_370232 beneficial owners
        $traveler->setFamResource(
            'Family_9501643',
            $application->people()->save(Person::factory()->make())->getKey()
        );

        $traveler->setFamResource(
            'Family_370228',
            $application->businesses()->save(Business::factory()->make())->getKey()
        );

        $traveler->setFamResource(
            'Family_371181',
            $application->businesses()->save(Business::factory()->make())->getKey()
        );
        //   End Family_370232 beneficial owners

        $traveler->setFamResource(
            'Family_372701',
            ($beneficiary2 = $application->businesses()->save(Business::factory()->make()))->getKey()
        );

        //   Family_372701 beneficial owners
        $traveler->setFamResource(
            'Family_9435275',
            $application->people()->save(Person::factory()->make())->getKey()
        );
        //   End Family_372701 beneficial owners
        // End Family_372548 beneficiaries

        // Family_372548 trustees
        $traveler->setFamResource(
            'Family_8583472',
            $application->people()->save(Person::factory()->make())->getKey()
        );

        $traveler->setFamResource(
            'Family_372874',
            $application->businesses()->save(Business::factory()->make())->getKey()
        );
        // End Family_372548 trustees

        $this->invokeAction(HydrateRoleTree::class, $traveler);

        expect($application->refresh())
            ->applicants->toHaveCount(1)
            ->trustees->toHaveCount(2)
            ->beneficiaries->toHaveCount(7);

        expect($trust->refresh())
            ->parentParts->where('kind_id', Kinds\Part::applicant())->toHaveCount(1)
            ->trustees->toHaveCount(2)
            ->beneficiaries->toHaveCount(3);

        expect($beneficiary1->refresh())
            ->beneficiaries->toHaveCount(3);

        expect($beneficiary2->refresh())
            ->beneficiaries->toHaveCount(1);
    });

    it('correctly hydrates company applicant role tree', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->has(Loan::factory()->company()->commercial())->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/engagement-8126-asset-finance')));

        /** @var \App\Models\Application\Business $business */
        $traveler->setFamResource(
            'Family_176273',
            ($business = $application->businesses()->save(Business::factory()->make()))->getKey()
        );

        // Add the applicant to the loan here, which is otherwise done by AssociateTrustApplicants
        AddApplicationPart::make($application)->add($business)->toLoan()->asPrimaryApplicant()->save();

        // Family_176273 Director
        $traveler->setFamResource(
            'Family_5150752',
            $application->people()->save(Person::factory()->make())->getKey()
        );

        // Family_176273 shareholders
        //   Family_194809 shareholder
        $traveler->setFamResource(
            'Family_194809',
            ($shareholder = $application->businesses()->save(Business::factory()->make()))->getKey()
        );

        //   Family_194809 beneficiaries
        //     Family_194809 beneficiary 1
        $traveler->setFamResource(
            'Family_2726976',
            $application->people()->save(Person::factory()->make())->getKey()
        );

        //     Family_194809 beneficiary 2
        $traveler->setFamResource(
            'Family_275279',
            $application->businesses()->save(Business::factory()->make())->getKey()
        );
        //   End Family_194809 beneficiaries
        // End Family_176273 shareholders

        $this->invokeAction(HydrateRoleTree::class, $traveler);

        expect($application->refresh())
            ->applicants->toHaveCount(1)
            ->directors->toHaveCount(1)
            ->beneficiaries->toHaveCount(3);

        expect($business->refresh())
            ->parentParts->where('kind_id', Kinds\Part::applicant())->toHaveCount(1)
            ->directors->toHaveCount(1)
            ->beneficiaries->toHaveCount(1);

        expect($shareholder->refresh())
            ->beneficiaries->toHaveCount(2);
    });

    it('correctly hydrates directors who are guarantors', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->has(Loan::factory()->company()->commercial())->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/engagement-17575-commercial-finance')));

        /** @var \App\Models\Application\Business $business */
        $traveler->setFamResource(
            'Family_396411',
            ($business = $application->businesses()->save(Business::factory()->make()))->getKey()
        );

        // Add the applicant to the loan here, which is otherwise done by AssociateCompanyApplicants
        AddApplicationPart::make($application)->add($business)->toLoan()->asPrimaryApplicant()->save();

        // Family_10600248 Director, Shareholder
        $traveler->setFamResource(
            'Family_10600248',
            $application->people()->save(Person::factory()->make())->getKey()
        );

        // Family_10600252 Director, Shareholder
        $traveler->setFamResource(
            'Family_10600252',
            $application->people()->save(Person::factory()->make())->getKey()
        );

        $this->invokeAction(HydrateRoleTree::class, $traveler);

        expect($application->refresh())
            ->applicants->toHaveCount(1)
            ->directors->toHaveCount(2)
            ->beneficiaries->toHaveCount(2);

        expect($business->refresh())
            ->parentParts->where('kind_id', Kinds\Part::applicant())->toHaveCount(1)
            ->directors->toHaveCount(2)
            ->beneficiaries->toHaveCount(2);
    });

    it('creates financial scorecards for related companies', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->has(Loan::factory()->company()->commercial())->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/engagement-16247-commercial-finance')));

        /** @var \App\Models\Application\Business $primaryApplication */
        $traveler->setFamResource(
            'Family_394526',
            ($primaryApplication = $application->businesses()->save(Business::factory()->make()))->getKey()
        );

        // Add the applicant to the loan here, which is otherwise done by AssociateCompanyApplicants
        AddApplicationPart::make($application)->add($primaryApplication)->toLoan()->asPrimaryApplicant()->save();

        /** @var \App\Models\Application\Business $relatedCompany */
        // Family_Family_383247 Shareholder
        $traveler->setFamResource(
            'Family_394527',
            ($relatedCompany = $application->businesses()->save(Business::factory()->make()))->getKey()
        );

        $this->invokeAction(HydrateRoleTree::class, $traveler);

        expect($relatedCompany->financialScorecard())->not->toBeNull();
    });

    it('hydrates guarantor from loan details', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->has(Loan::factory()->company()->commercial())->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/loan-options-pkg-001-simple-business')));

        /** @var \App\Models\Application\Business $primaryApplicant */
        $traveler->setFamResource(
            'COMPANY-001',
            ($primaryApplicant = $application->businesses()->save(Business::factory()->make()))->getKey()
        );

        // Add the applicant to the loan here, which is otherwise done by AssociateCompanyApplicants
        AddApplicationPart::make($application)->add($primaryApplicant)->toLoan()->asPrimaryApplicant()->save();

        /** @var \App\Models\Application\Person $guarantor */
        // PERSON-001 Guarantor
        $traveler->setFamResource(
            'PERSON-001',
            $application->people()->save(Person::factory()->make())->getKey()
        );

        $this->invokeAction(HydrateRoleTree::class, $traveler);

        expect($application->refresh())
            ->guarantors->toHaveCount(1);

        expect($primaryApplicant->refresh())
            ->guarantors->toHaveCount(1);
    });

    it('does not create a Business record for sole trader RelatedCompany', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->has(Loan::factory()->company()->commercial())->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/sole-trader-related-company')));

        /** @var \App\Models\Application\Business $business */
        $traveler->setFamResource(
            'Company_Main_1',
            ($business = $application->businesses()->save(Business::factory()->make([
                'business_legal_name' => 'Main Company Pty Ltd',
            ])))->getKey()
        );

        AddApplicationPart::make($application)->add($business)->toLoan()->asPrimaryApplicant()->save();

        // Person_Director_1 is the director who is also the sole trader beneficial owner
        $traveler->setFamResource(
            'Person_Director_1',
            $application->people()->save(Person::factory()->make([
                'first_name' => 'John',
                'last_name' => 'Smith',
            ]))->getKey()
        );

        $this->invokeAction(HydrateRoleTree::class, $traveler);

        // Sole trader should not create a Business record
        // Only the main company applicant should have a Business
        expect($application->refresh()->businesses)
            ->toHaveCount(1)
            ->first()->business_legal_name->toBe('Main Company Pty Ltd');
    });
});
