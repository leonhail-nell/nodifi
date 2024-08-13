<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('referral_hubs', function (Blueprint $table) {
            $table->string('phone')->after('description')->nullable()->default(null);
            $table->string('email')->after('phone')->nullable()->default(null);
        });
    }
};
