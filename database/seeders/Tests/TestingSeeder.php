<?php

namespace Database\Seeders\Tests;

use App\Models\Application\Field;
use App\Models\Application\Group;
use App\Models\Application\GroupOrganisation;
use App\Models\Application\Kind;
use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\Theme;
use App\Models\Application\ValidationRule;
use App\Models\Application\Visa;
use App\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\Lenders\LenderGroupSeeder;
use Database\Seeders\PlatformsSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\ClientRepository;

class TestingSeeder extends Seeder
{
    protected GroupOrganisation $organisation;

    protected Theme $theme;

    protected Group $group;

    public function run(): void
    {
        $this->call([
            DatabaseSeeder::class,
            PlatformsSeeder::class,
            LenderGroupSeeder::class,
        ]);

        $this
            ->organisation()
            ->themes()
            ->groups()
            ->users()
            ->clients()
            ->referenceResources();
    }

    protected function organisation(): self
    {
        $this->organisation = GroupOrganisation::firstOrCreate([
            'id' => 1,
            'name' => 'testing',
            'slug' => 'testing',
        ]);

        return $this;
    }

    protected function clients(): self
    {
        tap(App::make(ClientRepository::class), function (ClientRepository $clientRepository) {
            $user = User::firstWhere('username', 'testing.admin');

            $clientRepository->createPasswordGrantClient($user->id, 'testing', App::make('url')->to(''));
            $clientRepository->createPersonalAccessClient($user->id, 'testing pat', App::make('url')->to(''));
        });

        return $this;
    }

    protected function themes(): self
    {
        $this->theme = Theme::firstOrCreate([
            'id' => 1,
        ], [
            'name' => 'Testing',
            'slug' => 'testing',
            'organisation_id' => $this->organisation->id,
        ]);

        return $this;
    }

    protected function groups(): self
    {
        $this->group = Group::firstOrCreate([
            'id' => 1,
            'active_theme_id' => $this->theme->id,
            'name' => 'Testing Group',
            'slug' => 'testing-group',
            'organisation_id' => $this->organisation->id,
            'can_own_applications' => 1,
        ]);

        $this->group->themes()->sync([$this->theme->id]);

        return $this;
    }

    protected function users(): self
    {
        foreach ([
            ['id' => 1, 'type' => 'admin', 'roles' => ['1-1', '5-1'], 'settings' => ['bid' => 0, 'b2b' => 1]],
            ['id' => 2, 'type' => 'tenant_app_manager', 'roles' => ['2-1', '5-1'], 'settings' => ['bid' => 0, 'b2b' => 1]],
            ['id' => 3, 'type' => 'app_viewer', 'roles' => ['2-2', '5-1'], 'settings' => ['bid' => 0, 'b2b' => 1]],
            ['id' => 4, 'type' => 'user_manager', 'roles' => ['2-3', '5-1'], 'settings' => ['bid' => 0, 'b2b' => 1]],
            ['id' => 5, 'type' => 'group_app_manager', 'roles' => ['4-1', '5-1'], 'settings' => ['bid' => 0, 'b2b' => 1, 'can_execute_referral_hub_agreement' => 1]],
            ['id' => 6, 'type' => 'group_app_support', 'roles' => ['4-4', '5-1'], 'settings' => ['bid' => 0, 'b2b' => 1]],
            ['id' => 7, 'type' => 'group_user_manager', 'roles' => ['4-3', '5-1'], 'settings' => ['bid' => 0, 'b2b' => 1]],
            ['id' => 8, 'type' => 'user', 'roles' => ['5-1'], 'settings' => ['bid' => 1, 'b2b' => 1]],
        ] as $configuration) {
            $user = User::firstOrCreate([
                'id' => $configuration['id'],
                'active' => true,
                'username' => "testing.{$configuration['type']}",
                'email' => "testing.{$configuration['type']}@nodifi.com.au",
                'default_group_id' => $this->group->id,
            ], [
                'password' => Hash::make('secret'),
            ]);

            $user->userSetting()->firstOrCreate($configuration['settings']);
            $user->roles()->sync($configuration['roles']);
            $user->groups()->sync([$this->group->id]);
        }

        return $this;
    }

    protected function referenceResources(): self
    {
        Field::factory()->create();
        Kind::factory()->create();
        Theme::factory()->create();
        ValidationRule::factory()->create();
        Visa::factory()->create();
        Lender::factory()->create();
        LenderQuoteAlgorithm::factory()->create();

        return $this;
    }
}
