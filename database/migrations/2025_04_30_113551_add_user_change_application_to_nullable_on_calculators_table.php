<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('calculators', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('user_id')->nullable()->default(null)->after('application_id');

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnUpdate()->nullOnDelete();
        });
    }
};
