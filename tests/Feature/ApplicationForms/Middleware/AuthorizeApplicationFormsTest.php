<?php

declare(strict_types=1);

use App\ApplicationForms\Middleware\AuthorizeApplicationForms;
use App\Calculators\Enums\CalculatorType;
use App\DocumentCollection\Enums\DocumentType;
use App\DocumentCollection\Notifications\DocumentsReceived;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\DocumentCollectionFile;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\Person;
use App\Models\Application\ReferralHub;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;
use function Pest\Laravel\json;
use function Pest\Laravel\postJson;
use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

describe(AuthorizeApplicationForms::class, function () {
    it('fails if used incorrectly', function () {
        withoutExceptionHandling();

        Route::get('/test', fn () => 'hello, world!')->middleware([
            AuthorizeApplicationForms::class,
        ]);

        getJson(
            uri: '/test',
            headers: $this->authenticateAs($this->resolveActor('user'))
        );
    })->throws(RuntimeException::class);

    it('authorises an endpoint', function (string $method, string $ownedBy, string $actor, int $status) {
        $application = Application::factory()->create([
            'owner_user_id' => $this->resolveActor($ownedBy)->id,
        ]);

        Route::{$method}('/test/{application:guid}', fn (Application $application) => 'hello, world!')->middleware([
            'api',
            'auth:mycrm,api',
            AuthorizeApplicationForms::class,
        ]);

        json(
            method: $method,
            uri: '/test/'.$application->guid,
            headers: $this->authenticateAs($this->resolveActor($actor))
        )
            ->assertStatus($status);
    })->with([
        'GET owned' => [
            'method' => Request::METHOD_GET,
            'ownedBy' => 'user',
            'actor' => 'user',
            'status' => 200,
        ],
        'GET not owned' => [
            'method' => Request::METHOD_GET,
            'ownedBy' => 'group_app_manager',
            'actor' => 'user',
            'status' => 403,
        ],
        'POST owned' => [
            'method' => Request::METHOD_POST,
            'ownedBy' => 'user',
            'actor' => 'user',
            'status' => 200,
        ],
        'POST not owned' => [
            'method' => Request::METHOD_POST,
            'ownedBy' => 'group_app_manager',
            'actor' => 'user',
            'status' => 403,
        ],
        'PATCH owned' => [
            'method' => Request::METHOD_PATCH,
            'ownedBy' => 'user',
            'actor' => 'user',
            'status' => 200,
        ],
        'PATCH not owned' => [
            'method' => Request::METHOD_PATCH,
            'ownedBy' => 'admin',
            'actor' => 'user',
            'status' => 403,
        ],
        'DELETE owned' => [
            'method' => Request::METHOD_DELETE,
            'ownedBy' => 'user',
            'actor' => 'user',
            'status' => 200,
        ],
        'DELETE not owned' => [
            'method' => Request::METHOD_DELETE,
            'ownedBy' => 'group_app_manager',
            'actor' => 'user',
            'status' => 403,
        ],
    ]);

    it('authorises an endpoint for the referrer of a locked application when they are also the credit officer', function (string $method, string $ownedBy, string $referredBy, int $status) {
        $application = Application::factory()->commercialEntity()->create([
            'owner_user_id' => $this->resolveActor($ownedBy)->id,
            'referred_by_id' => $this->resolveActor($referredBy)->id,
            'credit_officer_user_id' => $this->resolveActor($referredBy)->id,
            'locked' => 1,
        ]);

        Route::{$method}('/test/{application:guid}', fn (Application $application) => 'hello, world!')->middleware([
            'api',
            'auth:mycrm,api',
            AuthorizeApplicationForms::class,
        ]);

        json(
            method: $method,
            uri: '/test/'.$application->guid,
            headers: $this->authenticateAs($this->resolveActor($referredBy))
        )
            ->assertStatus($status);
    })->with([
        'GET owned by referrer' => [
            'method' => Request::METHOD_GET,
            'ownedBy' => 'group_app_manager',
            'referredBy' => 'user',
            'status' => 200,
        ],
        'GET owned by hub' => [
            'method' => Request::METHOD_GET,
            'ownedBy' => 'group_app_manager',
            'referredBy' => 'user',
            'status' => 200,
        ],
        'POST owned' => [
            'method' => Request::METHOD_POST,
            'ownedBy' => 'user',
            'referredBy' => 'user',
            'status' => 200,
        ],
        'POST not owned' => [
            'method' => Request::METHOD_POST,
            'ownedBy' => 'group_app_manager',
            'referredBy' => 'user',
            'status' => 403,
        ],
        'PATCH owned' => [
            'method' => Request::METHOD_PATCH,
            'ownedBy' => 'user',
            'referredBy' => 'user',
            'status' => 200,
        ],
        'PATCH not owned' => [
            'method' => Request::METHOD_PATCH,
            'ownedBy' => 'admin',
            'referredBy' => 'user',
            'status' => 403,
        ],
        'DELETE owned' => [
            'method' => Request::METHOD_DELETE,
            'ownedBy' => 'user',
            'referredBy' => 'user',
            'status' => 200,
        ],
        'DELETE not owned' => [
            'method' => Request::METHOD_DELETE,
            'ownedBy' => 'group_app_manager',
            'referredBy' => 'user',
            'status' => 403,
        ],
    ]);

    it('authorises an endpoint for the referrer of a closed co-pilot application not whitelisted', function (string $method, string $ownedBy, string $referredBy, int $status) {
        $application = Application::factory()->coPilotApplication()->create([
            'owner_user_id' => $this->resolveActor($ownedBy)->id,
            'referred_by_id' => $this->resolveActor($referredBy)->id,
            'locked' => 1,
        ]);

        Route::{$method}('/test/{application:guid}', fn (Application $application) => 'hello, world!')->middleware([
            'api',
            'auth:mycrm,api',
            AuthorizeApplicationForms::class,
        ]);

        json(
            method: $method,
            uri: '/test/'.$application->guid,
            headers: $this->authenticateAs($this->resolveActor($referredBy))
        )
            ->assertStatus($status);
    })->with([
        'GET owned by referrer' => [
            'method' => Request::METHOD_GET,
            'ownedBy' => 'group_app_manager',
            'referredBy' => 'user',
            'status' => 200,
        ],
        'GET owned by hub' => [
            'method' => Request::METHOD_GET,
            'ownedBy' => 'group_app_manager',
            'referredBy' => 'user',
            'status' => 200,
        ],
        'POST owned' => [
            'method' => Request::METHOD_POST,
            'ownedBy' => 'user',
            'referredBy' => 'user',
            'status' => 403,
        ],
        'POST not owned' => [
            'method' => Request::METHOD_POST,
            'ownedBy' => 'group_app_manager',
            'referredBy' => 'user',
            'status' => 403,
        ],
        'PATCH owned' => [
            'method' => Request::METHOD_PATCH,
            'ownedBy' => 'user',
            'referredBy' => 'user',
            'status' => 403,
        ],
        'PATCH not owned' => [
            'method' => Request::METHOD_PATCH,
            'ownedBy' => 'admin',
            'referredBy' => 'user',
            'status' => 403,
        ],
        'DELETE owned' => [
            'method' => Request::METHOD_DELETE,
            'ownedBy' => 'user',
            'referredBy' => 'user',
            'status' => 403,
        ],
        'DELETE not owned' => [
            'method' => Request::METHOD_DELETE,
            'ownedBy' => 'group_app_manager',
            'referredBy' => 'user',
            'status' => 403,
        ],
    ]);

    it('authorises an endpoint for the referrer of a closed co-pilot application when whitelisted', function (string $method, string $route, array $payload, string $referredBy, int $status) {
        $application = Application::factory()->coPilotApplication()->create([
            'owner_user_id' => $this->resolveActor($referredBy)->id,
            'referred_by_id' => $this->resolveActor($referredBy)->id,
            'locked' => 1,
            'guid' => 'test-guid',
        ]);

        $quote = ApplicationQuote::factory()
            ->for($application)
            ->loanCalculator()
            ->create([
                'id' => 1,
            ]);

        $quote->loanCalculator->forceFill([
            'id' => 1,
        ])->save();

        json(
            method: $method,
            uri: $route,
            data: $payload,
            headers: $this->authenticateAs($this->resolveActor($referredBy))
        )
            ->assertStatus($status);
    })->with([
        'GET application' => [
            'method' => Request::METHOD_GET,
            'route' => '/api/v2/applications/test-guid',
            'payload' => [],
            'referredBy' => 'user',
            'status' => 200,
        ],
        'POST create quote' => [
            'method' => Request::METHOD_POST,
            'route' => '/api/v2/applications/test-guid/enablement/quotes',
            'payload' => [],
            'referredBy' => 'user',
            'status' => 201,
        ],
        'Delete quote' => [
            'method' => Request::METHOD_DELETE,
            'route' => '/api/v2/applications/test-guid/enablement/quotes/1',
            'payload' => [],
            'referredBy' => 'user',
            'status' => 204,
        ],
        'Put create or update structured payments' => [
            'method' => Request::METHOD_PUT,
            'route' => '/api/v2/calculators/test-guid/structured-payments/1',
            'payload' => [
                'type' => CalculatorType::AmortisationCalculator->value,
                'input' => null,
            ],
            'referredBy' => 'user',
            'status' => 200,
        ],
    ]);

    it('allow the referrer of a closed co-pilot application to print when a business application', function () {
        $referrer = $this->resolveActor('user');

        Application::factory()->coPilotApplication()->create([
            'owner_user_id' => $referrer->id,
            'referred_to_id' => ReferralHub::factory()->supportsCoPilots()->create()->id,
            'referred_by_id' => $referrer->id,
            'locked' => 1,
            'guid' => 'test-guid',
        ]);

        postJson(
            uri: '/api/v2/applications/test-guid/enablement/print-business-application',
            headers: $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertCreated();
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('allow the referrer of a closed co-pilot application to print when an individual application', function () {
        $referrer = $this->resolveActor('user');

        Application::factory()->commercialSoleTrader()->create([
            'owner_user_id' => $referrer->id,
            'referred_to_id' => ReferralHub::factory()->supportsCoPilots()->create()->id,
            'referred_by_id' => $referrer->id,
            'locked' => 1,
            'guid' => 'test-guid',
        ]);

        postJson(
            uri: '/api/v2/applications/test-guid/enablement/print-individual-application',
            headers: $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertCreated();
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('authorises an endpoint for the customer of a fact find locked application', function (string $method, int $status) {
        $broker = $this->resolveActor('user');

        $customer = User::factory()
            ->customer()
            ->active()
            ->hasAttached($broker->defaultGroup)
            ->create([
                'default_group_id' => $broker->default_group_id,
            ]);

        $application = Application::factory()->coPilotApplication()->create([
            'owner_user_id' => $broker->id,
            'fact_find_locked' => 1,
        ]);

        $application->users()->attach($customer, ['fact_find_enabled' => true]);

        Route::{$method}('/test/{application:guid}', fn (Application $application) => 'hello, world!')->middleware([
            'api',
            'auth:mycrm,api',
            AuthorizeApplicationForms::class,
        ]);

        json(
            method: $method,
            uri: '/test/'.$application->guid,
            headers: $this->authenticateAs($customer)
        )
            ->assertStatus($status);
    })->with([
        'GET owned by referrer' => [
            'method' => Request::METHOD_GET,
            'status' => 200,
        ],
        'GET owned by hub' => [
            'method' => Request::METHOD_GET,
            'status' => 200,
        ],
        'POST owned' => [
            'method' => Request::METHOD_POST,
            'status' => 403,
        ],
        'POST not owned' => [
            'method' => Request::METHOD_POST,
            'status' => 403,
        ],
        'PATCH owned' => [
            'method' => Request::METHOD_PATCH,
            'status' => 403,
        ],
        'PATCH not owned' => [
            'method' => Request::METHOD_PATCH,
            'status' => 403,
        ],
        'DELETE owned' => [
            'method' => Request::METHOD_DELETE,
            'status' => 403,
        ],
        'DELETE not owned' => [
            'method' => Request::METHOD_DELETE,
            'status' => 403,
        ],
    ]);

    it('authorises an endpoints for the customer if they do not have fact find enabled for their application user', function (string $method, int $status) {
        $broker = $this->resolveActor('user');

        $customer = User::factory()
            ->customer()
            ->active()
            ->hasAttached($broker->defaultGroup)
            ->create([
                'default_group_id' => $broker->default_group_id,
            ]);

        $application = Application::factory()->coPilotApplication()->create([
            'owner_user_id' => $broker->id,
            'fact_find_locked' => 0,
        ]);

        $application->users()->attach($customer, ['fact_find_enabled' => false]);

        Route::{$method}('/test/{application:guid}', fn (Application $application) => 'hello, world!')->middleware([
            'api',
            'auth:mycrm,api',
            AuthorizeApplicationForms::class,
        ]);

        json(
            method: $method,
            uri: '/test/'.$application->guid,
            headers: $this->authenticateAs($customer)
        )
            ->assertStatus($status);
    })->with([
        'GET owned by referrer' => [
            'method' => Request::METHOD_GET,
            'status' => 200,
        ],
        'GET owned by hub' => [
            'method' => Request::METHOD_GET,
            'status' => 200,
        ],
        'POST owned' => [
            'method' => Request::METHOD_POST,
            'status' => 403,
        ],
        'POST not owned' => [
            'method' => Request::METHOD_POST,
            'status' => 403,
        ],
        'PATCH owned' => [
            'method' => Request::METHOD_PATCH,
            'status' => 403,
        ],
        'PATCH not owned' => [
            'method' => Request::METHOD_PATCH,
            'status' => 403,
        ],
        'DELETE owned' => [
            'method' => Request::METHOD_DELETE,
            'status' => 403,
        ],
        'DELETE not owned' => [
            'method' => Request::METHOD_DELETE,
            'status' => 403,
        ],
    ]);

    it('allows the finish of an active document collection request for an application user if the application is locked', function () {
        Notification::fake();

        $broker = $this->resolveActor('user');

        $customer = User::factory()
            ->customer()
            ->active()
            ->hasAttached($broker->defaultGroup)
            ->create([
                'default_group_id' => $broker->default_group_id,
            ]);

        $application = Application::factory()->consumerIndividual()->create([
            'guid' => 'test-guid',
            'owner_user_id' => $broker->id,
            'fact_find_locked' => 0,
        ]);
        $person = Person::factory()->for($application)->create();

        $application->users()->attach($customer, ['fact_find_enabled' => false, 'person_id' => $person->id]);

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($person)
            ->isEnabledInClientPortal()
            ->create([
                'id' => 1234,
            ]);

        postJson(
            uri: '/api/v2/applications/test-guid/customer/document-collection/1234/finish',
            headers: $this->authenticateAs($customer)
        )->assertNoContent();

        Notification::assertSentTo($application->owner, function (DocumentsReceived $notification) use ($documentCollectionRequest) {
            return $notification instanceof DocumentsReceived && $notification->request->id === $documentCollectionRequest->id;
        });
    });

    it('allows the upload of an active document collection request for an application user if the customer application is locked', function () {
        Notification::fake();
        Storage::fake();
        Queue::fake();

        $broker = $this->resolveActor('user');

        $customer = User::factory()
            ->customer()
            ->active()
            ->hasAttached($broker->defaultGroup)
            ->create([
                'default_group_id' => $broker->default_group_id,
            ]);

        $application = Application::factory()->consumerIndividual()->create([
            'guid' => 'test-guid',
            'owner_user_id' => $broker->id,
            'fact_find_locked' => 0,
        ]);
        $person = Person::factory()->for($application)->create();

        $application->users()->attach($customer, ['fact_find_enabled' => false, 'person_id' => $person->id]);

        DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($person)
            ->isEnabledInClientPortal()
            ->create([
                'id' => 4321,
            ]);

        postJson(
            uri: '/api/v2/applications/test-guid/customer/document-collection/4321/upload',
            data: [
                'file' => UploadedFile::fake()->create('test.pdf', 2048),
                'type' => DocumentType::Payslips,
                'personId' => $person->id,
                'isTermsAccepted' => true,
            ],
            headers: $this->authenticateAs($customer)
        )->assertNoContent();

        expect(DocumentCollectionFile::count())->toBeOne();
    });
});
