<?php

declare(strict_types=1);

use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Jobs\SubmitBeneficialOwner;
use Illuminate\Support\Facades\Bus;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Beneficial-Owner');

beforeEach(function () {
    $this->user = $this->resolveActor('group_app_manager');
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => true,
        ],
    ]);
});

it('authenticates the endpoint', function () {
    postJson(route('api.v2.equifax-reports.beneficial-owner'))->assertUnauthorized();
});

it('authorises the endpoint', function () {
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => false,
        ],
    ]);

    postJson(route('api.v2.equifax-reports.beneficial-owner'), [
        'acn' => '000425865',
    ], $this->authenticateAs($this->user)
    )->assertForbidden();
});

it('dispatches the submit beneficial owner job', function () {
    Bus::fake(SubmitBeneficialOwner::class);

    $response = postJson(route('api.v2.equifax-reports.beneficial-owner'), [
        'acn' => '000425865',
    ], $this->authenticateAs($this->user)
    )->assertCreated();

    expect($body = $response->json())
        ->id->not->toBeNull()
        ->description->toBe('ACN: 000 425 865')
        ->reportType->toBe(ReportType::CompanyBeneficialOwnership->value)
        ->status->toBe(Status::Pending->value)
        ->success->toBeNull()
        ->failure->toBeNull()
        ->equifaxId->toBeNull();

    Bus::assertDispatched(function (SubmitBeneficialOwner $job) use ($body) {
        return $job->report->id === $body['id'];
    });
});

it('validates acn in the request', function () {
    Bus::fake(SubmitBeneficialOwner::class);

    $response = postJson(route('api.v2.equifax-reports.beneficial-owner'), [
        'acn' => '123456789',
    ],
        $this->authenticateAs($this->user)
    )->assertUnprocessable();

    Bus::assertNotDispatched(SubmitBeneficialOwner::class);
});

it('formats description correctly', function (
    string $acn,
    string $expected,
) {
    Bus::fake(SubmitBeneficialOwner::class);

    $response = postJson(route('api.v2.equifax-reports.beneficial-owner'), [
        'acn' => $acn,
    ], $this->authenticateAs($this->user)
    )->assertCreated();

    expect($body = $response->json())
        ->id->not->toBeNull()
        ->description->toBe("ACN: {$expected}");

    Bus::assertDispatched(function (SubmitBeneficialOwner $job) use ($body) {
        return $job->report->id === $body['id'];
    });
})->with([
    ['000425865', '000 425 865'],
    ['000425 865', '000 425 865'],
]);
