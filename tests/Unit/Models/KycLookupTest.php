<?php

namespace Tests\Unit\Models;

use App\Models\Application\KycLookup;
use App\Nodifi\Enum\Kyc\LookupStatus;
use App\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

class KycLookupTest extends TenantedTestCase
{
    /** @test */
    public function it_will_set_a_guid_if_not_present()
    {
        $lookup = KycLookup::factory()->create();

        $this->assertNotNull($lookup->guid);
    }

    /** @test */
    public function it_preserves_guid_if_already_present()
    {
        $lookup = KycLookup::factory()->create([
            'guid' => 'testing',
        ]);

        $this->assertSame('testing', $lookup->guid);
    }

    /** @test */
    public function it_relates_a_lookup_owner()
    {
        $user = User::factory()->create();

        $lookup = $user->kycLookups()->save(
            KycLookup::factory()->make()
        );

        $this->assertDatabaseHas(KycLookup::class, [
            'user_id' => $user->id,
        ]);

        $this->assertTrue($lookup->owner->is($user));
    }

    /** @test */
    public function it_determines_if_a_lookup_is_complete()
    {
        $this->assertTrue(
            KycLookup::factory()->complete()->make()->isComplete()
        );

        $this->assertFalse(
            KycLookup::factory()->inProgress()->make()->isComplete()
        );
    }

    /**
     * @test
     *
     * @dataProvider lookupStatusProvider
     */
    public function it_determines_if_a_lookup_is_finalised(
        LookupStatus $lookupStatus,
        bool $isFinalised
    ) {
        $this->assertSame($isFinalised, KycLookup::factory()->make([
            'status' => $lookupStatus,
        ])->isFinalised());
    }

    /** @test */
    public function it_determines_a_lookup_should_be_expired()
    {
        Carbon::setTestNow('2023-04-19 11:13:00');

        $lookup = KycLookup::factory()->inProgress()->make([
            'created_at' => Date::now(),
        ]);

        $this->assertFalse($lookup->shouldExpire());

        $this->travel(KycLookup::EXPIRE_IN_MINUTES)->minutes();

        $this->assertFalse($lookup->shouldExpire());

        $this->travel(1)->second();

        $this->assertTrue($lookup->shouldExpire());
    }

    public function lookupStatusProvider(): array
    {
        return [
            'Pending' => [LookupStatus::Pending, false],
            'InProgress' => [LookupStatus::InProgress, false],
            'Complete' => [LookupStatus::Complete, true],
            'Failed' => [LookupStatus::Failed, true],
            'Expired' => [LookupStatus::Expired, true],
        ];
    }
}
