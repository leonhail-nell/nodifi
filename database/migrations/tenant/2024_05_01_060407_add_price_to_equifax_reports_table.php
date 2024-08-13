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
            $table->unsignedInteger('price')->nullable()->default(null)->after('report_type');
            $table->datetime('billed_at')->nullable()->default(null)->before('created_at');
        });
    }
};
