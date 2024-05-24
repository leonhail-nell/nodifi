<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Enquiry\Data\Responses\EnquiryData;
use App\Enums\CommercialLending\ConductRating;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialEnquiry;
use App\Models\Application\Lender;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->application->businesses()->save(
        Business::factory()->primaryCompanyBusiness()->withAddress()->create()
    );

    $this->application->commercialEnquiry()->save(
        CommercialEnquiry::factory()->forPrimaryBank()->make()
    );
});

describe('the get application enquiry endpoint', function () {
    it('authenticates the endpoint', function () {
        patchJson(route('api.v2.applications.forms.enquiry.update', $this->application->guid))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        patchJson(
            uri: route('api.v2.applications.forms.enquiry.update', $this->application->guid),
            headers: $this->authenticateAs($this->resolveActor('user_manager'))
        )
            ->assertForbidden();
    });

    it('returns json in the correct format', function () {
        $this->primary = Lender::first();
        patchJson(
            route('api.v2.applications.forms.enquiry.update', $this->application->guid),
            [
                'questionBlock' => [
                    'initialRequirements' => 'my cool requirements',
                    'customerBackground' => 'I have a shady background',
                    'businessStrategy' => 'Go for the win',
                    'managementExperience' => 'This guy is good',
                    'numberOfEmployees' => 25,
                ],
                'lendersBanking' => [
                    'primaryBank' => [
                        'label' => $this->primary->name,
                        'value' => $this->primary->id,
                    ],
                    'otherLenders' => [
                        [
                            'label' => 'Fake Lender',
                            'value' => 'other',
                        ],
                        [
                            'label' => 'Another Fake One',
                            'value' => 'other',
                        ],
                    ],
                    'financialConduct' => ConductRating::Good->value,
                    'atoConduct' => ConductRating::Poor->value,
                    'yearsWithPrimaryBank' => 5,
                ],
            ],
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(EnquiryData::class)
                    ->and($response->json())
                    ->id->toBe($this->application->id)
                    ->applicationGuid->toBe($this->application->guid)
                    ->initialRequirements->toBe('my cool requirements')
                    ->customerBackground->toBe('I have a shady background')
                    ->businessStrategy->toBe('Go for the win')
                    ->managementExperience->toBe('This guy is good')
                    ->numberOfEmployees->toBe(25)
                    ->primaryBank->value->toBe((string) $this->primary->id)
                    ->financialConduct->toBe(ConductRating::Good->value)
                    ->atoConduct->toBe(ConductRating::Poor->value)
                    ->otherLenders->toHaveCount(2)
                    ->tenureWithBank->toBe(5);
            });
    });
});
