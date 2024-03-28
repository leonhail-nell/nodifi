<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Models\Application\EquifaxReport;
use App\Models\Application\Group;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Equifax');

it('does not authorise request for equifax report data if no group', function () {
    $actor = $this->resolveActor('user');
    $actor->defaultGroup()->dissociate()->save();

    $equifaxReport = EquifaxReport::factory()->create([
        'user_id' => $actor->id,
        'group_id' => 1,
        'description' => 'For equifax user',
    ]);

    getJson(
        uri: route('api.v2.equifax-reports.show', $equifaxReport),
        headers: $this->authenticateAs($actor),
    )->assertForbidden();
});

it('does not authorise request for equifax report data if group is not enabled', function () {
    $actor = $this->resolveActor('user');
    $actor->defaultGroup->settings->canUseEquifax = false;
    $actor->defaultGroup->save();

    $equifaxReport = EquifaxReport::factory()->create([
        'user_id' => $actor->id,
        'group_id' => $actor->default_group_id,
        'description' => 'For equifax user',
    ]);

    getJson(
        uri: route('api.v2.equifax-reports.show', $equifaxReport),
        headers: $this->authenticateAs($actor),
    )->assertForbidden();
});

it('does not authorise request for equifax report data for another group', function () {
    $actor = $this->resolveActor('user');
    $actor->defaultGroup->settings->canUseEquifax = true;
    $actor->defaultGroup->save();

    $equifaxReport = EquifaxReport::factory()->create([
        'user_id' => $actor->id,
        'group_id' => Group::factory()->canUseEquifax()->create()->id,
        'description' => 'For equifax user',
    ]);

    getJson(
        uri: route('api.v2.equifax-reports.show', $equifaxReport),
        headers: $this->authenticateAs($actor),
    )->assertForbidden();
});

it('returns specific equifax report data for enabled user', function () {
    $actor = $this->resolveActor('user');
    $actor->defaultGroup->settings->canUseEquifax = true;
    $actor->defaultGroup->save();

    $equifaxReport = EquifaxReport::factory()->create([
        'user_id' => $actor->id,
        'group_id' => $actor->defaultGroup->id,
        'description' => 'For equifax user',
        'status' => Status::Complete,
        'first_name' => 'John Equi',
        'last_name' => 'Fox',
    ]);

    getJson(
        uri: route('api.v2.equifax-reports.show', $equifaxReport),
        headers: $this->authenticateAs($actor)
    )
        ->assertOk()
        ->tap(function ($response) use ($equifaxReport) {
            expect($response)
                ->toHaveDataStructure(EquifaxReportData::class)
                ->and($response->json())
                ->description->toBe($equifaxReport->description)
                ->success->not->toBeNull()
                ->failure->toBeNull()
                ->fullName->toBe('John Equi Fox');
        });
});

it('returns not found if equifax report id does not exist', function () {
    $actor = $this->resolveActor('user');
    $actor->defaultGroup->settings->canUseEquifax = true;
    $actor->defaultGroup->save();

    getJson(
        uri: route('api.v2.equifax-reports.show', 'random-id-01'),
        headers: $this->authenticateAs($actor)
    )->assertNotFound();
});

it('returns equifax report data for apply', function () {
    $actor = $this->resolveActor('user');
    $actor->defaultGroup->settings->canUseEquifax = true;
    $actor->defaultGroup->save();

    $equifaxReport = EquifaxReport::factory()->create([
        'user_id' => $actor->id,
        'group_id' => $actor->defaultGroup->id,
        'report_type' => ReportType::CommercialApply,
        'pdf_path' => 'equifax/apply/240326-DB35B-77291.pdf',
        'equifax_id' => '240326-DB35B-77291',
    ]);

    getJson(
        uri: route('api.v2.equifax-reports.show', $equifaxReport),
        headers: $this->authenticateAs($actor)
    )
        ->assertOk()
        ->tap(function ($response) {
            expect($response)
                ->toHaveDataStructure(EquifaxReportData::class)
                ->and($response->json())
                ->links->pdf->not->toBeNull()
                ->success->toBeNull()
                ->equifaxId->toBe('240326-DB35B-77291');
        });
});
