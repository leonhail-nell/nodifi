<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('equifax_reports', function (Blueprint $table) {
            $table->string('first_name')->after('response')->nullable();
            $table->string('last_name')->after('first_name')->nullable();
        });
    }
};
