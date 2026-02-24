<?php

namespace Database\Factories\Application;

use App\Data\Groups\GroupSettingsData;
use App\Enums\AuState;
use App\Enums\BrokerType;
use App\Enums\CreditLicenseSource;
use App\Enums\Crm;
use App\Enums\Platform;
use App\Models\Application as Models;
use App\Models\Application\Group;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class GroupFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'slug' => $this->faker->slug(),
            'active_theme_id' => Models\Theme::factory(),
            'broker_type' => BrokerType::Other,
            'credit_license_source' => CreditLicenseSource::Default,
        ];
    }

    public function afx()
    {
        return $this->state([
            'crm' => null,
            'platform' => Platform::Afx,
        ]);
    }

    public function introducer(string $domain = 'portal.introducer.test', ?string $name = null)
    {
        return $this->state([
            'crm' => null,
            'destination_group_id' => Models\Group::factory(filled($name) ? ['name' => $name] : []),
            'platform' => Platform::IntroducerPortal,
        ])->afterCreating(function (Models\Group $group) use ($domain) {
            Models\PlatformDomain::firstWhere('domain', $domain)?->group()->associate($group->destination_group_id)->save();
        });
    }

    public function nodifi()
    {
        return $this->state([
            'crm' => Crm::NodifiCRM,
            'platform' => Platform::Nodifi,
        ]);
    }

    public function directOrigination()
    {
        return $this->state([
            'crm' => null,
            'platform' => Platform::Nodifi,
        ]);
    }

    public function customer(string $domain = 'portal.customer.test')
    {
        return $this->state([
            'crm' => null,
            'platform' => Platform::CustomerPortal,
        ])->afterCreating(function (Models\Group $group) use ($domain) {
            Models\PlatformDomain::firstWhere('domain', $domain)?->group()->associate($group->id)->save();
        });
    }

    public function canOwnApplications()
    {
        return $this->state(fn () => [
            'can_own_applications' => 1,
            'name' => 'Nodifi',
        ]);
    }

    public function cannotOwnApplications()
    {
        return $this->state(fn () => [
            'can_own_applications' => 0,
        ]);
    }

    public function shouldCreateEngagements()
    {
        return $this->state(fn () => [
            'settings' => GroupSettingsData::fromArray([
                'shouldCreateEngagement' => true,
            ]),
        ]);
    }

    public function shouldNotCreateEngagements()
    {
        return $this->state(fn () => [
            'settings' => GroupSettingsData::fromArray([
                'shouldCreateEngagement' => false,
            ]),
        ]);
    }

    public function withGroupAppManager()
    {
        return $this->afterCreating(fn (Models\Group $group) => $group->users()->save(
            User::factory()->groupAppManager()->active()->create(['default_group_id' => $group->id])
        ));
    }

    public function withReferralAgreementExecutor(array $attributes = [])
    {
        return $this->afterCreating(fn (Models\Group $group) => $group->users()->save(
            tap(User::factory($attributes)->referralAgreementExecutor()->create(), function (User $user) use ($group) {
                $user->defaultGroup()->associate($group);
            })
        ));
    }

    public function nodifiCrm()
    {
        return $this->state(fn () => [
            'crm' => Crm::NodifiCRM,
        ]);
    }

    public function mycrm()
    {
        return $this->state(fn () => [
            'crm' => Crm::MyCRM,
        ]);
    }

    public function newcrm(): self
    {
        return $this->state(fn () => [
            'crm' => Crm::NewCRM,
        ]);
    }

    public function psp()
    {
        return $this->state(fn () => [
            'crm' => Crm::PSP,
        ]);
    }

    public function canUseEquifax()
    {
        return $this->state(fn () => [
            'settings' => GroupSettingsData::fromArray([
                'canUseEquifax' => true,
            ]),
        ]);
    }

    public function cannotUseEquifax()
    {
        return $this->state(fn () => [
            'settings' => GroupSettingsData::fromArray([
                'canUseEquifax' => false,
            ]),
        ]);
    }

    public function withEmailTheme()
    {
        return $this->state(fn () => [
            'active_email_theme_id' => Models\Theme::factory()->create([
                'id' => $this->faker->numerify('#######'),
            ]),
        ]);
    }

    public function withThemeLogo(string $path = ''): self
    {
        return $this->state(fn () => [
            'settings' => GroupSettingsData::fromArray([
                'theme' => [
                    'logoPath' => $path ?: fake()->imageUrl(),
                ],
            ]),
        ]);
    }

    public function withIntroducerPortalLogo(string $path = ''): self
    {
        return $this->afterCreating(function (Group $group) use ($path) {
            $group->settings->theme->largeDarkLogo = $path ?: fake()->imageUrl();
            $group->save();
        });
    }

    public function withBrokerDetails()
    {
        return $this->state(fn () => [
            'name' => 'Vianca Industrial Group LTD',
            'postcode' => '4000',
            'state' => AuState::QLD,
            'suburb' => 'Richmond',
            'address' => '29 Chambers Avenue',
            'abn' => '15624191082',
            'email' => $this->faker->email(),
        ]);
    }

    public function withBankDetails()
    {
        return $this->state(fn () => [
            'account_name' => 'TRUST OF THE TESTY TEST',
            'bsb_number' => '123 456',
            'account_number' => '1234 5678',
        ]);
    }

    public function withTopSixLenders(): GroupFactory
    {
        return $this->afterCreating(function (Models\Group $group) {
            $group->settings->lenders->topSix = [
                'Commonwealth Bank',
                'ANZ Australia',
                'Macquarie',
                'National Australia Bank',
                'Beyond Bank',
                'BankWest',
            ];

            $group->save();
        });
    }

    public function withLargeDarkLogo(string $path = ''): self
    {
        return $this->afterCreating(function (Models\Group $group) use ($path) {
            $group->settings->theme->largeDarkLogo = $path ?: fake()->imageUrl();
            $group->save();
        });
    }

    public function inactive(): self
    {
        return $this->state(fn () => [
            'active' => false,
        ]);
    }
}
