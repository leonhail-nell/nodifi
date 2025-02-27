<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\Application\ReferralHubAgreement;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(ReferralHubAgreement::class, function () {
    it('can scope only the active agreements', function () {
        ReferralHubAgreement::factory()->create();

        ReferralHubAgreement::factory()->create([
            'terminated_at' => now(),
        ]);

        ReferralHubAgreement::factory()->create([
            'deleted_at' => now(),
        ]);

        ReferralHubAgreement::factory()->create([
            'executed_at' => null,
        ]);

        expect(ReferralHubAgreement::active()->get())
            ->toHaveCount(1);
    });

    it('can scope for the agreements which were active at a specific time', function () {
        ReferralHubAgreement::factory()->create();

        ReferralHubAgreement::factory()->create([
            'executed_at' => now(),
            'terminated_at' => now()->addDays(10),
        ]);

        ReferralHubAgreement::factory()->create([
            'deleted_at' => now(),
        ]);

        ReferralHubAgreement::factory()->create([
            'executed_at' => null,
        ]);

        expect(ReferralHubAgreement::activeWhen(now()->addDays(5))->get())
            ->toHaveCount(2);
    });

    it('can identify when a agreement is in a pending state', function () {
        expect(ReferralHubAgreement::factory()->create([
            'executed_at' => null,
        ])->isPending())->toBeTrue();

        expect(ReferralHubAgreement::factory()->create([
            'executed_at' => now(),
        ])->isPending())->toBeFalse();

        expect(ReferralHubAgreement::factory()->create([
            'executed_at' => now(),
            'terminated_at' => now()->addDays(10),
        ])->isPending())->toBeFalse();

        expect(ReferralHubAgreement::factory()->create([
            'deleted_at' => now(),
        ])->isPending())->toBeFalse();
    });
});
