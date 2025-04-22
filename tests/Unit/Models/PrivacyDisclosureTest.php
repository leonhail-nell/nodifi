<?php

declare(strict_types=1);

use App\Enums\PrivacyDisclosureStatus;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('DocumentGeneration', 'DocumentGeneration-PrivacyDisclosure');

it('sets privacy disclosure defaults', function () {
    Date::setTestNow('2023-08-09 11:00:00');

    $disclosure = PrivacyDisclosure::factory()->create();

    $disclosure->fresh();

    $this->assertSame(PrivacyDisclosureStatus::Current, $disclosure->status);
    $this->assertSame('2023-09-07', $disclosure->expires_at->toDateString());
});

it('identfies expired privacy disclosure documents', function () {
    $privacy = PrivacyDisclosure::factory()->expired()->create();

    $this->assertTrue($privacy->isExpired());
    $this->assertFalse($privacy->isCurrent());

    $this->assertTrue($privacy->is(PrivacyDisclosure::expired()->first()));
    $this->assertSame(0, PrivacyDisclosure::current()->count());
});

it('identifies expiration to date not second', function () {
    $this->assertTrue(PrivacyDisclosure::factory()->expired()->create()->isExpired());
    $this->assertTrue(PrivacyDisclosure::expired()->exists());
});

it('identifies current privacy disclosure documents', function () {
    $privacy = PrivacyDisclosure::factory()->current()->create();

    $this->assertTrue($privacy->isCurrent());
    $this->assertFalse($privacy->isExpired());

    $this->assertTrue($privacy->is(PrivacyDisclosure::current()->first()));
    $this->assertSame(0, PrivacyDisclosure::expired()->count());
});

it('identifies a signed privacy disclosure document', function () {
    $this->assertTrue(PrivacyDisclosure::factory()->signed()->make()->isSigned());
    $this->assertFalse(PrivacyDisclosure::factory()->unsigned()->make()->isSigned());
});

it('can identify expiration', function () {
    Date::setTestNow('2023-08-08 12:11:00');

    $this->assertSame('2023-09-06', PrivacyDisclosure::factory()->create([
        'created_at' => Date::now(),
    ])->expiration->toDateString());
});

it('returns privacy disclosure name', function () {
    $this->assertSame('Privacy First', PrivacyDisclosure::factory()->make([
        'first_name' => 'Privacy',
        'last_name' => 'First',
    ])->name);
});

it('can void a privacy disclosure', function () {
    $disclosure = PrivacyDisclosure::factory()->current()->create();

    $disclosure->void();

    $this->assertSame(PrivacyDisclosureStatus::Void, $disclosure->fresh()->status);
});

it('will not void an expired privacy disclosure', function () {
    $disclosure = PrivacyDisclosure::factory()->expired()->create();

    $disclosure->void();

    $this->assertSame(PrivacyDisclosureStatus::Expired, $disclosure->fresh()->status);
});

it('identifies expiring privacy disclosures', function () {
    Date::setTestNow('2023-08-09 11:00:00');

    $disclosure = PrivacyDisclosure::factory()->expiring()->create();

    $this->assertFalse($disclosure->isExpiring());
    $this->assertTrue(PrivacyDisclosure::expiring()->where('id', $disclosure->id)->doesntExist());

    $this->travel(1)->day();

    $this->assertTrue($disclosure->isExpiring());
    $this->assertTrue(PrivacyDisclosure::expiring()->where('id', $disclosure->id)->exists());
});

it('determines a privacy disclosure will be void', function (array $changed) {
    $disclosure = PrivacyDisclosure::factory()->current()->make([
        'first_name' => 'Disclosed',
        'last_name' => 'Privacy',
        'email' => 'disclosed.privacy@nodifi.test',
        'phone' => '0498765432',
    ]);
    $this->assertTrue($disclosure->willBeVoid($changed));
})->with('willVoidProvider');

it('can expire a privacy disclosure', function () {
    $disclosure = PrivacyDisclosure::factory()->expiring()->create();

    $disclosure->expire();

    $this->assertSame(PrivacyDisclosureStatus::Current, $disclosure->status);

    $this->travel(1)->day();

    $disclosure->expire();

    $this->assertSame(PrivacyDisclosureStatus::Expired, $disclosure->status);
});

it('will not expire privacy disclosure in invalid status', function (PrivacyDisclosureStatus $status) {
    $disclosure = PrivacyDisclosure::factory()->create([
        'status' => $status,
    ]);

    $disclosure->expire();

    $this->assertSame($status, $disclosure->status);
})->with('willNotExpireProvider');

it('will not expire privacy disclosure unless it is expiring', function () {
    $disclosure = PrivacyDisclosure::factory()->current()->create();

    $disclosure->expire();

    $this->assertSame(PrivacyDisclosureStatus::Current, $disclosure->status);
});

it('checks the middle name when voiding a privacy disclosure', function () {
    $disclosure = PrivacyDisclosure::factory()->current()->make([
        'first_name' => 'Allison',
        'last_name' => 'Hirthe',
        'email' => 'allison.hirthe@nodifi.test',
        'phone' => '0498765432',
    ]);

    $this->assertTrue($disclosure->willBeVoid([
        'middle_name' => 'Test Middle',
    ]));
});

dataset('willVoidProvider', function () {
    return [
        'First Name' => [['first_name' => 'Testing']],
        'Last Name' => [['last_name' => 'Also-Testing']],
        'Email' => [['email' => 'testy.test@nodifi.test']],
        'Phone' => [['phone' => '0400123456']],
    ];
});

dataset('willNotExpireProvider', function () {
    return [
        'Expired' => [PrivacyDisclosureStatus::Expired],
        'Void' => [PrivacyDisclosureStatus::Void],
    ];
});
