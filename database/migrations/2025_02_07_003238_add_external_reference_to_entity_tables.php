<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->string('external_reference')->nullable()->default(null)->after('kind_id')->index();
        });

        Schema::table('people', function (Blueprint $table) {
            $table->string('external_reference')->nullable()->default(null)->after('kind_id')->index();
        });
    }
};
