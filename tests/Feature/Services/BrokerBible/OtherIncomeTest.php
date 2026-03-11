<?php

declare(strict_types=1);

use App\Models\Knowledge\Lender;
use Database\Seeders\Tests\BrokerBibleOtherIncomeTestSeeder;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\ResolvesTestingActors;
use Tests\KnowledgeTestCase;

uses(
    KnowledgeTestCase::class,
    AuthenticatesApiUsers::class,
    ResolvesTestingActors::class,
)->group('Knowledge');

beforeEach(function () {
    config(['features.broker_bible.enabled' => true]);
});

it('can load the other income service', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->getJson(route('run-broker-bible', [
            'appendix' => 'other-income',
        ]))
        ->assertOk();
});

it('disallows unauthenticated users', function () {
    $this
        ->getJson(route('run-broker-bible', [
            'appendix' => 'other-income',
        ]))
        ->assertUnauthorized();
});

it('disallows guest users', function () {
    $this
        ->getJson(route('run-broker-bible', [
            'appendix' => 'other-income',
        ]), $this->authenticateAsGuest())
        ->assertUnauthorized();
});

it('returns lenders with only other income facets', function () {
    $this->seed(BrokerBibleOtherIncomeTestSeeder::class);

    Passport::actingAs($this->resolveActor('admin'));

    $response = $this
        ->getJson(route('run-broker-bible', [
            'appendix' => 'other-income',
        ]))
        ->assertOk();

    expect($response->json())->toMatchSnapshot();

    expect(collect($response->json('data.0.facets.consumer.*.data'))->map(fn ($values) => array_keys($values))->flatten()->unique()->toArray())->toBe(['other-income']);
});

it('only returns lenders that have other income facets', function () {
    $this->seed(BrokerBibleOtherIncomeTestSeeder::class);

    /** @var \App\Models\Central\Lender $omitted */
    $omitted = Lender::factory()->active()->create();
    $omitted->facets()->create([
        'applicant_type' => 'Consumer',
        'loan_type' => 'Secured',
    ]);

    Passport::actingAs($this->resolveActor('admin'));

    $response = $this
        ->getJson(route('run-broker-bible', [
            'appendix' => 'other-income',
        ]))
        ->assertOk();

    expect($response->json())->toMatchSnapshot();

    expect(collect($response->json('data'))->where('name', $omitted->name)->isEmpty())->toBeTrue();
});
