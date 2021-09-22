<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateFieldsForFlex6216 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // FLEX1-6266
        Schema::table('applications', function(Blueprint $table) {
            $table->renameColumn('created_by_user_id', 'owner_user_id');
        });

        // FLEX1-6272
        Schema::table('user_settings', function(Blueprint $table) {
            $table->tinyInteger('noc1_ui_new_app_owner_select')->default(0)->after('locked_rate');
            $table->tinyInteger('noc1_ui_new_app_owner_select_me')->default(0)->after('noc1_ui_new_app_owner_select');
            $table->tinyInteger('noc1_ui_my_apps_user_filter')->default(0)->after('noc1_ui_new_app_owner_select_me');
            $table->tinyInteger('attach_to_users_on_applications_created')->default(0)->after('noc1_ui_my_apps_user_filter');
            $table->tinyInteger('attach_to_users_on_applications_updated')->default(0)->after('attach_to_users_on_applications_created');
        });

        // FLEX1-6278
        Schema::create('user_preferences', function(Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('active_group_id')->nullable();

            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('active_group_id')->references('id')->on('groups');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // FLEX1-6266
        Schema::table('applications', function(Blueprint $table) {
            $table->renameColumn('owner_user_id', 'created_by_user_id');
        });

        // FLEX1-6272
        Schema::table('user_settings', function(Blueprint $table) {
            $table->dropColumn([
                'noc1_ui_new_app_owner_select',
                'noc1_ui_new_app_owner_select_me',
                'noc1_ui_my_apps_user_filter',
                'attach_to_users_on_applications_created',
                'attach_to_users_on_applications_updated'
            ]);
        });

        // FLEX1-6278
        Schema::table('user_preferences', function(Blueprint $table) {
            $table->dropForeign(['user_id', 'active_group_id']);
        });
        Schema::dropIfExists('user_preferences');
    }
}
