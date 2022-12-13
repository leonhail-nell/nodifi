<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCanSelectAppInspectorFieldToUserSettings extends Migration
{
    public function up()
    {
        Schema::table('user_settings', function (Blueprint $table) {
            $table->tinyInteger('can_select_app_inspector')->after('can_select_application')->default(0)->nullable();
        });
    }
}
