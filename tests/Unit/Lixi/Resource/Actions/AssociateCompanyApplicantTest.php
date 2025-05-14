<?php

declare(strict_types=1);

use App\Enums\YesNo;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Lixi\Actions\AssociateCompanyApplicants;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

describe(AssociateCompanyApplicants::class, function () {
    it('associates company applicants', function () {
        $traveler = LixiTraveler::make()->setApplication(
            /** @var \App\Models\Application\Application */
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-company-asset-association')));

        $traveler->setFamResource(
            'Address_7645994',
            $address = $application->addresses()->save(Address::factory()->make())->getKey()
        );

        $this->invokeAction(AssociateCompanyApplicants::class, $traveler);

        expect($application->businesses()->where([
            'kind_id' => '5-2',
            'business_legal_name' => 'Nodifi',
            'abn_number' => '19619419028',
            'business_phone_number' => '1300769416',
            'registered_business_name' => 'Nodifi',
        ])
            ->whereHas('addresses', fn ($query) => $query->where('address_id', $address))
            ->whereHas('parentParts', fn ($query) => $query->where([
                'application_id' => $application->id,
                'kind_id' => Kinds\Part::applicant()->value,
                'priority' => 1,
                'parent_partable_id' => $application->loan->id,
                'parent_partable_type' => 'loans',
                'child_partable_type' => 'businesses',
            ])->whereNotNull('child_partable_id'))->exists())->toBeTrue();

        expect($application->loan)
            ->kind_id->toBe(Kinds\Loan::company()->value)
            ->finance_for_business_purposes->toBe(YesNo::Yes->value);
    });

    it('creates scorecards for the businesses', function () {
        $traveler = LixiTraveler::make()->setApplication(
            /** @var \App\Models\Application\Application */
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-company-asset-association')));

        $this->invokeAction(AssociateCompanyApplicants::class, $traveler);

        $application->businesses->each(
            fn (Business $business) => expect($business->financialScorecard())->not->toBeNull()
        );
    });

    it('associates gst registration date', function () {
        $fixture = $this->fixture('lixi/package/mycrm-company-asset-association');
        $fixture['Package']['Content']['Application']['CompanyApplicant'][0]['@GSTRegisteredDate'] = '2000-07-01';

        $traveler = LixiTraveler::make()->setApplication(
            /** @var \App\Models\Application\Application */
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($fixture));

        $this->invokeAction(AssociateCompanyApplicants::class, $traveler);

        expect($application->businesses->first())->date_registered_gst->toDateString()->toBe('2000-07-01');
    });
});
