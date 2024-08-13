<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class() extends Migration
{
    public function up(): void
    {
        // Over time, in the absence of foreign key constraints, we have amassed
        // a great number of orphaned polymorphic records. Those where the FO
        // has been deleted from the database, but the polymorphic remains.
        foreach ([
            'addressables' => 'address',
            'assetables' => 'asset',
            'commitmentables' => 'commitment',
            'expenseables' => 'expense',
            'incomeables' => 'income',
            'liabilityables' => 'liability',
        ] as $pivot => $resource) {
            DB::statement(vsprintf('delete from `%s` where `%s_id` not in (select `id` from `%s`)', [
                $pivot,
                $resource,
                Str::plural($resource),
            ]));
        }

        // Set null any now-constrained fields that contain orphaned relationships.
        // `assets`
        DB::statement('update `assets` set `address_id` = null where `address_id` not in (select `id` from `addresses`)');

        // `event_logs`
        DB::statement('update `event_logs` set `client_id` = null where `client_id` not in (select `id` from `oauth_clients`)');
        DB::statement('update `event_logs` set `user_id` = null where `user_id` not in (select `id` from `users`)');
        DB::statement('update `event_logs` set `application_id` = null where `application_id` not in (select `id` from `applications`)');
        DB::statement('update `event_logs` set `flow_id` = null where `flow_id` not in (select `id` from `flx1_flows`)');
        DB::statement('update `event_logs` set `group_id` = null where `group_id` not in (select `id` from `groups`)');
        DB::statement('update `event_logs` set `event_id` = null where `event_id` not in (select `id` from `events`)');

        // `expenses`
        DB::statement('update `expenses` set `address_id` = null where `address_id` not in (select `id` from `addresses`)');

        // `group_theme`
        DB::statement('delete from `group_theme` where `theme_id` not in (select `id` from `themes`)');

        // `groups`
        DB::statement('update `groups` set `active_theme_id` = null where `active_theme_id` not in (select `id` from `themes`)');
        DB::statement('update `groups` set `active_email_theme_id` = null where `active_email_theme_id` not in (select `id` from `themes`)');

        // `incomes`
        DB::statement('update `incomes` set `address_id` = null where `address_id` not in (select `id` from `addresses`)');

        // `occupancies`
        DB::statement('update `occupancies` set `address_id` = null where `address_id` not in (select `id` from `addresses`)');
        DB::statement('update `occupancies` set `person_id` = null where `person_id` not in (select `id` from `people`)');

        // `permission_role`
        DB::statement('delete from `permission_role` where `role_id` not in (select `id` from `roles`)');
    }
};
