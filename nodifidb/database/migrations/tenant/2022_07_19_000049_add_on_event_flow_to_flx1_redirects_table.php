<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOnEventFlowToFlx1RedirectsTable extends Migration
{
    public function up()
    {
        Schema::table('flx1_redirects', function (Blueprint $table) {
            $table->json('on_event_flow')->after('flow_id')->nullable();
        });
    }
}
