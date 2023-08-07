<?php

namespace Tests\Unit\Models;

use App\Models\Application\PrivacyDisclosure;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

/**
 * @group DocumentGeneration
 * @group DocumentGeneration-PrivacyDisclosure
 */
class PrivacyDisclosureTest extends TenantedTestCase
{
    /** @test */
    public function it_identfies_expired_privacy_disclosure_documents()
    {
        $privacy = PrivacyDisclosure::factory()->expired()->create();

        $this->assertTrue($privacy->isExpired());
        $this->assertFalse($privacy->isCurrent());

        $this->assertTrue($privacy->is(PrivacyDisclosure::expired()->first()));
        $this->assertSame(0, PrivacyDisclosure::current()->count());
    }

    /**
     * @test
     *
     * @dataProvider expirationProvider
     */
    public function it_identifies_expiration_to_date_not_second(CarbonInterface $expiration, bool $expected)
    {
        $this->assertSame($expected, PrivacyDisclosure::factory()->create([
            'created_at' => $expiration,
        ])->isExpired());

        $this->assertSame($expected, PrivacyDisclosure::expired()->exists());
    }

    /** @test */
    public function it_identifies_current_privacy_disclosure_documents()
    {
        $privacy = PrivacyDisclosure::factory()->current()->create();

        $this->assertTrue($privacy->isCurrent());
        $this->assertFalse($privacy->isExpired());

        $this->assertTrue($privacy->is(PrivacyDisclosure::current()->first()));
        $this->assertSame(0, PrivacyDisclosure::expired()->count());
    }

    /** @test */
    public function it_identifies_a_signed_privacy_disclosure_document()
    {
        $this->assertTrue(PrivacyDisclosure::factory()->signed()->make()->isSigned());
        $this->assertFalse(PrivacyDisclosure::factory()->unsigned()->make()->isSigned());
    }

    /** @test */
    public function it_returns_privacy_disclosure_name()
    {
        $this->assertSame('Privacy First', PrivacyDisclosure::factory()->make([
            'first_name' => 'Privacy',
            'last_name' => 'First',
        ])->name);
    }

    public function expirationProvider(): array
    {
        return [
            'Start of day' => [Date::today()->subDays(PrivacyDisclosure::EXPIRATION_DAYS + 1), true],
            'Mid-morning' => [Date::today()->subDays(PrivacyDisclosure::EXPIRATION_DAYS + 1)->addHours(10), true],
            'Afternoon' => [Date::today()->subDays(PrivacyDisclosure::EXPIRATION_DAYS + 1)->addHours(16), true],
            'Evening' => [Date::today()->subDays(PrivacyDisclosure::EXPIRATION_DAYS + 1)->addHours(20), true],
            'Day before' => [Date::today()->subDays(PrivacyDisclosure::EXPIRATION_DAYS), false],
        ];
    }
}
