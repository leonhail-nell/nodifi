<?php

declare(strict_types=1);

use App\ApplicationForms\CreditPapers\Controllers\DuplicateCreditPaperController;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperData;
use App\Data\Transformers\DateTransformer;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;
use Database\Seeders\Tests\Applications\CommercialLendingSeeder;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    Date::setTestNow('2020-02-02');

    $this->seed(CommercialLendingSeeder::class);

    $this->application = Application::first();

    $this->application
        ->owner()
        ->associate($this->resolveActor('user'))
        ->save();
});

describe(DuplicateCreditPaperController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        postJson(
            uri: route('api.v2.applications.forms.credit-papers.duplicate', [
                'application' => $this->application->guid,
                'creditPaper' => $this->application->creditPapers->first()->id,
            ]),
            headers: $this->authenticateAsActor()
        )->assertForbidden();
    });

    it('duplicates a credit paper', function () {
        postJson(
            uri: route('api.v2.applications.forms.credit-papers.duplicate', [
                'application' => $this->application->guid,
                'creditPaper' => $this->application->creditPapers->first()->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertCreated()
            ->tap(function ($response) {
                expect($response->json())
                    ->name->toBe("{$this->application->creditPapers->first()->name} (Copy)")
                    ->createdAt->toBe(Date::now()->format(DateTransformer::FORMAT))
                    ->updatedAt->toBe(Date::now()->format(DateTransformer::FORMAT));

                expect($response)->toHaveDataStructure(CreditPaperData::class);
            });

        expect(CreditPaper::count())->toBe(2);
    });
});
