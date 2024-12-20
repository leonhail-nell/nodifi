<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('returns a document for no payload', function () {
    Storage::fake();
    Date::setTestNow('2022-06-24');
    Passport::actingAs($actor = test()->resolveActor('user'));

    $application = Application::factory()
        ->owned($actor)
        ->commercialEntity()
        ->create();

    postJson(route('api.v2.applications.enablement.print-business-application.store', [
        'application' => $application->guid,
    ]))
        ->assertCreated()
        ->assertJson([
            'uri' => asset(vsprintf('application-pdf/%s/application-20220624.pdf', [
                $application->guid,
            ])),
        ]);
})->skip(
    conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
    message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
);

it('returns a document with a configuration payload', function () {
    Storage::fake();
    Date::setTestNow('2022-06-24');
    Passport::actingAs($actor = test()->resolveActor('user'));

    $application = Application::factory()
        ->owned($actor)
        ->commercialPartnership()
        ->create();

    postJson(
        uri: route('api.v2.applications.enablement.print-business-application.store', [
            'application' => $application->guid,
        ]),
        data: [
            'applicationSummary' => false,
            'securities' => true,
            'references' => false,
            'structures' => [
                [
                    'id' => $application->loan->childParts->first()->id,
                ],
            ],
            'businesses' => [
                [
                    'id' => $application->businesses->first()->id,
                    'income' => false,
                    'assetsAndLiabilities' => true,
                ],
            ],
            'people' => [
                [
                    'id' => $application->people->first()->id,
                    'creditDetails' => false,
                    'addressHistory' => true,
                    'income' => false,
                    'assetsAndLiabilities' => true,
                    'expenses' => false,
                ],
            ],
        ]
    )
        ->assertCreated()
        ->assertJson([
            'uri' => asset(vsprintf('application-pdf/%s/application-20220624.pdf', [
                $application->guid,
            ])),
        ]);
})->skip(
    conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
    message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
);

it('validates the applicant type', function () {
    Storage::fake();
    Date::setTestNow('2022-06-24');
    Passport::actingAs($actor = test()->resolveActor('user'));

    $application = Application::factory()
        ->owned($actor)
        ->consumerJoint()
        ->create();

    postJson(route('api.v2.applications.enablement.print-business-application.store', [
        'application' => $application->guid,
    ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'application',
        ]);

    Storage::assertMissing(vsprintf('application-pdf/%s/application-20220624.pdf', [
        $application->guid,
    ]));
});

it('validates the payload', function ($payload, $errors) {
    Storage::fake();
    Date::setTestNow('2022-06-24');
    Passport::actingAs($actor = test()->resolveActor('user'));

    $application = Application::factory()
        ->owned($actor)
        ->commercialEntity()
        ->create();

    postJson(
        uri: route('api.v2.applications.enablement.print-business-application.store', [
            'application' => $application->guid,
        ]),
        data: $payload,
    )
        ->assertUnprocessable()
        ->assertJsonValidationErrors($errors);

    Storage::assertMissing(vsprintf('application-pdf/%s/application-20220624.pdf', [
        $application->guid,
    ]));
})->with([
    'everything is wrong' => [
        'payload' => [
            'applicationSummary' => 'foo',
            'securities' => 'bar',
            'references' => 'bars',
            'structures' => 'baz',
            'businesses' => 'lorem',
            'people' => 'ipsum',
        ],
        'errors' => [
            'applicationSummary',
            'securities',
            'references',
            'structures',
            'people',
            'businesses',
        ],
    ],
    'arrays are wrong' => [
        'payload' => [
            'structures' => [
                'foo' => 'bar',
            ],
            'businesses' => [
                'lorem',
                'ipsum',
            ],
            'people' => [
                [
                    'addressHistory' => true,
                ],
            ],
        ],
        'errors' => [
            'structures.foo.id',
            'businesses.0.id',
            'businesses.1.id',
            'people.0.id',
        ],
    ],
    'ids are wrong' => [
        'payload' => [
            'structures' => [
                [
                    'id' => '1234',
                ],
            ],
            'businesses' => [
                [
                    'id' => '1234',
                ],
            ],
            'people' => [
                [
                    'id' => '1234',
                ],
            ],
        ],
        'errors' => [
            'structures.0.id',
            'businesses.0.id',
            'people.0.id',
        ],
    ],
]);
