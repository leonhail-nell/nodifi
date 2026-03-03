<?php

namespace Database\Factories;

use App\Enums\Platform;
use App\Models\Application\Connector;
use App\Models\Application\Group;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\User>
 */
class UserFactory extends Factory
{
    /**
     * Configure the model factory.
     *
     * @return $this
     */
    public function configure(): static
    {
        return $this->afterCreating(function (User $user) {
            if (! $user->userSetting) {
                $user->userSetting()->create();
            }

            if ($user->roles->isEmpty()) {
                $user->roles()->sync(['5-1']);
            }

            $user->refresh();
        });
    }

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'username' => $username = Str::random(),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'phone' => $this->faker->e164PhoneNumber(),
            'email' => "{$username}@nodifi.test",
            'email_verified_at' => Date::now(),
            'password' => '$2y$10$FAOee1fvKCMgHXE4PW4qr.XadxCLYOBdZs6say1k36kotgtO4sWFi', // secret
            'remember_token' => 'yes',
        ];
    }

    public function active()
    {
        return $this->state(fn () => [
            'active' => 1,
        ]);
    }

    public function inactive()
    {
        return $this->state(fn () => [
            'active' => 0,
        ]);
    }

    public function registered()
    {
        return $this->afterCreating(function (User $user) {
            $user->roles()->attach(['5-1']);
            $user->load('roles');
        });
    }

    public function groupAppManager()
    {
        return $this->afterCreating(function (User $user) {
            $user->roles()->attach(['4-1', '5-1']);
            $user->load('roles');
        });
    }

    public function admin()
    {
        return $this->afterCreating(function (User $user) {
            $user->roles()->attach(['1-1', '5-1']);
            $user->load('roles');
        });
    }

    public function assister()
    {
        return $this->afterCreating(function (User $user) {
            $user->userSetting()->update([
                'assister' => 1,
                'can_submit_app_own' => 1,
                'can_submit_app_others' => 1,
            ]);
            $user->refresh();
        });
    }

    public function b2b()
    {
        return $this->afterCreating(function (User $user) {
            $user->userSetting()->update(['bid' => 0, 'b2b' => 1]);
            $user->refresh();
        });
    }

    public function b2c()
    {
        return $this->afterCreating(function (User $user) {
            $user->userSetting()->update(['bid' => 0, 'b2b' => 0]);
            $user->refresh();
        });
    }

    public function bid()
    {
        return $this->afterCreating(function (User $user) {
            $user->userSetting()->update(['bid' => 1]);
            $user->refresh();
        });
    }

    public function grouped()
    {
        return $this->afterCreating(function (User $user) {
            $user->groups()->save(Group::factory()->make());
        });
    }

    public function withConnector()
    {
        return $this->afterCreating(function (User $user) {
            $user->ownedConnectors()->save(
                Connector::factory()->withType()->make()
            );
        });
    }

    public function withDefaultGroup(array $properties = [])
    {
        return $this->afterCreating(function (User $user) use ($properties) {
            tap(Group::factory()->createQuietly($properties), function ($group) use ($user) {
                $user->groups()->attach($group);
                $user->defaultGroup()->associate($group)->save();
            });
        });
    }

    public function referralAgreementExecutor()
    {
        return $this->state(['active' => 1])->afterCreating(function (User $user) {
            $user->userSetting()->update([
                'can_execute_referral_hub_agreement' => 1,
            ]);
            $user->refresh();
        });
    }

    public function afx()
    {
        return $this->state([
            'default_group_id' => Group::factory()->afx(),
            'platform' => Platform::Afx,
        ]);
    }

    public function introducer(string $domain = 'portal.introducer.test', string $name = 'TestCo')
    {
        return $this->state([
            'default_group_id' => Group::factory(['name' => $name])->introducer($domain, $name),
            'platform' => Platform::IntroducerPortal,
        ]);
    }

    public function nodifi()
    {
        return $this->state([
            'default_group_id' => Group::factory()->nodifi(),
            'platform' => Platform::Nodifi,
        ]);
    }

    public function customer(string $domain = 'portal.customer.test', string $name = 'TestCo')
    {
        return $this->state([
            'default_group_id' => Group::factory(['name' => $name])->customer($domain),
            'platform' => Platform::CustomerPortal,
        ]);
    }

    public function newcrm()
    {
        return $this->afterCreating(function ($model) {
            $model->defaultGroup()->associate($group = Group::factory()->newcrm()->create())->save();
            $model->groups()->save($group);
        });
    }

    public function withIntroducerRole(): self
    {
        return $this->afterCreating(function ($user) {
            $user->userSetting->update([
                'introducer' => 1,
            ]);
        });
    }

    public function withIntroducerSupportRole(): self
    {
        return $this->afterCreating(function ($user) {
            $user->userSetting->update([
                'introducer_support' => 1,
            ]);
        });
    }
}
