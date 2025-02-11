<?php

namespace Tests\Feature\Controllers\PrivacyDisclosures;

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Http\Response;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

#[Group('DocumentGeneration')]
#[Group('DocumentGeneration-PrivacyDisclosure')]
class ViewPrivacyDisclosuresTest extends TenantedTestCase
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
    public function it_lists_all_privacy_disclosures_for_a_person(): void
    {
        /** @var \App\Models\Application\Person */
        $person = Person::factory()->for(Application::factory())->create();

        $person
            ->privacyDisclosures()
            ->saveMany([
                PrivacyDisclosure::factory()->current()->for($person->application)->make([
                    'phone' => '0498765432',
                ]),
                ...PrivacyDisclosure::factory(2)->expired()->for($person->application)->sequence(
                    ['phone' => '0498765433', 'created_at' => '2023-07-02 15:46:00'],
                    ['phone' => '0498765434', 'created_at' => '2023-07-08 15:46:00'],
                )->make(),
            ]);

        Passport::actingAs($this->resolveActor('admin'));

        $response = $this
            ->getJson(route('applications.people.privacy-disclosures.index', [
                $person->application,
                $person,
            ]))
            ->assertOk()
            ->assertJsonCount(3, 'data');

        $this->assertSame('0498765432', $response->json('data.0.phone'));
        $this->assertSame('0498765434', $response->json('data.1.phone'));
        $this->assertSame('0498765433', $response->json('data.2.phone'));
    }

    #[Test]
    public function it_ensures_application_and_person_are_related(): void
    {
        /** @var \App\Models\Application\Person */
        $person = Person::factory()->for(Application::factory())->create();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('applications.people.privacy-disclosures.index', [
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
            ->getJson(route('applications.people.privacy-disclosures.index', [
                $person->application,
                $person,
            ]))
            ->assertStatus($expected);
    }

    #[Test]
    public function it_allows_group_access_manager_with_access(): void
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
            ->getJson(route('applications.people.privacy-disclosures.index', [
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
            ->getJson(route('applications.people.privacy-disclosures.index', [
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
            ->getJson(route('applications.people.privacy-disclosures.index', [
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
        $person = Person::factory()->for(Application::factory()->owned())->create();
        $person->application->users()->attach($actor);

        $person->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->for($person->application)->current()->make()
        );

        $this
            ->getJson(route('applications.people.privacy-disclosures.index', [
                $person->application,
                $person,
            ]))
            ->assertOk();
    }
}
