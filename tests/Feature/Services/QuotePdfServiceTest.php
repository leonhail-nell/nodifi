<?php

declare(strict_types=1);

use App\Models\Application\Quote;
use App\Models\Application\QuoteSetting;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\MocksGuzzle;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksGuzzle::class,
    MocksSnowflakes::class,
)->group('Services');

it('will always set the abn gst to null if application is consumer', function () {
    $quoteSetting = QuoteSetting::factory()->consumerAsset()
        ->create([
            'abn_registered_term' => Date::now(),
            'gst_registered_term' => Date::now(),
        ]);

    $quoteSetting->quote()->save(Quote::factory()->make());

    $response = $this
        ->postJson(route('run-service', 'make-file'), [
            'data' => [
                'file' => 'quote-pdf',
                'selected-lenders' => ['First Mac'],
                'quote-setting-id' => $quoteSetting->id,
                'test-mode' => 1,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(200);

    expect($response->original['Key Information']['ABN Reg. Date'])->toBeNull();
    expect($response->original['Key Information']['GST Reg. Date'])->toBeNull();
});

it('will return correct values for abn and gst if application is commercial', function () {
    $this->travelTo('2022-09-06');

    $quoteSetting = QuoteSetting::factory()->commercialAsset()
        ->create([
            'abn_registered_term' => '2019-01-01',
            'gst_registered_term' => '2019-01-01',
        ]);

    $quoteSetting->quote()->save(Quote::factory()->make());

    $response = $this
        ->postJson(route('run-service', 'make-file'), [
            'data' => [
                'file' => 'quote-pdf',
                'selected-lenders' => ['First Mac'],
                'quote-setting-id' => $quoteSetting->id,
                'test-mode' => 1,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(200);

    expect($response->original['Key Information']['ABN Reg. Date'])->toBe('01 Jan 2019');
    expect($response->original['Key Information']['GST Reg. Date'])->toBe('01 Jan 2019');
});

it('will set the correct date format for abn', function () {
    $this->travelTo('2022-09-06');

    $quoteSetting = QuoteSetting::factory()->commercialAsset()
        ->create([
            'abn_registered_term' => Date::now(),
        ]);

    $quoteSetting->quote()->save(Quote::factory()->make());

    $response = $this
        ->postJson(route('run-service', 'make-file'), [
            'data' => [
                'file' => 'quote-pdf',
                'selected-lenders' => ['First Mac'],
                'quote-setting-id' => $quoteSetting->id,
                'test-mode' => 1,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(200);

    expect($response->original['Key Information']['ABN Reg. Date'])->toBe('06 Sep 2022');
});

it('will set the correct date format for gst', function () {
    $this->travelTo('2022-09-06');

    $quoteSetting = QuoteSetting::factory()->commercialAsset()
        ->create([
            'gst_registered_term' => Date::now(),
        ]);

    $quoteSetting->quote()->save(Quote::factory()->make());

    $response = $this
        ->postJson(route('run-service', 'make-file'), [
            'data' => [
                'file' => 'quote-pdf',
                'selected-lenders' => ['First Mac'],
                'quote-setting-id' => $quoteSetting->id,
                'test-mode' => 1,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(200);

    expect($response->original['Key Information']['GST Reg. Date'])->toBe('06 Sep 2022');
});

it('will always return abn and gst keys regardless of loan type', function () {
    $quoteSetting = QuoteSetting::factory()->create();

    $quoteSetting->quote()->save(Quote::factory()->make());

    $response = $this
        ->postJson(route('run-service', 'make-file'), [
            'data' => [
                'file' => 'quote-pdf',
                'selected-lenders' => ['First Mac'],
                'quote-setting-id' => $quoteSetting->id,
                'test-mode' => 1,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(200);

    expect($response->original['Key Information'])->toHaveKey('ABN Reg. Date');
    expect($response->original['Key Information'])->toHaveKey('GST Reg. Date');
});
