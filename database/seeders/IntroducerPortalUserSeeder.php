<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Platform;
use App\Models\Application\Group;
use App\Models\Application\PlatformDomain;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;

class IntroducerPortalUserSeeder extends Seeder
{
    public function run(): void
    {
        if (! App::environment('review')) {
            return;
        }

        $introducerPortal = PlatformDomain::firstWhere('platform_id', Platform::IntroducerPortal->id());

        if (is_null($introducerPortalGroup = $introducerPortal->group)) {
            $introducerPortal->group()->associate(
                $introducerPortalGroup = Group::create([
                    'name' => 'Ultimo Finance Introducer Portal',
                    'crm' => null,
                    'platform' => Platform::IntroducerPortal->value,
                ])
            )->save();
        }

        $this->updateToUltimoGroupTheme($introducerPortalGroup);

        $introducerGroup = Group::create([
            'name' => 'Private Introducer Group',
            'slug' => 'private-introducer-group',
            'destination_group_id' => $introducerPortalGroup->id,
            'crm' => null,
            'platform' => Platform::IntroducerPortal->value,
        ]);

        $gam = User::create([
            'first_name' => 'Introducer',
            'last_name' => 'GAM',
            'email' => 'gam@introducer.com',
            'password' => '$2y$12$4h22K2KjLvYihPNS/kJtXuw6ayYrQhy.JfWeaDn4xmL7o5yDlcCpa',
            'active' => 1,
            'default_group_id' => $introducerGroup->id,
        ]);
        $gam->roles()->sync(['5-1', '4-1']);
        $gam->groups()->sync([$introducerGroup->id]);
        $gam->userSetting()->updateOrCreate([
            'bid' => 0,
            'b2b' => 0,
        ]);

        $user = User::create([
            'first_name' => 'Introducer',
            'last_name' => 'User',
            'email' => 'user@introducer.com',
            'password' => '$2y$12$4h22K2KjLvYihPNS/kJtXuw6ayYrQhy.JfWeaDn4xmL7o5yDlcCpa',
            'active' => 1,
            'default_group_id' => $introducerGroup->id,
        ]);
        $user->roles()->sync(['5-1']);
        $user->groups()->sync([$introducerGroup->id]);
        $user->userSetting()->updateOrCreate([
            'bid' => 0,
            'b2b' => 0,
        ]);
    }

    private function updateToUltimoGroupTheme(Group $group): void
    {
        $group->settings->theme->primaryColour = '#443169';
        $group->settings->theme->secondaryColour = '#3B2B5E';
        $group->settings->theme->tertiaryColour = '#EA9B7B';
        $group->settings->theme->sidebarColour = '#3B2B5E';
        $group->settings->theme->sidebarTextColour = '#FFFFFF';
        $group->settings->theme->sidebarContrastColour = '#FFFFFF';
        $group->save();
    }
}
