<?php

namespace Tests\Feature\Controllers;

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\KycLookup;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Kinds\Loan as LoanKind;
use App\Nodifi\Enum\Kyc\LookupStatus;
use App\Nodifi\Enum\Kyc\Source;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes;
use Saloon;
use Saloon\Http\Faking\MockResponse;
use Tests\TenantedTestCase;

#[Attributes\Group('SimpleKyc')]
class KycApplicationControllerTest extends TenantedTestCase
{
    public static function invalidCreateStatusProvider(): array
    {
        return [
            'Pending' => [LookupStatus::Pending],
            'InProgress' => [LookupStatus::InProgress],
            'Failed' => [LookupStatus::Failed],
            'Expired' => [LookupStatus::Expired],
        ];
    }

    public static function groupAssignmentProvider(): array
    {
        return [
            'Admin' => ['admin'],
            'Group App Support' => ['group_app_support'],
            'Group App Manager' => ['group_app_manager'],
        ];
    }

    #[Attributes\Test]
    public function it_allows_a_user_to_create_an_application_for_a_lookup_they_own(): void
    {
        Saloon::fake([
            MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            MockResponse::make($this->fixture('simplekyc-verify-api-response-getApplicationData-raa'), 200),
        ]);

        Passport::actingAs($actor = $this->resolveActor('user'));

        $kycLookup = $actor->kycLookups()->save(
            KycLookup::factory()->complete()->make([
                'external_reference' => '1530-3195-4539-1174',
                'abn' => '90020001807',
                'acn' => '020001807',
            ])
        );

        $response = $this
            ->postJson(route('kyc.lookups.applications.store', $kycLookup))
            ->assertCreated();

        $this->assertDatabaseHas(Application::class, [
            'group_id' => $actor->groups->first()->id,
            'owner_user_id' => $actor->id,
            'source_external_reference' => vsprintf('KYC-%s-%s', [
                Source::SimpleKyc->name,
                $kycLookup->guid,
            ]),
        ]);

        $this->assertDatabaseHas(Loan::class, [
            'application_id' => Application::where('guid', $response->json('data.id'))->value('id'),
            'kind_id' => (string) LoanKind::company(),
            'finance_for_business_purposes' => 'Yes',
            'loan_type' => 'Asset Finance',
        ]);
    }

    #[Attributes\Test]
    public function it_allows_an_admin_to_create_an_application_for_another_users_lookup(): void
    {
        Saloon::fake([
            MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            MockResponse::make($this->fixture('simplekyc-verify-api-response-getApplicationData-raa'), 200),
        ]);

        Passport::actingAs($actor = $this->resolveActor('admin'));

        $actor->userSetting()->update([
            'attach_to_users_on_applications_created' => 1,
        ]);

        $kycLookup = KycLookup::factory()->complete()->create([
            'external_reference' => '1530-3195-4539-1174',
            'abn' => '90020001807',
            'acn' => '020001807',
        ]);

        $this
            ->postJson(route('kyc.lookups.applications.store', $kycLookup))
            ->assertCreated();

        $this->assertNotNull($application = Application::firstWhere([
            'owner_user_id' => $kycLookup->user_id,
            'source_external_reference' => vsprintf('KYC-%s-%s', [
                Source::SimpleKyc->name,
                $kycLookup->guid,
            ]),
        ]));

        $this->assertDatabaseHas('application_user', [
            'application_id' => $application->id,
            'user_id' => $actor->id,
        ]);
    }

    #[Attributes\Test]
    public function it_allows_specifying_a_group_for_the_application(): void
    {
        Saloon::fake([
            MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            MockResponse::make($this->fixture('simplekyc-verify-api-response-getApplicationData-raa'), 200),
        ]);

        Passport::actingAs($actor = $this->resolveActor('user'));

        $group = $actor->groups()->save(
            Group::factory()->canOwnApplications()->make()
        );

        $kycLookup = $actor->kycLookups()->save(
            KycLookup::factory()->complete()->make([
                'external_reference' => '1530-3195-4539-1174',
                'abn' => '90020001807',
                'acn' => '020001807',
            ])
        );

        $response = $this
            ->postJson(route('kyc.lookups.applications.store', $kycLookup), [
                'group' => $group->id,
            ])
            ->assertCreated();

        $this->assertDatabaseHas(Application::class, [
            'group_id' => $group->id,
            'owner_user_id' => $actor->id,
            'source_external_reference' => vsprintf('KYC-%s-%s', [
                Source::SimpleKyc->name,
                $kycLookup->guid,
            ]),
        ]);

        $this->assertDatabaseHas(Loan::class, [
            'application_id' => Application::where('guid', $response->json('data.id'))->value('id'),
            'kind_id' => (string) LoanKind::company(),
            'finance_for_business_purposes' => 'Yes',
            'loan_type' => 'Asset Finance',
        ]);
    }

    #[Attributes\DataProvider('groupAssignmentProvider')]
    #[Attributes\Test]
    public function it_allows_specifying_any_group_for_the_application_for_a_tenant_app_manager(string $username): void
    {
        Saloon::fake([
            MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            MockResponse::make($this->fixture('simplekyc-verify-api-response-getApplicationData-raa'), 200),
        ]);

        Passport::actingAs($actor = $this->resolveActor($username));

        $group = Group::factory()->canOwnApplications()->create();

        $kycLookup = $actor->kycLookups()->save(
            KycLookup::factory()->complete()->make([
                'external_reference' => '1530-3195-4539-1174',
                'abn' => '90020001807',
                'acn' => '020001807',
            ])
        );

        $response = $this
            ->postJson(route('kyc.lookups.applications.store', $kycLookup), [
                'group' => $group->id,
            ])
            ->assertCreated();

        $this->assertDatabaseHas(Application::class, [
            'group_id' => $group->id,
            'owner_user_id' => $actor->id,
            'source_external_reference' => vsprintf('KYC-%s-%s', [
                Source::SimpleKyc->name,
                $kycLookup->guid,
            ]),
        ]);

        $this->assertDatabaseHas(Loan::class, [
            'application_id' => Application::where('guid', $response->json('data.id'))->value('id'),
            'kind_id' => (string) LoanKind::company(),
            'finance_for_business_purposes' => 'Yes',
            'loan_type' => 'Asset Finance',
        ]);
    }

    #[Attributes\Test]
    public function it_disallows_specifying_a_group_the_user_cannot_access(): void
    {
        Saloon::fake([
            MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            MockResponse::make($this->fixture('simplekyc-verify-api-response-getApplicationData-raa'), 200),
        ]);

        Passport::actingAs($actor = $this->resolveActor('user'));

        $group = Group::factory()->canOwnApplications()->create();

        $kycLookup = $actor->kycLookups()->save(
            KycLookup::factory()->complete()->make([
                'external_reference' => '1530-3195-4539-1174',
                'abn' => '90020001807',
                'acn' => '020001807',
            ])
        );

        $this
            ->postJson(route('kyc.lookups.applications.store', $kycLookup), [
                'group' => $group->id,
            ])
            ->assertJsonValidationErrors('group');

        $this->assertDatabaseCount(Application::class, 0);
        $this->assertDatabaseCount(Loan::class, 0);
    }

    #[Attributes\Test]
    public function it_cannot_create_an_application_from_another_users_app(): void
    {
        Passport::actingAs($this->resolveActor('user'));

        $kycLookup = KycLookup::factory()->complete()->create([
            'external_reference' => '1530-3195-4539-1174',
            'abn' => '90020001807',
            'acn' => '020001807',
        ]);

        $this
            ->postJson(route('kyc.lookups.applications.store', $kycLookup))
            ->assertForbidden();

        $this->assertDatabaseEmpty(Application::class);
    }

    #[Attributes\DataProvider('invalidCreateStatusProvider')]
    #[Attributes\Test]
    public function it_cannot_create_an_application_for_an_incomplete_app(
        LookupStatus $status,
    ): void {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $kycLookup = $actor->kycLookups()->save(
            KycLookup::factory()->make([
                'external_reference' => '1530-3195-4539-1174',
                'abn' => '90020001807',
                'acn' => '020001807',
                'status' => $status,
            ])
        );

        $this
            ->postJson(route('kyc.lookups.applications.store', $kycLookup))
            ->assertJsonValidationErrors('lookup');

        $this->assertDatabaseEmpty(Application::class);
    }
}
