<?php

declare(strict_types=1);

use App\Ai\Agents\FinancialDocumentToScorecardCategoriesMapper;
use App\Models\Application\Application;
use App\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\withoutDefer;

uses(TenantedTestCase::class);

beforeEach(function () {
    withoutDefer();
    Storage::fake();
});

it('requires a file', function () {
    $user = User::factory()->create();
    $application = Application::factory()->withLoan()->create(['owner_user_id' => $user->id]);

    actingAs($user)
        ->postJson(route('api.v2.applications.forms.discovery.import-financial-scorecard', [
            'application' => $application->guid,
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['file']);
});

it('rejects unsupported file types', function () {
    $user = User::factory()->create();
    $application = Application::factory()->withLoan()->create(['owner_user_id' => $user->id]);

    actingAs($user)
        ->postJson(route('api.v2.applications.forms.discovery.import-financial-scorecard', [
            'application' => $application->guid,
        ]), [
            'file' => UploadedFile::fake()->create('document.txt', 100, 'text/plain'),
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['file']);
});

it('rejects files exceeding 20MB', function () {
    $user = User::factory()->create();
    $application = Application::factory()->withLoan()->create(['owner_user_id' => $user->id]);

    actingAs($user)
        ->postJson(route('api.v2.applications.forms.discovery.import-financial-scorecard', [
            'application' => $application->guid,
        ]), [
            'file' => UploadedFile::fake()->create('document.pdf', 20481, 'application/pdf'),
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['file']);
});

it('returns extracted financial scorecard data for a PDF', function () {
    FinancialDocumentToScorecardCategoriesMapper::fake([
        test()->fixture('ai/financial-document-to-scorecard-categories-mapper-example-b'),
    ]);

    $user = User::factory()->create();
    $application = Application::factory()->withLoan()->create(['owner_user_id' => $user->id]);

    actingAs($user)
        ->postJson(route('api.v2.applications.forms.discovery.import-financial-scorecard', [
            'application' => $application->guid,
        ]), [
            'file' => UploadedFile::fake()->create('Financials.pdf', 100, 'application/pdf'),
        ])
        ->assertCreated()
        ->tap(fn ($response) => expect($response->json())
            ->years->not->toBeNull()
            ->years->{0}->year->not->toBeNull()
            ->years->{0}->categories->not->toBeNull()
            ->years->{0}->categories->{0}->title->not->toBeNull()
            ->years->{0}->categories->{0}->values->not->toBeNull()
            ->years->{0}->categories->{0}->values->{0}->id->not->toBeNull()
            ->years->{0}->categories->{0}->values->{0}->title->not->toBeNull()
            ->years->{0}->categories->{0}->values->{0}->value->not->toBeNull()
            ->years->{0}->categories->{0}->values->{0}->scorecardCategory->not->toBeNull()
        );
});

it('returns extracted financial scorecard data for an image', function () {
    FinancialDocumentToScorecardCategoriesMapper::fake([
        test()->fixture('ai/financial-document-to-scorecard-categories-mapper-example-b'),
    ]);

    $user = User::factory()->create();
    $application = Application::factory()->withLoan()->create(['owner_user_id' => $user->id]);

    actingAs($user)
        ->postJson(route('api.v2.applications.forms.discovery.import-financial-scorecard', [
            'application' => $application->guid,
        ]), [
            'file' => UploadedFile::fake()->image('Financials.png'),
        ])
        ->assertCreated()
        ->tap(fn ($response) => expect($response->json())
            ->years->not->toBeNull()
        );
});

it('returns a validation message when no data is extracted.', function () {
    FinancialDocumentToScorecardCategoriesMapper::fake([
        ['years' => []],
    ]);

    $user = User::factory()->create();
    $application = Application::factory()->withLoan()->create(['owner_user_id' => $user->id]);

    actingAs($user)
        ->postJson(route('api.v2.applications.forms.discovery.import-financial-scorecard', [
            'application' => $application->guid,
        ]), [
            'file' => UploadedFile::fake()->image('Financials.png'),
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['file']);
});
