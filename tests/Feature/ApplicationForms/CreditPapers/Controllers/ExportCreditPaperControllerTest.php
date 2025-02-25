<?php

declare(strict_types=1);

use App\ApplicationForms\CreditPapers\Controllers\ExportCreditPaperController;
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

describe(ExportCreditPaperController::class, function () {
    it('authorizes the endpoint', function () {
        $this->paper->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        getJson(route('api.v2.applications.forms.credit-papers.export', [
            'application' => $this->paper->application->guid,
            'creditPaper' => $this->paper->id,
        ]))->assertForbidden();
    });

    it('returns credit paper', function () {
        getJson(route('api.v2.applications.forms.credit-papers.export', [
            'application' => $this->paper->application->guid,
            'creditPaper' => $this->paper->id,
        ]))
            ->assertOk()
            ->assertDownload();
    });
});
