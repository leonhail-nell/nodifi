<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(ReferralHub::class, function () {
    it('will load the parent group logo using referral hub attribute', function () {
        $group = Group::factory()->withThemeLogo()->create([
            'active_theme_id' => null,
        ]);

        $referralHub = ReferralHub::factory()->create([
            'group_id' => $group->id,
        ]);
        expect($referralHub->logo_path)
            ->not()->toBeNull()
            ->toBe($group->logoPath());
    });
});
