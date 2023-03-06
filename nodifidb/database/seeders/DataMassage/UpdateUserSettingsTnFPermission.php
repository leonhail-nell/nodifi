<?php

namespace Database\Seeders\DataMassage;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 *  Seeder to make all existing user have all new settings set to 1 (enabled).
 *
 *  In relation to ticket
 *  https://app.clickup.com/t/36609304/FLX-7514
 *
 *  php artisan  tenants:seed --class="Database\Seeders\DataMassage\UpdateUserSettingsTnFPermission" --tenants={TENANTGUID}
 */
class UpdateUserSettingsTnFPermission extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('user_settings')->update([
            'can_select_application' => 1,
            'can_select_quote' => 1,
            'can_select_tnf' => 1,
            'can_select_scenario' => 1,
            'can_select_app_consumer_asset' => 1,
            'can_select_app_consumer_personal' => 1,
            'can_select_app_commercial_asset' => 1,
            'can_select_app_commercial_funding' => 1,
        ]);
    }
}
