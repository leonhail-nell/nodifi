<?php

namespace Tests\Feature;

use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use Tests\TenantedTestCase;
use Vinkla\Hashids\Facades\Hashids;

/**
 * @group DocumentGeneration
 * @group DocumentGeneration-PrivacyDisclosure
 */
class PrivacyControllerTest extends TenantedTestCase
{
    /** @test */
    public function it_returns_privacy_disclosure()
    {
        $person = Person::factory()
            ->has(PrivacyDisclosure::factory()->generated()->current())
            ->create();

        $this
            ->get(route('privacy', Hashids::encode($person->id)))
            ->assertRedirect($person->privacyDisclosure->url);
    }

    /** @test */
    public function it_fails_if_person_does_not_exist()
    {
        $this->get(route('privacy', Hashids::encode(1)))->assertNotFound();
    }

    /** @test */
    public function it_fails_if_person_has_no_current_privacy_disclosure()
    {
        $person = Person::factory()
            ->has(PrivacyDisclosure::factory()->generated()->expired())
            ->create();

        $this->get(route('privacy', Hashids::encode($person->id)))->assertBadRequest();
    }

    /** @test */
    public function it_fails_if_person_has_no_privacy_disclosure()
    {
        $person = Person::factory()->create();

        $this->get(route('privacy', Hashids::encode($person->id)))->assertBadRequest();
    }
}
