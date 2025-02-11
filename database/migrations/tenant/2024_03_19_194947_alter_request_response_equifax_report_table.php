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
            $table->longText('request')->nullable()->default(null)->change();
            $table->longText('response')->nullable()->default(null)->change();
        });
    }
};
