<?php

declare(strict_types=1);

use App\Models\Application\KycLookup;
use App\Nodifi\Enum\Kyc\LookupStatus;
use App\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('will set a guid if not present', function () {
    $lookup = KycLookup::factory()->create();

    $this->assertNotNull($lookup->guid);
});

it('preserves guid if already present', function () {
    $lookup = KycLookup::factory()->create([
        'guid' => 'testing',
    ]);

    $this->assertSame('testing', $lookup->guid);
});

it('relates a lookup owner', function () {
    $user = User::factory()->create();

    $lookup = $user->kycLookups()->save(
        KycLookup::factory()->make()
    );

    $this->assertDatabaseHas(KycLookup::class, [
        'user_id' => $user->id,
    ]);

    $this->assertTrue($lookup->owner->is($user));
});

it('determines if a lookup is complete', function () {
    $this->assertTrue(
        KycLookup::factory()->complete()->make()->isComplete()
    );

    $this->assertFalse(
        KycLookup::factory()->inProgress()->make()->isComplete()
    );
});

it('determines if a lookup is finalised', function (
    LookupStatus $lookupStatus,
    bool $isFinalised,
) {
    $this->assertSame($isFinalised, KycLookup::factory()->make([
        'status' => $lookupStatus,
    ])->isFinalised());
})->with('lookupStatusProvider');

it('determines a lookup should be expired', function () {
    Carbon::setTestNow('2023-04-19 11:13:00');

    $lookup = KycLookup::factory()->inProgress()->make([
        'created_at' => Date::now(),
    ]);

    $this->assertFalse($lookup->shouldExpire());

    $this->travel(KycLookup::EXPIRE_IN_MINUTES)->minutes();

    $this->assertFalse($lookup->shouldExpire());

    $this->travel(1)->second();

    $this->assertTrue($lookup->shouldExpire());
});

dataset('lookupStatusProvider', function () {
    return [
        'Pending' => [LookupStatus::Pending, false],
        'InProgress' => [LookupStatus::InProgress, false],
        'Complete' => [LookupStatus::Complete, true],
        'Failed' => [LookupStatus::Failed, true],
        'Expired' => [LookupStatus::Expired, true],
    ];
});
