<?php

use App\Models\Application\Group;
use App\Models\Application\Organisation;
use App\Models\Application\Theme;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\ClientRepository;

class TestingSeeder extends Seeder
{
    protected Organisation $organisation;

    protected Theme $theme;

    protected Group $group;

    public function run()
    {
        $this
            ->organisation()
            ->clients()
            ->themes()
            ->groups()
            ->users();
    }

    protected function organisation(): self
    {
        $this->organisation = Organisation::firstOrCreate([
            'name' => 'testing',
            'slug' => 'testing',
        ]);

        return $this;
    }

    protected function clients(): self
    {
        tap(App::make(ClientRepository::class), function (ClientRepository $clientRepository) {
            $clientRepository->createPasswordGrantClient(null, 'testing', App::make('url')->to(''));

            $clientRepository->createPersonalAccessClient(null, 'testing pat', App::make('url')->to(''));
        });

        return $this;
    }

    protected function themes(): self
    {
        $this->theme = Theme::firstOrCreate([
            'id' => 1,
            'name' => 'Testing',
            'slug' => 'testing',
            'organisation_id' => $this->organisation->id,
        ]);

        return $this;
    }

    protected function groups(): self
    {
        $this->group = Group::firstOrCreate([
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
            ['type' => 'admin', 'roles' => ['1-1', '5-1'], 'settings' => ['bid' => 0, 'b2b' => 1]],
            ['type' => 'tenant_app_manager', 'roles' => ['2-1', '5-1'], 'settings' => ['bid' => 0, 'b2b' => 1]],
            ['type' => 'app_viewer', 'roles' => ['2-2', '5-1'], 'settings' => ['bid' => 0, 'b2b' => 1]],
            ['type' => 'user_manager', 'roles' => ['2-3', '5-1'], 'settings' => ['bid' => 0, 'b2b' => 1]],
            ['type' => 'group_app_manager', 'roles' => ['4-1', '5-1'], 'settings' => ['bid' => 0, 'b2b' => 1]],
            ['type' => 'group_app_support', 'roles' => ['4-4', '5-1'], 'settings' => ['bid' => 0, 'b2b' => 1]],
            ['type' => 'group_user_manager', 'roles' => ['4-3', '5-1'], 'settings' => ['bid' => 0, 'b2b' => 1]],
            ['type' => 'user', 'roles' => ['5-1'], 'settings' => ['bid' => 1, 'b2b' => 1]],
        ] as $configuration) {
            $user = User::firstOrCreate([
                'active' => true,
                'username' => "testing.{$configuration['type']}",
                'email' => "testing.{$configuration['type']}@nodifi.com.au",
            ], [
                'password' => Hash::make('secret'),
            ]);

            $user->userSetting()->firstOrCreate($configuration['settings']);
            $user->roles()->sync($configuration['roles']);
            $user->groups()->sync([$this->group->id]);
        }

        return $this;
    }
}
