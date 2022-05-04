<?php

namespace Tests\Feature\Api;

use App\Http\Helpers\CommonHelpers;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

class StrictRelatedRequiredTest extends TenantedTestCase
{
    use YieldsResources;
    use MakesJsonApiRequests;

    public function actor(): User
    {
        return $this->resolveActor('admin');
    }

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->actor());
    }

    protected function createValidationRule(string $resource): void
    {
        FactoryHelpers::factory('validation-rules')->create([
            'id' => 'test-29',
            'active' => 1,
            'resource' => 'applications',
            'strict' => '1',
            'level' => 'record',
            'value' => 'validator',
            'name' => 'strict_related_required_unit_test',
            'validator' => 'RelatedRequired',
            'data' => [
                'related' => [
                    'relationship' => $resource,
                    'min' => 1,
                    'max' => 1,
                ],
            ],
        ]);
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function it_requires_one_and_only_one_related_resource(string $resource)
    {
        $this->createValidationRule($resource);

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => FactoryHelpers::factory('groups')->state('can-own-applications')->create()->getKey(),
            ]))
            ->assertStatus(422)
            ->assertJsonFragment([
                'message' => "Applications must have at least 1 and no more than 1 {$resource}(s)",
            ]);
    }

    // -------------------------------------------------------------------------------

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function it_disallows_more_than_one_when_one_and_only_one_are_required(string $resource)
    {
        $this->createValidationRule($resource);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $related = FactoryHelpers::factory($resource)->times(2)->create();

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->getKey(),
                'relationships' => [
                    $resource => [
                        'data' => $related->map(fn ($record) => [
                            'type' => $resource,
                            'id' => (string) $record->getKey(),
                        ])->toArray(),
                    ],
                ],
            ]))
            ->assertStatus(422)
            ->assertJsonFragment([
                'message' => "Applications must have at least 1 and no more than 1 {$resource}(s)",
            ]);
    }

    /**
     * We do not allow modifiying relationships via the applications resource.
     *
     * @test
     * @dataProvider famRelatedResourceProvider
     */
    public function it_cannot_delete_a_required_related_resource(string $resource)
    {
        if (in_array($resource, ['bids', 'boxes', 'loans', 'lender-subs'])) {
            $this->markTestSkipped("Resource `{$resource}` is not accessible via `applications`.");
        }

        if ($resource === 'bid-lenders') {
            /** @var \App\Models\Application\BidLender $related */
            $related = FactoryHelpers::factory('bid-lenders')->create([
                'bid_id' => FactoryHelpers::factory('bids')->create([
                    'application_id' => ($application = FactoryHelpers::factory('applications')->create())->id,
                ])->id,
            ]);
        } else {
            $related = FactoryHelpers::factory($resource)->state('with-application')->create();
            $application = $related->application;
        }

        $this
            ->withResourceType('applications')
            ->doRemoveFromRelationship($application->getKey(), $resource, [
                $resource => [
                    [
                        'type' => $resource,
                        'id' => (string) $related->getKey(),
                    ],
                ],
            ])
            ->assertForbidden();

        return;

        $this->scenario('[DELETE] Loan relationship from application endpoint');

        $this->httpMethod = 'delete';
        $this->scenarioType = 'failing';

        $application = FactoryHelpers::makeResource('applications');
        $this->loan = FactoryHelpers::makeResource('loans');
        $application->loan()->save($this->loan);

        $response = $this->deleteRequest($resource, $application->id);
        $content = json_decode($response->content());

        $assertion = isset($content->exception) && str_contains($content->message, 'not supported');
        $expects = 'Response to have an exception saying that HTTP Method is not supported.';
        $actual = $assertion ? $expects : 'There is something wrong. Check debug.';

        $this->result($assertion, true);
        $this->expected($expects);
        $this->actual($actual);

        $this->debug([
            'endpoint' => $this->endpoint(),
            'request_body' => $this->body,
            'exception' => $content->exception ?? 'none',
            'message' => $content->message ?? 'none',
            'content' => CommonHelpers::limitStrLen(json_encode($content, JSON_PRETTY_PRINT)),
        ]);

        $this->log();

        $this->assertTrue($assertion);

        // * PASSING

        $this->scenario('[POST] Application request with a single loan relationship');

        $this->httpMethod = 'post';
        $this->scenarioType = 'passing';

        $response = $this->postRequest($resource);
        $content = json_decode($response->content());

        $assertion = ! isset($content->exception);
        $expects = 'Expects no exception';
        $actual = $assertion ? $expects : 'There is something wrong. Check debug.';

        $this->result($assertion);
        $this->expected($expects);
        $this->actual($actual);

        $this->debug([
            'endpoint' => $this->endpoint(),
            'request_body' => $this->body,
            'exception' => $content->exception ?? 'none',
            'message' => $content->message ?? 'none',
            'content' => CommonHelpers::limitStrLen(json_encode($content, JSON_PRETTY_PRINT)),
        ]);

        $this->log();

        $this->assertTrue($assertion);

        // --------------------------------------------------------------------------

        $this->scenario('[PATCH] Application request with a single loan relationship');

        $this->httpMethod = 'patch';
        $this->scenarioType = 'passing';

        $application = FactoryHelpers::makeResource('applications');

        $response = $this->patchRequest($resource, $application->id);
        $content = json_decode($response->content());

        $assertion = ! isset($content->exception);
        $expects = 'Expects no exception';
        $actual = $assertion ? $expects : 'There is something wrong. Check debug.';

        $this->result($assertion);
        $this->expected($expects);
        $this->actual($actual);

        $this->debug([
            'endpoint' => $this->endpoint(),
            'request_body' => $this->body,
            'exception' => $content->exception ?? 'none',
            'message' => $content->message ?? 'none',
            'content' => CommonHelpers::limitStrLen(json_encode($content, JSON_PRETTY_PRINT)),
        ]);

        $this->log();

        $this->assertTrue($assertion);
    }

    protected function modifyRequestBody(&$body)
    {
        if ($this->httpMethod != 'delete') {
            switch ($this->httpMethod) {
                case 'post':
                    $count = $this->scenarioType == 'passing' ? 1 : 0; break;
                case 'patch':
                    $count = $this->scenarioType == 'passing' ? 1 : 2; break;
                default:
                    $count = 0; break;
            }

            if ($count == 0) {
                return;
            }

            $relationships = [];
            $loans = FactoryHelpers::makeResource('loans', $count);

            if ($count == 1) {
                $relationships['loan']['data'] = ['type' => 'loans', 'id' => strval($loans->id)];
            } else {
                foreach ($loans as $loan) {
                    $relationships['loan']['data'][] = ['type' => 'loans', 'id' => strval($loan->id)];
                }
            }

            $group = FactoryHelpers::makeResource('groups');
            $relationships['group']['data'] = ['type' => 'groups', 'id' => strval($group->id)];

            $body['data']['relationships'] = $relationships;
        } else {
            $body['data'][] = [
                'type' => 'loans',
                'id' => strval($this->loan->id),
            ];
        }
    }

    protected function getOtherPaths(): string
    {
        $path = '';

        if ($this->httpMethod == 'delete') {
            $path = '/relationships/loan';
        }

        return $path;
    }
}
