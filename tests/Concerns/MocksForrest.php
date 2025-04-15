<?php

declare(strict_types=1);

namespace Tests\Concerns;

use Mockery\MockInterface;
use Omniphx\Forrest\Client;

trait MocksForrest
{
    /**
     * @param (callable($mock): void) $callback
     */
    public function mockForrest(?callable $callback = null, ?string $binding = 'forrest.nodificrm'): void
    {
        $callback ??= fn () => true;

        $this->app->bind(
            $binding,
            fn () => mock(Client::class, function (MockInterface $mock) use ($callback) {
                $mock->shouldReceive('setCredentials')->withAnyArgs();

                $callback($mock);
            })
        );
    }

    public function mockNodifiCrm(callable $callback): void
    {
        $this->mockForrest($callback);
    }

    public function mockPsp(callable $callback): void
    {
        $this->mockForrest($callback, 'forrest.psp');
    }

    public function mockLevin(callable $callback): void
    {
        $this->mockForrest($callback, 'forrest.levin');
    }

    public function mockPartnerLookup(
        string $key,
        string $username,
        string $relationshipId,
        string $partnerId,
        ?string $binding = 'forrest.levin',
    ): void {
        $this->mockForrest(function (MockInterface $mock) use ($key, $username, $relationshipId, $partnerId) {
            $mock
                ->shouldReceive('query')
                ->with("SELECT Id FROM Relationship__c WHERE Nodifi_Username__c = '{$username}'")
                ->andReturn($this->fixture("salesforce/{$key}/relationship_query"));

            // https://positive-group--uat.sandbox.lightning.force.com/lightning/r/Relationship__c/$relationshipId/
            $mock
                ->shouldReceive('sobjects')
                ->with("Relationship__c/{$relationshipId}")
                ->andReturn($this->fixture("salesforce/{$key}/relationship__c"));

            // https://positive-group--uat.sandbox.lightning.force.com/lightning/r/Partner__c/$partnerId/
            $mock
                ->shouldReceive('sobjects')
                ->with("Partner__c/{$partnerId}")
                ->andReturn($this->fixture("salesforce/{$key}/partner__c"));
        }, $binding);
    }

    public function createSuccessfulNodifiCrmQueryResult(string $type, string $id): array
    {
        return [
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => $type,
                        'url' => "/services/data/v63.0/sobjects/{$type}/{$id}",
                    ],
                    'Id' => $id,
                ],
            ],
        ];
    }
}
