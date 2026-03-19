<?php

declare(strict_types=1);

use App\Models\Application\DocumentationAccessKey;
use App\Models\Application\DocumentationAccessLog;
use App\Models\Application\Group;
use App\Scramble\ExperimentalDocsDocumentTransformer;
use Dedoc\Scramble\Support\Generator\Components;
use Dedoc\Scramble\Support\Generator\InfoObject;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\Operation;
use Dedoc\Scramble\Support\Generator\Path;
use Dedoc\Scramble\Support\Generator\Reference;
use Dedoc\Scramble\Support\Generator\RequestBodyObject;
use Dedoc\Scramble\Support\Generator\Response;
use Dedoc\Scramble\Support\Generator\Schema;
use Dedoc\Scramble\Support\Generator\Tag;
use Dedoc\Scramble\Support\Generator\Types\ObjectType;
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

    // -------------------------------------------------------------------------
    // Orphan cleanup: tags and schemas
    //
    // The fixture document used by these tests is richer than the basic one
    // above. It includes a realistic schema dependency graph:
    //
    //   Visible paths:
    //     /api/public  →  PublicRequest (request body)
    //                  →  SharedType   (response body)
    //
    //   Hidden paths (Beta group):
    //     /api/beta    →  BetaRequest (request body) → BetaChild (nested ref)
    //                                               → SharedType (also used above)
    //
    //   Hidden paths (Experimental group):
    //     /api/experimental → ExperimentalRequest (request body, standalone)
    //
    //   Orphaned circular reference (not reachable from any path):
    //     CircularA → CircularB → CircularA
    //
    //   Orphaned deep chain (not reachable from any path):
    //     DeepA → DeepB → DeepC
    //
    // Tags registered on the document: Public, Beta, Experimental
    // -------------------------------------------------------------------------
    describe('orphan cleanup', function () {
        /**
         * Build a fresh Components container and wire up the dependency graph
         * described in the block comment above. Returns the Components instance
         * so individual tests can attach it to their own OpenApi document.
         *
         * Schema wiring:
         *   - PublicRequest:      simple object (no schema refs)
         *   - SharedType:         simple object (no schema refs)
         *   - BetaRequest:        object with property refs to BetaChild + SharedType
         *   - BetaChild:          simple object (no schema refs)
         *   - ExperimentalRequest:simple object (no schema refs)
         *   - CircularA:          object with property ref to CircularB
         *   - CircularB:          object with property ref to CircularA
         *   - DeepA:              object with property ref to DeepB
         *   - DeepB:              object with property ref to DeepC
         *   - DeepC:              simple object (leaf)
         */
        function buildComponents(): Components
        {
            $components = new Components();

            // Simple leaf schemas
            $components->addSchema('PublicRequest', Schema::fromType(new ObjectType()));
            $components->addSchema('SharedType', Schema::fromType(new ObjectType()));
            $components->addSchema('BetaChild', Schema::fromType(new ObjectType()));
            $components->addSchema('ExperimentalRequest', Schema::fromType(new ObjectType()));
            $components->addSchema('DeepC', Schema::fromType(new ObjectType()));

            // BetaRequest references BetaChild and SharedType
            $betaRequestType = new ObjectType();
            $betaRequestType->addProperty('child', new Reference('schemas', 'BetaChild', $components));
            $betaRequestType->addProperty('shared', new Reference('schemas', 'SharedType', $components));
            $components->addSchema('BetaRequest', Schema::fromType($betaRequestType));

            // DeepB references DeepC
            $deepBType = new ObjectType();
            $deepBType->addProperty('next', new Reference('schemas', 'DeepC', $components));
            $components->addSchema('DeepB', Schema::fromType($deepBType));

            // DeepA references DeepB
            $deepAType = new ObjectType();
            $deepAType->addProperty('next', new Reference('schemas', 'DeepB', $components));
            $components->addSchema('DeepA', Schema::fromType($deepAType));

            // CircularA references CircularB (added first as a placeholder, then replaced)
            // CircularB references CircularA
            // We register both upfront so the References resolve correctly.
            $circularAType = new ObjectType();
            $circularBType = new ObjectType();

            $components->addSchema('CircularA', Schema::fromType($circularAType));
            $components->addSchema('CircularB', Schema::fromType($circularBType));

            $circularAType->addProperty('b', new Reference('schemas', 'CircularB', $components));
            $circularBType->addProperty('a', new Reference('schemas', 'CircularA', $components));

            return $components;
        }

        /**
         * Build the full document fixture with Tags and operations that have
         * request bodies referencing the schemas built by buildComponents().
         */
        function buildDocument(): OpenApi
        {
            $document = new OpenApi('3.1.0');
            $document->info = new InfoObject('Orphan Cleanup Test API', '1.0.0');
            $document->setComponents(buildComponents());

            // Register document-level tags
            $document->tags = [
                new Tag('Public'),
                new Tag('Beta'),
                new Tag('Experimental'),
            ];

            $components = $document->components;

            // Public path: references PublicRequest (request) and SharedType (response)
            $publicOp = new Operation('post');
            $publicOp->operationId = 'public.create';
            $publicOp->setTags(['Public']);
            $publicOp->addRequestBodyObject(
                RequestBodyObject::make()
                    ->required()
                    ->setContent('application/json', new Reference('schemas', 'PublicRequest', $components)),
            );
            $publicOp->addResponse(
                (new Response(200))
                    ->setContent('application/json', new Reference('schemas', 'SharedType', $components)),
            );

            $publicPath = new Path('api/public');
            $publicPath->addOperation($publicOp);
            $document->addPath($publicPath);

            // Beta path (hidden): references BetaRequest (which itself refs BetaChild + SharedType)
            $betaOp = new Operation('post');
            $betaOp->operationId = 'beta.create';
            $betaOp->setTags(['Beta']);
            $betaOp->setExtensionProperty('hidden-from-public-docs', true);
            $betaOp->setExtensionProperty('hidden-group', 'Beta');
            $betaOp->addRequestBodyObject(
                RequestBodyObject::make()
                    ->required()
                    ->setContent('application/json', new Reference('schemas', 'BetaRequest', $components)),
            );

            $betaPath = new Path('api/beta');
            $betaPath->addOperation($betaOp);
            $document->addPath($betaPath);

            // Experimental path (hidden): references ExperimentalRequest (standalone)
            $experimentalOp = new Operation('post');
            $experimentalOp->operationId = 'experimental.create';
            $experimentalOp->setTags(['Experimental']);
            $experimentalOp->setExtensionProperty('hidden-from-public-docs', true);
            $experimentalOp->setExtensionProperty('hidden-group', 'Experimental');
            $experimentalOp->addRequestBodyObject(
                RequestBodyObject::make()
                    ->required()
                    ->setContent('application/json', new Reference('schemas', 'ExperimentalRequest', $components)),
            );

            $experimentalPath = new Path('api/experimental');
            $experimentalPath->addOperation($experimentalOp);
            $document->addPath($experimentalPath);

            return $document;
        }

        beforeEach(function () {
            ExperimentalDocsDocumentTransformer::resetLoggedKeys();
            $this->richDocument = buildDocument();
        });

        it('removes tags that have no remaining operations after filtering', function () {
            request()->merge(['secret' => null]);

            $transformer = app(ExperimentalDocsDocumentTransformer::class);
            $transformed = $transformer->transform($this->richDocument);
            $spec = $transformed->toArray();

            $tagNames = collect($spec['tags'] ?? [])->pluck('name')->all();

            expect($tagNames)
                ->toContain('Public')
                ->not->toContain('Beta')
                ->not->toContain('Experimental');
        });

        it('keeps tags when their hidden operations are revealed by access key', function () {
            $group = Group::factory()->create();

            $accessKey = DocumentationAccessKey::create([
                'group_id' => $group->id,
                'name' => 'Beta Key',
                'allowed_groups' => ['Beta'],
                'active' => true,
            ]);

            request()->merge(['secret' => $accessKey->key]);

            $transformer = app(ExperimentalDocsDocumentTransformer::class);
            $transformed = $transformer->transform($this->richDocument);
            $spec = $transformed->toArray();

            $tagNames = collect($spec['tags'] ?? [])->pluck('name')->all();

            expect($tagNames)
                ->toContain('Public')
                ->toContain('Beta')
                ->not->toContain('Experimental');
        });

        it('removes schemas only referenced by hidden paths', function () {
            request()->merge(['secret' => null]);

            $transformer = app(ExperimentalDocsDocumentTransformer::class);
            $transformed = $transformer->transform($this->richDocument);
            $schemas = array_keys($transformed->toArray()['components']['schemas'] ?? []);

            expect($schemas)
                ->toContain('PublicRequest')
                ->not->toContain('ExperimentalRequest');
        });

        it('removes transitive schema dependencies of hidden paths when no longer needed', function () {
            request()->merge(['secret' => null]);

            $transformer = app(ExperimentalDocsDocumentTransformer::class);
            $transformed = $transformer->transform($this->richDocument);
            $schemas = array_keys($transformed->toArray()['components']['schemas'] ?? []);

            // BetaChild is only referenced by BetaRequest, which is only referenced
            // by the hidden Beta path. So BetaChild must also be removed.
            expect($schemas)->not->toContain('BetaChild');
        });

        it('retains schemas that are shared between visible and hidden paths', function () {
            request()->merge(['secret' => null]);

            $transformer = app(ExperimentalDocsDocumentTransformer::class);
            $transformed = $transformer->transform($this->richDocument);
            $schemas = array_keys($transformed->toArray()['components']['schemas'] ?? []);

            // SharedType is referenced by both the visible /api/public response
            // AND the hidden BetaRequest. It must be kept because the public path
            // still uses it.
            expect($schemas)->toContain('SharedType');
        });

        it('removes circular schema references between orphaned schemas without looping infinitely', function () {
            request()->merge(['secret' => null]);

            // The document has CircularA → CircularB → CircularA, neither of which
            // is reachable from any path. The BFS visited-set must prevent infinite
            // iteration and both schemas must be removed from the output.
            $transformer = app(ExperimentalDocsDocumentTransformer::class);

            $startTime = microtime(true);
            $transformed = $transformer->transform($this->richDocument);
            $elapsed = microtime(true) - $startTime;

            $schemas = array_keys($transformed->toArray()['components']['schemas'] ?? []);

            expect($schemas)
                ->not->toContain('CircularA')
                ->not->toContain('CircularB');

            // Guard: the whole transform must complete well within 1 second even
            // with circular orphans present, demonstrating no runaway iteration.
            expect($elapsed)->toBeLessThan(1.0);
        });

        it('removes deeply nested schema chains that are only reachable from hidden paths', function () {
            request()->merge(['secret' => null]);

            // DeepA is not referenced by any path at all (orphaned from the outset).
            // DeepB is only reachable via DeepA. DeepC is only reachable via DeepB.
            // All three must be removed in a single transform pass.
            $transformer = app(ExperimentalDocsDocumentTransformer::class);
            $transformed = $transformer->transform($this->richDocument);
            $schemas = array_keys($transformed->toArray()['components']['schemas'] ?? []);

            expect($schemas)
                ->not->toContain('DeepA')
                ->not->toContain('DeepB')
                ->not->toContain('DeepC');
        });

        it('retains all schemas when all hidden operations are revealed by access key', function () {
            $group = Group::factory()->create();

            $accessKey = DocumentationAccessKey::create([
                'group_id' => $group->id,
                'name' => 'Full Access Key',
                'allowed_groups' => ['Beta', 'Experimental'],
                'active' => true,
            ]);

            request()->merge(['secret' => $accessKey->key]);

            $transformer = app(ExperimentalDocsDocumentTransformer::class);
            $transformed = $transformer->transform($this->richDocument);
            $schemas = array_keys($transformed->toArray()['components']['schemas'] ?? []);

            // With all paths visible every path-referenced schema must be present
            expect($schemas)
                ->toContain('PublicRequest')
                ->toContain('SharedType')
                ->toContain('BetaRequest')
                ->toContain('BetaChild')
                ->toContain('ExperimentalRequest');
        });
    });
});
