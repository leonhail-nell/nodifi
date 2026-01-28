<?php

declare(strict_types=1);

use App\Models\Application\DocumentationAccessKey;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ExternalApi');

it('should allow the user to access the public api docs successfully')
    ->getJson('docs/api')
    ->assertOk();

it('ensures external api error responses have correct schema', function (): void {
    $accessKey = DocumentationAccessKey::factory()->active()->create([
        'allowed_groups' => ['Individuals', 'Partners'],
    ]);

    $response = getJson("docs/api.json?secret={$accessKey->key}");
    $response->assertOk();

    $openApi = $response->json();

    $externalApiPaths = collect($openApi['paths'] ?? [])
        ->filter(fn ($_, $path) => str_starts_with($path, '/api/individuals') || str_starts_with($path, '/api/partners'));

    expect($externalApiPaths)->not->toBeEmpty();

    foreach ($externalApiPaths as $path => $methods) {
        foreach ($methods as $method => $operation) {
            foreach ([401, 403, 404] as $statusCode) {
                $response = $operation['responses'][(string) $statusCode] ?? null;

                if (! $response) {
                    continue;
                }

                $schema = $response['content']['application/json']['schema'] ?? null;

                expect($schema)
                    ->not->toBeNull("{$path} {$method} {$statusCode} should have application/json schema")
                    ->and($schema['type'] ?? null)
                    ->toBe('object', "{$path} {$method} {$statusCode} should have object type, not string")
                    ->and($schema['properties']['message'] ?? null)
                    ->not->toBeNull("{$path} {$method} {$statusCode} should have message property")
                    ->and($schema['properties']['message']['type'] ?? null)
                    ->toBe('string', "{$path} {$method} {$statusCode} message should be string type");

                expect(in_array('message', $schema['required'] ?? [], true))
                    ->toBeTrue("{$path} {$method} {$statusCode} message should be required");
            }
        }
    }
});
