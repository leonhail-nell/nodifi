<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewAccessUsersettings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_settings', function (Blueprint $table) {
            $table->boolean('can_select_application')->default(0)->after('attach_to_users_on_applications_updated');
            $table->boolean('can_select_quote')->default(0)->after('attach_to_users_on_applications_updated');
            $table->boolean('can_select_tnf')->default(0)->after('attach_to_users_on_applications_updated');
            $table->boolean('can_select_scenario')->default(0)->after('attach_to_users_on_applications_updated');
            $table->boolean('can_select_app_consumer_asset')->default(0)->after('attach_to_users_on_applications_updated');
            $table->boolean('can_select_app_consumer_personal')->default(0)->after('attach_to_users_on_applications_updated');
            $table->boolean('can_select_app_commercial_asset')->default(0)->after('attach_to_users_on_applications_updated');
            $table->boolean('can_select_app_commercial_funding')->default(0)->after('attach_to_users_on_applications_updated');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_settings', function (Blueprint $table) {
            $table->dropColumn([
                'can_select_application', 
                'can_select_quote', 
                'can_select_tnf',
                'can_select_scenario',
                'can_select_app_consumer_asset',
                'can_select_app_consumer_personal',
                'can_select_app_consumer_personal',
                'can_select_app_commercial_asset',
                'can_select_app_commercial_funding'
            ]);
        });
    }
}
