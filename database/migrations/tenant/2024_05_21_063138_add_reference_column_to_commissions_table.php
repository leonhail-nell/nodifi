<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('commissions', function (Blueprint $table) {
            $table->bigIncrements('reference')->from(1000)->after('id');
            $table->index('reference');
            $table->dropPrimary();
        });

        Schema::table('commissions', function (Blueprint $table) {
            $table->primary('id');
        });
    }
};
