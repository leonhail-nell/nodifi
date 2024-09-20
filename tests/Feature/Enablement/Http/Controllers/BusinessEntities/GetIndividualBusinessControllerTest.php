<?php

declare(strict_types=1);

use App\Enablement\Data\Responses\IndividualBusinessData;
use App\Enablement\Http\Controllers\BusinessEntities\GetIndividualBusinessController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\ReportingPeriod;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetIndividualBusinessController::class, function () {
    beforeEach(function () {
        $this->actor = $this->resolveActor('user');

        $this->application = Application::factory()
            ->commercialEntity()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        $this->primaryBusiness = $this->application->businesses->first();

        $this->primaryBusiness
            ->incomes()
            ->save(Income::forceCreate([
                'kind_id' => Kinds\Income::businessIncome(),
                'application_id' => $this->application->id,
                'income_verification_method' => IncomeVerificationMethod::fullDocumentation()->value,
                'reporting_period' => ReportingPeriod::projected()->value,
                'revenue' => 2000,
                'depreciation' => 200,
                'profit_before_tax_annual' => 1000,
            ]));

        AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create([
                'business_legal_name' => 'Gilly Partners',
            ]))
            ->to($this->primaryBusiness)
            ->as(Kinds\Part::partner())
            ->save();

        AddApplicationPart::make($this->application)
            ->add(Person::factory()->create([
                'first_name' => 'Ruben',
                'middle_name' => null,
                'last_name' => 'Quinn',
            ]))
            ->to($this->primaryBusiness)
            ->as(Kinds\Part::partner())
            ->save();
    });

    it('authorises the endpoint', function () {
        getJson(route('api.v2.applications.enablement.business-entities.business', [
            'application' => $this->application->guid,
            'business' => $this->primaryBusiness->id,
        ]))->assertUnauthorized();
    });

    it('returns the individual business data details', function () {
        Date::setTestNow('2024-06-25');

        Passport::actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.business-entities.business', [
            'application' => $this->application->guid,
            'business' => $this->primaryBusiness->id,
        ]))
            ->assertOk()
            ->tap(fn ($response) => expect($response)
                ->toHaveDataStructure(IndividualBusinessData::class)
                ->and($response->json())
                ->id->toBe($this->primaryBusiness->id)

                ->and($response->json('businessDetails'))
                ->abn->toBe($this->primaryBusiness->abn_number)
                ->acn->toBe($this->primaryBusiness->acn_number)
                ->abnRegistrationDate->toBe($this->primaryBusiness->date_registered_abn->format('Y-m-d'))
                ->gstRegistrationDate->toBe($this->primaryBusiness->date_registered_gst->format('Y-m-d'))
                ->natureOfBusiness->toBe($this->primaryBusiness->nature_of_business)
                ->registeredBusinessName->toBe($this->primaryBusiness->registered_business_name)
                ->fullAddress->toBe($this->primaryBusiness->current_address?->full_address)

                ->and($response->json('businessChildren'))
                ->directors->toHaveCount(3)
                ->partners->toHaveCount(2)
                ->partners->{0}->name->toBe('Gilly Partners')
                ->partners->{0}->entityType->toBe('Company')
                ->partners->{1}->name->toBe('Ruben Quinn')
                ->partners->{1}->entityType->toBe('Individual')

                ->and($response->json('businessIncome'))
                ->incomeVerificationMethod->toBe(IncomeVerificationMethod::fullDocumentation()->value)
                ->reportingPeriod->toBe(ReportingPeriod::projected()->value)
                ->revenue->value->toBe('2000.00')
                ->depreciation->value->toBe('200.00')
                ->profitBeforeTaxAnnual->value->toBe('1000.00')

                ->and($response->json('assetsLiabilities'))
                ->id->toBe($this->primaryBusiness->id)
                ->name->toBe($this->primaryBusiness->display_name)
            );
    });
});
