<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\NodifiCRM\Data\CoPilot;
use App\User;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, MocksGuzzle::class);

describe(CoPilot::class, function () {
    it('sets the application name to Unknown if empty', function () {
        $hub = ReferralHub::factory()
            ->supportsCoPilots()
            ->create();

        User::factory()
            ->groupAppManager()->active()
            ->hasAttached($hub->group)
            ->create([
                'default_group_id' => $hub->group_id,
            ]);

        $application = Application::factory()
            ->coPilotApplication($hub)
            ->create([
                'owner_user_id' => ($user = $this->resolveActor('user'))->id,
            ]);

        $user->defaultGroup->settings->canSubmitCoPilot = true;
        $user->defaultGroup->save();

        $application->primaryBusiness()->update([
            'business_legal_name' => null,
        ]);

        expect(CoPilot::fromApplicationAndIntroducer($application->fresh(), 'introducer', 'contact')->toArray()['Name'])
            ->toBe('Unknown');
    });
});
