<?php

namespace Tests\Feature\Controllers;

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use App\User;
use Illuminate\Support\Facades\Date;
use Laravel\Passport\Passport;
use Symfony\Component\HttpFoundation\Response;
use Tests\TenantedTestCase;

/**
 * @group DocumentGeneration
 * @group DocumentGeneration-PrivacyDisclosure
 */
class ValidCreditLicenseTest extends TenantedTestCase
{
    /** @test */
    public function it_shows_the_current_privacy_disclosure_for_a_person()
    {
        Date::setTestNow('2023-11-22 16:40:00');

        $user = User::factory()->create(['username' => 'PLAN.070543']);

        /** @var \App\Models\Application\Person */
        $person = Person::factory()->for(Application::factory(['owner_user_id' => $user->id]))->create();

        $person->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->current()->sent()->for($person->application)->make()
        );

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('applications.valid-credit-license', [
                $person->application,
            ]))
            ->assertOk();
    }

    /** @test */
    public function it_handles_error_if_insufficient_details()
    {
        Date::setTestNow('2023-11-22 16:40:00');

        /** @var \App\Models\Application\Person */
        $person = Person::factory()->for(Application::factory())->create();

        $person->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->current()->sent()->for($person->application)->make()
        );

        Passport::actingAs($this->resolveActor('admin'));
        $this
            ->getJson(route('applications.valid-credit-license', [
                $person->application,
            ]))
            ->assertStatus(Response::HTTP_BAD_REQUEST);
    }

    /** @test */
    public function it_handles_type_error_with_incomplete_SF_data()
    {
        $user = User::factory()->create(['username' => 'LMAF.069697']);

        /** @var \App\Models\Application\Person */
        $person = Person::factory()->for(Application::factory(['owner_user_id' => $user->id]))->create();

        $person->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->current()->sent()->for($person->application)->make()
        );

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('applications.valid-credit-license', [
                $person->application,
            ]))
            ->assertStatus(Response::HTTP_BAD_REQUEST);
    }
}
