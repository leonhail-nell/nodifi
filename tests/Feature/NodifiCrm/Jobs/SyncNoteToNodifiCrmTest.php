<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Note;
use App\NodifiCRM\Jobs\SyncNoteToNodifiCrm;
use App\User;
use Illuminate\Support\Facades\Log;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\CreateRecord;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class, MocksSnowflakes::class)
    ->group('SalesforceNodifiCrm');

it('does not sync if application group does not use NodifiCRM', function () {
    Saloon::fake([
        LoginApiUser::class => MockResponse::make([
            'access_token' => 'fake_token',
            'instance_url' => 'https://fake.salesforce.com',
        ]),
    ]);

    $application = Application::factory()
        ->for(Group::factory()->mycrm()->create())
        ->create();

    $note = Note::factory()
        ->forApplication($application)
        ->public()
        ->create([
            'created_by_id' => User::factory()->create()->id,
        ]);

    SyncNoteToNodifiCrm::dispatch($application, $note);

    Saloon::assertNotSent(CreateRecord::class);
});

it('throws if no nodifiCrmId is present', function () {
    withoutExceptionHandling();

    Saloon::fake([
        LoginApiUser::class => MockResponse::make([
            'access_token' => 'fake_token',
            'instance_url' => 'https://fake.salesforce.com',
        ]),
        ExecuteQuery::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $request = $request->getRequest();

            $query = $request->defaultQuery()['q'] ?? null;
            expect($query)->toBe("SELECT Id FROM Opportunity WHERE NodifiApplicationExternalID__c = '885043203943370752'");

            return MockResponse::make([
                'totalSize' => 0,
                'done' => true,
                'records' => [],
            ]);
        },
    ]);

    $application = Application::factory()
        ->for(Group::factory()->nodifiCrm()->create())
        ->create([
            'id' => '885043203943370752',
        ]);

    $note = Note::factory()
        ->forApplication($application)
        ->public()
        ->create([
            'created_by_id' => User::factory()->create()->id,
        ]);

    SyncNoteToNodifiCrm::dispatchSync($application, $note);
})->throws(RuntimeException::class, 'NodifiCRM ID is not set on the application or lead.');

it('syncs note with various subject/content', function (string $subject, string $content) {
    $capturedNoteData = null;

    Saloon::fake([
        LoginApiUser::class => MockResponse::make([
            'access_token' => 'fake_token',
            'instance_url' => 'https://fake.salesforce.com',
        ]),
        ExecuteQuery::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $request = $request->getRequest();

            $query = $request->defaultQuery()['q'] ?? null;
            expect($query)->toBe("SELECT Id FROM Opportunity WHERE NodifiApplicationExternalID__c = '885043203943370752'");

            return MockResponse::make([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'Id' => 'abc123DEf',
                    ],
                ],
            ]);
        },
        CreateRecord::class => function ($request) use (&$capturedNoteData) {
            $capturedNoteData = $request->body()->all();

            return MockResponse::make([
                'success' => true,
            ]);
        },
    ]);

    $application = Application::factory()
        ->for(Group::factory()->nodifiCrm()->create())
        ->create([
            'id' => '885043203943370752',
        ]);

    $note = Note::factory()
        ->forApplication($application)
        ->public()
        ->create([
            'subject' => $subject,
            'content' => $content,
            'created_by_id' => User::factory()->create()->id,
        ]);

    SyncNoteToNodifiCrm::dispatchSync($application, $note);

    expect($capturedNoteData)->toBe([
        'Subject__c' => $subject ?: 'Broker Note',
        'Note_Body__c' => $content ?: 'No text provided',
        'Related_Opportunity__c' => 'abc123DEf',
        'Is_Public__c' => true,
    ]);
})->with([
    ['Submission Notes', 'Some content'],
    ['', 'Some content'],
    ['Submission Notes', ''],
    ['', ''],
]);

it('does not sync if note is not public', function () {
    Saloon::fake([
        LoginApiUser::class => MockResponse::make([
            'access_token' => 'fake_token',
            'instance_url' => 'https://fake.salesforce.com',
        ]),
    ]);

    $application = Application::factory()
        ->for(Group::factory()->nodifiCrm()->create())
        ->create(['source_external_reference' => 'abc123DEf']);

    $note = Note::factory()
        ->forApplication($application)
        ->create([
            'created_by_id' => User::factory()->create()->id,
        ]);

    Log::shouldReceive('info')->once();

    SyncNoteToNodifiCrm::dispatchSync($application, $note);

    Saloon::assertNotSent(CreateRecord::class);
});
