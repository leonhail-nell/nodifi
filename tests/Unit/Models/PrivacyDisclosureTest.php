<?php

namespace Tests\Unit\Models;

use App\Enums\PrivacyDisclosureStatus;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

/**
 * @group DocumentGeneration
 * @group DocumentGeneration-PrivacyDisclosure
 */
class PrivacyDisclosureTest extends TenantedTestCase
{
    /** @test */
    public function it_sets_privacy_disclosure_defaults()
    {
        Date::setTestNow('2023-08-09 11:00:00');

        $disclosure = PrivacyDisclosure::factory()->create();

        $this->assertSame(PrivacyDisclosureStatus::Current, $disclosure->status);
        $this->assertSame('2023-09-07', $disclosure->expires_at->toDateString());
    }

    /** @test */
    public function it_identfies_expired_privacy_disclosure_documents()
    {
        $privacy = PrivacyDisclosure::factory()->expired()->create();

        $this->assertTrue($privacy->isExpired());
        $this->assertFalse($privacy->isCurrent());

        $this->assertTrue($privacy->is(PrivacyDisclosure::expired()->first()));
        $this->assertSame(0, PrivacyDisclosure::current()->count());
    }

    /** @test */
    public function it_identifies_expiration_to_date_not_second()
    {
        $this->assertTrue(PrivacyDisclosure::factory()->expired()->create()->isExpired());
        $this->assertTrue(PrivacyDisclosure::expired()->exists());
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
    public function it_can_identify_expiration()
    {
        Date::setTestNow('2023-08-08 12:11:00');

        $this->assertSame('2023-09-06', PrivacyDisclosure::factory()->create([
            'created_at' => Date::now(),
        ])->expiration->toDateString());
    }

    /** @test */
    public function it_returns_privacy_disclosure_name()
    {
        $this->assertSame('Privacy First', PrivacyDisclosure::factory()->make([
            'first_name' => 'Privacy',
            'last_name' => 'First',
        ])->name);
    }

    /** @test */
    public function it_can_void_a_privacy_disclosure()
    {
        $disclosure = PrivacyDisclosure::factory()->current()->create();

        $disclosure->void();

        $this->assertSame(PrivacyDisclosureStatus::Void, $disclosure->fresh()->status);
    }

    /** @test */
    public function it_will_not_void_an_expired_privacy_disclosure()
    {
        $disclosure = PrivacyDisclosure::factory()->expired()->create();

        $disclosure->void();

        $this->assertSame(PrivacyDisclosureStatus::Expired, $disclosure->fresh()->status);
    }

    /** @test */
    public function it_identifies_expiring_privacy_disclosures()
    {
        Date::setTestNow('2023-08-09 11:00:00');

        $disclosure = PrivacyDisclosure::factory()->expiring()->create();

        $this->assertFalse($disclosure->isExpiring());
        $this->assertTrue(PrivacyDisclosure::expiring()->where('id', $disclosure->id)->doesntExist());

        $this->travel(1)->day();

        $this->assertTrue($disclosure->isExpiring());
        $this->assertTrue(PrivacyDisclosure::expiring()->where('id', $disclosure->id)->exists());
    }

    /**
     * @test
     *
     * @dataProvider willVoidProvider
     */
    public function it_determines_a_privacy_disclosure_will_be_void(array $changed)
    {
        $disclosure = PrivacyDisclosure::factory()->current()->make([
            'first_name' => 'Disclosed',
            'last_name' => 'Privacy',
            'email' => 'disclosed.privacy@nodifi.test',
            'phone' => '0498765432',
        ]);

        $this->assertTrue($disclosure->willBeVoid($changed));
    }

    /** @test */
    public function it_can_expire_a_privacy_disclosure()
    {
        $disclosure = PrivacyDisclosure::factory()->expiring()->create();

        $disclosure->expire();

        $this->assertSame(PrivacyDisclosureStatus::Current, $disclosure->status);

        $this->travel(1)->day();

        $disclosure->expire();

        $this->assertSame(PrivacyDisclosureStatus::Expired, $disclosure->status);
    }

    /**
     * @test
     *
     * @dataProvider willNotExpireProvider
     */
    public function it_will_not_expire_privacy_disclosure_in_invalid_status(PrivacyDisclosureStatus $status)
    {
        $disclosure = PrivacyDisclosure::factory()->create([
            'status' => $status,
        ]);

        $disclosure->expire();

        $this->assertSame($status, $disclosure->status);
    }

    /** @test */
    public function it_will_not_expire_privacy_disclosure_unless_it_is_expiring()
    {
        $disclosure = PrivacyDisclosure::factory()->current()->create();

        $disclosure->expire();

        $this->assertSame(PrivacyDisclosureStatus::Current, $disclosure->status);
    }

    public function willVoidProvider(): array
    {
        return [
            'First Name' => [['first_name' => 'Testing']],
            'Last Name' => [['last_name' => 'Also-Testing']],
            'Email' => [['email' => 'testy.test@nodifi.test']],
            'Phone' => [['phone' => '0400123456']],
        ];
    }

    public function willNotExpireProvider(): array
    {
        return [
            'Expired' => [PrivacyDisclosureStatus::Expired],
            'Void' => [PrivacyDisclosureStatus::Void],
        ];
    }
}
