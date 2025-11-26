<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Platform;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\PlatformDomain;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;

class CustomerPortalUserSeeder extends Seeder
{
    public function run(): void
    {
        if (! App::environment('review')) {
            return;
        }

        $customerPortal = PlatformDomain::firstWhere('platform_id', Platform::CustomerPortal->id());

        if (is_null($customerPortalGroup = $customerPortal->group)) {
            $customerPortal->group()->associate(
                $customerPortalGroup = Group::where('slug', 'lmgaf')->firstOrFail()
            )->save();
        }

        $broker = $customerPortalGroup->users()->firstOrFail();

        $customer = User::create([
            'first_name' => 'Customer',
            'last_name' => 'User',
            'email' => 'customer@customer.com',
            'password' => '$2y$12$4h22K2KjLvYihPNS/kJtXuw6ayYrQhy.JfWeaDn4xmL7o5yDlcCpa',
            'active' => 1,
            'default_group_id' => $customerPortalGroup->id,
            'platform' => Platform::CustomerPortal->value,
        ]);
        $customer->roles()->sync(['5-1']);
        $customer->groups()->sync([$customerPortalGroup->id]);
        $customer->userSetting()->updateOrCreate([
            'bid' => 0,
            'b2b' => 0,
        ]);

        $consumerApp = Application::factory()->consumerIndividual()->create([
            'owner_user_id' => $broker->id,
            'group_id' => $customerPortalGroup->id,
        ]);

        $consumerApp->users()->syncWithPivotValues(
            $customer,
            [
                'person_id' => $consumerApp->getPrimaryPerson()?->id,
                'fact_find_enabled' => true,
            ],
            false
        );
    }
}
