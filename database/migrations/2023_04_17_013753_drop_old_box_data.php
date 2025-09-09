<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('boxes', function (Blueprint $table) {
            $table->dropColumn('token');
            $table->dropColumn('iframe_url');
            $table->dropColumn('b2c_token');
            $table->dropColumn('b2c_iframe_url');
        });
    }
};
