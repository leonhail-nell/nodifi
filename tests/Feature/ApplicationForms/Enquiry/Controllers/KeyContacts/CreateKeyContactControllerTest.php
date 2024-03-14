<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Enquiry\Controllers\KeyContact;

use App\ApplicationForms\Enquiry\Data\Responses\KeyContactData;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\State;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()
        ->withLoan()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);
});

describe('the get application enquiry endpoint', function () {
    it('authenticates the endpoint', function () {
        postJson(
            route('api.v2.applications.forms.enquiry.key-contacts.store', $this->application->guid),
        )
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        postJson(
            uri: route('api.v2.applications.forms.enquiry.key-contacts.store', $this->application->guid),
            headers: $this->authenticateAs($this->resolveActor('user_manager'))
        )
            ->assertForbidden();
    });

    it('create a new key contact person with some fields accessible from the application', function () {
        postJson(
            route('api.v2.applications.forms.enquiry.key-contacts.store', $this->application->guid),
            [
                'selectExisting' => false,
                'personalDetails' => [
                    'firstName' => 'Joe',
                ],
                'role' => 'Batman',
            ], $this->authenticateAsActor()
        )
            ->assertCreated()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(KeyContactData::class)
                    ->and($response->json())
                    ->personalDetails->firstName->toBe('Joe')
                    ->commercialRole->toBe('Batman')
                    ->and($this->application)
                    ->people->filter->isKeyContact()
                    ->toHaveCount(1);
            });
    });

    it('create a new key contact person with all possible fields', function () {
        postJson(
            route('api.v2.applications.forms.enquiry.key-contacts.store', $this->application->guid),
            [
                'selectExisting' => false,
                'personalDetails' => [
                    'firstName' => 'Joey',
                    'middleName' => 'Joe',
                    'lastName' => 'Joe',
                    'phone' => '0411 222 333',
                    'email' => 'joey@joejoe.com',
                    'address' => [
                        'streetNumber' => '262',
                        'streetName' => 'Marion',
                        'streetType' => 'Road',
                        'suburb' => 'Netley',
                        'postcode' => '5037',
                        'state' => State::southAustralia(),
                        'country' => Country::australia(),
                    ],
                ],
                'role' => 'Superman',
            ], $this->authenticateAsActor()
        )
            ->assertCreated()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(KeyContactData::class)
                    ->and($response->json())
                    ->commercialRole->toBe('Superman')
                    ->personalDetails->fullName->toBe('Joey Joe Joe')
                    ->personalDetails->phone->toBe('0411 222 333')
                    ->personalDetails->email->toBe('joey@joejoe.com')
                    ->personalDetails->address->fullAddress->toBe('262 Marion Road, Netley, South Australia, Australia, 5037')
                    ->and($this->application)
                    ->people->filter->isKeyContact()
                    ->toHaveCount(1);
            });
    });
});
