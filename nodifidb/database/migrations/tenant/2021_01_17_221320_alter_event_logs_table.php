<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterEventLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('event_logs', function (Blueprint $table) {
            $table->integer('user_id')->nullable()->change();
            $table->integer('application_id')->after('user_id')->nullable();
            $table->integer('flow_id')->after('application_id')->nullable();
            $table->dropColumn('event');
            $table->integer('event_id')->after('flow_id')->nullable();
            $table->string('ip')->after('event_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    
    }
}
