<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // FLEX1-6266
        Schema::table('applications', function (Blueprint $table) {
            $table->renameColumn('created_by_user_id', 'owner_user_id');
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
        Schema::table('applications', function (Blueprint $table) {
            $table->renameColumn('owner_user_id', 'created_by_user_id');
        });
    }
};
