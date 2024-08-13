<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('event_logs', function (Blueprint $table) {
            $table->json('meta')->after('ip')->nullable();
        });
    }
};
