<?php

declare(strict_types=1);

namespace Tests\Feature\Lodata;

use App\Lodata\Models\Lead as OdataLead;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('expands when lodata lead model is updated', function () {
    $this->actingAs($this->resolveActor('admin'));

    $app = Application::factory()->create();

    $this->postJson('/odata/Leads', [
        'application_id' => $app->id,
        'application_type' => 'Consumer - Individual',
        'loan_type' => 'Asset Finance',
        'expanded' => 0,
        'should_expand' => false,
        'finance_for_business_purposes' => 'No',
        'person_1_first_name' => 'Vianca',
        'person_1_last_name' => 'TestUltimo',
        'person_1_email' => 'nikkiperrin882@gmail.com',
        'person_1_mobile' => '0449001508',
        'person_1_other_phone' => '0449001508',
        'form' => 'Nodifi CRM',
    ])->assertCreated();

    $this->patchJson("/odata/Leads/{$app->lead->id}", [
        'should_expand' => true,
    ])->assertOk();

    expect($app->refresh())
        ->lead->expanded->toBe(1)
        ->people->toHaveCount(1)
        ->calculation->not->toBeNull();
})->skip('sam needs to update lodata - see PR#2991');

it('does not expands when should expand is not set to true', function () {
    $app = Application::factory()->create();
    $lead = OdataLead::create([
        'application_type' => 'Consumer - Individual',
        'loan_type' => 'Asset Finance',
        'expanded' => 0,
        'should_expand' => false,
        'finance_for_business_purposes' => 'No',
        'person_1_first_name' => 'Vianca',
        'person_1_last_name' => 'TestUltimo',
        'person_1_email' => 'nikkiperrin882@gmail.com',
        'person_1_mobile' => '0449001508',
        'person_1_other_phone' => '0449001508',
        'form' => 'Nodifi CRM',
    ]);

    $lead->application()->associate($app);

    $lead->update([
        'should_expand' => false,
    ]);

    expect($lead->expanded)->toBe(0);
    expect($lead->application->people->count())->toBe(0);
    expect($lead->application->calculation)->toBeNull();
});

it('does not expands when it is already expanded', function () {
    $app = Application::factory()->create();
    $lead = OdataLead::create([
        'application_type' => 'Consumer - Individual',
        'loan_type' => 'Asset Finance',
        'expanded' => 1,
        'should_expand' => true,
        'finance_for_business_purposes' => 'No',
        'person_1_first_name' => 'Vianca',
        'person_1_last_name' => 'TestUltimo',
        'person_1_email' => 'nikkiperrin882@gmail.com',
        'person_1_mobile' => '0449001508',
        'person_1_other_phone' => '0449001508',
        'form' => 'Nodifi CRM',
    ]);

    $lead->application()->associate($app);

    $lead->update([
        'should_expand' => true,
    ]);

    expect($lead->expanded)->toBe(1);
    expect($lead->application->people->count())->toBe(0);
    expect($lead->application->calculation)->toBeNull();
});
