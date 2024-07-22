<?php

declare(strict_types=1);

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\OwnerOccupiedPropertyFormData;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Nodifi\Enum\Kinds;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns an owner occupied property', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()
        ->ownerOccupiedPropertyWithFinancials()
        ->create()
    );

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.assets-liabilities.owner-occupied-properties.show', [
        'application' => $application->guid,
        'asset' => $asset->id,
    ]))
        ->assertOk()
        ->assertJson([
            'kind' => '10-16',
            'value' => [
                'value' => '450000.00',
                'currency' => '$450,000.00',
            ],
            'isOwnedOutright' => false,
            'address' => [
                'streetNumber' => '262',
                'streetName' => 'Marion',
                'streetType' => 'Road',
                'suburb' => 'Netley',
                'postcode' => '5037',
                'state' => 'South Australia',
                'country' => 'Australia',
                'fullAddress' => '262 Marion Road, Netley, South Australia, Australia, 5037',
                'addressLine1' => '262 Marion Road',
                'addressLine2' => 'Netley, South Australia, 5037, Australia',
            ],
            'liabilities' => [
                [
                    'amountOwing' => [
                        'value' => '400000.00',
                        'currency' => '$400,000.00',
                    ],
                    'amountFinanced' => [
                        'value' => '420000.00',
                        'currency' => '$420,000.00',
                    ],
                    'financialInstitution' => 'Other',
                    'otherInstitution' => 'Bank of Haydn',
                    'toBePaidOut' => false,
                    'paymentAmount' => [
                        'value' => '2412.00',
                        'currency' => '$2,412.00',
                    ],
                    'paymentFrequency' => 'Monthly',
                ],
                [
                    'amountOwing' => [
                        'value' => '47456.00',
                        'currency' => '$47,456.00',
                    ],
                    'amountFinanced' => [
                        'value' => '50000.00',
                        'currency' => '$50,000.00',
                    ],
                    'financialInstitution' => 'CBA',
                    'otherInstitution' => '',
                    'toBePaidOut' => true,
                    'paymentAmount' => [
                        'value' => '230.00',
                        'currency' => '$230.00',
                    ],
                    'paymentFrequency' => 'Monthly',
                ],
            ],
        ])
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(OwnerOccupiedPropertyFormData::class);
            expect($response->json('assignedTo'))->toHaveCount(2);
        });
});

it('returns not found if the asset is not an owner occupied property', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->create([
        'kind_id' => (string) Kinds\Asset::investmentProperty(),
    ]));

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.assets-liabilities.owner-occupied-properties.show', [
        'application' => $application->guid,
        'asset' => $asset->id,
    ]))->assertNotFound();
});
