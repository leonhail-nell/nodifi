<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class NewUpdateUserTables6216 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // FLEX1-6272
        Schema::table('user_settings', function (Blueprint $table) {
            $table->tinyInteger('can_submit_app_own')->default(0)->after('locked_rate');
            $table->tinyInteger('can_submit_app_others')->default(0)->after('can_submit_app_own');
            $table->tinyInteger('can_select_app_owner_own')->default(0)->after('can_submit_app_others');
            $table->tinyInteger('can_select_app_owner_others')->default(0)->after('can_select_app_owner_own');
            $table->tinyInteger('attach_to_users_on_applications_created')->default(0)->after('can_select_app_owner_others');
            $table->tinyInteger('attach_to_users_on_applications_updated')->default(0)->after('attach_to_users_on_applications_created');
        });

        // FLEX1-6278
        Schema::create('user_preferences', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('active_group_id')->nullable();
            $table->timestamps();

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
        // FLEX1-6272
        Schema::table('user_settings', function (Blueprint $table) {
            $table->dropColumn([
                'can_submit_app_own',
                'can_submit_app_others',
                'can_select_app_owner_own',
                'can_select_app_owner_others',
                'attach_to_users_on_applications_created',
                'attach_to_users_on_applications_updated',
            ]);
        });

        // FLEX1-6278
        Schema::table('user_preferences', function (Blueprint $table) {
            $table->dropForeign(['user_id', 'active_group_id']);
        });
        Schema::dropIfExists('user_preferences');
    }
}
