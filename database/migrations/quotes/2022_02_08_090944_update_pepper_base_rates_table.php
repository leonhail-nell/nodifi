<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::table('pepper_base_rates', function (Blueprint $table) {
            $table->dropColumn(['comms', 'type']);
            $table->decimal('rate', 4, 2)->change();
        });
    }
};
