<?php

declare(strict_types=1);

use App\Data\Groups\GroupListData;
use App\Exceptions\UserException;
use App\Models\Application\Group;
use App\ReferralHubs\Actions\GetPrivateIntroducerGroups;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->action = app(GetPrivateIntroducerGroups::class);

    $this->actor = $this->resolveActor('user');
});

describe(GetPrivateIntroducerGroups::class, function () {
    it('throws if the user does not have a default group', function () {
        expect($this->action->__invoke(User::factory()
            ->referralAgreementExecutor()
            ->create()
        ));
    })->throws(UserException::class);

    it('returns groups with destination_group_id as GroupListData DTOs', function () {
        $defaultGroup = $this->actor->defaultGroup;

        $introducerGroup = Group::factory()->create([
            'destination_group_id' => $defaultGroup->id,
        ]);

        $result = $this->action->__invoke(
            user: $this->actor,
        );

        expect($result)
            ->toHaveCount(1)
            ->first()->toBeInstanceOf(GroupListData::class)
            ->first()->id->toBe((string) $introducerGroup->id)
            ->first()->name->toBe($introducerGroup->name)
            ->first()->slug->toBe($introducerGroup->slug);
    });

    it('returns empty collection when no groups point to the default group', function () {
        Group::factory()->create(['destination_group_id' => null]);

        expect($this->action->__invoke(
            user: $this->actor,
        ))->toBeEmpty();
    });

    it('excludes inactive groups', function () {
        $defaultGroup = $this->actor->defaultGroup;

        Group::factory()->create([
            'destination_group_id' => $defaultGroup->id,
            'active' => false,
        ]);

        Group::factory()->create([
            'destination_group_id' => $defaultGroup->id,
        ]);

        expect($this->action->__invoke(
            user: $this->actor,
        ))->toHaveCount(1);
    });

    it('excludes groups pointing to a different destination group', function () {
        $defaultGroup = $this->actor->defaultGroup;
        $otherGroup = Group::factory()->create();

        Group::factory()->create([
            'destination_group_id' => $otherGroup->id,
        ]);

        Group::factory()->create([
            'destination_group_id' => $defaultGroup->id,
        ]);

        expect($this->action->__invoke(
            user: $this->actor,
        ))->toHaveCount(1);
    });

    it('does not abort 404 when user has no referral hub', function () {
        $defaultGroup = $this->actor->defaultGroup;

        Group::factory()->create([
            'destination_group_id' => $defaultGroup->id,
        ]);

        $result = $this->action->__invoke(
            user: $this->actor,
        );

        expect($result)->toHaveCount(1);
    });
});
