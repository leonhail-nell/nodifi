<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::table('plenti_base_rates', function (Blueprint $table) {
            $table->string('asset_type')->nullable()->after('rate');
        });
    }
};
