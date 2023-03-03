<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMetaColumnToEventLogsTable extends Migration
{
    public function up()
    {
        Schema::table('event_logs', function (Blueprint $table) {
            $table->json('meta')->after('ip')->nullable();
        });
    }
}
