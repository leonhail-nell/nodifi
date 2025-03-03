<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::table('latitude_base_rate', function (Blueprint $table) {
            $table->string('tier')->nullable()->after('type');
            $table->renameColumn('term', 'credit_score')->nullable();
        });
    }
};
