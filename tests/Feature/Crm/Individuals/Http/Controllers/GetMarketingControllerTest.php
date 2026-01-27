<?php

declare(strict_types=1);

use App\Crm\Individuals\Http\Controllers\GetMarketingController;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    // Create a user with a group that has NewCRM access
    $this->actor = User::factory()->newcrm()->create();
    $this->group = $this->actor->defaultGroup;

    Passport::actingAs($this->actor);
});

describe(GetMarketingController::class, function () {
    it('authorises the endpoint', function () {
        // Create a user with a group that doesn't have NewCRM access
        $group = Group::factory()->mycrm()->create();

        $userWithoutCrmAccess = tap(User::factory()->create(), function (User $user) use ($group) {
            $user->defaultGroup()->associate($group);
            $user->groups()->attach($group);
            $user->save();
        });

        Passport::actingAs($userWithoutCrmAccess);

        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $group->id,
        ]);

        getJson(route('api.v2.individuals.marketing.show', $individual))
            ->assertForbidden();
    });

    it('returns empty tags array when no tags attached', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'marketing_consent' => true,
            'staying_in_touch' => false,
        ]);

        getJson(route('api.v2.individuals.marketing.show', $individual))
            ->assertOk()
            ->assertJson([
                'marketingConsent' => true,
                'stayingInTouch' => false,
                'tags' => [],
            ]);
    });

    it('returns attached tags sorted alphabetically', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'marketing_consent' => true,
            'staying_in_touch' => true,
        ]);

        // Create tags in non-alphabetical order
        $tagC = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Zulu Tag',
        ]);
        $tagA = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Alpha Tag',
        ]);
        $tagB = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Bravo Tag',
        ]);

        // Attach in non-alphabetical order
        $individual->marketingTags()->attach([$tagC->id, $tagA->id, $tagB->id]);

        $response = getJson(route('api.v2.individuals.marketing.show', $individual))
            ->assertOk()
            ->tap(fn ($response) =>
                expect($response->json('tags'))
                    ->toHaveCount(3)
                    ->{0}->name->toBe('Alpha Tag')
                    ->{1}->name->toBe('Bravo Tag')
                    ->{2}->name->toBe('Zulu Tag')
            );
    });

    it('only returns tags for the specific individual', function () {
        $individual1 = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);
        $individual2 = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        $tag1 = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Individual 1 Tag',
        ]);
        $tag2 = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Individual 2 Tag',
        ]);

        $individual1->marketingTags()->attach($tag1->id);
        $individual2->marketingTags()->attach($tag2->id);

        $response = getJson(route('api.v2.individuals.marketing.show', $individual1))
            ->assertOk()
            ->tap(fn ($response) =>
                expect($response->json('tags'))
                    ->toHaveCount(1)
                    ->{0}->name->toBe('Individual 1 Tag')
            );
    });

    it('returns correct structure for all fields', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'marketing_consent' => true,
            'staying_in_touch' => false,
        ]);

        $tag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Test Tag',
        ]);

        $individual->marketingTags()->attach($tag->id);

        getJson(route('api.v2.individuals.marketing.show', $individual))
            ->assertOk()
            ->assertJson([
                'marketingConsent' => true,
                'stayingInTouch' => false,
                'tags' => [
                    [
                        'id' => $tag->id,
                        'name' => 'Test Tag',
                    ],
                ],
            ]);
    });
});
