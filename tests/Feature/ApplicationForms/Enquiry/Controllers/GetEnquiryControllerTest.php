<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Enquiry\Data\Responses\EnquiryData;
use App\ApplicationForms\Enquiry\Enums\CommercialEntityType;
use App\Enums\CommercialLending\AnzsicCode;
use App\Enums\CommercialLending\AnzsicDescription;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialEnquiry;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    $this->application = Application::factory()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->application->businesses()->save(
        $this->primaryEntity = Business::factory()->primaryCompanyBusiness()->withAddress()->create()
    );

    $this->application->people()->save(
        Person::factory()->withCurrentOccupancy()->keyContact()->create()
    );

    $this->application->commercialEnquiry()->save(
        CommercialEnquiry::factory()->forPrimaryBank()->make()
    );
});

describe('the get application enquiry endpoint', function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.applications.forms.enquiry.index', $this->application->guid))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        getJson(
            route('api.v2.applications.forms.enquiry.index', $this->application->guid),
            $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('returns json in the correct format', function () {
        getJson(
            route('api.v2.applications.forms.enquiry.index', $this->application->guid),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(EnquiryData::class)
                    ->and($response->json())
                    ->id->toBe($this->application->id)
                    ->applicationGuid->toBe($this->application->guid);
            });
    });

    it('returns correct payload for a business as the primary borrower', function () {
        $this->primaryEntity->update([
            'business_legal_name' => 'Example Legal Name Pty Ltd',
            'registered_business_name' => 'Another Registered Business Name',
            'abn_number' => '12345678901',
            'acn_number' => '123456789',
            'website' => 'https://www.example.com',
            'anzsic_code' => AnzsicCode::Code0123->value,
        ]);

        getJson(
            route('api.v2.applications.forms.enquiry.index', $this->application->guid),
            $this->authenticateAs($this->actor)
        )
            ->assertOk()
            ->tap(fn ($response) => expect($response->json('primaryBorrower'))
                ->entityType->toBe(CommercialEntityType::Company->value)
                ->name->toBe('Example Legal Name Pty Ltd')
                ->businessName->toBe('Another Registered Business Name')
                ->email->toBe('')
                ->phone->toBe('')
                ->abn->toBe('12345678901')
                ->acn->toBe('123456789')
                ->website->toBe('https://www.example.com')
                ->industry->toBe(AnzsicDescription::VegetableGrowingOutdoors->value)
                ->primaryBusinessLocation->not->toBeNull()
                ->applicantPartId->toBe(
                    $this->primaryEntity->parentParts()
                        ->firstWhere('kind_id', Kinds\Part::applicant()->value)
                        ->id
                )
            );
    });

    it('returns correct payload for an individual sole trader as the primary borrower', function () {
        $this->application->businesses()->delete();

        $this->application->people()->save(
            $soleTrader = Person::factory()->primaryPerson()->applicant()->withPrimaryBusinessAddress()->create([
                'middle_name' => null,
                'email' => 'jane.smith@example.com',
                'is_sole_trader' => true,
                'abn' => '98765432101',
                'anzsic_code' => AnzsicCode::Code0123->value,
                'mobile_phone' => '0400 000 000',
            ])
        );

        getJson(
            route('api.v2.applications.forms.enquiry.index', $this->application->guid),
            $this->authenticateAs($this->actor)
        )
            ->assertOk()
            ->tap(fn ($response) => expect($response->json('primaryBorrower'))
                ->entityType->toBe(CommercialEntityType::SoleTrader->value)
                ->name->toBe('Jane Smith')
                ->abn->toBe('98765432101')
                ->acn->toBe('')
                ->website->toBe('')
                ->industry->toBe(AnzsicDescription::VegetableGrowingOutdoors->value)
                ->primaryBusinessLocation->not->toBeNull()
                ->email->toBe('jane.smith@example.com')
                ->phone->toBe('0400 000 000')
                ->applicantPartId->toBe(
                    $soleTrader->parentParts()
                        ->firstWhere('kind_id', Kinds\Part::applicant()->value)
                        ->id
                )
            );
    });
});
