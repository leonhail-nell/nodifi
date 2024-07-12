<?php

declare(strict_types=1);

use Illuminate\Http\Response;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Wisr');

it('can lookup wisr partners', function () {
    config([
        'services.wisr.partner-company-ids' => [
            '68d7d3b9-fd6f-40f4-aad6-0c2e8285d41f',
            '24902aab-ebf9-466c-8c4a-1d2b9f2f222d',
        ],
    ]);

    Saloon::fake([
        new MockResponse([
            (object) [
                'emailAddress' => 'test.broker1@nodifi.test',
                'partnerId' => '6ee2f14c-6e80-416b-a0ee-5696b7cc6cd1',
                'brokerageName' => 'Nodifi Testing Brokerage',
                'isSuspended' => false,
                'partnerCompanyId' => '68d7d3b9-fd6f-40f4-aad6-0c2e8285d41f',
                'bdm' => 'Some Cool BDM',
            ],
        ]),
        new MockResponse([
            (object) [
                'emailAddress' => 'test.broker2@nodifi.test',
                'partnerId' => '6ee2f14c-6e80-416b-a0ee-5696b7cc6cd1',
                'brokerageName' => 'Nodifi Test Brokerage',
                'isSuspended' => false,
                'partnerCompanyId' => '24902aab-ebf9-466c-8c4a-1d2b9f2f222d',
                'bdm' => 'Some Other Cool BDM',
            ],
        ]),
    ]);

    Passport::actingAs(test()->resolveActor('user'));

    getJson(route('wisr.partners', [
        'email' => 'test.broker@nodifi.test',
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has(2)
            ->where('0.emailAddress', 'test.broker1@nodifi.test')
            ->where('1.emailAddress', 'test.broker2@nodifi.test')
        );
});

it('handles email not found', function () {
    config([
        'services.wisr.partner-company-ids' => [
            'c9c877c0-709e-44e8-8bc1-ead22f125f7c',
            '24902aab-ebf9-466c-8c4a-1d2b9f2f222d',
        ],
    ]);

    Saloon::fake([
        new MockResponse('"No matches were found"', Response::HTTP_NOT_FOUND, [
            'Content-Type' => 'application/json',
        ]),
        new MockResponse([
            (object) [
                'emailAddress' => 'test.broker@nodifi.test',
                'partnerId' => '7ee2f14c-6e80-416b-a0ee-5696b7cc6cd1',
                'brokerageName' => 'Nodifi Test Brokerage',
                'isSuspended' => false,
                'partnerCompanyId' => '24902aab-ebf9-466c-8c4a-1d2b9f2f222d',
                'bdm' => 'Some Cool BDM',
            ],
        ]),
    ]);

    Passport::actingAs(test()->resolveActor('user'));

    getJson(route('wisr.partners', [
        'email' => 'test.broker@nodifi.test',
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has(1)
            ->has('0', fn (AssertableJson $json) => $json
                ->where('emailAddress', 'test.broker@nodifi.test')
                ->where('partnerId', '7ee2f14c-6e80-416b-a0ee-5696b7cc6cd1')
                ->where('brokerageName', 'Nodifi Test Brokerage')
                ->where('isSuspended', false)
                ->where('partnerCompanyId', '24902aab-ebf9-466c-8c4a-1d2b9f2f222d')
            )
        );
});
