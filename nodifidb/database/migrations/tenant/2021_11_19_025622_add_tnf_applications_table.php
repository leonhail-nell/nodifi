<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTnfApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subs', function (Blueprint $table) {
            $table->dropColumn(['is_tnf']);
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->boolean('tnf')->after('meta_data')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('subs', function (Blueprint $table) {
            $table->boolean('is_tnf')->after('application_type')->nullable();
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['tnf']);
        });

    }
}
