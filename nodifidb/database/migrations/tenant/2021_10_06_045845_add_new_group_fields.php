<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewGroupFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('groups', function (Blueprint $table) {
            $table->string('group_type')->after('slug')->nullable();
            $table->tinyInteger('can_own_applications')->after('group_type')->default(0);
            $table->unsignedInteger('parent_id')->after('can_own_applications')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('groups', function (Blueprint $table) {
            $table->dropColumn([
                'group_type',
                'can_own_applications',
                'parent_id',
            ]);
        });
    }
}
