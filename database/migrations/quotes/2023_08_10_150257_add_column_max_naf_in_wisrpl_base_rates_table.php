<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::table('wisrpl_base_rates', function (Blueprint $table) {
            $table->double('max_naf', 10, 2)->nullable()->after('rate');
        });
    }
};
