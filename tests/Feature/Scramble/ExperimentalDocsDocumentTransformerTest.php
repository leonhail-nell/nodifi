<?php

declare(strict_types=1);

use App\Models\Application\DocumentationAccessKey;
use App\Models\Application\DocumentationAccessLog;
use App\Models\Application\Group;
use App\Scramble\ExperimentalDocsDocumentTransformer;
use Dedoc\Scramble\Support\Generator\InfoObject;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\Operation;
use Dedoc\Scramble\Support\Generator\Path;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('HiddenDocs');

describe(ExperimentalDocsDocumentTransformer::class, function () {
    beforeEach(function () {
        // Reset logged keys between tests
        ExperimentalDocsDocumentTransformer::resetLoggedKeys();

        // Create a mock OpenAPI document with both public and hidden operations
        $this->document = new OpenApi('3.1.0');
        $this->document->info = new InfoObject('Test API', '1.0.0');

        $publicOperation = new Operation('get');
        $publicOperation->operationId = 'public.index';

        $hiddenOperation = new Operation('get');
        $hiddenOperation->operationId = 'hidden.beta.index';
        $hiddenOperation->setExtensionProperty('hidden-from-public-docs', true);
        $hiddenOperation->setExtensionProperty('hidden-group', 'Beta');

        $hiddenExperimentalOperation = new Operation('get');
        $hiddenExperimentalOperation->operationId = 'hidden.experimental.index';
        $hiddenExperimentalOperation->setExtensionProperty('hidden-from-public-docs', true);
        $hiddenExperimentalOperation->setExtensionProperty('hidden-group', 'Experimental');

        $publicPath = new Path('public');
        $publicPath->addOperation($publicOperation);

        $hiddenBetaPath = new Path('beta');
        $hiddenBetaPath->addOperation($hiddenOperation);

        $hiddenExperimentalPath = new Path('experimental');
        $hiddenExperimentalPath->addOperation($hiddenExperimentalOperation);

        $this->document->addPath($publicPath);
        $this->document->addPath($hiddenBetaPath);
        $this->document->addPath($hiddenExperimentalPath);
    });

    it('removes hidden operations when no secret is provided', function () {
        $transformer = app(ExperimentalDocsDocumentTransformer::class);

        request()->merge(['secret' => null]);

        $transformed = $transformer->transform($this->document);

        $paths = $transformed->toArray()['paths'] ?? [];

        expect($paths)
            ->toHaveKey('/public')
            ->not->toHaveKey('/beta')
            ->not->toHaveKey('/experimental');
    });

    it('shows hidden operations when valid secret is provided', function () {
        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => ['Beta', 'Experimental'],
            'active' => true,
        ]);

        $transformer = app(ExperimentalDocsDocumentTransformer::class);

        request()->merge(['secret' => $accessKey->key]);

        $transformed = $transformer->transform($this->document);

        $paths = $transformed->toArray()['paths'] ?? [];

        expect($paths)
            ->toHaveKey('/public')
            ->toHaveKey('/beta')
            ->toHaveKey('/experimental');
    });

    it('filters hidden operations by allowed_groups', function () {
        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => ['Beta'], // Only Beta, not Experimental
            'active' => true,
        ]);

        $transformer = app(ExperimentalDocsDocumentTransformer::class);

        request()->merge(['secret' => $accessKey->key]);

        $transformed = $transformer->transform($this->document);

        $paths = $transformed->toArray()['paths'] ?? [];

        expect($paths)
            ->toHaveKey('/public')
            ->toHaveKey('/beta')
            ->not->toHaveKey('/experimental');
    });

    it('denies access with invalid secret', function () {
        $transformer = app(ExperimentalDocsDocumentTransformer::class);

        request()->merge(['secret' => 'invalid-secret-key-xyz']);

        $transformed = $transformer->transform($this->document);

        $paths = $transformed->toArray()['paths'] ?? [];

        expect($paths)
            ->toHaveKey('/public')
            ->not->toHaveKey('/beta')
            ->not->toHaveKey('/experimental');
    });

    it('denies access with expired key', function () {
        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => ['Beta'],
            'active' => true,
            'expires_at' => now()->subDay(),
        ]);

        $transformer = app(ExperimentalDocsDocumentTransformer::class);

        request()->merge(['secret' => $accessKey->key]);

        $transformed = $transformer->transform($this->document);

        $paths = $transformed->toArray()['paths'] ?? [];

        expect($paths)
            ->toHaveKey('/public')
            ->not->toHaveKey('/beta')
            ->not->toHaveKey('/experimental');
    });

    it('denies access with inactive key', function () {
        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => ['Beta'],
            'active' => false,
        ]);

        $transformer = app(ExperimentalDocsDocumentTransformer::class);

        request()->merge(['secret' => $accessKey->key]);

        $transformed = $transformer->transform($this->document);

        $paths = $transformed->toArray()['paths'] ?? [];

        expect($paths)
            ->toHaveKey('/public')
            ->not->toHaveKey('/beta')
            ->not->toHaveKey('/experimental');
    });

    it('logs access when valid secret is used', function () {
        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => ['Beta'],
            'active' => true,
        ]);

        // Create a new request with the expected headers
        $request = Request::create('/test', 'GET', [
            'secret' => $accessKey->key,
        ], server: [
            'REMOTE_ADDR' => '192.168.1.1',
            'HTTP_USER_AGENT' => 'Mozilla/5.0',
        ]);

        app()->instance('request', $request);

        $transformer = app(ExperimentalDocsDocumentTransformer::class);

        $transformer->transform($this->document);

        $log = DocumentationAccessLog::where('documentation_access_key_id', $accessKey->id)->first();

        expect($log)
            ->not->toBeNull()
            ->and($log->group_id)->toBe($group->id)
            ->and($log->ip_address)->toBe('192.168.1.1')
            ->and($log->user_agent)->toBe('Mozilla/5.0');
    });

    it('only logs once per request', function () {
        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => ['Beta'],
            'active' => true,
        ]);

        request()->merge(['secret' => $accessKey->key]);

        $transformer = app(ExperimentalDocsDocumentTransformer::class);

        // Call transform multiple times in same request
        $transformer->transform($this->document);
        $transformer->transform($this->document);
        $transformer->transform($this->document);

        $logCount = DocumentationAccessLog::where('documentation_access_key_id', $accessKey->id)->count();

        expect($logCount)->toBe(1);
    });

    it('prevents duplicate logging within 5 seconds from same IP', function () {
        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => ['Beta'],
            'active' => true,
        ]);

        // First request from IP
        $request1 = Request::create('/test', 'GET', [
            'secret' => $accessKey->key,
        ], server: [
            'REMOTE_ADDR' => '192.168.1.1',
        ]);

        app()->instance('request', $request1);
        $accessKey->logAccess('Beta');

        // Second request from same IP within 5 seconds (simulating JSON spec fetch)
        $request2 = Request::create('/test.json', 'GET', [
            'secret' => $accessKey->key,
        ], server: [
            'REMOTE_ADDR' => '192.168.1.1',
        ]);

        app()->instance('request', $request2);
        $accessKey->logAccess('Beta');

        $logCount = DocumentationAccessLog::where('documentation_access_key_id', $accessKey->id)->count();

        // Should only have 1 log entry, not 2
        expect($logCount)->toBe(1);
    });

    it('allows logging after 5 seconds from same IP', function () {
        Date::setTestNow(now());

        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => ['Beta'],
            'active' => true,
        ]);

        $request = Request::create('/test', 'GET', [], server: [
            'REMOTE_ADDR' => '192.168.1.1',
        ]);

        app()->instance('request', $request);

        // First access
        $accessKey->logAccess('Beta');

        // Travel 6 seconds into the future
        $this->travel(6)->seconds();

        // Second access (should create new log)
        $accessKey->logAccess('Beta');

        $logCount = DocumentationAccessLog::where('documentation_access_key_id', $accessKey->id)->count();

        // Should have 2 log entries
        expect($logCount)->toBe(2);
    });

    it('allows logging from different IPs simultaneously', function () {
        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => ['Beta'],
            'active' => true,
        ]);

        // First request from IP 1
        $request1 = Request::create('/test', 'GET', [], server: [
            'REMOTE_ADDR' => '192.168.1.1',
        ]);

        app()->instance('request', $request1);
        $accessKey->logAccess('Beta');

        // Second request from IP 2 (should not be deduplicated)
        $request2 = Request::create('/test', 'GET', [], server: [
            'REMOTE_ADDR' => '192.168.1.2',
        ]);

        app()->instance('request', $request2);
        $accessKey->logAccess('Beta');

        $logCount = DocumentationAccessLog::where('documentation_access_key_id', $accessKey->id)->count();

        // Should have 2 log entries (different IPs)
        expect($logCount)->toBe(2);
    });
});
