<?php

declare(strict_types=1);

use App\Models\Application\Lead;
use App\Nodifi\Enum\Kinds\Part;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('expands lead if should_expand set to true', function () {
    $lead = Lead::factory()->scenario()->create(['expanded' => 0]);

    $this->assertCount(0, $lead->application->people);

    $lead->update(['should_expand' => true]);

    $this->assertEquals(true, $lead->refresh()->should_expand);
    $this->assertEquals(1, $lead->refresh()->expanded);

    $this->assertCount(1, $lead->application->people);
});

it('wont expand an already expanded lead', function () {
    $lead = Lead::factory()->scenario()->create(['expanded' => 1]);

    $this->assertCount(0, $lead->application->people);

    $lead->update(['should_expand' => true]);

    $this->assertEquals(true, $lead->refresh()->should_expand);
    $this->assertEquals(1, $lead->refresh()->expanded);

    $this->assertCount(0, $lead->application->people);
});

it('defaults part kind for commercial applications', function (string $type, Part $kind) {
    $lead = Lead::factory()->create();
    $lead->application_type = $type;
    $lead->save();

    $this->assertEquals($lead->person_1_part, $kind);
})->with('defaultPartKindProvider');

it('calculates after lead expansion', function () {
    $lead = Lead::factory()->tickNFlick()->create([
        'expanded' => 0,
        'should_expand' => true,
    ]);

    expect($lead->refresh()->application->calculation->exists())->toBeTrue();
});

dataset('defaultPartKindProvider', [
    [
        'Commercial - Company',
        fn () => Part::director(),
    ],

    [
        'Commercial - Partnership',
        fn () => Part::partner(),
    ],

    [
        'Commercial - PAYG Chattel Mortgage',
        fn () => Part::applicant(),
    ],

    [
        'Commercial - Sole Trader',
        fn () => Part::applicant(),
    ],

    [
        'Commercial - Trust - Individual Trustee',
        fn () => Part::trustee(),
    ],

    [
        'Commercial - Trust - Company Trustee',
        fn () => Part::director(),
    ],
]);
