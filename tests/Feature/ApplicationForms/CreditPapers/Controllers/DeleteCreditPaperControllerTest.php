<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\CreditPapers\Controllers\DeleteCreditPaperController;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()->create([
        'owner_user_id' => $this->resolveActor('user'),
    ]);

    $this->application->creditPapers()->save(
        $this->creditPaper = CreditPaper::factory()->withReportData()->make()
    );
});

describe(DeleteCreditPaperController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        deleteJson(
            uri: route('api.v2.applications.forms.credit-papers.destroy', [
                'application' => $this->application->guid,
                'creditPaper' => $this->creditPaper->id,
            ]),
            headers: $this->authenticateAsActor()
        )->assertForbidden();
    });

    it('soft deletes the record', function () {
        deleteJson(
            uri: route('api.v2.applications.forms.credit-papers.destroy', [
                'application' => $this->application->guid,
                'creditPaper' => $this->creditPaper->id,
            ]),
            headers: $this->authenticateAsActor()
        )->assertNoContent();

        expect(CreditPaper::count())->toBe(0);
        expect(CreditPaper::onlyTrashed()->count())->toBeOne();
    });
});
