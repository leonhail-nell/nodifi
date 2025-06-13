<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Note;
use App\NodifiCRM\Jobs\SyncNoteToNodifiCrm;
use App\User;
use Illuminate\Support\Facades\Log;
use Mockery\MockInterface;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class, MocksSnowflakes::class)
    ->group('SalesforceNodifiCrm');

it('does not sync if application group does not use NodifiCRM', function () {
    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldNotHaveBeenCalled();
    });

    $application = Application::factory()
        ->for(Group::factory()->mycrm()->create())
        ->create();

    $note = Note::factory()
        ->for($application)
        ->public()
        ->create([
            'created_by_id' => User::factory()->create()->id,
        ]);

    SyncNoteToNodifiCrm::dispatch($application, $note);

    Log::shouldReceive('info')->never();
});

it('throws if no nodifiCrmId is present', function () {
    withoutExceptionHandling();

    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldReceive('query')->with("SELECT Id FROM Opportunity WHERE NodifiApplicationExternalID__c = '885043203943370752'")->andReturn([
            'totalSize' => 0,
            'done' => true,
            'records' => [],
        ])->once();
    });

    $application = Application::factory()
        ->for(Group::factory()->nodifiCrm()->create())
        ->create([
            'id' => '885043203943370752',
        ]);

    $note = Note::factory()
        ->for($application)
        ->public()
        ->create([
            'created_by_id' => User::factory()->create()->id,
        ]);

    SyncNoteToNodifiCrm::dispatchSync($application, $note);
})->throws(RuntimeException::class, 'NodifiCRM ID is not set on the application or lead.');

it('syncs note with various subject/content', function (string $subject, string $content) {
    $this->mockForrest(function (MockInterface $mock) use ($subject, $content) {
        $mock->shouldReceive('identity')->andReturn([
            'user_id' => 'zxc123',
        ]);

        $mock->shouldReceive('query')->with("SELECT Id FROM Opportunity WHERE NodifiApplicationExternalID__c = '885043203943370752'")->andReturn([
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'Id' => 'abc123DEf',
                ],
            ],
        ])->once();

        $mock->shouldReceive('sobjects')->with('ContentNote', [
            'method' => 'POST',
            'body' => [
                'Title' => $subject ?: 'Broker Note',
                'Content' => base64_encode($content ?: ''),
            ],
        ])->once()->andReturn([
            'id' => 'abc123DE4',
            'success' => true,
        ]);

        $mock->shouldReceive('sobjects')->with('ContentDocumentLink', [
            'method' => 'POST',
            'body' => [
                'ShareType' => 'V',
                'LinkedEntityId' => 'abc123DEf',
                'ContentDocumentId' => 'abc123DE4',
            ],
        ])->once()->andReturn([
            'success' => true,
        ]);

        $mock->shouldReceive('sobjects')->with('File_Note__c', [
            'method' => 'POST',
            'body' => [
                'Subject__c' => $subject ?: 'Broker Note',
                'Note_Body__c' => $content ?: 'No text provided',
                'Created_By__c' => 'zxc123',
                'Related_Opportunity__c' => 'abc123DEf',
                'Is_Public__c' => true,
            ],
        ])->once()->andReturn([
            'success' => true,
        ]);
    });

    $application = Application::factory()
        ->for(Group::factory()->nodifiCrm()->create())
        ->create([
            'id' => '885043203943370752',
        ]);

    $note = Note::factory()
        ->for($application)
        ->public()
        ->create([
            'subject' => $subject,
            'content' => $content,
            'created_by_id' => User::factory()->create()->id,
        ]);

    SyncNoteToNodifiCrm::dispatchSync($application, $note);
})->with([
    ['Submission Notes', 'Some content'],
    ['', 'Some content'],
    ['Submission Notes', ''],
    ['', ''],
]);

it('does not sync if note is not public', function () {
    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldNotHaveBeenCalled();
    });

    $application = Application::factory()
        ->for(Group::factory()->nodifiCrm()->create())
        ->create(['source_external_reference' => 'abc123DEf']);

    $note = Note::factory()
        ->for($application)
        ->create([
            'created_by_id' => User::factory()->create()->id,
        ]);

    Log::shouldReceive('info')->once();

    SyncNoteToNodifiCrm::dispatchSync($application, $note);
});
