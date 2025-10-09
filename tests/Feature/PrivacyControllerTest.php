<?php

declare(strict_types=1);

use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use Tests\TenantedTestCase;
use Vinkla\Hashids\Facades\Hashids;

uses(TenantedTestCase::class)
    ->group('DocumentGeneration', 'DocumentGeneration-PrivacyDisclosure');

it('returns privacy disclosure', function () {
    $person = Person::factory()
        ->has(PrivacyDisclosure::factory()->generated()->current())
        ->create();

    $this
        ->get(route('privacy', Hashids::encode($person->id)))
        ->assertRedirect($person->privacyDisclosure->url);
});

it('handles a signed privacy disclosure', function () {
    $person = Person::factory()
        ->has(PrivacyDisclosure::factory()->generated()->current()->signed())
        ->create();

    $this
        ->get(route('privacy', Hashids::encode($person->privacyDisclosure->id)))
        ->assertRedirect('client-document-signed');
});

it('fails if person does not exist', function () {
    $this->get(route('privacy', Hashids::encode(1)))->assertNotFound();
});

it('fails if person has no current privacy disclosure', function () {
    $person = Person::factory()
        ->has(PrivacyDisclosure::factory()->generated()->expired())
        ->create();

    $this->get(route('privacy', Hashids::encode($person->id)))->assertNotFound();
});

it('fails if person has no privacy disclosure', function () {
    $person = Person::factory()->create();

    $this->get(route('privacy', Hashids::encode($person->id)))->assertNotFound();
});
