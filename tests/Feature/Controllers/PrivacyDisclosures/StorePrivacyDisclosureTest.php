<?php

namespace Tests\Feature\Controllers\PrivacyDisclosures;

use App\Documents\Jobs\CreatePrivacyAndCreditGuide;
use App\Documents\Jobs\SendPrivacyAndCreditGuideNotification;
use App\Enums\PrivacyDisclosureStatus;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use App\Nodifi\Enum\Kinds;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Queue;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

#[Group('DocumentGeneration')]
#[Group('DocumentGeneration-PrivacyDisclosure')]
class StorePrivacyDisclosureTest extends TenantedTestCase
{
    public static function permissionProvider(): array
    {
        return [
            'Admin' => ['admin', Response::HTTP_CREATED],
            'Tenant App Manager' => ['tenant_app_manager', Response::HTTP_CREATED],
            'Group App Manager' => ['group_app_manager', Response::HTTP_FORBIDDEN],
            'User' => ['user', Response::HTTP_FORBIDDEN],
        ];
    }

    public static function changedDataProvider(): array
    {
        return [
            'First Name' => ['first_name', 'Testing'],
            'Last Name' => ['last_name', 'Also-Testing'],
            'Email' => ['email', 'testy.test@nodifi.test'],
            'Phone' => ['phone', '0400123456'],
        ];
    }

    #[Test]
    public function it_can_create_a_privacy_disclosure_for_a_person(): void
    {
        Queue::fake();

        $person = $this->createPersonWithParts();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('applications.people.privacy-disclosures.store', [
                $person->application,
                $person,
            ]), [
                'first_name' => 'Jerry',
                'last_name' => 'Bruckheimer',
                'email' => 'jerryb@nodifi.test',
                'phone' => '0498765432',
            ])
            ->assertCreated();

        $this->assertDatabaseHas(PrivacyDisclosure::class, [
            'application_id' => $person->application_id,
            'person_id' => $person->id,
            'status' => PrivacyDisclosureStatus::Current->name,
            'signed_at' => null,
        ]);

        $this->assertDatabaseCount(PrivacyDisclosure::class, 1);

        Queue::assertPushed(fn (CreatePrivacyAndCreditGuide $job) => $job->person->is($person));
        Queue::assertPushed(fn (SendPrivacyAndCreditGuideNotification $job) => $job->privacyDisclosure->is($person->privacyDisclosure));
    }

    #[Test]
    public function it_ensures_application_and_person_are_related(): void
    {
        /** @var \App\Models\Application\Person */
        $person = Person::factory()->for(Application::factory())->create();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('applications.people.privacy-disclosures.store', [
                Application::factory()->create(),
                $person,
            ]), [
                'first_name' => 'Jerry',
                'last_name' => 'Bruckheimer',
                'email' => 'jerryb@nodifi.test',
                'phone' => '0498765432',
            ])
            ->assertNotFound();
    }

    #[DataProvider('permissionProvider')]
    #[Test]
    public function it_ensures_user_has_access_to_create_disclosure(string $user, int $expected): void
    {
        Queue::fake();

        /** @var \App\Models\Application\Person */
        $person = $this->createPersonWithParts();

        Passport::actingAs($this->resolveActor($user));

        $this
            ->postJson(route('applications.people.privacy-disclosures.store', [
                $person->application,
                $person,
            ]), [
                'first_name' => 'Jerry',
                'last_name' => 'Bruckheimer',
                'email' => 'jerryb@nodifi.test',
                'phone' => '0498765432',
            ])
            ->assertStatus($expected);
    }

    #[Test]
    public function it_allows_group_app_manager_with_access(): void
    {
        Queue::fake();

        Passport::actingAs($actor = $this->resolveActor('group_app_manager'));

        /** @var \App\Models\Application\Person */
        $person = $this->createPersonWithParts();
        $person->application->forceFill([
            'group_id' => $actor->groups->first()->id,
        ])->save();

        $this
            ->postJson(route('applications.people.privacy-disclosures.store', [
                $person->application,
                $person,
            ]), [
                'first_name' => 'Jerry',
                'last_name' => 'Bruckheimer',
                'email' => 'jerryb@nodifi.test',
                'phone' => '0498765432',
            ])
            ->assertCreated();

        $this->assertDatabaseCount(PrivacyDisclosure::class, 1);
    }

    #[Test]
    public function it_disallows_regular_group_user(): void
    {
        Queue::fake();

        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Person */
        $person = $this->createPersonWithParts();
        $person->application->forceFill([
            'group_id' => $actor->groups->first()->id,
        ])->save();

        $this
            ->postJson(route('applications.people.privacy-disclosures.store', [
                $person->application,
                $person,
            ]), [
                'first_name' => 'Jerry',
                'last_name' => 'Bruckheimer',
                'email' => 'jerryb@nodifi.test',
                'phone' => '0498765432',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount(PrivacyDisclosure::class, 0);
    }

    #[Test]
    public function it_allows_application_owner_to_create_privacy_disclosure(): void
    {
        Queue::fake();

        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Person */
        $person = $this->createPersonWithParts();
        $person->application->forceFill([
            'owner_user_id' => $actor->id,
        ])->save();

        $this
            ->postJson(route('applications.people.privacy-disclosures.store', [
                $person->application,
                $person,
            ]), [
                'first_name' => 'Jerry',
                'last_name' => 'Bruckheimer',
                'email' => 'jerryb@nodifi.test',
                'phone' => '0498765432',
            ])
            ->assertCreated();

        $this->assertDatabaseCount(PrivacyDisclosure::class, 1);
    }

    #[Test]
    public function it_allows_application_user_to_create_privacy_disclosure(): void
    {
        Queue::fake();

        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Person */
        $person = $this->createPersonWithParts();
        $person->application->users()->attach($actor);

        $this
            ->postJson(route('applications.people.privacy-disclosures.store', [
                $person->application,
                $person,
            ]), [
                'first_name' => 'Jerry',
                'last_name' => 'Bruckheimer',
                'email' => 'jerryb@nodifi.test',
                'phone' => '0498765432',
            ])
            ->assertCreated();

        $this->assertDatabaseCount(PrivacyDisclosure::class, 1);
    }

    #[Test]
    public function a_user_cannot_create_privacy_disclosure_for_another_person(): void
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Person */
        $person = Person::factory()->for(Application::factory()->owned())->create();

        $this
            ->postJson(route('applications.people.privacy-disclosures.store', [
                $person->application,
                $person,
            ]), [
                'first_name' => 'Jerry',
                'last_name' => 'Bruckheimer',
                'email' => 'jerryb@nodifi.test',
                'phone' => '0498765432',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount(PrivacyDisclosure::class, 0);
    }

    #[DataProvider('changedDataProvider')]
    #[Test]
    public function it_replaces_existing_privacy_disclosure_if_it_exists(string $key, string $value): void
    {
        Queue::fake();

        $updated = [$key => $value];

        Passport::actingAs($this->resolveActor('admin'));

        /** @var \App\Models\Application\Person */
        $person = Person::factory()->for(Application::factory()->owned())->create();
        $person->application->people()->save($person);
        $person->parentParts()->forceCreate([
            'kind_id' => Kinds\Part::applicant(),
            'priority' => 1,
        ]);

        /** @var \App\Models\Application\PrivacyDisclosure */
        $disclosure = $person->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->current()->make([
                'application_id' => $person->application_id,
                'first_name' => 'Disclosed',
                'last_name' => 'Privacy',
                'email' => 'disclosed.privacy@nodifi.test',
                'phone' => '0498765432',
            ])
        );

        $this
            ->postJson(route('applications.people.privacy-disclosures.store', [
                $person->application,
                $person,
            ]), $new = array_merge([
                'first_name' => 'Jerry',
                'last_name' => 'Bruckheimer',
                'email' => 'jerryb@nodifi.test',
                'phone' => '0498765432',
            ], $updated))
            ->assertCreated();

        $this->assertDatabaseHas(PrivacyDisclosure::class, [
            'id' => $disclosure->id,
            'status' => PrivacyDisclosureStatus::Void->name,
            'first_name' => 'Disclosed',
            'last_name' => 'Privacy',
            'email' => 'disclosed.privacy@nodifi.test',
            'phone' => '0498765432',
        ]);

        $this->assertDatabaseHas(PrivacyDisclosure::class, [
            'application_id' => $person->application_id,
            'status' => PrivacyDisclosureStatus::Current->name,
            ...$new,
        ]);

        $this->assertDatabaseCount(PrivacyDisclosure::class, 2);

        Queue::assertPushed(fn (CreatePrivacyAndCreditGuide $job) => $job->person->is($person));
        Queue::assertPushed(fn (SendPrivacyAndCreditGuideNotification $job) => $job->privacyDisclosure->is($person->privacyDisclosure));
    }

    #[Test]
    public function it_does_not_create_a_new_privacy_disclosure_if_nothing_changes_and_sends_a_notification(): void
    {
        Queue::fake();

        Passport::actingAs($this->resolveActor('admin'));

        /** @var \App\Models\Application\Person */
        $person = Person::factory()->for(Application::factory()->owned())->create();

        /** @var \App\Models\Application\PrivacyDisclosure */
        $disclosure = $person->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->current()->make([
                'application_id' => $person->application_id,
                'first_name' => 'Disclosed',
                'last_name' => 'Privacy',
                'email' => 'disclosed.privacy@nodifi.test',
                'phone' => '0498765432',
                'loan_writer_id' => $person->application->loan_writer->id,
            ])
        );

        $this
            ->postJson(route('applications.people.privacy-disclosures.store', [
                $person->application,
                $person,
            ]), $disclosure->only(['first_name', 'last_name', 'email', 'phone', 'loan_writer_id']))
            ->assertOk();

        $this->assertDatabaseHas(PrivacyDisclosure::class, [
            'id' => $disclosure->id,
            'status' => PrivacyDisclosureStatus::Current->name,
            'first_name' => 'Disclosed',
            'last_name' => 'Privacy',
            'email' => 'disclosed.privacy@nodifi.test',
            'phone' => '0498765432',
        ]);

        $this->assertDatabaseCount(PrivacyDisclosure::class, 1);

        Queue::assertNotPushed(CreatePrivacyAndCreditGuide::class);
        Queue::assertPushed(fn (SendPrivacyAndCreditGuideNotification $job) => $job->privacyDisclosure->is($person->privacyDisclosure));
    }

    #[Test]
    public function it_can_create_a_privacy_disclosure_with_one_char_first_name()
    {
        Queue::fake();

        $person = $this->createPersonWithParts();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('applications.people.privacy-disclosures.store', [
                $person->application,
                $person,
            ]), [
                'first_name' => 'W',
                'last_name' => 'atever',
                'email' => 'w.atever@nodifi.test',
                'phone' => '0498765432',
            ])
            ->assertCreated();

        $this->assertDatabaseHas(PrivacyDisclosure::class, [
            'application_id' => $person->application_id,
            'person_id' => $person->id,
            'status' => PrivacyDisclosureStatus::Current->name,
            'signed_at' => null,
        ]);

        $this->assertDatabaseCount(PrivacyDisclosure::class, 1);

        Queue::assertPushed(fn (CreatePrivacyAndCreditGuide $job) => $job->person->is($person));
        Queue::assertPushed(fn (SendPrivacyAndCreditGuideNotification $job) => $job->privacyDisclosure->is($person->privacyDisclosure));
    }

    private function createPersonWithParts(): Person
    {
        $person = Person::factory()->for(Application::factory()->owned())->create();
        $person->application->people()->save($person);
        $person->parentParts()->forceCreate([
            'kind_id' => Kinds\Part::applicant(),
            'priority' => 1,
        ]);

        return $person;
    }
}
