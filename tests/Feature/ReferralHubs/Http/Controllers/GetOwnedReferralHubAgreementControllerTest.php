<?php

declare(strict_types=1);

use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementTerms;
use App\ReferralHubs\Http\Controllers\GetOwnedReferralHubAgreementController;
use App\User;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetOwnedReferralHubAgreementController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route(
            name: 'api.v2.referral-hubs.owned.agreements.show',
            parameters: ['referralHubAgreement' => '123456']
        ))->assertUnauthorized();
    });

    it('returns a specific agreement for the owner', function () {
        $user = $this->resolveActor('user');
        $terms = ReferralHubAgreementTerms::factory()->available()->create([
            'name' => 'Referral Hub Agreement Terms - Version 3',
            'content' => 'Some Content',
        ]);

        $hub = ReferralHub::factory()->create([
            'id' => '1',
            'name' => 'LMG Asset Finance',
            'loan_types' => [ReferralHubLoanType::PersonalLoan, ReferralHubLoanType::ConsumerAsset],
            'description' => 'some description',
            'available' => true,
            'group_id' => $user->defaultGroup->id,
            'created_at' => Date::make('2024-01-01'),
        ]);

        $otherGroup = Group::factory()->create([
            'id' => 2,
            'name' => 'Other Group',
            'slug' => 'other-group',
        ]);

        $otherGroupPrincipal = User::factory()->create([
            'email' => 'someemail@example.com',
            'phone' => '+61400000000',
            'first_name' => 'Nodifi',
            'last_name' => 'Developer',
            'photo' => null,
            'default_group_id' => $otherGroup->id,
            'address' => null,
        ]);

        $agreement = ReferralHubAgreement::create([
            'id' => 1,
            'referral_hub_id' => $hub->id,
            'referral_hub_agreement_terms_id' => $terms->id,
            'group_id' => $otherGroup->id,
            'created_by_id' => $otherGroupPrincipal->id,
            'created_at' => '2024-01-02',
            'executed_by_id' => $otherGroupPrincipal->id,
            'executed_at' => '2024-01-02',
            'rendered_terms' => 'Some Content',
        ]);

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.agreements.show',
                parameters: ['referralHubAgreement' => $agreement->id]
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect(
                $response->json('hub'))
                ->id->toBe('1')
                ->name->toBe('LMG Asset Finance')
                ->loanTypes->toEqualCanonicalizing(['Personal Loan', 'Consumer Asset'])
                ->description->toBe('some description')
                ->available->toBeTrue()
                ->createdAt->toBe('2024-01-01')
                ->and($response->json('terms'))
                ->name->toBe('Referral Hub Agreement Terms - Version 3')
                ->content->toBe('Some Content')
                ->and($response->json('agreement'))
                ->id->toBe('1')
                ->createdAt->toBe('2024-01-02')
                ->and($response->json('agreement.group'))
                ->id->toBe('2')
                ->name->toBe('Other Group')
                ->slug->toBe('other-group')
                ->and($response->json('agreement.createdBy'))
                ->title->toBe('')
                ->name->toBe('Nodifi Developer')
                ->email->toBe('someemail@example.com')
                ->phone->toBe('+61400000000')
                ->address->toBe('')
                ->photo->toBe('')
                ->and($response->json('agreement.executedBy'))
                ->title->toBe('')
                ->name->toBe('Nodifi Developer')
                ->email->toBe('someemail@example.com')
                ->phone->toBe('+61400000000')
                ->address->toBe('')
                ->photo->toBe('')
            );
    });

    it('rejects a user accessing a different hubs owned agreement', function () {
        $user = $this->resolveActor('user');

        $newHub = ReferralHub::factory()->open()->create(['name' => 'Unsafe Hub']);

        $agreement = ReferralHubAgreement::factory([
            'referral_hub_id' => $newHub->id,
            'group_id' => Group::factory()->create()->id,
        ])->create();

        Passport::actingAs($user);

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.agreements.show',
                parameters: [
                    'referralHubAgreement' => $agreement->id,
                ]
            ),
        )
            ->assertForbidden()
            ->assertJson([
                'message' => 'You do not own this agreement.',
            ]);
    });
});
