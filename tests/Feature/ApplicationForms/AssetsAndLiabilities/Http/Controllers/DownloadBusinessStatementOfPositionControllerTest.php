<?php

declare(strict_types=1);

use App\ApplicationForms\AssetsAndLiabilities\Http\Controllers\DownloadBusinessStatementOfPositionController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(DownloadBusinessStatementOfPositionController::class, function () {
    it('returns a download response when a business on the application is provided', function () {
        $owner = $this->resolveActor('user');

        $application = Application::factory()
            ->commercialEntity()
            ->create([
                'owner_user_id' => $owner->id,
            ]);

        Passport::actingAs($owner);

        $this->get(route('api.v2.applications.forms.assets-liabilities.business.download', [
            'application' => $application->guid,
            'business' => $application->primaryBusiness()->id,
        ]))
            ->assertOk()
            ->assertDownload();
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('rejects a request when not a business scoped on the application', function () {
        $owner = $this->resolveActor('user');

        $application = Application::factory()
            ->commercialEntity()
            ->create([
                'owner_user_id' => $owner->id,
            ]);

        Passport::actingAs($owner);

        $this->get(route('api.v2.applications.forms.assets-liabilities.business.download', [
            'application' => $application->guid,
            'business' => Business::factory()->create()->id,
        ]))
            ->assertNotFound();
    });

    it('prevents access if user can not access application or business', function () {
        $owner = $this->resolveActor('group_app_manager');

        $application = Application::factory()
            ->commercialEntity()
            ->create([
                'owner_user_id' => $owner->id,
            ]);

        Passport::actingAs($this->resolveActor('user'));

        $this->get(route('api.v2.applications.forms.assets-liabilities.business.download', [
            'application' => $application->guid,
            'business' => $application->primaryBusiness()->id,
        ]))
            ->assertForbidden();
    });
});
