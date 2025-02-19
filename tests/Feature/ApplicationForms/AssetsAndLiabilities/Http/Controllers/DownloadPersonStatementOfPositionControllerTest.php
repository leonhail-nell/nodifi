<?php

declare(strict_types=1);

use App\ApplicationForms\AssetsAndLiabilities\Http\Controllers\DownloadPersonStatementOfPositionController;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(DownloadPersonStatementOfPositionController::class, function () {
    describe('Statement of Position for Individual', function () {
        it('returns a download response when a individual on the application is provided', function () {
            $owner = $this->resolveActor('user');

            $application = Application::factory()
                ->commercialIndividual()
                ->create([
                    'owner_user_id' => $owner->id,
                ]);

            Passport::actingAs($owner);

            getJson(route('api.v2.applications.forms.assets-liabilities.person.download', [
                'application' => $application->guid,
                'person' => $application->primaryApplicant()->id,
            ]))
                ->assertOk()
                ->assertDownload();
        })->skip(
            conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
            message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
        );

        it('returns a download response when another individual on the application is provided', function () {
            $owner = $this->resolveActor('user');

            $application = Application::factory()
                ->consumerNonBorrowingSpouse()
                ->create([
                    'owner_user_id' => $owner->id,
                ]);

            Passport::actingAs($owner);

            getJson(route('api.v2.applications.forms.assets-liabilities.person.download', [
                'application' => $application->guid,
                'person' => $application->secondaryPerson()->id,
            ]))
                ->assertOk()
                ->assertDownload();
        })->skip(
            conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
            message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
        );

        it('rejects a request when not a person scoped on the application', function () {
            $owner = $this->resolveActor('user');

            $application = Application::factory()
                ->commercialIndividual()
                ->create([
                    'owner_user_id' => $owner->id,
                ]);

            Passport::actingAs($owner);

            getJson(route('api.v2.applications.forms.assets-liabilities.person.download', [
                'application' => $application->guid,
                'person' => Person::factory()->create()->id,
            ]))
                ->assertNotFound();
        });

        it('prevents access if user can not access application or person', function () {
            $owner = $this->resolveActor('group_app_manager');

            $application = Application::factory()
                ->commercialIndividual()
                ->create([
                    'owner_user_id' => $owner->id,
                ]);

            Passport::actingAs($this->resolveActor('user'));

            getJson(route('api.v2.applications.forms.assets-liabilities.person.download', [
                'application' => $application->guid,
                'person' => $application->primaryApplicant()->id,
            ]))
                ->assertForbidden();
        });

        it('authorises the endpoint', function () {
            $owner = $this->resolveActor('admin');

            $application = Application::factory()
                ->commercialIndividual()
                ->create([
                    'owner_user_id' => $owner->id,
                ]);

            getJson(route('api.v2.applications.forms.assets-liabilities.person.download', [
                'application' => $application->guid,
                'person' => $application->primaryApplicant()->id,
            ]))
                ->assertUnauthorized();
        });
    });

    describe('Statement of Position for Household', function () {
        it('returns a download response when a household income on the application should exist', function () {
            $owner = $this->resolveActor('user');

            $application = Application::factory()
                ->consumerNonBorrowingSpouse()
                ->create([
                    'owner_user_id' => $owner->id,
                ]);

            Passport::actingAs($owner);

            getJson(route('api.v2.applications.forms.assets-liabilities.household.download', [
                'application' => $application->guid,
            ]))
                ->assertOk()
                ->assertDownload();
        })->skip(
            conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
            message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
        );

        it('throws a validation error if no primary applicant on the application', function () {
            $owner = $this->resolveActor('user');

            $application = Application::factory()
                ->commercialEntity()
                ->create([
                    'owner_user_id' => $owner->id,
                ]);

            Passport::actingAs($owner);

            getJson(route('api.v2.applications.forms.assets-liabilities.household.download', [
                'application' => $application->guid,
            ]))
                ->assertUnprocessable()
                ->assertJsonValidationErrors('person');
        });

        it('throws a validation error if no secondary person in the household', function () {
            $owner = $this->resolveActor('user');

            $application = Application::factory()
                ->consumerIndividual()
                ->create([
                    'owner_user_id' => $owner->id,
                ]);

            Passport::actingAs($owner);

            getJson(route('api.v2.applications.forms.assets-liabilities.household.download', [
                'application' => $application->guid,
            ]))
                ->assertUnprocessable()
                ->assertJsonValidationErrors('person');
        })->skip(
            conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
            message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
        );

        it('prevents access if user can not access application', function () {
            $owner = $this->resolveActor('group_app_manager');

            $application = Application::factory()
                ->commercialIndividual()
                ->create([
                    'owner_user_id' => $owner->id,
                ]);

            Passport::actingAs($this->resolveActor('user'));

            getJson(route('api.v2.applications.forms.assets-liabilities.household.download', [
                'application' => $application->guid,
            ]))
                ->assertForbidden();
        });

        it('authorises the endpoint', function () {
            $owner = $this->resolveActor('admin');

            $application = Application::factory()
                ->commercialIndividual()
                ->create([
                    'owner_user_id' => $owner->id,
                ]);

            getJson(route('api.v2.applications.forms.assets-liabilities.household.download', [
                'application' => $application->guid,
            ]))
                ->assertUnauthorized();
        });
    });
})->only();
