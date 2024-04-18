<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CreditPapers\Controllers\GetCreditPaperController;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperData;
use App\Models\Application\Application;
use Database\Seeders\Tests\Applications\CommercialLendingSeeder;
use Illuminate\Support\Facades\Date;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');
    Passport::actingAs($this->actor);

    Date::setTestNow('2020-02-02');

    $this->seed(CommercialLendingSeeder::class);

    $this->application = Application::first();

    $this->application
        ->owner()
        ->associate($this->resolveActor('user'))
        ->save();

    $this->paper = $this->application->creditPapers->first();
});

describe(GetCreditPaperController::class, function () {
    it('authorizes the endpoint', function () {
        $this->paper->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        getJson(route('api.v2.applications.forms.credit-papers.show', [
            'application' => $this->paper->application->guid,
            'creditPaper' => $this->paper->id,
        ]))->assertForbidden();
    });

    it('returns the correct data structure', function () {
        getJson(route('api.v2.applications.forms.credit-papers.show', [
            'application' => $this->paper->application->guid,
            'creditPaper' => $this->paper->id,
        ]))
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json())
                    ->name->toBe('Proposal for increasing overdraft facility.')
                    ->isDraft->toBeTrue()
                    ->generatedAt->toBeNull()
                    ->createdAt->toBe(Date::now()->format(DATE_ATOM))
                    ->updatedAt->toBe(Date::now()->format(DATE_ATOM));

                expect($response->json())->id->toBe($this->paper->id);

                expect($response)->toHaveDataStructure(CreditPaperData::class);
            });
    });
});
