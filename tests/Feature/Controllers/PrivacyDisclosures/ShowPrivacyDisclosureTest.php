<?php

namespace Tests\Feature\Controllers\PrivacyDisclosures;

use App\Enums\PrivacyDisclosureStatus;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

#[Group('DocumentGeneration')]
#[Group('DocumentGeneration-PrivacyDisclosure')]
class ShowPrivacyDisclosureTest extends TenantedTestCase
{
    public static function permissionProvider(): array
    {
        return [
            'Admin' => ['admin', Response::HTTP_OK],
            'Tenant App Manager' => ['tenant_app_manager', Response::HTTP_OK],
            'Group App Manager' => ['group_app_manager', Response::HTTP_FORBIDDEN],
            'User' => ['user', Response::HTTP_FORBIDDEN],
        ];
    }

    #[Test]
    public function it_shows_the_current_privacy_disclosure_for_a_person(): void
    {
        Date::setTestNow('2023-08-07 16:40:00');

        /** @var \App\Models\Application\Person */
        $person = Person::factory()->for(Application::factory())->create();

        $privacyDisclosure = $person->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->current()->sent()->for($person->application)->make()
        );

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('applications.people.privacy-disclosures.show', [
                $person->application,
                $person,
            ]))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($privacyDisclosure) {
                $this->assertSame($privacyDisclosure->name, $response->json('data.name'));
                $this->assertSame($privacyDisclosure->email, $response->json('data.email'));
                $this->assertSame($privacyDisclosure->phone, $response->json('data.phone'));
                $this->assertSame(PrivacyDisclosureStatus::Current->name, $response->json('data.status'));
                $this->assertFalse($response->json('data.signed'));
                $this->assertNull($response->json('data.signed_at'));
                $this->assertSame(Date::now()->toJSON(), $response->json('data.sent_at'));
                $this->assertSame('2023-09-05', $response->json('data.expires_at'));
            });
    }

    #[Test]
    public function it_returns_not_found_if_there_is_no_current_privacy_disclosure(): void
    {
        /** @var \App\Models\Application\Person */
        $person = Person::factory()->for(Application::factory())->create();

        $person->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->expired()->for($person->application)->make()
        );

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('applications.people.privacy-disclosures.show', [
                $person->application,
                $person,
            ]))
            ->assertNotFound();
    }

    #[Test]
    public function it_ensures_application_and_person_are_related(): void
    {
        /** @var \App\Models\Application\Person */
        $person = Person::factory()->for(Application::factory())->create();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('applications.people.privacy-disclosures.show', [
                Application::factory()->create(),
                $person,
            ]))
            ->assertNotFound();
    }

    #[DataProvider('permissionProvider')]
    #[Test]
    public function it_ensures_user_has_access_to_application(string $user, int $expected): void
    {
        /** @var \App\Models\Application\Person */
        $person = Person::factory()->for(Application::factory())->create();

        $person->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->for($person->application)->current()->make()
        );

        Passport::actingAs($this->resolveActor($user));

        $this
            ->getJson(route('applications.people.privacy-disclosures.show', [
                $person->application,
                $person,
            ]))
            ->assertStatus($expected);
    }

    #[Test]
    public function it_allows_group_app_manager_with_access(): void
    {
        Passport::actingAs($actor = $this->resolveActor('group_app_manager'));

        /** @var \App\Models\Application\Person */
        $person = Person::factory()->for(Application::factory([
            'group_id' => $actor->groups->first()->id,
        ]))->create();

        $person->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->for($person->application)->current()->make()
        );

        $this
            ->getJson(route('applications.people.privacy-disclosures.show', [
                $person->application,
                $person,
            ]))
            ->assertOk();
    }

    #[Test]
    public function it_disallows_regular_group_user(): void
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Person */
        $person = Person::factory()->for(Application::factory([
            'group_id' => $actor->groups->first()->id,
        ]))->create();

        $person->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->for($person->application)->current()->make()
        );

        $this
            ->getJson(route('applications.people.privacy-disclosures.show', [
                $person->application,
                $person,
            ]))
            ->assertForbidden();
    }

    #[Test]
    public function it_allows_application_owner_to_view(): void
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Person */
        $person = Person::factory()->for(Application::factory([
            'owner_user_id' => $actor->id,
        ]))->create();

        $person->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->for($person->application)->current()->make()
        );

        $this
            ->getJson(route('applications.people.privacy-disclosures.show', [
                $person->application,
                $person,
            ]))
            ->assertOk();
    }

    #[Test]
    public function it_allows_application_user_to_view(): void
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Person */
        $person = Person::factory()->for(Application::factory())->create();
        $person->application->users()->attach($actor);

        $person->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->for($person->application)->current()->make()
        );

        $this
            ->getJson(route('applications.people.privacy-disclosures.show', [
                $person->application,
                $person,
            ]))
            ->assertOk();
    }
}
