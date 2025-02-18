<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\Requests\GetPartners;
use Illuminate\Http\Response;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Wisr');

it('can get a partner from email', function () {
    Saloon::fake([
        GetPartners::class => MockResponse::fixture('lenders/wisr/get-partners-by-email'),
    ]);

    $response = (new GetPartners(
        partnerCompanyId: config('services.wisr.partner-company-id'),
        email: 'elliot.bloem@nodifi.com.au'
    ))->send();

    expect($response->dto()[0])->toMatchSnapshot();
});

it('can get results for all partner ids', function () {
    Saloon::fake([
        GetPartners::class => MockResponse::fixture('lenders/wisr/get-all-partners'),
    ]);

    Passport::actingAs($this->resolveActor('admin'));

    $response = $this
        ->get(route('wisr.partners', ['email' => 'elliot.bloem@nodifi.com.au']))
        ->assertOk();

    expect($response->json())->toMatchSnapshot();
});

it('handles a failure in response', function () {
    Saloon::fake([
        GetPartners::class => MockResponse::make('', Response::HTTP_NOT_FOUND),
    ]);

    $this->assertEmpty(
        GetPartners::make('testing', 'elliot.bloem@nodifi.com.au')->send()->dto()
    );
});

it('can get a partner from email that is not suspended', function () {
    Saloon::fake([
        GetPartners::class => MockResponse::fixture('lenders/wisr/get-partners-by-email-with-suspended'),
    ]);

    $partners = (new GetPartners(
        partnerCompanyId: config('services.wisr.partner-company-id'),
        email: 'elliot.bloem@nodifi.test'
    ))->send();

    expect(count($partners->dto()))
        ->toBe(2);

    Passport::actingAs($this->resolveActor('admin'));

    $response = $this
        ->get(route('wisr.partners', ['email' => 'elliot.bloem@nodifi.test']))
        ->assertOk();

    expect(count($result = $response->json()))
        ->toBe(1)
        ->and($result[0])->emailAddress->toBe('elliot.bloem@nodifi.test');
});
