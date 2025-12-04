<?php

declare(strict_types=1);

use App\Console\Commands\Insights\InsightsSync;
use App\Insights\ContentGenerators\ContentGenerator;
use App\Models\Application\InsightsKnowledgeBaseChange;
use App\Models\Application\InsightsKnowledgeBaseDocument;
use Aws\BedrockAgent\BedrockAgentClient;
use Aws\MockHandler;
use Aws\Result;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Tests\Fakes\Insights\ContentGenerators\MockContentGenerator;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->app
        ->when(InsightsSync::class)
        ->needs(ContentGenerator::class)
        ->give(function (Application $app) {
            return [
                $app->make(MockContentGenerator::class),
            ];
        });
});

it('will create documents', function () {
    Storage::fake('insights_knowledge_bases');

    InsightsKnowledgeBaseChange::create([
        'hash_id' => 'test-hash-id-1',
        'lender' => 'Firstmac',
        'summary' => 'The first policy',
    ]);

    InsightsKnowledgeBaseChange::create([
        'hash_id' => 'test-hash-id-2',
        'lender' => 'Firstmac',
        'summary' => 'The second policy',
    ]);

    InsightsKnowledgeBaseChange::create([
        'hash_id' => 'test-hash-id-3',
        'lender' => 'Pepper',
        'summary' => 'The third policy',
    ]);

    $this
        ->artisan('insights:sync test-kb-id mock')
        ->assertExitCode(0);

    Storage::disk('insights_knowledge_bases')->assertExists([
        'test-kb-id/test-hash-id-1.txt',
        'test-kb-id/test-hash-id-1.txt.metadata.json',
        'test-kb-id/test-hash-id-2.txt',
        'test-kb-id/test-hash-id-2.txt.metadata.json',
        'test-kb-id/test-hash-id-3.txt',
        'test-kb-id/test-hash-id-3.txt.metadata.json',
    ]);

    expect(InsightsKnowledgeBaseDocument::count())->toBe(3);
});

it('will remove documents', function () {
    Storage::fake('insights_knowledge_bases');

    InsightsKnowledgeBaseChange::create([
        'hash_id' => 'test-hash-id-2',
        'lender' => 'Firstmac',
        'summary' => 'The first policy',
    ]);

    InsightsKnowledgeBaseDocument::create([
        'hash_id' => 'test-hash-id-1',
        'knowledge_base_id' => 'test-kb-id',
        'lender' => 'Firstmac',
        'content' => 'The first policy',
    ]);

    // This file should be deleted.
    InsightsKnowledgeBaseDocument::create([
        'hash_id' => 'test-hash-id-2',
        'knowledge_base_id' => 'test-kb-id',
        'lender' => 'Firstmac',
        'content' => 'The first policy',
    ]);

    // Create existing files to be modified.
    Storage::disk('insights_knowledge_bases')->put('test-kb-id/test-hash-id-1.txt', '');
    Storage::disk('insights_knowledge_bases')->put('test-kb-id/test-hash-id-1.txt.metadata.json', '');
    Storage::disk('insights_knowledge_bases')->put('test-kb-id/test-hash-id-2.txt', '');
    Storage::disk('insights_knowledge_bases')->put('test-kb-id/test-hash-id-2.txt.metadata.json', '');

    expect(InsightsKnowledgeBaseDocument::count())->toBe(2);

    $this
        ->artisan('insights:sync test-kb-id mock')
        ->assertExitCode(0);

    Storage::disk('insights_knowledge_bases')->assertExists([
        'test-kb-id/test-hash-id-2.txt',
        'test-kb-id/test-hash-id-2.txt.metadata.json',
    ]);

    Storage::disk('insights_knowledge_bases')->assertMissing([
        'test-kb-id/test-hash-id-1.txt',
        'test-kb-id/test-hash-id-1.txt.metadata.json',
    ]);

    expect(InsightsKnowledgeBaseDocument::count())->toBe(1);
});

it('will trigger an ingestion job', function () {
    Storage::fake('insights_knowledge_bases');

    $timestamp = Date::now()->timestamp;

    $mockHandler = new MockHandler([
        new Result([
            'ingestionJob' => [
                'dataSourceId' => 'test-data-source-id',
                'knowledgeBaseId' => 'test-kb-id',
                'description' => 'test-description',
                'ingestionJobId' => 'test-job-id',
                'status' => 'STARTING',
                'startedAt' => $timestamp,
                'updatedAt' => $timestamp,
            ],
        ]),
    ]);

    $bedrockAgentClient = new BedrockAgentClient([
        'version' => 'latest',
        'region' => 'us-east-1',
        'handler' => $mockHandler,
        'credentials' => [
            'key' => 'fake-key',
            'secret' => 'fake-secret',
        ],
    ]);

    app()->instance(BedrockAgentClient::class, $bedrockAgentClient);

    $this
        ->artisan('insights:sync test-kb-id mock test-data-source-id --start-ingestion-job')
        ->assertExitCode(0)
        ->expectsOutputToContain('Starting AWS Bedrock ingestion job for knowledge base test-kb-id and data source test-data-source-id')
        ->expectsOutputToContain('Successfully started ingestion job. Job ID: test-job-id, Status: STARTING');
});

it('will filter out commercial facets', function () {
    Storage::fake('insights_knowledge_bases');

    InsightsKnowledgeBaseChange::create([
        'hash_id' => 'test-hash-id-1',
        'lender' => 'Firstmac',
        'summary' => 'The first policy',
    ]);

    InsightsKnowledgeBaseChange::create([
        'hash_id' => 'test-hash-id-2',
        'lender' => 'CBA',
        'summary' => 'The first commercial policy',
        'classification' => 'Property Development',
    ]);

    InsightsKnowledgeBaseChange::create([
        'hash_id' => 'test-hash-id-3',
        'lender' => 'Firstmac',
        'summary' => 'The second policy',
    ]);

    $this
        ->artisan('insights:sync test-kb-id mock')
        ->assertExitCode(0);

    Storage::disk('insights_knowledge_bases')->assertExists([
        'test-kb-id/test-hash-id-1.txt',
        'test-kb-id/test-hash-id-1.txt.metadata.json',
        'test-kb-id/test-hash-id-3.txt',
        'test-kb-id/test-hash-id-3.txt.metadata.json',
    ]);

    expect(InsightsKnowledgeBaseDocument::count())->toBe(2);
});
